<?php
session_start();
require __DIR__ . "/../connect.php";

// ตรวจสอบว่ามีการส่ง form มาหรือไม่
if (isset($_POST['update'])) {
    $transaction_id = intval($_POST['transaction_id']);

    // ตรวจสอบว่าเลือกไฟล์มาหรือไม่
    if (!isset($_FILES['slip']) || $_FILES['slip']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['alert_message'] = "กรุณาอัปโหลดไฟล์สลิปก่อน";
        $_SESSION['alert_type'] = "error";
        header("Location: transactions.php");
        exit();
    }

    // ตั้งค่าโฟลเดอร์เก็บไฟล์
    $upload_dir = __DIR__ . "/../asset/photo/slip/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // ตั้งชื่อไฟล์ใหม่ ป้องกันชื่อซ้ำ
    $ext = pathinfo($_FILES['slip']['name'], PATHINFO_EXTENSION);
    $new_filename = "slip_" . $transaction_id . "_" . time() . "." . strtolower($ext);
    $target_file = $upload_dir . $new_filename;

    // ตรวจสอบนามสกุลไฟล์ (อนุญาตเฉพาะ jpg, jpeg, png)
    $allowed = ['jpg', 'jpeg', 'png'];
    if (!in_array(strtolower($ext), $allowed)) {
        $_SESSION['alert_message'] = "ไฟล์ไม่ถูกต้อง: อนุญาตเฉพาะ JPG, JPEG, PNG เท่านั้น";
        $_SESSION['alert_type'] = "error";
        header("Location: transactions.php");
        exit();
    }

    // ย้ายไฟล์ไปเก็บ
    if (!move_uploaded_file($_FILES['slip']['tmp_name'], $target_file)) {
        $_SESSION['alert_message'] = "เกิดข้อผิดพลาดในการอัปโหลดไฟล์";
        $_SESSION['alert_type'] = "error";
        header("Location: transactions.php");
        exit();
    }

    // เก็บ path ของไฟล์ลง DB (บันทึกเฉพาะชื่อไฟล์)
    $slip =  $new_filename;

    // อัปเดตสถานะธุรกรรมเป็น 'completed' และบันทึก slip
    $update_query = "UPDATE transactions SET slip = ?, status = 'completed' WHERE transaction_id = ?";
    $stmt = $connect->prepare($update_query);
    if ($stmt) {
        $stmt->bind_param("si", $slip, $transaction_id);
        if ($stmt->execute()) {
            $_SESSION['alert'] = 'upload_success';
        } else {
            $_SESSION['alert'] = 'upload_failed';
        }
        $stmt->close();
    } else {
            $_SESSION['alert'] = 'missing_fields';

    }

    header("Location: ../../admin/transactions.php"); // กลับไปหน้าแสดงการเงิน
    exit();
}
