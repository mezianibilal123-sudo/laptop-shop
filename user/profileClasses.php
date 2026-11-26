<?php

namespace User\profile;

use PDO;
use PDOException;

class UserProfile {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function updateInfo($userId, $name, $email, $password = null) {
        // إذا قام المستخدم بتكتابة كلمة مرور جديدة
        if ($password !== null) {
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users_info SET full_name = ?, email = ?, password = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$name, $email, $hashedPass, $userId]);
        } 
        // إذا ترك حقل كلمة المرور فارغاً (نحدث الاسم والإيميل فقط)
        else {
            $sql = "UPDATE users_info SET full_name = ?, email = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$name, $email, $userId]);
        }
    }

    public function updateAvatar(int $userId, array $file){

        try{

            if(isset($file['name']) && $file['error'] === UPLOAD_ERR_OK){

                $fileTmpPath = $file['tmp_name'];
                $fileName    = $file['name'];
                $fileSize    = $file['size'];
                $fileType    = $file['type'];

                // استخراج امتداد الملف (jpg, png, jpeg...)
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

                if(!in_array($fileExtension, $allowedExtensions)){
                    return ['success' => false, 'message' => '(the extension must be JPG, PNG, or WEBP).'];
                }

                if($fileSize > 2 * 1024 * 1024){ 
                    return ['success' => false, 'message' => '(file size must be less than 2MB).'];
                }

                $newFileName = 'avatar_' . $userId . '_' . time() . '.' . $fileExtension;

                $uploadFileDir = 'uploads/';

                if(!is_dir($uploadFileDir)){
                    mkdir($uploadFileDir, 0777, true);
                }

                $dest_path = $uploadFileDir . $newFileName;

                if(move_uploaded_file($fileTmpPath, $dest_path)){

                    $sql = "UPDATE users_info SET profile_image = :avatar WHERE id = :id";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->execute([
                        ':avatar' => $newFileName,
                        ':id'     => $userId
                    ]);
                    return ['success' => true, 'fileName' => $newFileName];
                }
                else{
                    return ['success' => false, 'message' => 'Failed to upload the image.'];
                }
            }
            return ['success' => false, 'message' => 'No image selected.'];
        }catch (PDOException $e) {

            error_log("Database Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Database error occurred.'];
        }
        }
    
}

?>