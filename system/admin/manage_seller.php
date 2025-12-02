<?php
session_start();
require __DIR__ . "/../connect.php"; // ปรับ path ตามจริง
print_r($_POST);
// ตรวจสอบว่ามีการส่งฟอร์ม
if (isset($_POST['update'])) {

    // ดึงค่าจากฟอร์มและ sanitize
    $user_id = intval($_POST['user_id']);
    $shop_id = intval($_POST['shop_id']);
    $shop_name = $connect->real_escape_string($_POST['shop_name']);
    $username = $connect->real_escape_string($_POST['username']);
    $first_name = $connect->real_escape_string($_POST['first_name']);
    $last_name = $connect->real_escape_string($_POST['last_name']);
    $tel = $connect->real_escape_string($_POST['tel']);
    $email = $connect->real_escape_string($_POST['email']);
    $national_id_card = $connect->real_escape_string($_POST['national_id_card']);
    $book_bank_id = $connect->real_escape_string($_POST['book_bank_id']);
    $bank_name = $connect->real_escape_string($_POST['bank_name']);
    $status = $connect->real_escape_string($_POST['status']);
    $description = $connect->real_escape_string($_POST['description']);

    // อัปเดตตาราง member
    $sql_member = "
        UPDATE member SET
            username = '$username',
            tel = '$tel',
            email = '$email',
            status = '$status'
        WHERE user_id = $user_id
    ";

    if (!$connect->query($sql_member)) {
        $_SESSION['alert'] = "เกิดข้อผิดพลาดในการอัปเดตข้อมูลผู้ใช้: " . $connect->error;
        header("Location: ../../admin/manage_seller.php");
        exit;
    }

    // อัปเดตตาราง shop
    $sql_shop = "
        UPDATE shop SET
            shop_name = '$shop_name',
            first_name = '$first_name',
            last_name = '$last_name',
            national_id_card = '$national_id_card',
            book_bank_id = '$book_bank_id',
            bank_name = '$bank_name',
            description = '$description'
        WHERE shop_id = $shop_id
    ";

    if (!$connect->query($sql_shop)) {
        $_SESSION['alert'] = "เกิดข้อผิดพลาดในการอัปเดต: " . $connect->error;
        header("Location: ../../admin/manage_seller.php");
        exit;
    }

    $_SESSION['alert'] = "อัปเดตข้อมูลเรียบร้อยแล้ว";
    header("Location: ../../admin/manage_seller.php");
    exit;
}
?>
