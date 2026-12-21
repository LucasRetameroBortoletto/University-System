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

    public function findAll(): array
    {
        $sql = "SELECT * FROM activities";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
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