<?php 
require_once __DIR__ . '/../../config/Database.php';

class userModel
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConexao();
    }

    // public function checkEmail($email): bool
    // {
    //     $sql = "SELECT email FROM users WHERE email = :email";
    //     $stmt = $this->conn->prepare($sql);
    //     $stmt -> bindParam(":email",$email);
    //     $stmt -> execute();
    //     $check = $stmt -> fetch(PDO::FETCH_COLUMN);
    //     return (bool) $check;
    // }

    public function register($name,$email,$hash,$user_role): void
    {
        $sql = "INSERT INTO users (name,email,password,user_role) VALUES(:name,:email,:password,:user_role)";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":name",$name);
        $stmt -> bindParam(":email",$email);
        $stmt -> bindParam(":password",$hash);
        $stmt -> bindParam(":user_role",$user_role);
        $stmt -> execute();
    }

    public function userInfo($email): array | bool
    {
        $sql = "SELECT * FROM users WHERE email=:email";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":email",$email);
        $stmt->execute();
        $userInfo = $stmt -> fetch(PDO::FETCH_ASSOC);
        return $userInfo;
    }
    
    public function findByRole($user_role): array
    {
        $sql = "SELECT id, name FROM users WHERE user_role = :user_role";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":user_role", $user_role);
        $stmt->execute();
        $users = $stmt -> fetchAll(PDO::FETCH_ASSOC);
        return $users;
    }

    public function findById($id): array | bool
    {
        $sql = "SELECT id,name,user_role,password FROM users WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":id", $id);
        $stmt -> execute();
        $user= $stmt->fetch(PDO::FETCH_ASSOC);
        return $user;
    }

    public function findFreeProfessors(): array //traz apenas usuarios do tipo 'professor' e que não possuem um id na tabela courses, indicando assim que eles nestão livres para lecionar (OBS: programa aceita apenas um curso por professor / aluno)
    {
        $sql = "SELECT u.id, u.name FROM users AS u WHERE user_role = 'professor'
        AND NOT EXISTS (
        SELECT 1 FROM courses AS c WHERE c.professor_id = u.id)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $users = $stmt -> fetchAll(PDO::FETCH_ASSOC);
        return $users;
    }

    public function changeUserInfo($id,$dados,string $tipo): void
    //usado para alterar senha e nome de usuario, muda conforma o parametro $tipo
    {
        $sql = "UPDATE users SET ".$tipo." = :".$tipo." WHERE id = :id";
        $stmt = $this->conn-> prepare($sql);
        $stmt -> bindParam(":".$tipo ,$dados);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
    }


}