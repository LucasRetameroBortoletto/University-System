# Database script 

```sql
CREATE TYPE user_role AS ENUM ('student','professor','admin');

CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL, 
    user_role user_role NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT NOW()
);
```
```sql 

CREATE TABLE courses (
    id SERIAL PRIMARY KEY,
    name_course VARCHAR(120) UNIQUE NOT NULL,
    max_students INT NOT NULL CHECK (max_students > 0),
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT NOW(),
    professor_id INTEGER UNIQUE REFERENCES users(id) ON DELETE SET NULL 
);

CREATE TABLE enrollments (
    student_id INT PRIMARY KEY,
    course_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT NOW(),
    CONSTRAINT  fk_enroll_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    CONSTRAINT  fk_enroll_user FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);



CREATE TABLE activities (
    id SERIAL PRIMARY KEY,
    course_id INTEGER REFERENCES courses(id) ON DELETE CASCADE NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL, 
    due_date TIMESTAMP DEFAULT NULL,
    max_grade NUMERIC(5,2) NOT NULL CHECK (max_grade > 0),
    created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE submissions (
    student_id INT,
    activities_id INT,
    PRIMARY KEY (student_id, activities_id),
    CONSTRAINT fk_submissions_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_submissions_activities FOREIGN KEY (activities_id) REFERENCES activities(id) ON DELETE CASCADE,
    grade NUMERIC(5,2) CHECK (grade > 0),
    submitted_at TIMESTAMP DEFAULT NOW(),
    file_url VARCHAR(500),
    description TEXT NOT NULL
);

```