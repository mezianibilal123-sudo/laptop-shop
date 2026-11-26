<?php
namespace App\Models\Admin;

use PDO;
use PDOException;

class DashboardStats{
    private PDO $db;

    public function __construct(PDO $conn){
        $this->db = $conn;
    }

    // function for total sales 
    public function getTotalSales():float{
        try {
            $sql = 'SELECT SUM(price) AS total_sales FROM order_items;';
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (float) $result['total_sales'];
        } catch (PDOException $e) {
            error_log("Error fetching total sales: " . $e->getMessage());
            return false;
        }
    }

    // function for total Products
    public function getTotalProducts():int{
       try {
           $sql = 'SELECT COUNT(*) AS total_prodct FROM products';
           $stmt = $this->db->prepare($sql);
           $stmt->execute();
           $result = $stmt->fetch(PDO::FETCH_ASSOC);
           return (int) $result['total_prodct'];
       }catch(PDOException $e){
           error_log("Error fetching total sales: " . $e->getMessage());
           return false;
       }
    }

    // functon for total orders
    public function getTotalOrders():int{
        try {
            $sql = 'SELECT COUNT(*) AS total_orders FROM orders';
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int) $result['total_orders'];
        } catch (PDOException $e) {
            error_log("Error fetching total orders: " . $e->getMessage());
            return false;
        }
    }
}

// other class for recent orders tabel 
class OrderRepository 
{
    private PDO $db;

    public function __construct(PDO $conn) 
    {
        $this->db = $conn;
    }

    public function getRecentOrderDetails(int $limit = 5): array 
    {
        $sql = 'SELECT 
                    oi.id AS order_item_id,
                    p.id AS product_id,
                    p.name AS product_name,
                    p.price,
                    c.name AS category_name
                FROM order_items oi
                INNER JOIN products p ON oi.product_id = p.id
                LEFT JOIN categories c ON p.category_id = c.id
                ORDER BY oi.id DESC
                LIMIT :limit';

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching total orders: " . $e->getMessage());
            return [];  // return empty array on error
        }
    }
}
?>