<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}
$user_id = $connect->real_escape_string($_SESSION['user_id']);
// $user_id = "5"; // Updated to match existing user in database

$sql = "SELECT * FROM member WHERE user_id = '$user_id' ";
$result = $connect->query($sql);
if (!$result) {
    die("Query Error: " . $connect->error);
}
$row = $result->fetch_assoc();

// Handle password change form submission
if (isset($_POST['change_password'])) {
    $current_password = $_POST['password'];
    $new_password = $_POST['password_new'];
    $confirm_password = $_POST['password_confirm'];
    
    // Verify current password
    if (password_verify($current_password, $row['password'])) {
        // Check if new passwords match
        if ($new_password === $confirm_password) {
            // Hash new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Update password in database
            $update_sql = "UPDATE member SET password = ? WHERE user_id = ?";
            $stmt = $connect->prepare($update_sql);
            $stmt->bind_param("si", $hashed_password, $user_id);
            
            if ($stmt->execute()) {
                $success_message = "เปลี่ยนรหัสผ่านสำเร็จ";
            } else {
                $error_message = "เกิดข้อผิดพลาดในการเปลี่ยนรหัสผ่าน";
            }
            $stmt->close();
        } else {
            $error_message = "รหัสผ่านใหม่ไม่ตรงกัน";
        }
    } else {
        $error_message = "รหัสผ่านเดิมไม่ถูกต้อง";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>โปรไฟล์ผู้ใช้</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa; /* bg-gray-50 */
            min-height: 100vh;
        }
        .centered-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem 0;
        }
        .profile-card {
            background-color: #fff;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15); /* shadow-lg */
            padding: 2rem;
            text-align: center;
        }
        .profile-pic {
            width: 96px; /* w-24 */
            height: 96px; /* h-24 */
            background: linear-gradient(to right, #4c51bf, #805ad5); /* from-blue-600 to-purple-600 */
            border-radius: 50%;
            margin: auto;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 2rem;
            font-weight: bold;
        }
        .info-box {
            background-color: #f8f9fa; /* bg-gray-50 */
            padding: 1rem;
            border-radius: 0.5rem;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px; /* rounded-full */
            font-size: 0.75rem;
            font-weight: 500;
            border: 1px solid;
        }
        .role-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px; /* rounded-full */
            font-size: 0.75rem;
            font-weight: 500;
            border: 1px solid;
        }
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem; /* px-4 py-3 */
            border: 1px solid #ccc;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .form-input:focus {
            outline: none;
            border-color: transparent;
            box-shadow: 0 0 0 3px rgba(128, 90, 240, 0.5); /* focus:ring-2 focus:ring-purple-500 */
        }
        .btn-purple {
            background: linear-gradient(to right, #805ad5, #6b46c1); /* from-purple-600 to-purple-700 */
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
            transform: scale(1);
            border: none;
        }
        .btn-purple:hover {
            background: linear-gradient(to right, #6b46c1, #553c9a); /* from-purple-700 to-purple-800 */
            transform: scale(1.05);
            color: white;
        }
        .alert-info-warning {
            background-color: #fffbe6; /* bg-amber-50 */
            border-color: #fbd38d; /* border-amber-200 */
            color: #b7791f; /* text-amber-800 */
        }
        .text-info-warning {
            color: #b7791f; /* text-amber-700 */
        }
    </style>
</head>
<body>
    <div class="centered-container">
        <div class="container py-5">
            <div class="mb-5">
                <h1 class="h3 fw-bold text-dark mb-2">โปรไฟล์ผู้ใช้</h1>
                <p class="text-secondary">จัดการข้อมูลส่วนตัวและการตั้งค่าบัญชี</p>
            </div>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success d-flex align-items-start mb-4">
                    <i class="bi bi-check-circle-fill flex-shrink-0 me-3 fs-5"></i>
                    <div><?= htmlspecialchars($success_message)  ?></div>
                </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger d-flex align-items-start mb-4">
                    <i class="bi bi-exclamation-triangle-fill flex-shrink-0 me-3 fs-5"></i>
                    <div><?= htmlspecialchars($error_message) ?></div>
                </div>
            <?php endif; ?>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-3">
                    <div class="profile-card">
                        <div class="profile-pic">
                            <?= strtoupper(substr(htmlspecialchars($row['username']), 0, 1)) ?>
                        </div>
                        <h2 class="h5 fw-bold text-dark mb-2"><?= htmlspecialchars($row['username']) ?></h2>
                        <p class="text-secondary mb-3"><?= htmlspecialchars($row['email']) ?></p>
                        
                        <div class="mb-3">
                            <?php
                            $statusClass = '';
                            $statusText = '';
                            switch ($row['status']) {
                                case 'enable':
                                    $statusClass = 'bg-success-subtle text-success border-success-subtle';
                                    $statusText = 'บัญชีใช้งานได้';
                                    break;
                                case 'disable':
                                    $statusClass = 'bg-danger-subtle text-danger border-danger-subtle';
                                    $statusText = 'บัญชีถูกปิดใช้งาน';
                                    break;
                                case 'wait':
                                    $statusClass = 'bg-warning-subtle text-warning border-warning-subtle';
                                    $statusText = 'รอการอนุมัติ';
                                    break;
                                case 'fix':
                                    $statusClass = 'bg-warning-subtle text-warning border-warning-subtle';
                                    $statusText = 'ต้องแก้ไขข้อมูล';
                                    break;
                                default:
                                    $statusClass = 'bg-secondary-subtle text-secondary border-secondary-subtle';
                                    $statusText = htmlspecialchars($row['status']);
                            }
                            ?>
                            <span class="status-badge <?= $statusClass ?>">
                                <?= $statusText ?>
                            </span>
                        </div>

                        <div>
                            <?php
                            $roleClass = '';
                            $roleText = '';
                            switch ($row['role']) {
                                case 'admin':
                                    $roleClass = 'bg-primary-subtle text-primary border-primary-subtle';
                                    $roleText = 'ผู้ดูแลระบบ';
                                    break;
                                case 'seller':
                                    $roleClass = 'bg-info-subtle text-info border-info-subtle';
                                    $roleText = 'ผู้ขาย';
                                    break;
                                case 'user':
                                    $roleClass = 'bg-secondary-subtle text-secondary border-secondary-subtle';
                                    $roleText = 'ผู้ใช้ทั่วไป';
                                    break;
                                default:
                                    $roleClass = 'bg-secondary-subtle text-secondary border-secondary-subtle';
                                    $roleText = htmlspecialchars($row['role']);
                            }
                            ?>
                            <span class="role-badge <?= $roleClass ?>">
                                <?= $roleText ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="d-grid gap-4">
                        <div class="card shadow-lg border-0 rounded-4">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-4">
                                    <i class="bi bi-person-fill text-primary me-3 fs-4"></i>
                                    <h2 class="h4 fw-bold text-dark m-0">ข้อมูลผู้ใช้</h2>
                                </div>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <label class="form-label text-secondary mb-1">ชื่อผู้ใช้</label>
                                            <p class="h6 fw-bold text-dark m-0"><?= !empty($row['username']) ? htmlspecialchars($row['username']) : '' ?></p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <label class="form-label text-secondary mb-1">เบอร์ติดต่อ</label>
                                            <p class="h6 fw-bold text-dark m-0"><?= !empty($row['tel']) ? htmlspecialchars($row['tel']) : '' ?></p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="info-box">
                                            <label class="form-label text-secondary mb-1">อีเมล</label>
                                            <p class="h6 fw-bold text-dark m-0"><?= !empty($row['email']) ?  htmlspecialchars($row['email']) : '' ?></p>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="info-box">
                                            <label class="form-label text-secondary mb-1">วันที่สมัครสมาชิก</label>
                                            <p class="h6 fw-bold text-dark m-0"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-lg border-0 rounded-4">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-4">
                                    <i class="bi bi-key-fill text-purple me-3 fs-4"></i>
                                    <h2 class="h4 fw-bold text-dark m-0">เปลี่ยนรหัสผ่าน</h2>
                                </div>
                                
                                <form action="" method="post" class="needs-validation" novalidate>
                                    <div class="mb-3">
                                        <label for="password" class="form-label text-secondary mb-2">รหัสผ่านเดิม</label>
                                        <input type="password" id="password" name="password" 
                                               placeholder="กรอกรหัสผ่านเดิม" required
                                               class="form-control form-input">
                                    </div>

                                    <div class="mb-3">
                                        <label for="password_new" class="form-label text-secondary mb-2">รหัสผ่านใหม่</label>
                                        <input type="password" id="password_new" name="password_new" 
                                               placeholder="กรอกรหัสผ่านใหม่" required minlength="6"
                                               class="form-control form-input">
                                    </div>

                                    <div class="mb-3">
                                        <label for="password_confirm" class="form-label text-secondary mb-2">ยืนยันรหัสผ่านใหม่</label>
                                        <input type="password" id="password_confirm" name="password_confirm" 
                                               placeholder="กรอกรหัสผ่านใหม่อีกครั้ง" required minlength="6"
                                               class="form-control form-input">
                                        <div class="invalid-feedback">
                                            รหัสผ่านไม่ตรงกัน
                                        </div>
                                    </div>

                                    <div class="alert alert-info-warning d-flex align-items-start mb-4">
                                        <i class="bi bi-exclamation-circle-fill flex-shrink-0 me-3 fs-5"></i>
                                        <div>
                                            <h4 class="h6 fw-medium text-info-warning mb-1">ข้อควรระวัง</h4>
                                            <ul class="text-sm text-info-warning list-unstyled mb-0">
                                                <li>• รหัสผ่านควรมีความยาวอย่างน้อย 8 ตัวอักษร</li>
                                                <li>• ควรผสมตัวอักษรพิมพ์เล็ก พิมพ์ใหญ่ และตัวเลข</li>
                                                <li>• หลีกเลี่ยงการใช้ข้อมูลส่วนตัวเป็นรหัสผ่าน</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="submit" name="change_password" 
                                                class="btn btn-purple shadow-sm">
                                            บันทึกรหัสผ่าน
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })();
        
        // Password confirmation validation
        document.getElementById('password_confirm').addEventListener('input', function() {
            const newPassword = document.getElementById('password_new').value;
            if (this.value !== newPassword) {
                this.setCustomValidity('Password mismatch');
            } else {
                this.setCustomValidity('');
            }
        });
        
        // Password strength indicator (custom JS for visual feedback)
        document.getElementById('password_new').addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            const inputElement = this;
            inputElement.classList.remove('is-invalid', 'is-valid');
            
            if (password.length > 0) {
                if (strength < 2) {
                    inputElement.classList.add('is-invalid');
                } else {
                    inputElement.classList.add('is-valid');
                }
            }
        });
    </script>
</body>
</html>