<?php
// PHP session start (optional, for some state management)
session_start();
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รีเซ็ตรหัสผ่าน | เว็บไซต์ตัวอย่าง</title>
    <meta name="description" content="รีเซ็ตรหัสผ่านของคุณโดยใช้รหัส OTP ที่จะถูกส่งไปยังอีเมลที่ลงทะเบียนไว้">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        .loading-spinner {
            display: none;
        }

        .btn-primary.loading .loading-spinner {
            display: inline-block;
        }

        .btn-primary.loading .btn-text {
            display: none;
        }

        .alert-container {
            margin-top: -1rem;
            margin-bottom: 1.5rem;
        }

        .divider {
            text-align: center;
            margin-top: 1.5rem;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .divider span {
            background: white;
            padding: 0 1rem;
            position: relative;
            z-index: 1;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--border-color);
            z-index: 0;
        }
    </style>
</head>

<body>
    <div class="container-fluid main-container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="form-card">
                    <div class="header-section">
                        <h1>รีเซ็ตรหัสผ่าน</h1>
                        <p>กรุณากรอกอีเมลเพื่อเริ่มกระบวนการ</p>
                    </div>

                    <form id="requestForm" method="post">
                        <div class="form-floating">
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
                        <button type="submit" name="request_otp" class="btn btn-primary" id="requestBtn">
                            <span class="loading-spinner spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            <span class="btn-text">
                                <i class="bi bi-envelope-fill me-2"></i>
                                ขอรหัส OTP
                            </span>
                        </button>
                    </form>

                    <form id="resetForm" method="post" style="display: none;">
                        <input type="hidden" id="hidden_email" name="email">

                        <div class="alert alert-info text-center" role="alert">
                            รหัส OTP ถูกส่งไปที่อีเมลของคุณแล้ว!
                        </div>

                        <div class="form-floating">
                            <input type="text"
                                class="form-control"
                                id="otp"
                                name="otp"
                                placeholder="รหัส OTP"
                                required
                                maxlength="6">
                            <label for="otp">รหัส OTP</label>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="form-floating">
                            <input type="password"
                                class="form-control"
                                id="new_password"
                                name="new_password"
                                placeholder="รหัสผ่านใหม่"
                                required
                                minlength="8">
                            <label for="new_password">รหัสผ่านใหม่</label>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="form-floating">
                            <input type="password"
                                class="form-control"
                                id="confirm_new_password"
                                name="confirm_new_password"
                                placeholder="ยืนยันรหัสผ่านใหม่"
                                required>
                            <label for="confirm_new_password">ยืนยันรหัสผ่านใหม่</label>
                            <div class="invalid-feedback"></div>
                        </div>

                        <button type="submit" name="reset_password" class="btn btn-primary" id="resetBtn">
                            <span class="loading-spinner spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            <span class="btn-text">
                                <i class="bi bi-key-fill me-2"></i>
                                เปลี่ยนรหัสผ่าน
                            </span>
                        </button>
                    </form>
                    
                    <div class="divider">
                        <span>หรือ</span>
                    </div>

                    <div class="text-center">
                        <p class="mb-0" style="color: var(--text-light);">
                            กลับไปหน้า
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const resetForm = document.getElementById('resetForm');
            const emailInput = document.getElementById('email');
            const newPasswordInput = document.getElementById('new_password');
            const otpInput = document.getElementById('otp');
            const resetBtn = document.getElementById('resetBtn');

            function validateEmail() {
                if (emailInput.value.length === 0) {
                    emailInput.classList.add('is-invalid');
                    emailInput.parentNode.querySelector('.invalid-feedback').textContent = 'กรุณากรอกอีเมล';
                    return false;
                }
                const emailPattern = /^[^s@]+@[^s@]+.[^s@]+$/;
                if (!emailPattern.test(emailInput.value)) {
                    emailInput.classList.add('is-invalid');
                    emailInput.parentNode.querySelector('.invalid-feedback').textContent = 'กรุณากรอกอีเมลให้ถูกต้อง';
                    return false;
                }
                emailInput.classList.remove('is-invalid');
                return true;
            }

            function validateNewPassword() {
                if (newPasswordInput.value.length < 8) {
                    newPasswordInput.classList.add('is-invalid');
                    newPasswordInput.parentNode.querySelector('.invalid-feedback').textContent = 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร';
                    return false;
                }
                newPasswordInput.classList.remove('is-invalid');
                return true;
            }

            // Function to validate OTP field
            function validateOtp() {
                if (otpInput.value.length !== 6 || isNaN(otpInput.value)) {
                    otpInput.classList.add('is-invalid');
                    otpInput.parentNode.querySelector('.invalid-feedback').textContent = 'กรุณากรอกรหัส OTP 6 หลัก';
                    return false;
                }
                otpInput.classList.remove('is-invalid');
                return true;
            }

            function validateAllFields() {
                return validateEmail() && validateNewPassword() && validateOtp();
            }

            // Handle OTP request
            document.getElementById('requestOtpBtn').addEventListener('click', function() {
                if (validateEmail()) {
                    fetch('reset_password_handler.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ action: 'request_otp', email: emailInput.value })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'ส่งรหัส OTP แล้ว',
                                text: data.message,
                                confirmButtonText: 'ตกลง'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'เกิดข้อผิดพลาด',
                                text: data.message,
                                confirmButtonText: 'ตกลง'
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'เกิดข้อผิดพลาด',
                            text: 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้',
                            confirmButtonText: 'ตกลง'
                        });
                        console.error('Error:', error);
                    });
                }
            });

            // Handle form submission for password reset
            resetForm.addEventListener('submit', function(e) {
                e.preventDefault();
                if (!validateAllFields()) {
                    return;
                }

                resetBtn.classList.add('loading');
                resetBtn.disabled = true;

                const formData = new FormData(this);
                const data = {
                    action: 'reset_password',
                    email: formData.get('email'),
                    otp: formData.get('otp'),
                    new_password: formData.get('new_password')
                };

                fetch('reset_password_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data),
                })
                .then(response => response.json())
                .then(response => {
                    resetBtn.classList.remove('loading');
                    resetBtn.disabled = false;

                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'สำเร็จ!',
                            text: response.message,
                            confirmButtonText: 'ตกลง'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = './login.php';
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'เกิดข้อผิดพลาด',
                            text: response.message,
                            confirmButtonText: 'ตกลง'
                        });

                        if (response.field === 'otp') {
                            otpInput.classList.add('is-invalid');
                            otpInput.parentNode.querySelector('.invalid-feedback').textContent = response.message;
                        } else if (response.field === 'password') {
                            newPasswordInput.classList.add('is-invalid');
                            newPasswordInput.parentNode.querySelector('.invalid-feedback').textContent = response.message;
                        } else {
                            // กรณีเกิดข้อผิดพลาดอื่น ๆ ที่ไม่ระบุ field
                            // สามารถจัดการเพิ่มเติมได้ที่นี่
                        }
                    }
                })
                .catch(error => {
                    resetBtn.classList.remove('loading');
                    resetBtn.disabled = false;
                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้',
                        confirmButtonText: 'ตกลง'
                    });
                    console.error('Error:', error);
                });
            });

            // Add blur event listener for validation
            const inputsToValidate = [emailInput, newPasswordInput, otpInput];
            inputsToValidate.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.id === 'email') validateEmail();
                    if (this.id === 'new_password') validateNewPassword();
                    if (this.id === 'otp') validateOtp();
                });
                input.addEventListener('input', function() {
                    if (this.id === 'email' && this.classList.contains('is-invalid')) validateEmail();
                    if (this.id === 'new_password' && this.classList.contains('is-invalid')) validateNewPassword();
                    if (this.id === 'otp' && this.classList.contains('is-invalid')) validateOtp();
                });
            });
        });
    </script>
</body>

</html>