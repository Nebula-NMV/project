<?php
require __DIR__ . "/../connect.php";
session_start();


/**
 * ฟังก์ชันอัปโหลดรูปภาพหลายไฟล์
 */
function uploadImages($files) {
    $uploaded_images = [];
    if (!empty($files) && !empty($files['name'][0])) {
        $upload_dir = __DIR__ . "/../asset/photo/item/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        foreach ($files['tmp_name'] as $key => $tmp_name) {
            $filename = basename($files['name'][$key]);
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $new_filename = uniqid('item_') . '.' . $ext;
            $target_file = $upload_dir . $new_filename;
            if (move_uploaded_file($tmp_name, $target_file)) {
                $uploaded_images[] = $new_filename;
            }
        }
    }
    return $uploaded_images;
}

if (isset($_POST['shop_insert'])) {
    // กำหนด shop_id จาก session หรือค่าเริ่มต้น
    $shop_id = $_SESSION['shop_id'] ;

    // รับข้อมูลจากฟอร์มและ sanitize
    $item_name   = $connect->real_escape_string($_POST['item_name']);
    $amount      = intval($_POST['amount']);
    $price       = floatval($_POST['price']); // ใช้ float เพราะ price เป็น decimal
    $description = $connect->real_escape_string($_POST['description']);
    $status_item = $connect->real_escape_string($_POST['status']); 
    $stock_type  = $connect->real_escape_string($_POST['stock_type']); // เพิ่มมา

    // อัปโหลดรูปภาพ
    $uploaded_images = uploadImages($_FILES['item_img']);
    $img_item = implode(',', $uploaded_images);

    $sql = "INSERT INTO item (item_name, shop_id, amount, price, stock_type, status_item, description, img_item) VALUES (
        '$item_name',
        $shop_id,
        $amount,
        $price,
        '$stock_type',
        '$status_item',
        '$description',
        '$img_item'
    )";

    if ($connect->query($sql) === TRUE) {
        $message = urlencode("เพิ่มสินค้าสำเร็จ");
        header("Location: ../../seller/manage_item.php?status=success&message=$message");
        exit();
    } else {
        $message = urlencode("เพิ่มสินค้าไม่สำเร็จ: " . $connect->error);
        header("Location: ../../seller/manage_item.php?status=error&message=$message");
        exit();
    }
}

elseif (isset($_POST['shop_update'])) {
    // รับข้อมูลและ sanitize
    $item_id     = intval($_POST['item_id']);
    $item_name   = $connect->real_escape_string($_POST['item_name']);
    $amount      = intval($_POST['amount']);
    $price       = floatval($_POST['price']);
    $description = $connect->real_escape_string($_POST['description']);
    $status_item = $connect->real_escape_string($_POST['status']);
    $stock_type  = $connect->real_escape_string($_POST['stock_type']);

    // ดึงรูปเดิม
    $sql = "SELECT img_item FROM item WHERE item_id = $item_id";
    $result = $connect->query($sql);
    if (!$result || $result->num_rows === 0) {
        die("ไม่พบสินค้าที่ต้องการแก้ไข");
    }
    $row = $result->fetch_assoc();
    $old_images = array_filter(array_map('trim', explode(',', $row['img_item'])));

    // อัปโหลดรูปใหม่ถ้ามี
    $new_uploaded_images = uploadImages($_FILES['item_img']);
    $final_images = count($new_uploaded_images) > 0 ? $new_uploaded_images : $old_images;
    $img_item = implode(',', $final_images);

    $update_sql = "UPDATE item SET
        item_name = '$item_name',
        amount = $amount,
        price = $price,
        stock_type = '$stock_type',
        status_item = '$status_item',
        description = '$description',
        img_item = '$img_item'
        WHERE item_id = $item_id";

    if ($connect->query($update_sql) === TRUE) {
        $message = urlencode("แก้ไขสินค้าสำเร็จ");
        header("Location: ../../seller/manage_item.php?status=success&message=$message");
        exit();
    } else {
        $message = urlencode("แก้ไขสินค้าไม่สำเร็จ: " . $connect->error);
        header("Location: ../../seller/manage_item.php?status=error&message=$message");
        exit();
    }
}
?>