<?php
session_start();
require __DIR__ . "/system/connect.php";

$user_id = 7;
$payment = $_POST['payment'] ?? 'promptpay';
$cart_ids = $_POST['cart_id'] ?? [];

if (empty($cart_ids)) {
    die("❌ กรุณาเลือกสินค้าที่ต้องการสั่งซื้อ");
}

// แปลง cart_id ให้เป็น list สำหรับ SQL
$cart_ids_str = implode(",", array_map('intval', $cart_ids));

// ดึงข้อมูลเฉพาะ cart_id ที่เลือก
$sql = "
    SELECT c.cart_id, c.amount, c.shop_id, i.item_id, i.price
    FROM cart_items c
    INNER JOIN item i ON c.item_id = i.item_id
    WHERE c.user_id = $user_id AND c.cart_id IN ($cart_ids_str)
";
$result = $connect->query($sql);

$cart = [];
while ($row = $result->fetch_assoc()) {
    $cart[$row['shop_id']][] = $row;
}

if (empty($cart)) {
    die("❌ ไม่พบสินค้าที่เลือก");
}

$connect->begin_transaction();

try {
    foreach ($cart as $shop_id => $items) {
        // สร้าง order
        $connect->query("
            INSERT INTO orders (user_id, shop_id, status_order, payment)
            VALUES ($user_id, $shop_id, 'pending', '$payment')
        ");
        $order_id = $connect->insert_id;

        foreach ($items as $it) {
            $price = $it['price'];
            $amount = $it['amount'];
            $item_id = $it['item_id'];

            $connect->query("
                INSERT INTO order_items (order_id, item_id, amount, price)
                VALUES ($order_id, $item_id, $amount, $price)
            ");
        }
    }

    // ลบสินค้าที่ถูกเลือกออกจาก cart
    $connect->query("DELETE FROM cart_items WHERE user_id = $user_id AND cart_id IN ($cart_ids_str)");

    $connect->commit();
    echo "✅ สั่งซื้อสำเร็จ!<br><a href='orders.php'>ดูคำสั่งซื้อ</a>";
} catch (Exception $e) {
    $connect->rollback();
    die("❌ เกิดข้อผิดพลาด: " . $e->getMessage());
}
