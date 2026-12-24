<?php

require_once __DIR__ . '/../../config/Database.php';
class activityModel
{
    private $conn;
    
    public function __construct()
    {
        $this->conn = Database::getConexao();
    }


    public function createActivity(array $dados_activity, int $course_id): void
    {
        $sql = "INSERT INTO activities (title,description,due_date,max_grade,file_url,course_id) VALUES (:title,:description, :due_date, :max_grade, :file_url, :course_id)";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":title",$dados_activity['title']);
        $stmt -> bindParam(":description",$dados_activity['description']);
        $stmt -> bindParam(":due_date",$dados_activity['due_date']);
        $stmt -> bindParam(":max_grade",$dados_activity['max_grade']);
        $stmt -> bindParam(":file_url",$dados_activity['file']);
        $stmt -> bindParam(":course_id",$course_id,PDO::PARAM_INT);
        $stmt->execute();
    }

    public function findAll($pendentes, $student_id, $course_id): array
    {
        $sql = "SELECT a.*,s.grade FROM activities AS a LEFT JOIN submissions AS s ON s.activities_id = a.id AND s.student_id = :student_id WHERE a.course_id = :course_id";
        if($pendentes)
        {
            $sql .= " AND s.activities_id IS null";
        }else
        {
            $sql .= " AND s.activities_id IS NOT NULL";
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":student_id" => $student_id, ":course_id" => $course_id]);
        $atvs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $atvs;
    }

    public function checkExistsById($id): bool
    {
        $sql = "SELECT EXISTS (SELECT 1 FROM activities WHERE id=:id)";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
        $check = (bool) $stmt -> fetchColumn();
        return $check;
    }

    public function findById($id): array
    {
        $sql = "SELECT * FROM activities WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> execute([':id'=>$id]);
        $dados= $stmt -> fetch(PDO::FETCH_ASSOC);
        return $dados;
    }

}