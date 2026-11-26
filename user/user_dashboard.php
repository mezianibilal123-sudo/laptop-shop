<?php
session_start();
require_once __DIR__ . '/../config/conn.php';
require_once __DIR__ . '/../user/productSelect.php';

use learning\connection\database;
use taken\product\bringPro;

if (!isset($_SESSION['user_name'])) {
    header('Location: ../auht/login.php'); // تصحيح الخطأ الإملائي ف auht -> auth
    exit();
}

$dataBase = database::getInstance(); 
$pdo = $dataBase->getconnection();
$productInfo = new bringPro($pdo);
$products = $productInfo->select();

$categories = [
    1 => ['title' => '💻 Laptops & Computers', 'icon' => '💻'],
    2 => ['title' => '📱 Smartphones', 'icon' => '📱'],
    3 => ['title' => '🎧 Headphones & Accessories', 'icon' => '🎧']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../style/user_dash.css">
</head>
<body>

<!-- Header المعنون مع بوطون Logout -->
<header class="dashboard-header">
    <div class="user-welcome">
        <h1>Welcome back, <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span> 👋</h1>
        <p>Explore our latest products and collections</p>
    </div>
    <a href="../auht/logout.php" class="btn-logout">Logout 🚪</a>
    <a href="userProfile.php" class="bnt-logout">profile</a>
</header>

<?php foreach ($categories as $cat_id => $cat): ?>
    <?php 
    $catProducts = array_filter($products, fn($p) => $p['category_id'] == $cat_id); 
    ?>
    
    <?php if (!empty($catProducts)): ?>
        <h2 class="category-title"><?php echo $cat['title']; ?></h2>
        
        <div class="products-grid">
            <?php foreach ($catProducts as $pro): ?>
                <div class="product-card">
                    <div class="product-image"><?php echo $cat['icon']; ?></div>
                    <div class="product-info">
                        <div class="brand-badge"><?php echo htmlspecialchars($pro['brand']); ?></div>
                        <h3 class="product-title"><?php echo htmlspecialchars($pro['name']); ?></h3>
                        <div class="product-price">$<?php echo number_format($pro['price'], 2); ?></div>
                        
                        <form action="add_to_cart.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $pro['id']; ?>">
                            <button type="submit" class="btn-add-cart">Add to Cart</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endforeach; ?>

</body>
</html>