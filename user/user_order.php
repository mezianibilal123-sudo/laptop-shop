<?php
session_start();

require_once __DIR__ . '/../config/conn.php';
require_once __DIR__ . '/../config/orderForme.php';

use learning\connection\database;
use App\Models\getForme;
use App\Models\insertenfo;
use App\Models\order_items;
use App\Models\taken_items;

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auht/login.php");
    exit();
}

if ($_SESSION['user_role'] !== 'user') {
    http_response_code(403);
    echo "Access Denied: Admins or unauthorized users cannot place orders here.";
    exit();
}

$error = '';

if (isset($_POST['submit_order']) && $_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_SESSION['cart'])) {
        $error = 'Your cart is empty.';
    } else {
        // take data from order form
        $formInfo = new getForme(
            trim($_POST['customer_name'] ?? ''),
            trim($_POST['phone'] ?? ''),
            trim($_POST['city'] ?? ''),
            trim($_POST['address'] ?? ''),
            'cod',
            (int)$_SESSION['user_id']
        );

        $name      = $formInfo->getname();
        $phone     = $formInfo->getphone();
        $city      = $formInfo->getcity();
        $address   = $formInfo->getaddress();
        $paymethod = $formInfo->getpayMethos();
        $userid    = $formInfo->getUserId();

        // prepare database connection
        $dataconn = database::getInstance();
        $db = $dataconn->getconnection();

        $orderInsert = new insertenfo($db);
        $itemsInsert = new order_items($db);
        $taken       = new taken_items($db);

        try {
            $db->beginTransaction();

            $orderId = $orderInsert->insert($name, $phone, $city, $address, $paymethod, $userid);
            if ($orderId <= 0) {
                throw new Exception('Failed to place order.');
            }

            foreach ($_SESSION['cart'] as $productId => $quantity) {
                $productId = (int)$productId;
                $quantity  = (int)$quantity;

                $product = $taken->selectProEnfo($productId);
                if (!$product || $quantity <= 0) {
                    throw new Exception('Invalid product: ' . $productId);
                }

                if (!$itemsInsert->insertItems($orderId, $productId, $quantity, (float)$product['price'])) {
                    throw new Exception('Failed to add item: ' . $productId);
                }
            }

            $db->commit();
            unset($_SESSION['cart']);
            header("Location: user_dashboard.php");
            exit();

        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log($e->getMessage());
            $error = 'Something went wrong, please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="../style/user_order.css">
</head>
<body>
    <div class="checkout-container">
        <h2>Checkout & Shipping Information</h2>

        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form action="user_order.php" method="POST">

            <div class="form-group">
                <label for="customer_name">Full Name *</label>
                <input type="text" id="customer_name" name="customer_name" placeholder="e.g. John Doe" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number *</label>
                <input type="tel" id="phone" name="phone" placeholder="0612345678" pattern="[0-9]{10}" required>
            </div>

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

            <div class="form-group">
                <label for="address">Full Address *</label>
                <textarea id="address" name="address" rows="3" placeholder="Street address, neighborhood, house number..." required></textarea>
            </div>

            <div class="form-group">
                <label for="payment_method">Payment Method</label>
                <select name="payment_method" id="payment_method" disabled>
                    <option value="cod">Cash on Delivery (COD)</option>
                </select>
            </div>

            <button type="submit" name="submit_order" class="submit-order-btn">Place Order Now</button>
        </form>
    </div>
</body>
</html>

