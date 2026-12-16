<?php

require_once __DIR__ . '/../../config/Database.php';

class courseModel
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConexao();
    }

    public function courseInfo($name_course): array | bool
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


}