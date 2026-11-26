<?php
namespace Models\Admin\Delete;
use PDO;
use PDOExpection;

class productDelete{
    private $pdo;

    public function __construct($db){
        $this->pdo = $db;
    }

    public function deletePro(int $id):bool{
      try{
        $sql = 'DELETE FROM products WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
      }catch(PDOException $e){
        error_log("Error deleting product: " . $e->getMessage());
        return false;
      }
    }
}

?>