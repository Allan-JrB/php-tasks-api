<?php
class database{
    private $conn;

    public function getConnection(){
        $config = require ("config/config.php");

        $this->conn = null;
        try {
            $dsn = "mysql:host={$config['host']};dbname={$config['db_name']};charset={$config['charset']}";
            $this->conn = new PDO($dsn, $config['username'], $config['password']);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        }catch (PDOException $e){
            echo "Connection failed: " . $e->getMessage();
        }
        return $this->conn;
    }
}