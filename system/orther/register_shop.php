<?php
session_start();
require __DIR__ . "/../connect.php";

if (isset($_POST['register_shop'])) {
    if (!empty($_POST['username']) && !empty($_POST['tel']) && !empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['confirm']) && !empty($_POST['accept']) && !empty($_POST['shop_name']) && !empty($_POST['national_id_card']) && !empty($_POST['book_bank_id']) && !empty($_POST['bank_name']) && !empty($_POST['first_name']) && !empty($_POST['last_name'])) {

        $username = $connect->real_escape_string(strtolower($_POST['username']));
        $tel = $connect->real_escape_string($_POST['tel']);
        $email = $connect->real_escape_string(strtolower($_POST['email']));
        $password = $connect->real_escape_string($_POST['password']);
        $confirm = $connect->real_escape_string($_POST['confirm']);
        $shop_name = $connect->real_escape_string($_POST['shop_name']);
        $national_id_card = $connect->real_escape_string($_POST['national_id_card']);
        $book_bank_id = $connect->real_escape_string($_POST['book_bank_id']);
        $bank_name = $connect->real_escape_string($_POST['bank_name']);
        $first_name = $connect->real_escape_string($_POST['first_name']);
        $last_name = $connect->real_escape_string($_POST['last_name']);

        if ($password !== $confirm) {
            $_SESSION['alert'] = "n_match";
            header('Location: ../../register_shop.php');
            exit();
        }

        if ($_POST['accept'] !== 'on') {
            $_SESSION['alert'] = "n_rule";
            header('Location: ../../register_shop.php');
            exit();
        }

        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        // ตรวจสอบซ้ำ
        $alerts = [];

        $checkMember = $connect->query("SELECT * FROM member WHERE username = '$username' OR (tel = '$tel' AND role = 'seller') OR (email = '$email' AND role = 'seller')");
        if ($checkMember && $checkMember->num_rows > 0) {
            while ($row = $checkMember->fetch_assoc()) {
                if ($row['username'] == $username) $alerts[] = "have_username";
                if ($row['tel'] == $tel) $alerts[] = "have_tel";
                if ($row['email'] == $email) $alerts[] = "have_email";
            }
        }

        $checkShop = $connect->query("SELECT * FROM shop WHERE shop_name = '$shop_name' OR national_id_card = '$national_id_card' OR book_bank_id = '$book_bank_id'");
        if ($checkShop && $checkShop->num_rows > 0) {
            while ($row = $checkShop->fetch_assoc()) {
                if ($row['shop_name'] == $shop_name) $alerts[] = "have_shop_name";
                if ($row['national_id_card'] == $national_id_card) $alerts[] = "have_national_id_card";
                if ($row['book_bank_id'] == $book_bank_id) $alerts[] = "have_book_bank_id";
            }
        }

        if (!empty($alerts)) {
            $_SESSION['alert'] = implode(',', $alerts);
            header('Location: ../../register_shop.php');
            exit();
        }

        // ตรวจสอบไฟล์
        $targetDir = "../asset/photo/data/";
        $allowTypes = ['jpg', 'jpeg', 'png'];

        $national_card = uniqid() . "_" . basename($_FILES["national_card"]["name"]);
        $book_bank = uniqid() . "_" . basename($_FILES["book_bank"]["name"]);
        $img_person = uniqid() . "_" . basename($_FILES["user_verification"]["name"]);

        $target1 = $targetDir . $national_card;
        $target2 = $targetDir . $book_bank;
        $target3 = $targetDir . $img_person;

        $ext1 = strtolower(pathinfo($target1, PATHINFO_EXTENSION));
        $ext2 = strtolower(pathinfo($target2, PATHINFO_EXTENSION));
        $ext3 = strtolower(pathinfo($target3, PATHINFO_EXTENSION));

        if (in_array($ext1, $allowTypes) && in_array($ext2, $allowTypes) && in_array($ext3, $allowTypes)) {
            if (
                move_uploaded_file($_FILES["national_card"]["tmp_name"], $target1) &&
                move_uploaded_file($_FILES["book_bank"]["tmp_name"], $target2) &&
                move_uploaded_file($_FILES["user_verification"]["tmp_name"], $target3)
            ) {
                // 1. INSERT member ก่อน แล้วดึง user_id ที่เพิ่มล่าสุด
                $sql1 = "INSERT INTO member (`username`, `tel`, `email`, `password`, `role`, `status`)
             VALUES ('$username', '$tel', '$email', '$password_hashed', 'seller', 'wait')";

                if ($connect->query($sql1)) {
                    $user_id = $connect->insert_id;

                    // 2. INSERT shop โดยใช้ user_id แทน username
                    $sql2 = "INSERT INTO shop (
                    `first_name`, `last_name`, `shop_name`, `user_id`, `national_id_card`, `book_bank_id`, `bank_name`, 
                    `img_national`, `img_book_bank`, `user_verification`
                 )
                 VALUES (
                    '$first_name', '$last_name', '$shop_name', $user_id, '$national_id_card', '$book_bank_id', '$bank_name', 
                    '$national_card', '$book_bank', '$img_person'
                 )";

                    if ($connect->query($sql2)) {
                        $_SESSION['alert'] = "success";
                    } else {
                        $_SESSION['alert'] = "unsuccess";
                    }
                } else {
                    $_SESSION['alert'] = "unsuccess";
                }

                header('Location: ../../register_shop.php');
                exit();
            } else {
                $_SESSION['alert'] = "upload_fail";
                header('Location: ../../register_shop.php');
                exit();
            }
        } else {
            $_SESSION['alert'] = "n_file_type";
            header('Location: ../../register_shop.php');
            exit();
        }
    } else {
        $_SESSION['alert'] = "incomplete";
        header('Location: ../../register_shop.php');
        exit();
    }
}
?>