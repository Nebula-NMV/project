<?php
session_start();
require __DIR__ . "/../connect.php"; // ปรับ path ตามจริง

// ตรวจสอบว่ามีการ login และ shop_id หรือไม่
$shop_id = "2"; // หรือ $_SESSION['shop_id'] ถ้ามี session

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // รับค่า item_id
    $item_id = isset($_POST['item_id']) ? $connect->real_escape_string($_POST['item_id']) : '';
    if (empty($item_id)) {
        header("Location: ../../seller/manage_item.php");
        exit();
    }

    // ---------------- Add Stock ----------------
    if (isset($_POST['add_stock'])) {
        $type = isset($_POST['type']) ? $connect->real_escape_string($_POST['type']) : '';
        $details = isset($_POST['details']) ? $connect->real_escape_string($_POST['details']) : '';
        $username = isset($_POST['username']) ? $connect->real_escape_string($_POST['username']) : NULL;
        $password = isset($_POST['password']) ? $connect->real_escape_string($_POST['password']) : NULL;
        $gift = isset($_POST['gift']) ? $connect->real_escape_string($_POST['gift']) : NULL;
        $link = isset($_POST['link']) ? $connect->real_escape_string($_POST['link']) : NULL;

        // ตรวจสอบ type
        if (!in_array($type, ['user_pass','gift','link'])) {
            die("ประเภท Stock ไม่ถูกต้อง");
        }

        $sql_insert = "INSERT INTO stocks (item_id, type, username, password, details, gift, link, status, created_at)
                       VALUES ('$item_id', '$type', 
                       ".($username !== NULL ? "'$username'" : "NULL").", 
                       ".($password !== NULL ? "'$password'" : "NULL").", 
                       '$details', 
                       ".($gift !== NULL ? "'$gift'" : "NULL").", 
                       ".($link !== NULL ? "'$link'" : "NULL").", 
                       'sell', NOW())";

        if ($connect->query($sql_insert)) {
            $_SESSION['sweet_alert'] = [
                'icon' => 'success',
                'title' => 'สำเร็จ!',
                'text' => 'เพิ่ม Stock สำเร็จแล้ว'
            ];
        } else {
            $_SESSION['sweet_alert'] = [
                'icon' => 'error',
                'title' => 'เกิดข้อผิดพลาด!',
                'text' => 'ไม่สามารถเพิ่ม Stock ได้: ' . $connect->error
            ];
        }

        header("Location: ../../seller/manage_stocks.php?item_id=$item_id");
        exit();
    }

    // ---------------- Delete Stock ----------------
    if (isset($_POST['delete_stock'])) {
        $stock_id = isset($_POST['stock_id']) ? $connect->real_escape_string($_POST['stock_id']) : '';
        if (!empty($stock_id)) {
            // ลบเฉพาะ Stock ของ item นี้และ status 'sell'
            $sql_delete = "DELETE FROM stocks WHERE stock_id = '$stock_id' AND item_id = '$item_id' AND status = 'sell'";
            if ($connect->query($sql_delete)) {
                $_SESSION['sweet_alert'] = [
                    'icon' => 'success',
                    'title' => 'สำเร็จ!',
                    'text' => 'ลบ Stock สำเร็จแล้ว'
                ];
            } else {
                $_SESSION['sweet_alert'] = [
                    'icon' => 'error',
                    'title' => 'เกิดข้อผิดพลาด!',
                    'text' => 'ไม่สามารถลบ Stock ได้: ' . $connect->error
                ];
            }
        } else {
            $_SESSION['sweet_alert'] = [
                'icon' => 'error',
                'title' => 'เกิดข้อผิดพลาด!',
                'text' => 'ไม่พบ Stock ที่ต้องการลบ'
            ];
        }

        header("Location: ../../seller/manage_stocks.php?item_id=$item_id");
        exit();
    }

} else {
    header("Location: ../../seller/manage_item.php");
    exit();
}
?>