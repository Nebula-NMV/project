<?php
session_start();
require __DIR__ . "/../connect.php"; // ปรับ path ให้ถูกต้อง
print_r($_POST);
print_r($_FILES);
// กำหนด shop_id จาก session หรือคงที่ (ตัวอย่างใช้คงที่)
$shop_id = $_SESSION['shop_id'] ;

// ตรวจสอบว่ามีการกดบันทึกข้อมูลร้าน
if (isset($_POST['update_profile'])) {
    $description = isset($_POST['description']) ? $connect->real_escape_string($_POST['description']) : '';
    echo "hi";
    // อัปโหลดโลโก้ถ้ามี
    if (isset($_FILES['shop_logo']) && $_FILES['shop_logo']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['shop_logo']['tmp_name'];
        $fileName = $_FILES['shop_logo']['name'];
        $fileSize = $_FILES['shop_logo']['size'];
        $fileType = $_FILES['shop_logo']['type'];

        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png'];

        if (in_array($fileExt, $allowedExts) && $fileSize <= 10 * 1024 * 1024) {
            $newFileName = 'logo_' . $shop_id . '.' . $fileExt;
            $destPath = __DIR__ . '/../asset/photo/logo/' . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                // อัปเดตโลโก้ในฐานข้อมูล
                $sql_logo = "UPDATE shop SET img_logo = '$newFileName', description = '$description' WHERE shop_id = '$shop_id'";
                $connect->query($sql_logo);
            } else {
                $_SESSION['error'] = "ไม่สามารถอัปโหลดโลโก้ได้";
            }
        } else {
            $_SESSION['error'] = "ไฟล์ต้องเป็น JPG, JPEG หรือ PNG และไม่เกิน 10 MB";
        }
    } else {
        // อัปเดตเฉพาะ description
        $sql_desc = "UPDATE shop SET description = '$description' WHERE shop_id = '$shop_id'";
        $connect->query($sql_desc);
    }

    $_SESSION['success'] = "อัปเดตร้านค้าสำเร็จ";
    //header("Location: ../../system/seller/profile.php");
    exit();
}

// ตรวจสอบว่ามีการเปลี่ยนรหัสผ่าน
if (isset($_POST['change_password'])) {
    $current = isset($_POST['password_current']) ? $_POST['password_current'] : '';
    $new = isset($_POST['password_new']) ? $_POST['password_new'] : '';
    $confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';

    if ($new !== $confirm) {
        $_SESSION['error'] = "รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน";
        //header("Location: ../../system/seller/profile.php");
        exit();
    }

    // ดึงรหัสผ่านเก่าจากฐานข้อมูล
    $sql = "SELECT password FROM shop WHERE shop_id = '$shop_id'";
    $result = $connect->query($sql);
    $row = $result->fetch_assoc();

    if (password_verify($current, $row['password'])) {
        $newHash = password_hash($new, PASSWORD_DEFAULT);
        $sql_update = "UPDATE shop SET password = '$newHash' WHERE shop_id = '$shop_id'";
        if ($connect->query($sql_update)) {
            $_SESSION['success'] = "เปลี่ยนรหัสผ่านสำเร็จ";
        } else {
            $_SESSION['error'] = "เกิดข้อผิดพลาดในการเปลี่ยนรหัสผ่าน";
        }
    } else {
        $_SESSION['error'] = "รหัสผ่านปัจจุบันไม่ถูกต้อง";
    }

    //header("Location: ../../system/seller/profile.php");
    exit();
}
?>
