<?php

require_once __DIR__ . '/../../config/Database.php';


class submissionModel 
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConexao();
    }

    public function findAll($course_id, $pendentes): array
    {

        $sql = "SELECT s.*, u.name FROM submissions AS s INNER JOIN users AS u ON u.id = s.student_id INNER JOIN activities AS a ON a.id = s.activities_id WHERE a.course_id = :course_id";
        if($pendentes)
        {
            $sql .= " AND s.grade IS NULL";
        }
        $stmt = $this->conn->prepare($sql);
        $stmt -> execute([":course_id"=>$course_id]);
        $dados = $stmt -> fetchAll(PDO::FETCH_ASSOC);
        return $dados;
    }

    public function checkSubmission($student_id, $activity_id) : bool 
    {
        $sql = "SELECT 1 FROM submissions
        WHERE student_id = :student_id AND activities_id = :activities_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
        ':student_id' => $student_id,
        ':activities_id' => $activity_id
        ]);

        return $stmt->fetchColumn() !== false;        
    }

    public function makeSubmission($dados, $id_user): void
    {
        $sql = "INSERT INTO submissions (student_id, activities_id, file_url, description) VALUES (:student_id, :activities_id, :file_url, :description)";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":student_id",$id_user);
        $stmt -> bindParam(":activities_id",$dados['id']);
        $stmt -> bindParam(":file_url",$dados['file']);
        $stmt -> bindParam(":description",$dados['description']);
        $stmt -> execute();
    }

    public function findSubmission($id_student, $id_activity): array
    {
        $sql = "SELECT * FROM submissions WHERE student_id=:student_id AND activities_id=:activities_id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> execute([":student_id"=>$id_student, ":activities_id"=>$id_activity]);
        $dados = $stmt -> fetch(PDO::FETCH_ASSOC);
        return $dados;
    }

    public function gradeUpdate($grade,$id_atividade, $id_student):void
    {
        $sql = "UPDATE submissions SET grade = :grade WHERE student_id=:student_id AND
        activities_id=:activities_id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> execute([
            ":grade"=>$grade,
            ":student_id"=>$id_student,
            ":activities_id"=>$id_atividade
        ]);
    }



}