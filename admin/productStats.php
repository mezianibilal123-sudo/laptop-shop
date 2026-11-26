<?php
namespace App\Models\Admin;

use PDO;
use PDOExpection;

class takeEditingPro{
    private int    $id; 
    private string $brand;
    private string $name;
    private float $price;
    private int $quantity;
    
    public function __construct(int $id, string $brand, string $name, float $price, int $quantity){
        $this->id = $id;
        $this->brand = $brand;
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
    }
    public function getId():int{
        return $this->id;
    }
    public function getBrand(): string{
        return $this->brand;
    }
    public function getName(): string{
        return $this->name;
    }
    public function getPrice(): float{
        return $this->price;
    }
    public function getQuantity(): int{
        return $this->quantity;
    }
}
class takenProducts{
    private PDO $db;

    public function __construct(PDO $conn){
        $this->db = $conn;
    }

    public function select():array{
        try{
        $sql = 'SELECT id , brand, category_id, name, price, quantity FROM products';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOExpection $e){
            error_log("Error fetching products: " . $e->getMessage());
        }
    }

public function update($br, $na, $pr, $qu, $id): bool {
    try {
        $sql = 'UPDATE products SET brand = :brand, name = :name, price = :price, quantity = :quantity WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':brand'    => $br,
            ':name'     => $na,
            ':price'    => $pr,
            ':quantity' => $qu,
            ':id'       => $id
        ]);
    } catch (PDOException $e) { 
        error_log("Error updating product: " . $e->getMessage());
        return false;
    }
}
}
?>