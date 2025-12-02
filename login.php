<?php
session_start();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>เข้าสู่ระบบ | เว็บไซต์ตัวอย่าง</title>
    <meta name="description" content="เข้าสู่ระบบเพื่อเข้าถึงบริการและสิทธิพิเศษของเรา">
    
    <meta property="og:title" content="เข้าสู่ระบบ | เว็บไซต์ตัวอย่าง">
    <meta property="og:description" content="เข้าสู่ระบบเพื่อเข้าถึงบริการและสิทธิพิเศษของเรา">
    <meta property="og:type" content="website">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.min.css">
    
    <style>
        :root {
            --primary-blue: #2563eb;
            --light-blue: #3b82f6;
            --hover-blue: #1d4ed8;
            --text-dark: #374151;
            --text-light: #6b7280;
            --border-color: #e5e7eb;
            --bg-light: #f8fafc;
            --success-green: #10b981;
            --warning-yellow: #f59e0b;
        }
        
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: var(--text-dark);
            line-height: 1.6;
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }
        
        .login-container {
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 25px -8px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            padding: 3rem 2.5rem;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }
        
        .login-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.15);
        }
        
        .header-section {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        
        .welcome-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2rem;
            box-shadow: 0 8px 16px -4px rgba(37, 99, 235, 0.3);
        }
        
        .header-section h3 {
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 2rem;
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
            position: relative;
        }
        
        .form-floating > .form-control {
            border: 2px solid var(--border-color);
            border-radius: 14px;
            font-size: 1rem;
            height: 3.75rem;
            background: #ffffff;
            transition: all 0.3s ease;
            box-shadow: none;
            padding-left: 1.5rem;
        }
        
        .form-floating > .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            background: #ffffff;
            transform: translateY(-1px);
        }
        
        .form-floating > label {
            color: var(--text-light);
            font-weight: 500;
            font-size: 0.95rem;
            padding-left: 1.5rem;
        }
        
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
            color: var(--primary-blue);
            font-weight: 600;
        }
        
        .input-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 1.1rem;
            z-index: 3;
            transition: color 0.3s ease;
        }
        
        .form-floating:focus-within .input-icon {
            color: var(--primary-blue);
        }
        
        .btn-login {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            border: none;
            border-radius: 14px;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 1.125rem 2rem;
            width: 100%;
            transition: all 0.3s ease;
            color: white;
            position: relative;
            overflow: hidden;
            text-transform: none;
            letter-spacing: 0.025em;
        }
        
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-login:hover::before {
            left: 100%;
        }
        
        .btn-login:hover {
            background: linear-gradient(135deg, var(--hover-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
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
            background: linear-gradient(90deg, transparent, var(--border-color), transparent);
        }
        
        .divider span {
            background: white;
            padding: 0 1.5rem;
            color: var(--text-light);
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .register-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .register-link p {
            color: var(--text-light);
            margin: 0;
            font-size: 0.95rem;
        }
        
        .register-link a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .register-link a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 0;
            background: var(--primary-blue);
            transition: width 0.3s ease;
        }
        
        .register-link a:hover {
            color: var(--hover-blue);
            transform: translateY(-1px);
        }
        
        .register-link a:hover::after {
            width: 100%;
        }
        
        .forgot-password {
            text-align: center;
            margin-top: 1rem;
        }
        
        .forgot-password a {
            color: var(--text-light);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .forgot-password a:hover {
            color: var(--primary-blue);
        }
        
        .loading-spinner {
            display: none;
        }
        
        .btn-login.loading .loading-spinner {
            display: inline-block;
        }
        
        .btn-login.loading .btn-text {
            display: none;
        }
        
        .remember-me {
            margin-bottom: 1.5rem;
            padding: 1rem;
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
            font-size: 0.95rem;
        }
        
        @media (max-width: 576px) {
            body {
                padding: 1rem;
            }
            
            .login-card {
                padding: 2rem 1.5rem;
            }
            
            .header-section h3 {
                font-size: 1.75rem;
            }
            
            .welcome-icon {
                width: 70px;
                height: 70px;
                font-size: 1.75rem;
            }
        }
        
        /* Animation for form validation */
        .shake {
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        /* Success animation */
        .success {
            animation: success 0.6s ease-in-out;
        }
        
        @keyframes success {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="login-container">
                    <div class="login-card">
                        <div class="header-section">
                            <h3>เข้าสู่ระบบ</h3>
                            <p>ยินดีต้อนรับ</p>
                        </div>
                        
                        <form id="loginForm" action="./system/orther/login.php" method="post" novalidate>
                            <div class="form-floating">
                       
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
                            
                            <div class="form-floating">
          
                                <input type="password" 
                                       class="form-control" 
                                       id="password" 
                                       name="password" 
                                       placeholder="รหัสผ่าน"
                                       required 
                                       autocomplete="current-password">
                                <label for="password">รหัสผ่าน</label>
                                <div class="invalid-feedback"></div>
                            </div>
                            
                            <button type="submit" name="login" class="btn btn-login" id="loginBtn">
                                <span class="loading-spinner spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                <span class="btn-text">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>
                                    เข้าสู่ระบบ
                                </span>
                            </button>
                            
                            <div class="forgot-password">
                                <a href="./reset.php">ลืมรหัสผ่าน?</a>
                            </div>
                        </form>
                        
                        <div class="divider">
                            <span>หรือ</span>
                        </div>
                        
                        <div class="register-link">
                            <p>
                                ยังไม่มีบัญชี? 
                                <a href="./register.php">
                                    สมัครบัญชี
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('loginForm');
            const loginBtn = document.getElementById('loginBtn');
            const loginCard = document.querySelector('.login-card');
            
            // Client-side form validation
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const inputs = form.querySelectorAll('input[required]');
                
                inputs.forEach(input => {
                    if (!validateField(input)) {
                        isValid = false;
                    }
                });
                
                if (!isValid) {
                    e.preventDefault(); // Stop form submission if invalid
                    loginCard.classList.add('shake');
                    setTimeout(() => {
                        loginCard.classList.remove('shake');
                    }, 500);
                }
            });
            
            const inputs = form.querySelectorAll('input[required]');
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
                
                field.classList.remove('is-valid', 'is-invalid');
                
                if (field.hasAttribute('required') && !value) {
                    isValid = false;
                    message = field.id === 'username' ? 'กรุณากรอกชื่อผู้ใช้' : 'กรุณากรอกรหัสผ่าน';
                } else if (field.id === 'username' && value && value.length < 3) {
                    isValid = false;
                    message = 'ชื่อผู้ใช้ต้องมีอย่างน้อย 3 ตัวอักษร';
                } else if (field.id === 'password' && value && value.length < 8) {
                    isValid = false;
                    message = 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร';
                }
                
                if (isValid && value) {
                    field.classList.add('is-valid');
                } else if (!isValid) {
                    field.classList.add('is-invalid');
                    const feedback = field.parentNode.querySelector('.invalid-feedback');
                    if (feedback) feedback.textContent = message;
                }
                
                return isValid;
            }
            
        });
    </script>
    
    <?php
    if (isset($_SESSION['alert'])) {
        $alertType = $_SESSION['alert'];
        $title = '';
        $text = '';
        $icon = '';
        $confirmText = 'ตกลง';
        
        switch ($alertType) {
            case 'unsuccess':
                $title = 'เข้าสู่ระบบไม่สำเร็จ';
                $text = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
                $icon = 'error';
                break;
            case 'banned':
                $title = 'บัญชีของคุณถูกระงับ';
                $text = 'ไม่สามารถเข้าสู่ระบบได้ กรุณาติดต่อผู้ดูแลระบบ';
                $icon = 'warning';
                break;
            case 'wait':
                $title = 'บัญชีอยู่ในระหว่างการอนุมัติ';
                $text = 'โปรดรอการตรวจสอบจากผู้ดูแลระบบ';
                $icon = 'info';
                break;
            default:
                $title = 'เกิดข้อผิดพลาด';
                $text = 'ไม่สามารถดำเนินการได้';
                $icon = 'error';
                break;
        }
        
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: '{$title}',
                    text: '{$text}',
                    icon: '{$icon}',
                    confirmButtonText: '{$confirmText}',
                    customClass: {
                        popup: 'login-alert',
                    },
                });
            });
        </script>";
        
        unset($_SESSION['alert']); // Clear the session variable after displaying the alert
    }
    ?>

</body>
</html>