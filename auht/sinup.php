<?php

require_once __DIR__ . '/../config/conn.php';
require_once __DIR__ . '/../config/FormInput.php';
require_once __DIR__ . '/../config/UserAuth.php';

use learning\connection\database;
use learning\get_info\SignupValidator;
use learning\auth\userInsert;

if($_SERVER['REQUEST_METHOD']=== 'POST'){

$form_vaid = new SignupValidator(
    $_POST['user_name'] ?? '',
    $_POST['email'] ?? '',
    $_POST['pass'] ?? '',
    $_POST['confirm'] ?? ''
);

if($form_vaid->validate()){
    $user_name = $form_vaid->getUsername();
    $email = $form_vaid->getEmail();
    $hashedPassword = $form_vaid->getPassword();
    // code sql for db 
    $dataBase = database::getInstance();
    $pdo = $dataBase->getconnection();
    $insert = new userInsert($pdo);

    if (!($insert->insert_info($user_name, $email, $hashedPassword))) {
        echo "all the info is saved in the database";
        header("Location: login.php");
    } else {
        echo "failed to save info in the database";
    }
}
else{
    $errors = $form_vaid->getErrors();
}

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../style/sinup.css">
</head>
<body>
    <div>
        <h1>wellcom into the sinup page</h1>
        <form action="sinup.php" method="POST">
            <label for="user_name"> user name</label><br>   
            <input type="text" name="user_name" id="user_name"><br>
            <label for="email">email</label><br>
            <input type="text" name="email" id="email"><br>
            <label for="pass">password</label><br>
            <input type="password" name="pass" id="pass"><br>
            <label for="confirm">confirm passwodr</label><br>
            <input type="password" name="confirm" id="confirm"><br>
            <button type="submit">submit</button>
        </form>
    </div>
    
</body>
</html>