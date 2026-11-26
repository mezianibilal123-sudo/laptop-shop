<?php

                            // ======>> classes files for order form  <<=======

namespace App\Models;
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
use PDO;

class getForme{
    private string $name;
    private string $phone;
    private string $city;
    private string $address;
    private string $payMethod;
    private int $idUser;

    public function __construct(string $na, string $ph, string $ci, string $ad, string $pa, int $id){
        $this->name = $na;
        $this->phone = $ph;
        $this->city = $ci;
        $this->address = $ad;
        $this->payMethod = $pa;
        $this->idUser = $id;

    }

    public function getname():string{
        return $this->name;
    }
    public function getphone():string{
        return $this->phone;
    }
    public function getcity():string{
        return $this->city;
    }
    public function getaddress():string{
        return $this->address;
    }
    public function getpayMethos():string{
        return $this->payMethod;
    }   
    public function getUserId():int{
        return $this->idUser;
    }

}

class insertenfo{
    private PDO $db;

    public function __construct(PDO $cnn){
        $this->db = $cnn;
    }

    public function insert(string $na, string $ph, string $ci, string $ad, string $pa, int $userId,): bool {
    try {
        // ✅ زدنا العمود user_id هنا
        $sql = 'INSERT INTO orders ( customer_name, phone, address, city, paymethod, user_id) 
                VALUES (:fname, :pho, :addr, :ci, :pay, :user_id)';
                
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':fname'   => $na,
            ':pho'     => $ph,
            ':addr'    => $ad,
            ':ci'      => $ci,
            ':pay'     => $pa,
            ':user_id' => $userId // ✅ ربط المتغير مع الاستعلام
        ]);
    } catch (PDOException $e) {
        error_log("database Error: " . $e->getMessage());
        return false;
    }
}
}
class taken_items{
    private PDO $db;

    public function __construct(PDO $conn){
        $this->db = $conn;
    }

    // from the order table
    public function selectOrderID():int{
        try{
            $sql = "SELECT id FROM orders ORDER BY id DESC LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? (int)$result['id'] : 0;
        }catch(PDOException $e){
            error_log("database Error: " . $e->getMessage());
            return 0;
        }
    }

    // from the product table
    public function selectProEnfo($productId){
    if (!isset($_SESSION['cart'][$productId])) {
        return [];
    }
    
    try{
        $sql = "SELECT * FROM products WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $productId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC); 
    }catch(PDOException $e){
        error_log("database Error: " . $e->getMessage());
        return [];
    }
}
    
    // how many items of a specific product has a user ordered
    public function getUserProductQuantity(int $userId, int $productId): int {
    try {
        $sql = $sql = "SELECT SUM(oi.quantity) AS total_qty 
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        WHERE o.user_id = :userId AND oi.product_id = :productId";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':userId'    => $userId,
            ':productId' => $productId
        ]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // إرجاع مجموع الكميات أو 0 إذا لم يسبق له شراء المنتج
        return $result['total_qty'] ? (int)$result['total_qty'] : 0;

    } catch (PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        return 0;
    }
}

}

class get_items{
    private int $orderId;
    private int $productId;
    private int $quantity;
    private float $price;

    public function __construct(int $orId, int $proId, int $quan, float $pri){
    $this->orderId = $orId;
    $this->productId = $proId;
    $this->quantity = $quan;
    $this->price = $pri;
    }

    public function getorderId():int{
        return $this->orderId;
    }
    public function getproId():int{
        return $this->productId;
    }
    public function getquantity():int{
        return $this->quantity;
    }
    public function getprice():float{
        return $this->price;
    }

}
class order_items{
    private PDO $db;

    public function __construct(PDO $conn){
        $this->db = $conn;
    }

    public function insertItems(int $orId, int $proId, int $quan, float $pri):bool{
        try{
            $sql = 'INSERT INTO order_items (order_id, product_id, quantity, price) values (:ordId, :proId, :quan, :pri)';
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':ordId' => $orId,
                ':proId' => $proId,
                ':quan' => $quan,
                ':pri' => $pri
            ]);
        }catch(PDOException $e){
            error_log("database Error: " . $e->getMessage());
            return false;
        }
    }
}

?>