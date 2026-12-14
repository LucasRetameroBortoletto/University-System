<?php 


class Database 
{
    public $conn;

    public function __construct(){}

   public static function getConexao()
   {
        $host = '';
        $user = '';
        $dbname = '';
        $password = '';


        if(!isset(self::$conn))        
        {
            try
            {
                self::$conn = new PDO(
                
                    "pgsql:dbname=".$dbname.";port=5432;host=".$host,
                    $user,
                    $password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                    ]
                );
            } catch (PDOException $e)
            {
                header("Location: /error/error_db");
                $_SESSION['error_db'] = 'Erro:'. $e->getMessage();
                exit();
            }
        }
        return self::$conn;
   }
}