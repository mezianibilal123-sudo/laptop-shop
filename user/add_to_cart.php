<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $productId = $_POST['product_id'];

    // إنشاء الـ Session إلى ماكانتش كاينا
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // إذا كان المنتج ف الـ Cart كنزيدو الكمية، إلا ماكانش كنزيدوه بـ كمية 1
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += 1;
    } else {
        $_SESSION['cart'][$productId] = 1;
    }

    // رجّع المستخدم لصفحة المنتجات (أو صفحة السلة)
    header("Location: user_order.php");
    exit();
}