<?php
session_start();
require __DIR__ . "/../connect.php"; // ไฟล์เชื่อมต่อฐานข้อมูล
print_r($_POST);
if (isset($_POST['login'])) {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    // ตรวจสอบว่ากรอกครบ
    if (empty($username) || empty($password)) {
        // echo "ข้อมูลว่าง";
        $_SESSION['alert'] = 'unsuccess';
        header("Location: ../../login.php");
        exit;
    }

    // ดึงข้อมูลผู้ใช้จากฐานข้อมูล
    $sql = "SELECT * FROM member WHERE username = '$username' LIMIT 1";
    $result = $connect->query($sql);

    if ($result && $result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // ตรวจสอบรหัสผ่าน
        if (password_verify($password, $user['password'])) {

            // ตรวจสอบสถานะบัญชี
            if ($user['status'] == 'disable') {
                // echo "คุณถูกแบน";
                $_SESSION['alert'] = 'banned';
                header("Location: ../../login.php");
                exit;
            } elseif ($user['status'] == 'wait') {
                // echo "คุณต้องรอadmin อนุมัต";
                $_SESSION['alert'] = 'wait';
                header("Location: ../../login.php");
                exit;
            } elseif ($user['status'] == 'fix') {
                // echo "คุณต้องแก้ไขข้อมูล";
                $_SESSION['user_id'] = $user['user_id'];
                header("Location: ../../fix.php");
                exit;
            }
            // เก็บข้อมูลใน session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];


            if ($user['role'] == 'seller') {
                $user_id = $user['user_id']; // เก็บค่าไว้ก่อน
                $sql = "SELECT * FROM shop WHERE user_id = '$user_id' LIMIT 1";
                $shopResult = $connect->query($sql);


                if ($shopResult && $shopResult->num_rows > 0) {
                    $shop = $shopResult->fetch_assoc();
                    // echo "คุณเป็นseller";
                    $_SESSION['shop_id'] = $shop['shop_id'];
                    header("Location: ../../seller/index.php");
                    exit;
                }
            }

            if ($user['role'] == 'admin') {
                // echo "คุณเป็นadmin";
                header("Location: ../../admin/index.php");
                exit;
            }

            if ($user['role'] == 'user') {
                // echo "คุณเป็นuser";
                // ไปหน้าหลักหลังล็อกอิน
                header("Location: ../../user/index.php");
                exit;
            }
        } else {
            // รหัสผ่านไม่ถูกต้อง
            // echo "รหัสไม่ถูก";
            $_SESSION['alert'] = 'unsuccess';
            header("Location: ../../login.php");
            exit;
        }
    } else {
        echo "ไม่มีบัญชี";
        // ไม่พบบัญชีนี้
        $_SESSION['alert'] = 'unsuccess';
        header("Location: ../../login.php");
        exit;
    }
} else {
    // ถ้าเข้ามาโดยไม่กดปุ่ม login
    // echo "ไม่มีปุ่ม";
    $_SESSION['alert'] = 'unsuccess';
    header("Location: ../../login.php");
    exit;
}
