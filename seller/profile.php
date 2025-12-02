<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller' || !isset($_SESSION['shop_id'])) {
    header("Location: ../login.php");
    exit;
}
// กำหนด shop_id (ในระบบจริงควรใช้จาก session)
// $shop_id = $connect->real_escape_string($_SESSION['shop_id']);
$shop_id = $_SESSION['shop_id'] ;
// $shop_id = 2 ;

// ดึงข้อมูลร้านค้า
$sql = "SELECT * FROM shop WHERE shop_id = '$shop_id'";
$result = $connect->query($sql);

if (!$result) {
    die("Query Error: " . $connect->error);
}

$row = $result->fetch_assoc();

// Handle form submission
$success_message = '';
$error_message = '';

if (isset($_POST['update_profile'])) {
    $description = $_POST['description'];
    
    // Handle file upload
    $img_logo = $row['img_logo'];
    if (isset($_FILES['shop_logo']) && $_FILES['shop_logo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . "/../system/asset/photo/logo/";
        $uploadFile = $uploadDir . basename($_FILES['shop_logo']['name']);
        
        $imageFileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png'];

        if (in_array($imageFileType, $allowedTypes)) {
            // Generate a unique file name
            $newFileName = 'logo_' . uniqid() . '.' . $imageFileType;
            if (move_uploaded_file($_FILES['shop_logo']['tmp_name'], $uploadDir . $newFileName)) {
                // Delete old logo if it exists and is not the default
                if (!empty($row['img_logo'])) {
                    @unlink($uploadDir . $row['img_logo']);
                }
                $img_logo = $newFileName;
            } else {
                $error_message = "เกิดข้อผิดพลาดในการอัปโหลดไฟล์";
            }
        } else {
            $error_message = "รองรับเฉพาะไฟล์ JPG, JPEG, PNG เท่านั้น";
        }
    }
    
    if (empty($error_message)) {
        $update_sql = "UPDATE shop SET description = ?, img_logo = ? WHERE shop_id = ?";
        $stmt = $connect->prepare($update_sql);
        $stmt->bind_param("ssi", $description, $img_logo, $shop_id);
        
        if ($stmt->execute()) {
            $success_message = "บันทึกข้อมูลร้านค้าสำเร็จ";
            // Refresh row data
            $result = $connect->query($sql);
            $row = $result->fetch_assoc();
        } else {
            $error_message = "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Handle password change form submission
if (isset($_POST['change_password'])) {
    $current_password = $_POST['password_current'];
    $new_password = $_POST['password_new'];
    $confirm_password = $_POST['password_confirm'];
    
    // Fetch user password from the member table, assuming a link between shop and member
    $user_id_from_shop = $row['user_id'];
    $member_sql = "SELECT password FROM member WHERE user_id = '$user_id_from_shop'";
    $member_result = $connect->query($member_sql);
    $member_row = $member_result->fetch_assoc();

    if ($member_row) {
        if (password_verify($current_password, $member_row['password'])) {
            if ($new_password === $confirm_password) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_sql = "UPDATE member SET password = ? WHERE user_id = ?";
                $stmt = $connect->prepare($update_sql);
                $stmt->bind_param("si", $hashed_password, $user_id_from_shop);
                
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
    } else {
        $error_message = "ไม่พบข้อมูลผู้ใช้";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>โปรไฟล์ร้านค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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
            padding: 0rem 0;
        }
        .profile-card, .info-card {
            background-color: #fff;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15); /* shadow-lg */
            padding: 2rem;
        }
        .profile-card {
            text-align: center;
        }
        .shop-logo-box {
            width: 96px; /* w-24 */
            height: 96px; /* h-24 */
            background: linear-gradient(to right, #2563eb, #3b82f6); /* from-blue-600 to-light-blue */
            border-radius: 50%;
            margin: auto;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 2rem;
            font-weight: bold;
            overflow: hidden;
            position: relative;
        }
        .shop-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .info-box {
            background-color: #f8f9fa; /* bg-gray-50 */
            padding: 1rem;
            border-radius: 0.5rem;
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
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.5); /* focus:ring-2 focus:ring-blue-500 */
        }
        .btn-blue {
            background: linear-gradient(to right, #2563eb, #1d4ed8); /* from-blue-600 to-blue-700 */
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
            transform: scale(1);
            border: none;
        }
        .btn-blue:hover {
            background: linear-gradient(to right, #1d4ed8, #1e40af); /* from-blue-700 to-blue-800 */
            transform: scale(1.05);
            color: white;
        }
        .btn-warning {
            background: linear-gradient(to right, #f59e0b, #d97706);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
            transform: scale(1);
            border: none;
        }
        .btn-warning:hover {
            background: linear-gradient(to right, #d97706, #b45309);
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
                <h1 class="h3 fw-bold text-dark mb-2">โปรไฟล์ร้านค้า</h1>
                <p class="text-secondary">จัดการข้อมูลร้านค้าและบัญชี</p>
            </div>
            
            <div class="row g-4 justify-content-center">
                <div class="col-lg-3">
                    <div class="profile-card">
                        <div class="shop-logo-box">
                            <?php if (!empty($row['img_logo'])): ?>
                                <img src="../system/asset/photo/logo/<?= htmlspecialchars($row['img_logo']) ?>" alt="โลโก้ร้าน">
                            <?php else: ?>
                                <i class="bi bi-shop"></i>
                            <?php endif; ?>
                        </div>
                        <h2 class="h5 fw-bold text-dark mb-2"><?= htmlspecialchars($row['shop_name']) ?></h2>
                        <p class="text-secondary mb-3"><?= htmlspecialchars($row['first_name'] ?? '') ?> <?= htmlspecialchars($row['last_name'] ?? '') ?></p>
                        
                        <div>
                            <?php
                            $statusClass = 'bg-info-subtle text-info border-info-subtle';
                            $statusText = 'ผู้ขาย';
                            ?>
                            <span class="status-badge <?= $statusClass ?>">
                                <?= $statusText ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="d-grid gap-4">
                        <div class="info-card">
                            <div class="d-flex align-items-center mb-4">
                                <i class="bi bi-shop-window text-primary me-3 fs-4"></i>
                                <h2 class="h4 fw-bold text-dark m-0">ข้อมูลร้านค้า</h2>
                            </div>
                            
                            <form action="" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <label class="form-label text-secondary mb-1">ชื่อร้าน</label>
                                            <p class="h6 fw-bold text-dark m-0"><?= !empty($row['shop_name']) ? htmlspecialchars($row['shop_name']) : '' ?></p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <label class="form-label text-secondary mb-1">ชื่อ-นามสกุล</label>
                                            <p class="h6 fw-bold text-dark m-0"><?= !empty($row['first_name']) ? htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) : '' ?></p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <label class="form-label text-secondary mb-1">เลขบัตรประชาชน</label>
                                            <p class="h6 fw-bold text-dark m-0"><?= !empty($row['national_id_card']) ? htmlspecialchars($row['national_id_card']) : '' ?></p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <label class="form-label text-secondary mb-1">เลขบัญชีธนาคาร</label>
                                            <p class="h6 fw-bold text-dark m-0"><?= !empty($row['book_bank_id']) ? htmlspecialchars($row['book_bank_id']) : '' ?></p>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="shop_logo_input" class="form-label text-secondary mb-2">โลโก้ร้าน</label>
                                            <input class="form-control" type="file" id="shop_logo_input" name="shop_logo">
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="description" class="form-label text-secondary mb-2">คำอธิบายร้านค้า</label>
                                            <textarea class="form-control form-input" name="description" id="description" rows="4"><?= htmlspecialchars($row['description'] ?? '') ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" name="update_profile" 
                                            class="btn btn-blue shadow-sm">
                                        <i class="bi bi-check-circle me-2"></i>
                                        บันทึกข้อมูลร้าน
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="info-card">
                            <div class="d-flex align-items-center mb-4">
                                
                                <h2 class="h4 fw-bold text-dark m-0">เปลี่ยนรหัสผ่าน</h2>
                            </div>
                            
                            <form action="" method="post" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="password_current" class="form-label text-secondary mb-2">รหัสผ่านเดิม</label>
                                    <input type="password" id="password_current" name="password_current" 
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
                                            class="btn btn-warning shadow-sm">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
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
    </script>

    <?php if (!empty($success_message)): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'สำเร็จ!',
            text: '<?= htmlspecialchars($success_message) ?>',
            confirmButtonText: 'ตกลง'
        });
    </script>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'เกิดข้อผิดพลาด!',
            text: '<?= htmlspecialchars($error_message) ?>',
            confirmButtonText: 'ตกลง'
        });
    </script>
    <?php endif; ?>
</body>
</html>