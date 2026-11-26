<?php
session_start();

require_once __DIR__ . '/../config/conn.php';
require_once __DIR__ . '/../config/orderForme.php';

use learning\connection\database;

use App\Models\getForme;
use App\models\insertenfo;
use App\models\get_items;
use App\models\order_items;
use App\models\taken_items;

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auht/login.php");
    exit();
}

if ($_SESSION['user_role'] !== 'user') {
    http_response_code(403);
    echo "Access Denied: Admins or unauthorized users cannot place orders here.";
    exit();
}
$excit1= false;
$excit2= false;

if(isset($_POST['submit_order']) && $_SERVER['REQUEST_METHOD']=== 'POST'){

    // taken data from order fome 
    $formInfo  = new getForme($_POST['customer_name'], $_POST['phone'], $_POST['city'], $_POST['address'], $_POST['payment_method'], $_SESSION['user_id']);
    $name      = $formInfo->getname();
    $phone     = $formInfo->getphone();
    $city      = $formInfo->getcity();
    $address   = $formInfo->getaddress();
    $paymethod = $formInfo->getpayMethos();
    $userid    = $formInfo->getUserId();

    // prapare database connection 
    $dataconn = database::getInstance();
    $db = $dataconn->getconnection();

    // insert the info in the data base
    $insert = new insertenfo($db);
    if($insert->insert($name, $phone, $city, $address, $paymethod, $userid)){
        echo 'Order placed successfully!';
        $excit1 = true;
    }else{
        echo 'Failed to place order.';
    }

    $taken = new taken_items($db);
    $orderId = $taken->selectOrderID();
    $userId = $_SESSION['user_id'];
    $insert = new order_items($db);
    $success = true;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $productId => $quantity) {
        $productId = (int) $productId;
        $quantity  = (int) $quantity;

        $product = $taken->selectProEnfo($productId);
        if (!$product) {
            $success = false;
            continue;
        }

        $productPrice = $product['price'];

        if (!$insert->insertItems($orderId, $productId, $quantity, $productPrice)) {
            $success = false;
        }
        }
    }
   

    if ($success) {
        echo 'Items added to order successfully!';
        $excit2 = true;
    } else {
        echo 'Failed to add items to order.';
    }

    unset($_SESSION['cart']);
    if($excit1 && $excit2){
        header("Location: user_dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../style/user_order.css">
</head>
<body>
    <div class="checkout-container">
    <h2>Checkout & Shipping Information</h2>

    <form action="user_order.php" method="POST">
        
        <!-- 1. Full Name -->
        <div class="form-group">
            <label for="customer_name">Full Name *</label>
            <input type="text" id="customer_name" name="customer_name" placeholder="e.g. John Doe" required>
        </div>

        <!-- 2. Phone Number -->
        <div class="form-group">
            <label for="phone">Phone Number *</label>
            <input type="tel" id="phone" name="phone" placeholder="0612345678" pattern="[0-9]{10}" required>
        </div>

        <!-- 3. City -->
        <div class="form-group">
            <label for="city">City *</label>
            <select name="city" id="city" required>
                <option value="">-- Select City --</option>
                <option value="Casablanca">Casablanca</option>
                <option value="Rabat">Rabat</option>
                <option value="Marrakech">Marrakech</option>
                <option value="Fes">Fes</option>
                <option value="Tangier">Tangier</option>
                <option value="Other">Other City</option>
            </select>
        </div>

        <!-- 4. Address -->
        <div class="form-group">
            <label for="address">Full Address *</label>
            <textarea id="address" name="address" rows="3" placeholder="Street address, neighborhood, house number..." required></textarea>
        </div>

        <!-- 5. Payment Method -->
        <div class="form-group">
            <label for="payment_method">Payment Method</label>
            <select name="payment_method" id="payment_method" readonly>
                <option value="cod">Cash on Delivery (COD)</option>
            </select>
        </div>

        <button type="submit" name="submit_order" class="submit-order-btn">Place Order Now</button>
    </form>
</div>
</body>
</html>