<?php 
require_once __DIR__ . '/../../config/Database.php';

class userModel
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConexao();
    }

    public function checkEmail($email): bool
    {
        $sql = "SELECT email FROM users WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":email",$email);
        $stmt -> execute();
        $check = $stmt -> fetch(PDO::FETCH_COLUMN);
        return (bool) $check;
    }

    public function registerStudent($name,$email,$hash): void
    {
        $sql = "INSERT INTO users (name,email,password) VALUES(:name,:email,:password)";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":name",$name);
        $stmt -> bindParam(":email",$email);
        $stmt -> bindParam(":password",$hash);
        $stmt -> execute();
    }

    public function userInfo($email): array
    {
        $sql = "SELECT name,email,password,user_role FROM users WHERE email=:email";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":email",$email);
        $stmt->execute();
        $userInfo = $stmt -> fetch(PDO::FETCH_ASSOC);
        return $userInfo;
    }
    


}