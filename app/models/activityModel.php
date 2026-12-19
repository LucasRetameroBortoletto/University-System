<?php

require_once __DIR__ . '/../../config/Database.php';
class activityModel
{
    private $conn;
    
    public function __construct()
    {
        $this->conn = new Database::getConexao();
    }


}