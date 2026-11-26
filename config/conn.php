<?php
namespace learning\connection;

use PDO;
use PDOException;

class database{
    private static $instance = null;
    private $conn;

    private $server = 'localhost';
    private $db_name = 'shop_db';
    private $pass = '';
    private $user_name = 'root';

    private function __construct(){
        $dsn = "mysql:host=" . $this->server . ";dbname=" . $this->db_name . ";charset=utf8mb4";

        try {
            $this->conn = new   pdo($dsn, $this->user_name, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            error_log("connection error " . $e->getMessage());
            throw new PDOException("Impossible de se connecter à la base de données.");
        }
    }

    private function __clone(){}

    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new database();
        }
        return self::$instance;
    }

    public function getconnection(){
        return $this->conn;
    }
}
?> 