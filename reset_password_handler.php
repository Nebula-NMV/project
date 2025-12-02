<?php
// Include the database connection file
require __DIR__ . "/system/connect.php";

// Function to generate a random OTP
function generateOTP() {
    return rand(100000, 999999);
}

// Get the raw POST data and decode it
$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';

header('Content-Type: application/json');

if ($action === 'request_otp') {
    $email = $data['email'] ?? '';

    // Check if the email exists in the database
    $stmt = $connect->prepare("SELECT user_id FROM member WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user) {
        $otp = generateOTP();
        $expires = date('Y-m-d H:i:s', strtotime('+5 minutes')); // OTP expires in 5 minutes

        // Update the user's OTP and expiration time
        $updateStmt = $connect->prepare("UPDATE member SET otp = ?, otp_expires = ? WHERE email = ?");
        $updateStmt->bind_param("sss", $otp, $expires, $email);
        $updateStmt->execute();
        $updateStmt->close();

        // --- แก้ไข: ใช้ฟังก์ชัน mail() เพื่อส่งอีเมลจริง ---
        $to = $email;
        $subject = 'รหัส OTP สำหรับรีเซ็ตรหัสผ่าน';
        $message = "รหัส OTP ของคุณคือ: " . $otp . "\n\nรหัสนี้จะหมดอายุภายใน 5 นาที";
        $headers = 'From: noreply@yourwebsite.com' . "\r\n" .
                   'Reply-To: noreply@yourwebsite.com' . "\r\n" .
                   'X-Mailer: PHP/' . phpversion();

        // พยายามส่งอีเมล
        if (mail($to, $subject, $message, $headers)) {
            echo json_encode(['success' => true, 'message' => 'รหัส OTP ถูกส่งไปยังอีเมลของคุณแล้ว']);
        } else {
            // หากส่งไม่สำเร็จ ให้บันทึกข้อผิดพลาดใน log
            error_log("Failed to send OTP email to $email");
            echo json_encode(['success' => false, 'message' => 'ไม่สามารถส่งรหัส OTP ได้ กรุณาลองอีกครั้งในภายหลัง']);
        }
        
    } else {
        echo json_encode(['success' => false, 'message' => 'ไม่พบอีเมลนี้ในระบบ']);
    }
    
} elseif ($action === 'reset_password') {
    $email = $data['email'] ?? '';
    $otp = $data['otp'] ?? '';
    $newPassword = $data['new_password'] ?? '';

    // Basic server-side validation
    if (empty($otp) || empty($newPassword)) {
        echo json_encode(['success' => false, 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน']);
        exit();
    }
    if (strlen($newPassword) < 8) {
        echo json_encode(['success' => false, 'message' => 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร']);
        exit();
    }

    // Check OTP and expiration from the database
    $stmt = $connect->prepare("SELECT * FROM member WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    $currentTime = date('Y-m-d H:i:s');
    
    // Check if the user exists, OTP matches, and OTP has not expired
if ($user && $user['otp'] === $otp && $currentTime < $user['otp_expires']) {
    // Hash the new password before storing it
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Update the password and clear OTP fields
    $updateStmt = $connect->prepare("UPDATE member SET password = ?, otp = NULL, otp_expires = NULL WHERE user_id = ?");
    $updateStmt->bind_param("si", $hashedPassword, $user['user_id']);
    $updateStmt->execute();
    $updateStmt->close();

    echo json_encode(['success' => true, 'message' => 'เปลี่ยนรหัสผ่านสำเร็จแล้ว']);
}  else {
        // Clear OTP fields to prevent brute-force attacks
        if ($user) {
            $updateStmt = $connect->prepare("UPDATE member SET otp = NULL, otp_expires = NULL WHERE email = ?");
            $updateStmt->bind_param("s", $email);
            $updateStmt->execute();
            $updateStmt->close();
        }

        echo json_encode(['success' => false, 'message' => 'รหัส OTP ไม่ถูกต้องหรือหมดอายุแล้ว', 'field' => 'otp']);
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

// Close the connection
$connect->close();
?>