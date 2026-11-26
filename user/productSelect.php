<?php
namespace taken\product;
use PDO ;
use PDOException;

class bringPro{
    private PDO $db;

    public function __construct(PDO $conn){
        $this->db = $conn;
    }

// taken the new product's enfo for add it into the dashboard_user
    public function select():array{
        try{
        $sql = 'SELECT id, brand, category_id, name, price FROM products ORDER BY id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result ?: [];
        }catch(PDOExeption $e){
            error_log("database Error: " . $e->getMessage());
            return 0;
        }
    }

}
?>