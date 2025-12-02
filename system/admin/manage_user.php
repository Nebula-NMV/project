<?php
session_start();
require __DIR__ . "/../connect.php";

if (isset($_POST['update'])) {
    if (
        !empty($_POST['user_id']) &&
        !empty($_POST['username']) &&
        !empty($_POST['tel']) &&
        !empty($_POST['email']) &&
        !empty($_POST['status'])
    ) {
        // escape input
        $user_id = $connect->real_escape_string($_POST['user_id']);
        $username = $connect->real_escape_string($_POST['username']);
        $tel = $connect->real_escape_string($_POST['tel']);
        $email = $connect->real_escape_string($_POST['email']);
        $status = $connect->real_escape_string($_POST['status']);

        $alerts = [];

        // ตรวจสอบ username ซ้ำ (role = 'user', ยกเว้น user_id ปัจจุบัน)
        $check = $connect->query("SELECT 1 FROM member WHERE username = '$username' AND user_id != '$user_id' AND role = 'user'");
        if ($check && $check->num_rows > 0) {
            $alerts[] = "have_username";
        }

        // ตรวจสอบ tel ซ้ำ
        $check = $connect->query("SELECT 1 FROM member WHERE tel = '$tel' AND user_id != '$user_id' AND role = 'user'");
        if ($check && $check->num_rows > 0) {
            $alerts[] = "have_tel";
        }

        // ตรวจสอบ email ซ้ำ
        $check = $connect->query("SELECT 1 FROM member WHERE email = '$email' AND user_id != '$user_id' AND role = 'user'");
        if ($check && $check->num_rows > 0) {
            $alerts[] = "have_email";
        }

        if (!empty($alerts)) {
            $_SESSION['alert'] = implode(',', $alerts);
            header('Location: ../../admin/manage_user.php');
            exit();
        }

        // อัปเดตข้อมูล member
        $sql = "
            UPDATE member SET
                username = '$username',
                tel = '$tel',
                email = '$email',
                status = '$status'
            WHERE user_id = '$user_id' AND role = 'user'
        ";

        $result = $connect->query($sql);

        if (!$result) {
            die("Query Error: " . $connect->error);
        }

        $_SESSION['alert'] = "update_success";
        header('Location: ../../admin/manage_user.php');
        exit();
    } else {
        $_SESSION['alert'] = "missing_fields";
        header('Location: ../../admin/manage_user.php');
        exit();
    }
}
