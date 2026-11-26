<?php
namespace learning\auth;

use PDO ;
use PDOException;

class userAuth{
    private PDO $db;

    public function __construct(PDO $conn){
        $this->db = $conn; 
    }

    public function select_info(string $email){
       try{
        $sql = "SELECT * FROM users_info WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
       }catch(PDOException $e){
        error_log("Database Error: " . $e->getMessage());
        return false;
       }
    }   
}

class userInsert{
    private PDO $db;

    public function __construct(PDO $conn){
        $this->db = $conn;
    }

    public function insert_info(string $user_name, string $email, string $password){
        try{

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users_info (full_name, email, password) VALUES (:user_name, :email, :pass)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':user_name' => $user_name,
                ':email' => $email,
                ':pass' => $hashedPassword
            ]);
        }catch(PDOException $e){
            error_log("database Error: " . $e->getMessage());
            return false;
        }
    }
}

?>