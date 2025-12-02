<?php
require __DIR__ . "/../vendor/autoload.php";
require __DIR__ . "/../system/connect.php";
session_start();

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/..");
$dotenv->load();
\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

// รับค่า order_id และ payment_intent จาก GET
$order_id          = intval($_GET['order_id'] ?? 0);
$payment_intent_id = $_GET['payment_intent'] ?? null;

if (!$order_id || !$payment_intent_id) {
    die("❌ Invalid request");
        header("Location: ./cart.php");
exit;
}

// ดึงข้อมูล PaymentIntent จาก Stripe
$paymentIntent = \Stripe\PaymentIntent::retrieve($payment_intent_id);

if ($paymentIntent->status === 'succeeded') {

    echo "✅ ชำระเงินสำเร็จ";

    // ใช้ user_id และ order_id จาก session
    $user_id  = $_SESSION['user_id']; // fallback 7
    $order_id = $_SESSION['pending_order_id'];

    // ดึงข้อมูล order
    $sql = "SELECT * FROM `order_items`
            INNER JOIN orders ON orders.order_id = order_items.order_id
            INNER JOIN member ON member.user_id = orders.user_id
            WHERE orders.user_id = '$user_id' AND order_items.order_id = '$order_id'";
    $result = $connect->query($sql);

    // อัปเดตสถานะ order
    $sql_order = "UPDATE `orders` SET `status_order` = 'completed' WHERE `order_id` = '$order_id'";
    $connect->query($sql_order);

    // เก็บข้อมูล order_items
    $data = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }

    // คำนวณยอดรวม
    $shop_id = $data[0]['shop_id'];
    $total   = 0.0;

    foreach ($data as $it) {
        $price = (float)($it['price'] ?? 0);
        $qty   = (int)($it['amount'] ?? 0);
        $total += $price * $qty;
    }
    echo "Total: " . $total;

    // เพิ่มรายการ transactions ให้ร้านค้า
    $price = $total;
    $price_charge = $price * 0.05;
    $price_total = $price - $price_charge;
    $sql   = "SELECT member.user_id AS shop_user_id
              FROM shop 
              INNER JOIN member ON member.user_id = shop.user_id 
              WHERE shop.shop_id = '$shop_id'";
    $result = $connect->query($sql);
    $row    = mysqli_fetch_assoc($result);
    $shop_user_id = $row['shop_user_id'];

    $sql_transactions = "INSERT INTO `transactions`
                         (`user_id`, `amount`, `transaction_type`, `status`)
                         VALUES ('$shop_user_id', '$price_total', 'deposit', 'completed')";
    $connect->query($sql_transactions);

    // เตรียม items สำหรับ process stock
    $items = [];
    foreach ($data as $row) {
        $items[] = [
            'item_id'  => $row['item_id'],
            'amount'   => $row['amount'],
            'email'    => $row['email'],
            'order_id' => $row['order_id']
        ];
    }

    // Process stock และส่ง email
    foreach ($items as $row) {
        $item_id  = intval($row['item_id']);
        $amount   = intval($row['amount']);
        $email    = $row['email'];
        $order_id = intval($row['order_id']);

        // ดึงประเภท stock
        $sql    = "SELECT stock_type FROM item WHERE item_id = '$item_id'";
        $result = $connect->query($sql);
        $item   = $result->fetch_assoc();

        if ($item['stock_type'] == 'have') {

            // ดึง stock ที่พร้อมขาย
            $sqlStock    = "SELECT * FROM stocks WHERE item_id = '$item_id' AND status = 'sell' LIMIT $amount";
            $stockResult = $connect->query($sqlStock);

            if ($stockResult->num_rows >= $amount) {
                $stockData = [];
                $stockIds  = [];

                while ($stock = $stockResult->fetch_assoc()) {
                    $stockData[] = $stock;
                    $stockIds[]  = $stock['stock_id'];
                }

                // สร้างข้อความอีเมล
                $subject = "Your Purchased Items";
                $message = "Thank you for your purchase.\n\n";
                foreach ($stockData as $s) {
                    $message .= "Username: " . $s['username'] . "\n";
                    $message .= "Password: " . $s['password'] . "\n";
                    $message .= "Details: "  . $s['details'] . "\n";
                    if (!empty($s['gift'])) $message .= "Gift: " . $s['gift'] . "\n";
                    if (!empty($s['link'])) $message .= "Link: " . $s['link'] . "\n";
                    $message .= "-----------------------------\n";
                }

                // ส่งอีเมล
                $headers = "From: noreply@yourdomain.com";
                mail($email, $subject, $message, $headers);

                // อัปเดต stock และ order_items
                $stockIdsStr = implode(",", $stockIds);
                $connect->query("UPDATE stocks SET status = 'sold', buy_at = NOW() WHERE stock_id IN ($stockIdsStr)");
                $connect->query("UPDATE order_items SET status = 'success' WHERE item_id = '$item_id' AND order_id = '$order_id'");

                // ✅ อัปเดตจำนวน item (ตัดสต๊อกออกตามจำนวนที่ซื้อ)
                $connect->query("UPDATE item SET amount = amount - $amount WHERE item_id = '$item_id'");
            } else {
                $connect->query("UPDATE order_items SET status = 'unsuccess' WHERE item_id = '$item_id' AND order_id = '$order_id'");
            }
        } else {
            $connect->query("UPDATE order_items SET status = 'unsuccess' WHERE item_id = '$item_id' AND order_id = '$order_id'");
        }
    }


    // ถ้ามีใช้โค้ดส่วนลด → ลดจำนวน
    if (isset($_SESSION['discount_code_applied']) && !empty($_SESSION['discount_code_applied'])) {
        $used_code = $_SESSION['discount_code_applied'];
        $sql = "UPDATE codes SET amount = amount - 1 WHERE code = ?";
        $stmt = $connect->prepare($sql);
        $stmt->bind_param("s", $used_code);
        $stmt->execute();
        unset($_SESSION['discount_code_applied']);
    }

    // // อัปเดต order เป็น success
    // $sql_update_order = "UPDATE orders SET status_order = 'success' WHERE order_id = ?";
    // $stmt_order = $connect->prepare($sql_update_order);
    // $stmt_order->bind_param("i", $order_id);
    // $stmt_order->execute();

    // ลบ cart_items ที่ซื้อไปแล้ว
    $pending_cart_ids = $_SESSION['pending_cart_ids'];
    $ids = implode(",", $pending_cart_ids);
    $connect->query("DELETE FROM `cart_items` WHERE cart_id IN ($ids)");

    header("Location: ./order.php");
} elseif ($paymentIntent->status === 'requires_action') {
    echo "❌ ผู้ใช้ยกเลิกการชำระเงิน";
    $_SESSION['alert'] = 'cancel';
    unset($_SESSION['discount_code_applied']);
    header("Location: ./cart.php");
    exit;
} else {
    echo "ℹ️ การชำระเงินยังไม่เสร็จสมบูรณ์ (Status: {$paymentIntent->status})";
    $_SESSION['alert'] = 'cancel';
    unset($_SESSION['discount_code_applied']);
    header("Location: ./cart.php");
    exit;
}
