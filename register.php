<?php
session_start();
// print_r($_SESSION);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>สมัครสมาชิก | เว็บไซต์ตัวอย่าง</title>
    <meta name="description" content="สมัครสมาชิกเพื่อเข้าถึงบริการและสิทธิพิเศษจากเว็บไซต์ของเราอย่างง่ายดายและปลอดภัย">

    <meta property="og:title" content="สมัครสมาชิก | เว็บไซต์ตัวอย่าง">
    <meta property="og:description" content="สมัครสมาชิกเพื่อเข้าถึงบริการและสิทธิพิเศษจากเว็บไซต์ของเรา">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://example.com/register">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --primary-blue: #2563eb;
            --light-blue: #3b82f6;
            --hover-blue: #1d4ed8;
            --text-dark: #374151;
            --text-light: #6b7280;
            --border-color: #e5e7eb;
            --bg-light: #f8fafc;
        }

        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: var(--text-dark);
            line-height: 1.6;
        }

        .main-container {
            padding-top: 4rem;
            padding-bottom: 4rem;
        }

        .form-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid var(--border-color);
            padding: 3rem;
            max-width: 480px;
            margin: 0 auto;
            transition: all 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
            transform: translateY(-2px);
        }

        .header-section {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .header-section h1 {
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 2.25rem;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
        }

        .header-section p {
            color: var(--text-light);
            font-size: 1rem;
            margin: 0;
            font-weight: 400;
        }

        .form-floating {
            margin-bottom: 1.5rem;
        }

        .form-floating>.form-control {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            height: 3.5rem;
            background: #ffffff;
            transition: all 0.3s ease;
            box-shadow: none;
        }

        .form-floating>.form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            background: #ffffff;
        }

        .form-floating>label {
            color: var(--text-light);
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .input-group-text {
            background: var(--bg-light);
            border: 2px solid var(--border-color);
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: var(--text-light);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 1rem 2rem;
            width: 100%;
            transition: all 0.3s ease;
            text-transform: none;
            letter-spacing: 0.025em;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--hover-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 15px -3px rgba(37, 99, 235, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .form-check {
            margin: 2rem 0;
            padding: 1.5rem;
            background: var(--bg-light);
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .form-check-input {
            border-radius: 6px;
            border: 2px solid var(--border-color);
            width: 1.25rem;
            height: 1.25rem;
        }

        .form-check-input:checked {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
        }

        .form-check-label {
            color: var(--text-dark);
            font-weight: 500;
            margin-left: 0.5rem;
        }

        .form-check-label a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .form-check-label a:hover {
            color: var(--hover-blue);
            text-decoration: underline;
        }



        .divider {
            margin: 2rem 0;
            text-align: center;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--border-color);
        }

        .divider span {
            background: white;
            padding: 0 1rem;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        @media (max-width: 576px) {
            .form-card {
                margin: 1rem;
                padding: 2rem 1.5rem;
            }

            .header-section h1 {
                font-size: 1.875rem;
            }
        }

        .loading-spinner {
            display: none;
        }

        .btn-primary.loading .loading-spinner {
            display: inline-block;
        }

        .btn-primary.loading .btn-text {
            display: none;
        }
    </style>
</head>

<body>
    <div class="container-fluid main-container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="form-card">
                    <div class="header-section">
                        <h1>สมัครสมาชิก</h1>
                        <p>สำหรับสมาชิก</p>
                    </div>

                    <form id="registerForm" action="./system/orther/register.php" method="post" >
                        <div class="form-floating ">
                            <input type="text"
                                class="form-control"
                                id="username"
                                name="username"
                                placeholder="ชื่อผู้ใช้"
                                required
                                autocomplete="username">
                            <label for="username">ชื่อผู้ใช้</label>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="form-floating ">
                            <input type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                placeholder="อีเมล"
                                required
                                autocomplete="email">
                            <label for="email">อีเมล</label>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="form-floating ">
                            <input type="tel"
                                class="form-control"
                                id="tel"
                                name="tel"
                                placeholder="เบอร์โทรติดต่อ"
                                maxlength="10"
                                required
                                
                                pattern="[0-9]{10}"
                                autocomplete="tel">
                            <label for="tel">เบอร์โทรติดต่อ</label>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="form-floating ">
                            <input type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                placeholder="รหัสผ่าน"
                                required
                                autocomplete="new-password"
                                minlength="8">
                            <label for="password">รหัสผ่าน</label>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="form-floating ">
                            <input type="password"
                                class="form-control"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="ยืนยันรหัสผ่าน"
                                required
                                autocomplete="new-password">
                            <label for="confirm_password">ยืนยันรหัสผ่าน</label>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                type="checkbox"
                                id="accept"
                                name="accept"
                                required>
                            <label class="form-check-label" for="accept">
                                ยอมรับ <a href="./agreement.php" target="_blank">ข้อตกลงการใช้งาน</a>
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>

                        <button type="submit" name="register" class="btn btn-primary" id="submitBtn">
                            <span class="loading-spinner spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            <span class="btn-text">
                                <i class="bi bi-person-plus me-2"></i>
                                สมัครสมาชิก
                            </span>
                        </button>
                    </form>

                    <div class="divider">
                        <span>หรือ</span>
                    </div>

                    <div class="text-center">
                        <p class="mb-0" style="color: var(--text-light);">
                            <a href="./register_shop.php" style="color: var(--primary-blue); text-decoration: none; font-weight: 600;">
                                สมัครสำหรับร้านค้า
                            </a>
                        </p>
                    </div> <br>
                    <div class="text-center">
                        <p class="mb-0" style="color: var(--text-light);">
                            มีบัญชีอยู่แล้ว?
                            <a href="./login.php" style="color: var(--primary-blue); text-decoration: none; font-weight: 600;">
                                เข้าสู่ระบบ
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script>
        // Form validation and enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registerForm');
            const submitBtn = document.getElementById('submitBtn');

            // Real-time validation
            const inputs = form.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    validateField(this);
                });

                input.addEventListener('blur', function() {
                    validateField(this);
                });
            });

            function validateField(field) {
                const value = field.value.trim();
                let isValid = true;
                let message = '';

                // Reset previous validation
                field.classList.remove('is-valid', 'is-invalid');

                if (field.hasAttribute('required') && !value) {
                    isValid = false;
                    message = 'กรุณากรอกข้อมูลในช่องนี้';
                } else if (field.type === 'email' && value) {
                    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailPattern.test(value)) {
                        isValid = false;
                        message = 'กรุณากรอกอีเมลให้ถูกต้อง';
                    }
                } else if (field.type === 'tel' && value) {
                    const phonePattern = /^[0-9]{10}$/;
                    if (!phonePattern.test(value)) {
                        isValid = false;
                        message = 'กรุณากรอกเบอร์โทร 10 หลัก';
                    }
                } else if (field.id === 'password' && value) {
                    if (value.length < 8) {
                        isValid = false;
                        message = 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร';
                    }
                } else if (field.id === 'confirm_password' && value) {
                    const password = document.getElementById('password').value;
                    if (value !== password) {
                        isValid = false;
                        message = 'รหัสผ่านไม่ตรงกัน';
                    }
                } else if (field.id === 'username' && value) {
                    if (value.length < 3) {
                        isValid = false;
                        message = 'ชื่อผู้ใช้ต้องมีอย่างน้อย 3 ตัวอักษร';
                    }
                }

            }
        });

        // JavaScript เพื่อแสดง SweetAlert2 จาก session
        document.addEventListener('DOMContentLoaded', function() {
            <?php
            // ตรวจสอบและแสดง SweetAlert2 จาก session
            // session_start();
            if (isset($_SESSION['alert'])) {
                $alert_message = $_SESSION['alert'];
                unset($_SESSION['alert']); // ลบ session alert ทันทีที่ใช้งาน

                // กำหนดข้อความและไอคอนตามค่าใน session alert
                if ($alert_message === 'success') {
                    echo "Swal.fire({
                        icon: 'success',
                        title: 'สำเร็จ!',
                        text: 'สมัครสมาชิกสำเร็จแล้ว',
                        confirmButtonText: 'ตกลง'
                    }).then(() => {
                        window.location.href = './login.php';
                    });";
                } else {
                    $errors = explode(',', $alert_message);
                    $error_html = '';
                    foreach ($errors as $error) {
                        switch ($error) {
                            case 'n_match':
                                $error_html .= 'รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน<br>';
                                break;
                            case 'invalid_email':
                                $error_html .= 'รูปแบบอีเมลไม่ถูกต้อง<br>';
                                break;
                            case 'invalid_tel':
                                $error_html .= 'รูปแบบเบอร์โทรศัพท์ไม่ถูกต้อง (ต้องมี 10 หลัก)<br>';
                                break;
                            case 'db_error':
                                $error_html .= 'เกิดข้อผิดพลาดในการเชื่อมต่อฐานข้อมูล<br>';
                                break;
                            case 'have_username':
                                $error_html .= 'ชื่อผู้ใช้นี้มีผู้ใช้งานแล้ว<br>';
                                break;
                            case 'have_tel':
                                $error_html .= 'เบอร์โทรศัพท์นี้มีผู้ใช้งานแล้ว<br>';
                                break;
                            case 'have_email':
                                $error_html .= 'อีเมลนี้มีผู้ใช้งานแล้ว<br>';
                                break;
                            case 'incomplete':
                                $error_html .= 'กรุณากรอกข้อมูลให้ครบถ้วนและยอมรับข้อตกลง<br>';
                                break;
                            case 'unsuccess':
                                $error_html .= 'ไม่สามารถสมัครสมาชิกได้ โปรดลองอีกครั้ง<br>';
                                break;
                            default:
                                $error_html .= 'เกิดข้อผิดพลาดที่ไม่ทราบสาเหตุ<br>';
                                break;
                        }
                    }
                    echo "Swal.fire({
                        icon: 'error',
                        title: 'ข้อผิดพลาด!',
                        html: '" . $error_html . "',
                        confirmButtonText: 'ตกลง'
                    });";
                }
            }
            ?>
        });
    </script>
</body>
</html>