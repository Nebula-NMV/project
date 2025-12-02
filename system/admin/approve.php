<?php
print_r($_POST);

require __DIR__ . "/../connect.php";
session_start();

if (isset($_POST['action']) && !empty($_POST['user_id'])) {

    if ($_POST['action'] == 'approve') {
        $user_id = $connect->real_escape_string($_POST['user_id']);
        $sql = "UPDATE member SET `status` = 'enable' , `note` = '' WHERE `user_id` = '$user_id'";
        $result = $connect->query($sql);
        if ($result) {
            $_SESSION['alert'] = "approved";
            $sql = "SELECT * FROM member WHERE user_id = '$user_id' ";
            $result = $connect->query($sql);
            if (!$result) {
                $_SESSION['alert'] = "unsuccess";
                header('Location: ../../admin/approve.php');
                exit();
            }
            $row = $result->fetch_assoc();
            $username = $row['username'];


            $to = $row['email']; // อีเมลเจ้าของร้าน
            $subject = "🎉 ยินดีด้วย! ร้านค้าของคุณได้รับการอนุมัติแล้ว";

            $message = "
<html>
<head>
  <meta charset='UTF-8'>
  <style>
    body { font-family: Tahoma, Arial, sans-serif; color: #333; background: #f4f6f8; }
    .box {
      max-width: 600px;
      margin: auto;
      border: 1px solid #ddd;
      padding: 25px;
      border-radius: 10px;
      background: #fff;
    }
    .title {
      color: #28a745;
    }
    .btn {
      display: inline-block;
      padding: 12px 25px;
      background: #28a745;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
    }
    .footer {
      font-size: 12px; 
      color: #666;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class='box'>
    <h2 class='title'>✅ ร้านค้าของคุณได้รับการอนุมัติแล้ว!</h2>
    <p>สวัสดีคุณ <strong>$username</strong>,</p>
    <p>ทีมงานได้ตรวจสอบข้อมูลของร้านคุณเรียบร้อยแล้ว และ <span style='color:green; font-weight:bold;'>ได้รับการอนุมัติอย่างเป็นทางการ</span></p>
    <p>คุณสามารถเข้าสู่ระบบเพื่อเริ่มขายสินค้าได้ทันที:</p>
    <p><a class='btn' href='http://localhost/market1/login.php'>เข้าสู่ระบบร้านค้า</a></p>
    <p>ขอแสดงความยินดีและขอให้ยอดขายปัง ๆ </p>
    <div class='footer'>
      อีเมลนี้เป็นการแจ้งเตือนอัตโนมัติ กรุณาอย่าตอบกลับ<br>
    </div>
  </div>
</body>
</html>
";

            // 📨 Headers
            $headers  = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            $headers .= "From: ระบบร้านค้า <no-reply@example.com>\r\n";
            $headers .= "Reply-To: support@example.com\r\n";

            // ส่งอีเมล
            if (mail($to, $subject, $message, $headers)) {
                echo "✅ ส่งอีเมลอนุมัติร้านค้าสำเร็จ!";
            } else {
                echo "❌ ส่งอีเมลไม่สำเร็จ!";
            }
        } 
        // else {
        //     $_SESSION['alert'] = "unsuccess";
        // }
        header('Location: ../../admin/approve.php');
        exit();
    } elseif ($_POST['action'] == 'deny') {

        $user_id = $connect->real_escape_string($_POST['user_id']);
        $reason = $connect->real_escape_string($_POST['reason']);

        $sql = "SELECT * FROM member WHERE user_id = '$user_id' ";
        $result = $connect->query($sql);
        if (!$result) {
            $_SESSION['alert'] = "unsuccess";
            header('Location: ../../admin/approve.php');
            exit();
        }
        $row = $result->fetch_assoc();


        $sql = "UPDATE member SET `status` = 'Fix' , `note` = '$reason' WHERE `user_id` = '$user_id'";
        $result = $connect->query($sql);
        if ($result) {
            $_SESSION['alert'] = "denied";


            // $to = "nebula29.6.2000@gmail.com";

            $to = $row['email'];
            $subject = "📩 แจ้งเตือน: กรุณาแก้ไขข้อมูล";

            $message = "
<html>
<head>
  <meta charset='UTF-8'>
  <style>
    body { font-family: Tahoma, Arial, sans-serif; color: #333; }
    .box {
      border: 1px solid #ddd;
      padding: 20px;
      border-radius: 8px;
      background: #f9f9f9;
    }
    .btn {
      display: inline-block;
      padding: 10px 20px;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
    }
  </style>
</head>
<body>
  <div class='box'>
    <h2>🚨 ข้อมูลที่ต้องแก้ไข</h2>
    <p>สวัสดีค่ะ/ครับ,</p>
    <p>เราพบว่ามีข้อมูลบางส่วนของคุณที่ต้องแก้ไข ดังนี้:</p>
    <p><strong>เหตุผล:</strong> <span style='color:red;'>$reason</span></p>
    <p>กรุณาคลิกปุ่มด้านล่างเพื่อเข้าสู่ระบบและแก้ไขข้อมูล:</p>
    <p><a class='btn' href='http://localhost/market1/login.php'>เข้าสู่ระบบ</a></p>
    <p style='font-size:12px; color:#666;'>อีเมลนี้ถูกส่งอัตโนมัติ กรุณาอย่าตอบกลับ</p>
  </div>
</body>
</html>
";

            // 📨 Headers
            $headers  = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            $headers .= "From: ระบบแจ้งเตือน <no-reply@example.com>\r\n";
            $headers .= "Reply-To: panupongsuriyan6@gmail.com\r\n";

            // ส่งอีเมล
            if (mail($to, $subject, $message, $headers)) {
                echo "✅ ส่งอีเมล HTML สำเร็จ!";
            } else {
                echo "❌ ส่งอีเมลไม่สำเร็จ!";
            }


            header('Location: ../../admin/approve.php');
        } else {
            $_SESSION['alert'] = "unsuccess";
        }
        header('Location: ../../admin/approve.php');
        exit();
    }
}
