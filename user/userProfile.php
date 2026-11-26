<?php
session_start();

require_once __DIR__ . '/../config/conn.php';
require_once __DIR__ . '/../config/UserAuth.php';
require_once __DIR__ . '/../user/profileClasses.php';

use learning\connection\database;
use learning\auth\userAuth;
use User\profile\UserProfile;

$db = database::getInstance();
$conn = $db->getconnection();

$allClass = new userAuth($conn);
$email = $_SESSION['user_email'];
$userInfo = $allClass->select_info($email);

$userId = $userInfo['id']; 

if ($userInfo['role'] === "user") {
    $profileRole = 'Customer Account';
} else {
    $profileRole = 'Admin Account';
}

// معالجة تحديث البيانات عند تقديم Form (سواء بالضغط على Update أو عند اختيار صورة)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userObj = new UserProfile($conn);

    // 1. معالجة تحديث البيانات النصية إن تم الضغط على زر Update
    if (isset($_POST['update_profile'])) {
        $name  = trim($_POST['name']);
        $email = trim($_POST['email']);
        $pass  = !empty($_POST['password']) ? trim($_POST['password']) : null;

        $userObj->updateInfo($userId, $name, $email, $pass);
        $_SESSION['user_email'] = $email;
    }

    // 2. معالجة رفع الصورة إذا تم اختيار ملف
    if (isset($_FILES['user_image']) && $_FILES['user_image']['error'] === UPLOAD_ERR_OK) {
        $avatarResult = $userObj->updateAvatar($userId, $_FILES['user_image']);
    }

    header("Location: userProfile.php?status=success");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- CSS File with Version to bypass Browser Cache -->
    <link rel="stylesheet" href="../style/userPr.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="profile-card">
    <form action="userProfile.php" method="POST" enctype="multipart/form-data">

        <!-- 1. Avatar Container (فتحة واحدة فقط) -->
        <div class="avatar-container">
            <?php 
            $avatarName = $userInfo['profile_image'] ?? null; 
            $imagePath  = __DIR__ . '/uploads/' . $avatarName;

            if (!empty($avatarName) && file_exists($imagePath)): 
            ?>
                <img src="uploads/<?php echo htmlspecialchars($avatarName) . '?v=' . time(); ?>" alt="Profile Picture" class="avatar-img">
            <?php else: ?>
                <i class="fa-solid fa-user"></i>
            <?php endif; ?>

            <!-- Input File المخفي -->
            <input type="file" id="imageInput" name="user_image" accept="image/*" hidden onchange="this.form.submit()">

            <!-- زر الكاميرا -->
            <label for="imageInput" class="upload-btn" title="Change Picture">
                <i class="fa-solid fa-camera"></i>
            </label>
        </div>

        <!-- 2. Name & Role -->
        <h2 class="user-name"><?php echo htmlspecialchars($userInfo['full_name'] ?? 'User Name'); ?></h2>
        <p class="user-role"><?php echo htmlspecialchars($userInfo['role'] ?? 'Customer Account'); ?></p>

        <!-- 3. Inputs Group -->
        <div class="info-group">

            <!-- Full Name -->
            <div class="input-item">
                <label for="full_name">Full Name</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($userInfo['full_name'] ?? ''); ?>" required>
                </div>
            </div>

            <!-- Email -->
            <div class="input-item">
                <label for="email">Email</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($userInfo['email'] ?? ''); ?>" required>
                </div>
            </div>

            <!-- Password -->
            <div class="input-item">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Leave empty to keep current">
                </div>
            </div>

        </div>

        <!-- 4. Action Buttons -->
        <div class="buttons-container">
            <button type="submit" name="update_profile" class="btn btn-update">
                <i class="fa-solid fa-pen-to-square"></i> Update
            </button>

            <a href="delete_account.php" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete your account?')">
                <i class="fa-solid fa-trash"></i> Delete
            </a>

            <a href="logout.php" class="btn btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>

    </form>
</div>

</body>
</html>