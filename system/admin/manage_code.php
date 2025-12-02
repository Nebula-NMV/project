<?php
require __DIR__ . "/../connect.php";
session_start();


if (isset($_POST['admin_add_coupon'])) {
    if (
        !empty($_POST['code']) &&
        isset($_POST['amount']) &&
        isset($_POST['discount']) &&
        isset($_POST['min_value']) &&
        !empty($_POST['event_time'])
    ) {
        $code = $connect->real_escape_string(trim($_POST['code']));
        $amount = intval($_POST['amount']);
        $discount = floatval($_POST['discount']);
        $min_value = floatval($_POST['min_value']);
        $event_time = $connect->real_escape_string($_POST['event_time']);

        // ตรวจสอบค่าตัวเลขไม่ติดลบ
        if ($amount < 0 || $discount < 0 || $min_value < 0) {
            $_SESSION['alert'] = 'invalid_number';
            header('Location: ../../admin/manage_code.php');
            exit();
        }

        // ตรวจสอบส่วนลด < มูลค่าซื้อต่ำสุด
        if ($discount >= $min_value) {
            $_SESSION['alert'] = 'min_value';
            header('Location: ../../admin/manage_code.php');
            exit();
        }

        // เช็คซ้ำรหัสคูปอง
        $check = $connect->query("SELECT 1 FROM codes WHERE code = '$code' AND code_type = 'platform' LIMIT 1");
        if ($check && $check->num_rows > 0) {
            $_SESSION['alert'] = 'duplicate_code';
            header('Location: ../../admin/manage_code.php');
            exit();
        }

        // Insert
        $sql = "INSERT INTO codes (code, amount, code_type, discount, minimum, expires)
                VALUES ('$code', $amount, 'platform', $discount, $min_value, '$event_time')";
        if ($connect->query($sql)) {
            $_SESSION['alert'] = 'success';
        } else {
            $_SESSION['alert'] = 'unsuccess';
        }
        header('Location: ../../admin/manage_code.php');
        exit();
    } else {
        $_SESSION['alert'] = 'missing_fields';
        header('Location: ../../admin/manage_code.php');
        exit();
    }
} elseif (isset($_POST['admin_update_coupon'])) {
    if (
        !empty($_POST['original_code']) &&
        !empty($_POST['code']) &&
        isset($_POST['amount']) &&
        isset($_POST['discount']) &&
        isset($_POST['min_value']) &&
        !empty($_POST['event_time'])
    ) {
        $original_code = $connect->real_escape_string(trim($_POST['original_code']));
        $code = $connect->real_escape_string(trim($_POST['code']));
        $amount = intval($_POST['amount']);
        $discount = floatval($_POST['discount']);
        $min_value = floatval($_POST['min_value']);
        $event_time = $connect->real_escape_string($_POST['event_time']);

        if ($amount < 0 || $discount < 0 || $min_value < 0) {
            $_SESSION['alert'] = 'invalid_number';
            header('Location: ../../admin/manage_code.php');
            exit();
        }

        if ($discount >= $min_value) {
            $_SESSION['alert'] = 'min_value';
            header('Location: ../../admin/manage_code.php');
            exit();
        }

        // ถ้าแก้ไขรหัสคูปองและไม่ตรงกับเดิม ให้เช็คซ้ำ
        if ($code !== $original_code) {
            $check = $connect->query("SELECT 1 FROM codes WHERE code = '$code' AND code_type = 'platform' LIMIT 1");
            if ($check && $check->num_rows > 0) {
                $_SESSION['alert'] = 'duplicate_code';
                header('Location: ../../admin/manage_code.php');
                exit();
            }
        }

        $sql = "UPDATE codes SET 
                    code = '$code',
                    amount = $amount,
                    discount = $discount,
                    minimum = $min_value,
                    expires = '$event_time'
                WHERE code = '$original_code'";

        if ($connect->query($sql)) {
            $_SESSION['alert'] = 'success';
        } else {
            $_SESSION['alert'] = 'unsuccess';
        }
        header('Location: ../../admin/manage_code.php');
        exit();
    } else {
        $_SESSION['alert'] = 'missing_fields';
        header('Location: ../../admin/manage_code.php');
        exit();
    }
}  elseif (isset($_POST['admin_delete_coupon'])) {
    if (!empty($_POST['code'])) {
        $code = $connect->real_escape_string(trim($_POST['code']));
        $sql = "DELETE FROM codes WHERE code = '$code'";

        if ($connect->query($sql)) {
            $_SESSION['alert'] = 'success';
        } else {
            $_SESSION['alert'] = 'unsuccess';
        }
        header('Location: ../../admin/manage_code.php');
        exit();
    } else {
        $_SESSION['alert'] = 'missing_code';
        header('Location: ../../admin/manage_code.php');
        exit();
    }
} 
else {
    // ถ้าเข้ามาโดยไม่ได้ส่งฟอร์ม
    header('Location: ../../admin/manage_code.php');
    exit();
}