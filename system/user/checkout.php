<?php
session_start();
require __DIR__ . "/../connect.php";

// $user_id = 7; // TODO: ใช้ $_SESSION['user_id'] จริงๆใน production
$user_id = $_SESSION['user_id'];

// กรณีกดใช้โค้ดส่วนลด
if (isset($_POST['apply_code'])) {
    $discount_code = trim($_POST['discount_code']);
    $selected_cart_ids = $_POST['cart_id'] ?? [];

    if (empty($discount_code)) {
        $_SESSION['discount_error'] = "กรุณากรอกโค้ดส่วนลด";
    } else {
        // ดึงโค้ดจาก DB
        $sql = "SELECT * FROM codes WHERE code = '$discount_code' AND expires > NOW() AND amount > 0";
        $res = $connect->query($sql);

        if ($res && $res->num_rows > 0) {
            $code = $res->fetch_assoc();

            // คำนวณยอดรวมจาก cart
            $cart_ids_str = implode(",", array_map("intval", $selected_cart_ids));
            $q = "SELECT SUM(i.price * ci.amount) as total
                  FROM cart_items ci
                  INNER JOIN item i ON ci.item_id = i.item_id
                  WHERE ci.user_id = $user_id AND ci.cart_id IN ($cart_ids_str)";
            $r = $connect->query($q);
            $row = $r->fetch_assoc();
            $cart_total = $row['total'] ?? 0;

            if ($cart_total >= $code['minimum']) {
                $_SESSION['discount'] = $code['discount'];
                $_SESSION['discount_code_applied'] = $discount_code;
            } else {
                $_SESSION['discount_error'] = "ยอดซื้อขั้นต่ำไม่ถึง " . number_format($code['minimum'], 2) . " บาท";
            }
        } else {
            $_SESSION['discount_error'] = "โค้ดไม่ถูกต้องหรือหมดอายุแล้ว";
        }
    }

    $_SESSION['selected_cart_ids'] = $selected_cart_ids;
    header("Location: ../../user/checkout.php");
    exit;
}
// กรณีกดยืนยันสั่งซื้อ
if (isset($_POST['buy'])) {
    $payment = $_POST['payment'] ?? "promptpay";
    $cart_ids = $_POST['cart_ids'] ?? [];
    $final_price = floatval($_POST['final_price'] ?? 0); // 👈 รับค่ามา

    if (empty($cart_ids)) {
        die("❌ ไม่มีสินค้าในตะกร้า");
    }

    $cart_ids_str = implode(",", array_map("intval", $cart_ids));

    $q = "SELECT ci.*, i.price, i.item_id, ci.shop_id 
          FROM cart_items ci
          INNER JOIN item i ON ci.item_id = i.item_id
          WHERE ci.user_id = $user_id AND ci.cart_id IN ($cart_ids_str)";
    $res = $connect->query($q);

    if (!$res || $res->num_rows == 0) {
        die("❌ ไม่พบสินค้าที่เลือก");
    }

    $first = $res->fetch_assoc();
    $shop_id = $first['shop_id'];
    $res->data_seek(0);

    $connect->begin_transaction();
    try {
        // 1) insert orders + ยอดรวม
        $connect->query("INSERT INTO orders (user_id, shop_id, status_order, payment, total_price) 
                         VALUES ($user_id, $shop_id, 'waiting_payment', '$payment', $final_price)");
        $order_id = $connect->insert_id;

        // 2) บันทึกรายการสินค้าในคำสั่งซื้อ (order_items)
        while ($row = $res->fetch_assoc()) {
            $item_id = intval($row['item_id']);
            $amount = intval($row['amount']);
            $price = floatval($row['price']);
            $connect->query("INSERT INTO order_items (order_id, item_id, amount, price) VALUES ($order_id, $item_id, $amount, $price)");
        }

        // 3) เก็บข้อมูลรอจ่าย
        $_SESSION['pending_order_id'] = $order_id;
        $_SESSION['pending_cart_ids'] = $cart_ids;

        $connect->commit();

        header("Location: ../../user/payment.php?order_id=" . $order_id);
        exit;

    } catch (Exception $e) {
        $connect->rollback();
        die("❌ เกิดข้อผิดพลาด: " . $e->getMessage());
    }
}
