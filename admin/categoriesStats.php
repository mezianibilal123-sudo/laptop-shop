<?php

namespace App\Models\Admin;

use PDO;
use PDOException;

class selection{
    private PDO $db;

    public function __construct(PDO $conn){
        $this->db = $conn;
    }

    public function select():array{
        try{
            $sql = 'SELECT c.id, c.name, COALESCE(SUM(p.quantity), 0) AS total_stock
            FROM categories c
            LEFT JOIN products p ON c.id = p.category_id
            GROUP BY c.id, c.name';
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            error_log('error fetching categories stats: ' . $e->getMessage());
            return false;
        }
    }
    public function delete($catId):bool{
        try{
            $sql = 'DELETE  FROM categories WHERE id = :id';
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => (int)$catId]);
            return $stmt->rowCount() > 0;
        }catch(PDOException $e){
            error_log('error deleting category: ' . $e->getMessage());
            return false;
        }
    }
    public function categoryAdd(string $catName):bool{
       try{
           $sql = 'INSERT INTO categories (name) VALUES (:na)';
           $stmt = $this->db->prepare($sql);
           return $stmt->execute(['na' => $catName]);
       }catch(PDOException $e){
           error_log('error adding category: ' . $e->getMessage());
           return false;
       }

    }
}





?>