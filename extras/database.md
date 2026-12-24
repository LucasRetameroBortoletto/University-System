# Database Script (PostgreSQL)

## Criação dos Tipos e Tabelas

```sql
CREATE TYPE user_role AS ENUM ('student', 'professor', 'admin');

CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    user_role user_role NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT NOW()
);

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
    CONSTRAINT fk_enroll_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    CONSTRAINT fk_enroll_user FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE activities (
    id SERIAL PRIMARY KEY,
    course_id INTEGER NOT NULL REFERENCES courses(id) ON DELETE CASCADE,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    due_date TIMESTAMP DEFAULT NULL,
    max_grade NUMERIC(5,2) NOT NULL CHECK (max_grade >= 0 AND max_grade <= 100),
    file_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE submissions (
    student_id INT,
    activities_id INT,
    grade NUMERIC(5,2) DEFAULT NULL CHECK (grade >= 0 AND grade <= 100),
    submitted_at TIMESTAMP DEFAULT NOW(),
    file_url VARCHAR(500),
    description TEXT NOT NULL,
    PRIMARY KEY (student_id, activities_id),
    CONSTRAINT fk_submissions_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_submissions_activities FOREIGN KEY (activities_id) REFERENCES activities(id) ON DELETE CASCADE
);
```

## Definindo o Primeiro Administrador

Após criar uma conta pela tela `/user/cadastro` (para que a senha seja criptografada com `password_hash`), promova o usuário para `admin`:

```sql
UPDATE users
SET user_role = 'admin'
WHERE email = 'seu_email@exemplo.com';
```