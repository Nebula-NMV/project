<?php
session_start();
require __DIR__ . "/../connect.php"; // เชื่อมต่อ DB

// ตรวจสอบสิทธิ์ (กัน user ปกติแก้ไข order ได้)
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
//     die("คุณไม่มีสิทธิ์ในการเข้าถึงหน้านี้");
// }

// ตรวจสอบว่ามีการกดปุ่ม update มาหรือไม่
if (isset($_POST['update'])) {
    $order_id     = intval($_POST['order_id']);
    $status_order = $connect->real_escape_string($_POST['status_order']);
    $payment      = $connect->real_escape_string($_POST['payment']);

    if ($order_id > 0 && !empty($status_order) && !empty($payment)) {
        // อัปเดตคำสั่งซื้อ
        $sql = "UPDATE orders 
                SET status_order = '$status_order',
                    payment = '$payment'
                WHERE order_id = $order_id";

        if ($connect->query($sql)) {
            $_SESSION['success'] = "แก้ไขคำสั่งซื้อ #$order_id สำเร็จแล้ว ✅";
        } else {
            $_SESSION['error'] = "เกิดข้อผิดพลาด: " . $connect->error;
        }
    } else {
        $_SESSION['error'] = "ข้อมูลไม่ครบถ้วน กรุณาลองใหม่อีกครั้ง";
    }
}

// redirect กลับไปหน้าจัดการคำสั่งซื้อ
header("Location: ../../admin/manage_orders.php");
exit();