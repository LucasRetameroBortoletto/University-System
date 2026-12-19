<?php

require_once __DIR__ . '/../../config/Database.php';

class courseModel
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConexao();
    }

    public function findByName($name_course): array | bool
    {
        $sql = "SELECT * FROM courses WHERE name_course=:name_course";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":name_course",$name_course);
        $stmt -> execute();
        $courseInfo = $stmt->fetch(PDO::FETCH_ASSOC);
        return $courseInfo;
    }

    public function createCourse($dados): void 
    {
        extract($dados);
        $sql = "INSERT INTO courses (name_course,max_students,description,professor_id) VALUES (:name_course, :max_students, :description, :professor_id)";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":name_course",$name_course);
        $stmt -> bindParam(":max_students",$max_students);
        $stmt -> bindParam(":description",$description);
        $stmt -> bindParam(":professor_id",$professor_select, $professor_select === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt -> execute();
    }


    public function findAll(): array
    {
        $sql = "SELECT c.*, u.name AS professor_name FROM courses AS c LEFT JOIN users AS u ON c.professor_id = u.id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $courses = $stmt-> fetchAll(PDO::FETCH_ASSOC);
        return $courses;
    }

    public function findById($id): array | bool
    {
        $sql = "SELECT c.*, u.name AS professor_name, u.id AS professor_id FROM courses AS c  LEFT JOIN users AS u ON c.professor_id = u.id WHERE c.id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":id",$id, PDO::PARAM_INT);
        $stmt -> execute();
        $courseInfo = $stmt->fetch(PDO::FETCH_ASSOC);
        return $courseInfo;
    }

    public function updateCourse($dados): void 
    {
        extract($dados);
        $sql = "UPDATE courses SET name_course=:name_course,max_students=:max_students,description=:description,professor_id=:professor_id WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":id",$id);
        $stmt -> bindParam(":name_course",$name_course);
        $stmt -> bindParam(":max_students",$max_students);
        $stmt -> bindParam(":description",$description);
        $stmt -> bindParam(":professor_id",$professor_select, $professor_select === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt -> execute();
    }

    public function delete($id): void 
    {
        $sql = "DELETE FROM courses WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
    }

    public function findByProfessorId($id_professor): array | bool
    {
        $sql = "SELECT * FROM courses WHERE professor_id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id",$id_professor, PDO::PARAM_INT);
        $stmt->execute();
        $courseDados = $stmt -> fetch(PDO::FETCH_ASSOC);
        return $courseDados;
    }

}