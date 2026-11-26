<?php

session_start();

require_once __DIR__ . '/../config/conn.php';
require_once __DIR__ . '/../config/FormInput.php';
require_once __DIR__ . '/../config/UserAuth.php';

use learning\connection\database;
use learning\get_info\form_info;
use learning\auth\userAuth;

$error_msg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $form = new form_info(
        $_POST['user_name'] ?? '',
        $_POST['email'] ?? '',
        $_POST['pass'] ?? '',
    );
    $dataBase = database::getInstance();
    $pdo = $dataBase->getconnection();
    $Auth = new userAuth($pdo);
    $user_db = $Auth->select_info($form->get_email());

    if($user_db && password_verify($form->get_pass(), $user_db['password'])) {

        $_SESSION['user_id'] = $user_db['id'];
        $_SESSION['user_name'] = $user_db['full_name'];
        $_SESSION['user_email'] = $user_db['email'];
        $_SESSION['user_avatar'] = $user_db['profile_image'];
        $_SESSION['user_role'] = $user_db['role'];

        if($_SESSION['user_role'] == 'admin'){
            header('Location: ../admin/admin_dashboard.php');
        } else {
            header('Location: ../user/user_dashboard.php');
        }
        exit();
    } else {
        $error_msg = 'Invalid email or password.';
    }
} 
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../style/login.css">
</head>
<body>
    <div>
        <h1>login page </h1>
        <h2> hi evrey one wellcom into our shop </h2>

        <?php if (!empty($error_msg)): ?>
            <p style="color: red;"><?php echo $error_msg; ?></p>
        <?php endif; ?>

        <form action="login.php" method ="POST">
            <label for="username">Username:</label><br>
            <input type="text" name="user_name" id="username" required><br>
            <label for="email">Useremail</label><br>
            <input type="text" name="email" id="email" required><br>
            <label for="pass">password</label><br>
            <input type="password" name="pass" id="pass" required><br> 
            <button type="submit">submit</button>
        </form>
    </div>
</body>
</html>