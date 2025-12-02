<?php
session_start();

require __DIR__ . '/../connect.php';
if (isset($_POST['register'])) {
    if (
        !empty($_POST['username']) && !empty($_POST['password']) && !empty($_POST['confirm_password']) &&
        !empty($_POST['tel']) && !empty($_POST['email']) && isset($_POST['accept'])
    ) {
        $username = $connect->real_escape_string(strtolower($_POST['username']));
        $password = $connect->real_escape_string(strtolower($_POST['password']));
        $confirm = $connect->real_escape_string($_POST['confirm_password']);
        $tel = $connect->real_escape_string($_POST['tel']);
        $email = $connect->real_escape_string(strtolower($_POST['email']));

        if ($password !== $confirm) {
            $_SESSION['alert'] = "n_match";
            header('Location: ../../register.php');
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['alert'] = "invalid_email";
            header('Location: ../../register.php');
            exit();
        }

        if (!preg_match('/^[0-9]{10}$/', $tel)) {
            $_SESSION['alert'] = "invalid_tel";
            header('Location: ../../register.php');
            exit();
        }

        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "SELECT * FROM member WHERE username = '$username' OR (tel = '$tel' AND role = 'user') OR (email = '$email' AND role = 'user')";
        $result = $connect->query($sql);

        if (!$result) {
            $_SESSION['alert'] = "db_error";
            header('Location: ../../register.php');
            exit();
        }

        if ($result->num_rows > 0) {
            $alerts = [];
            while ($row = $result->fetch_assoc()) {
                if ($row['username'] == $username) $alerts[] = "have_username";
                if ($row['tel'] == $tel) $alerts[] = "have_tel";
                if ($row['email'] == $email) $alerts[] = "have_email";
            }
            $_SESSION['alert'] = implode(',', $alerts);
        

            header('Location: ../../register.php');
            exit();
            
            
        }

        $sql = "INSERT INTO member (`username`, `tel`, `email`, `password`, `role`, `status`) 
                VALUES ('$username', '$tel', '$email', '$password_hashed', 'user', 'enable')";
        $result = $connect->query($sql);

        $_SESSION['alert'] = $result ? "success" : "unsuccess";
        header('Location: ../../register.php');
        exit();
        
    } else {
        $_SESSION['alert'] = "incomplete";
        header('Location: ../../register.php');
        exit();
    }
}
