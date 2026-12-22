<?php
require_once __DIR__ . '/../../config/Database.php';

class enrollmentModel
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConexao();
    }

    public function countEnroll($id): int 
    {
        $sql = "SELECT COUNT(course_id) AS num_matriculas FROM enrollments WHERE course_id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
        return $stmt -> fetchColumn();
    }   

    public function createEnroll($id_curso, $id_user): void
    {
        $sql = "INSERT INTO enrollments (student_id, course_id) VALUES (:student_id, :course_id)";
        $stmt = $this->conn->prepare($sql); 
        $stmt -> bindParam(":student_id",$id_user);
        $stmt -> bindParam(":course_id", $id_curso);
        $stmt -> execute();
    }

    public function findIfStudentExists($id_user): bool
    {
        $sql = "SELECT EXISTS (SELECT 1 FROM enrollments WHERE student_id=:id)";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":id",$id_user);
        $stmt -> execute();
        $check = $stmt -> fetchColumn();
        return $check;
    }

    public function findInfoByUserId($id)
    {
        $sql = "SELECT * FROM enrollments WHERE student_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> execute([":id"=>$id]);
        $dados = $stmt -> fetch(PDO::FETCH_ASSOC);
        return $dados;
    }

}