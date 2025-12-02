<?php
session_start();
require __DIR__ . "/../connect.php";

// เช็คว่าผู้ใช้ login หรือยัง
// if (!isset($_SESSION['user_id'])) {
//     // ยังไม่ได้ login → redirect ไปหน้า login หรือแจ้งเตือน
//     header("Location: ../login.php");
//     exit;
// }


// รับข้อมูลจากฟอร์ม
// $user_id = $_SESSION['user_id'];
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$item_id = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;
$amount = isset($_POST['amount']) ? intval($_POST['amount']) : 0;

// ตรวจสอบว่ากดปุ่มไหน (เพิ่มในตะกร้า หรือ สั่งซื้อเลย)
$action = null;
if (isset($_POST['cart'])) {
    $action = 'cart';
} elseif (isset($_POST['buy'])) {
    $action = 'buy';
}

// ถ้าไม่ได้กดปุ่มใด ๆ เลย
if (!$action) {
    header("Location: ../../user/item.php?item_id=$item_id");
    exit;
}

// ตรวจสอบค่าที่รับมา
if ($item_id <= 0 || $amount <= 0) {
    // กลับไปหน้าเดิมพร้อมแจ้งเตือน
    $_SESSION['error'] = "กรุณาเลือกจำนวนสินค้าที่มากกว่า 0";
    header("Location: ../../user/item.php?item_id=$item_id");
    exit;
}

// ดึง shop_id จากสินค้า
$sql_item = "SELECT shop_id FROM item WHERE item_id = $item_id";
$result_item = $connect->query($sql_item);

if ($result_item->num_rows == 0) {
    $_SESSION['error'] = "ไม่พบสินค้านี้ในระบบ";
    header("Location: ../../user/item.php?item_id=$item_id");
    exit;
}

$row_item = $result_item->fetch_assoc();
$shop_id = $row_item['shop_id'];

// ตรวจสอบว่าสินค้านี้อยู่ในตะกร้าอยู่แล้วหรือไม่
$sql_check = "SELECT * FROM cart_items WHERE user_id = $user_id AND item_id = $item_id";
$result_check = $connect->query($sql_check);

$cart_id = null;

if ($result_check->num_rows > 0) {
    $row_check = $result_check->fetch_assoc();
    $cart_id = $row_check['cart_id'];

    if ($action === 'buy') {
        // ถ้าเป็น buy → เซ็ตจำนวนใหม่
        $sql_update = "UPDATE cart_items SET amount = $amount 
                       WHERE user_id = $user_id AND item_id = $item_id";
    } else {
        // ถ้าเป็น cart → บวกจำนวนเพิ่มเข้าไป
        $sql_update = "UPDATE cart_items SET amount = amount + $amount 
                       WHERE user_id = $user_id AND item_id = $item_id";
    }

    if ($connect->query($sql_update)) {
        $_SESSION['success'] = ($action === 'buy')
            ? "เลือกจำนวนสินค้าใหม่เรียบร้อยแล้ว"
            : "เพิ่มจำนวนสินค้าในตะกร้าแล้ว";
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาดในการอัปเดตตะกร้า";
    }
} else {
    // ยังไม่มี → insert ลงตะกร้าใหม่
    $sql_insert = "INSERT INTO cart_items (user_id, item_id, shop_id, amount)
                   VALUES ($user_id, $item_id, $shop_id, $amount)";
    if ($connect->query($sql_insert)) {
        $cart_id = $connect->insert_id;
        $_SESSION['success'] = "เพิ่มสินค้าในตะกร้าเรียบร้อยแล้ว";
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาดในการเพิ่มสินค้าลงตะกร้า";
    }
}


// ถ้ากดปุ่ม "สั่งซื้อเลย"
if ($action === 'buy' && $cart_id) {
    // เก็บ cart_id ไว้ใน session เพื่อส่งไปหน้า checkout
    $_SESSION['selected_cart_ids'] = [$cart_id];
    header("Location: ../../user/checkout.php");
    exit;
} else {
    // ถ้าเป็น "เพิ่มในตะกร้า" หรือเกิดข้อผิดพลาด → กลับไปหน้ารายละเอียดสินค้า
    header("Location: ../../user/item.php?item_id=$item_id");
    exit;
}