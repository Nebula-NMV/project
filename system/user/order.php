<?php
session_start();
require __DIR__ . "/../connect.php";

// ตรวจสอบการ login
// if (!isset($_SESSION['user_id'])) {
//     $_SESSION['alert_icon'] = 'warning';
//     $_SESSION['alert_message'] = "กรุณาเข้าสู่ระบบก่อนทำรายการ";
//     header("Location: ../../user/order.php");
//     exit;
// }

// $user_id = intval($_SESSION['user_id']);
$user_id = $_SESSION['user_id'];

if (isset($_POST['btn_submit'])) {
    $order_id = intval($_POST['order_id']);
    $item_id  = intval($_POST['item_id']);
    $rating   = intval($_POST['rating']);
    $comment  = trim($_POST['comment']);

    try {
        // 1. ตรวจสอบสิทธิ์
        $sql_check = "SELECT *
                      FROM orders
                      INNER JOIN order_items ON orders.order_id = order_items.order_id
                      WHERE orders.order_id = ? AND orders.user_id = ?
                            AND order_items.item_id = ?
                            AND orders.status_order = 'completed'";
        $stmt = $connect->prepare($sql_check);
        $stmt->bind_param("iii", $order_id, $user_id, $item_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $_SESSION['alert_icon'] = 'warning';
            $_SESSION['alert_message'] = "ไม่พบคำสั่งซื้อ หรือคุณไม่มีสิทธิ์รีวิวสินค้านี้";
            header("Location: ../../user/order.php");
            exit;
        }

        // 2. ป้องกันการรีวิวซ้ำ
        $sql_check_review = "SELECT * FROM reviews WHERE item_id = ? AND user_id = ?";
        $stmt = $connect->prepare($sql_check_review);
        $stmt->bind_param("ii", $item_id, $user_id);
        $stmt->execute();
        $review_result = $stmt->get_result();

        if ($review_result->num_rows > 0) {
            $_SESSION['alert_icon'] = 'info';
            $_SESSION['alert_message'] = "คุณได้รีวิวสินค้านี้แล้ว";
            header("Location: ../../user/order.php");
            exit;
        }

        // 3. insert รีวิว
        $sql_insert = "INSERT INTO reviews (item_id, user_id, rating, comment, comment_date)
                       VALUES (?, ?, ?, ?, NOW())";
        $stmt = $connect->prepare($sql_insert);
        $stmt->bind_param("iiis", $item_id, $user_id, $rating, $comment);

        if ($stmt->execute()) {
            $_SESSION['alert_icon'] = 'success';
            $_SESSION['alert_message'] = "บันทึกรีวิวเรียบร้อยแล้ว";
        } else {
            $_SESSION['alert_icon'] = 'error';
            $_SESSION['alert_message'] = "เกิดข้อผิดพลาดในการบันทึกรีวิว";
        }

    } catch (Exception $e) {
        $_SESSION['alert_icon'] = 'error';
        $_SESSION['alert_message'] = "เกิดข้อผิดพลาด: " . $e->getMessage();
    }

    header("Location: ../../user/order.php");
    exit;
} else {
    $_SESSION['alert_icon'] = 'warning';
    $_SESSION['alert_message'] = "การส่งข้อมูลไม่ถูกต้อง";
    header("Location: ../../user/order.php");
    exit;
}