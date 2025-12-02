<?php
require __DIR__ . "/../connect.php";
session_start();

// แก้ไข: ตรวจสอบว่าข้อมูลที่จำเป็นถูกส่งมาครบถ้วน
if (!isset($_POST['shipping_data']) || empty($_POST['shipping_data']) || !isset($_POST['order_id']) || !isset($_POST['item_id'])) {
    die("Error: Required data is not set or empty.");
}

$order_id = $_POST['order_id'];
$item_id = $_POST['item_id'];

// แก้ไข: กำหนด shop_id จาก session เพื่อความปลอดภัย
// (สมมติว่าคุณได้ตั้งค่า $_SESSION['shop_id'] ไว้แล้ว)

$shop_id = $_SESSION['shop_id']; // ตัวอย่าง ถ้า $_SESSION['shop_id'] ไม่ถูกตั้งค่า

$subject = "หัวข้ออีเมลของคุณ";
$message = $_POST['shipping_data'];
$from_email = "webmaster@yourdomain.com";

// คำสั่ง SQL เพื่อดึงอีเมลลูกค้าและจำนวนสินค้าที่สั่งซื้อ
$sql = "SELECT DISTINCT m.email, oi.amount
        FROM orders o
        INNER JOIN member m ON o.user_id = m.user_id
        INNER JOIN order_items oi ON o.order_id = oi.order_id
        WHERE o.shop_id = ? AND o.order_id = ? AND oi.item_id = ?";

$emails_and_amounts = [];

if ($stmt = $connect->prepare($sql)) {
    $stmt->bind_param("iii", $shop_id, $order_id, $item_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $emails_and_amounts[] = $row;
        }
    }
    $stmt->close();
} else {
    die("Error preparing statement: " . $connect->error);
}

// กำหนด headers สำหรับการส่งอีเมล
$headers = "From: " . $from_email . "\r\n" .
           "Reply-To: " . $from_email . "\r\n" .
           "X-Mailer: PHP/" . phpversion();

// วนลูปเพื่อส่งอีเมลไปยังลูกค้าแต่ละรายและอัปเดตฐานข้อมูล
foreach ($emails_and_amounts as $row) {
    $email = $row['email'];
    $amount_bought = $row['amount'];

    if (mail($email, $subject, $message, $headers)) {
        // Update the order_items status
        $update_order_sql = "UPDATE order_items SET status = 'success' WHERE order_id = ? AND item_id = ?";
        if ($update_stmt = $connect->prepare($update_order_sql)) {
            $update_stmt->bind_param("ii", $order_id, $item_id);
            $update_stmt->execute();
            $update_stmt->close();
        } else {
            die("Error preparing update statement for order_items: " . $connect->error);
        }

        // Update the item stock
        $update_item_sql = "UPDATE item SET amount = amount - ? WHERE item_id = ?";
        if ($update_item_stmt = $connect->prepare($update_item_sql)) {
            $update_item_stmt->bind_param("ii", $amount_bought, $item_id);
            $update_item_stmt->execute();
            $update_item_stmt->close();
        } else {
            die("Error preparing update statement for item: " . $connect->error);
        }

        $_SESSION['alert'] = "success";
        header("Location: ../../seller/orders1.php");
        exit();

    } else {
        $_SESSION['alert'] = "error";
        header("Location: ../../seller/orders1.php");
        exit();
    }
}

$connect->close();
?>