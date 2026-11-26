<?php
session_start();
require_once __DIR__ . '/../config/conn.php';
require_once __DIR__ . '/../Admin/OrderManager.php';



if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
use learning\connection\database;
use App\Models\Admin\bring;
use App\Models\Admin\addProduct;

$dataBase = database::getInstance(); 
$pdo = $dataBase->getconnection();

// get the product info from the forme
$takenForme = new bring(
    $_POST['category_id'] ?? 0,
    $_POST['brand'] ?? '',
    $_POST['name'] ?? '',
    $_POST['price']?? 0,
    $_POST['quantity'] ?? 0
);
$proBrand = $takenForme->getBrand();
$ctyId    = $takenForme->getCategoryId();
$proName  = $takenForme->getProName();
$proPrice = $takenForme->getPrice();
$proQuan  = $takenForme->getQuantity();
// put the new pruduct into products table
if($_SERVER['REQUEST_METHOD']=== 'POST'){
    $insert = new addProduct($pdo);
    $validation = $insert->insertInfo($proBrand, $ctyId, $proName, $proPrice, $proQuan);

    if ($validation) {
        echo "Product added successfully.";
        header('Location: admin_dashboard.php');

    } else {
        echo "Error adding product.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../style/add_product.css">
</head>
<body>
    <div class="add-product-container">
    <h2>Add New Product</h2>
    
    <form action="add_product.php" method="POST">
        <!-- 1. Brand -->
        <div class="form-group">
            <label for="brand">Brand</label>
            <input type="text" id="brand" name="brand" placeholder="e.g. Apple" required>
        </div>

        <!-- 1. Category -->
        <div class="form-group">
            <label for="category_id">Category</label>
            <select name="category_id" id="category_id" required>
                <option value="">-- Select Category --</option>
                <option value="1">Laptops</option>
                <option value="2">Phones</option>
                <option value="3">Gaming Gear</option>
            </select>
        </div>

        <!-- 2. Product Name -->
        <div class="form-group">
            <label for="name">Product Name</label>
            <input type="text" id="name" name="name" placeholder="e.g. MacBook Pro M3" required>
        </div>

        <!-- 3. Price -->
        <div class="form-group">
            <label for="price">Price ($)</label>
            <input type="number" step="0.01" id="price" name="price" placeholder="e.g. 999.99" required>
        </div>

        <!-- 4. Quantity -->
        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" placeholder="e.g. 10" required>
        </div>

        <!-- 5. Created At -->
        <!-- <div class="form-group">
            <label for="created_at">Creation Date</label>
            <input type="datetime-local" id="created_at" name="created_at" required>
        </div> -->

        <button type="submit" class="add-cat-btn">Save Product</button>
    </form>
</div>
</body>
</html>