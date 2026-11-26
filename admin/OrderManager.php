<?php

namespace App\Models\Admin;
use PDO;

class bring{
    private int    $Id;
    private string $brand;
    private string $productName;
    private float  $price;
    private int    $quantity;
    
    public function __construct(int $ca, string $br, string $pr, float $pri, int $qu){
        $this->Id          = $ca;
        $this->brand       = $br;
        $this->productName = $pr;
        $this->price       = $pri;
        $this->quantity    = $qu;
    }
    
    public function getCategoryId():int{
        return $this->Id;
    }

    public function getBrand():string{
        return $this->brand;
    }

    public function getProName():string{
        return $this->productName;
    }

    public function getPrice():float{
        return $this->price;
    }

    public function getQuantity():int{
        return $this->quantity;
    }

}
class addProduct{
    private PDO $db;

    public function __construct(PDO $conn){
        $this->db = $conn;
    }

    public function insertInfo(string $brand, int $category, string $productName, float $price, int $quantity):bool{
        try{
            $sql = 'INSERT INTO products (brand, category_id, 	name, price, quantity) 
                VALUES (:brand, :catId, :proName, :price, :quan)';
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':brand', $brand, PDO::PARAM_STR);
            $stmt->bindValue(':catId', $category, PDO::PARAM_INT);
            $stmt->bindValue(':proName', $productName, PDO::PARAM_STR);
            $stmt->bindValue(':price', $price, PDO::PARAM_STR);
            $stmt->bindValue(':quan', $quantity, PDO::PARAM_INT);
            return $stmt->execute();
        }catch(PDOException $e){
            error_log("Error inserting product: " . $e->getMessage());
        }
    }   
}



?>