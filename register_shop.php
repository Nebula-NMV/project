<?php session_start();
 ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>สมัครบัญชีร้านค้า | e-Marketplace</title>
    <meta name="description" content="สร้างบัญชีร้านค้าเพื่อขายสินค้าบนแพลตฟอร์ม e-Marketplace พร้อมระบบยืนยันตัวตนและเอกสารครบถ้วน">

    <meta property="og:title" content="สมัครบัญชีร้านค้า | e-Marketplace">
    <meta property="og:description" content="สร้างบัญชีร้านค้าเพื่อขายสินค้าบนแพลตฟอร์ม e-Marketplace">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://example.com/register_shop">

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
            max-width: 800px;
            margin: 0 auto;
            transition: all 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
            transform: translateY(-2px);
        }

        .header-section {
            text-align: center;
            margin-bottom: 3rem;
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

        .section-divider {
            border-top: 1px solid var(--border-color);
            margin: 2.5rem 0;
            padding-top: 2rem;
        }

        .section-title {
            color: var(--primary-blue);
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-floating {
            margin-bottom: 1.5rem;
        }

        .form-floating>.form-control,
        .form-floating>.form-select {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            height: 3.5rem;
            background: #ffffff;
            transition: all 0.3s ease;
            box-shadow: none;
        }

        .form-floating>.form-control:focus,
        .form-floating>.form-select:focus {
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
        .form-floating>.form-control:not(:placeholder-shown)~label,
        .form-floating>.form-select:focus~label,
        .form-floating>.form-select:not([value=""])~label {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .file-upload-wrapper {
            position: relative;
            border: 2px dashed var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            background: var(--bg-light);
            margin-bottom: 1.5rem;
        }

        .file-upload-wrapper:hover {
            border-color: var(--primary-blue);
            background: #eff6ff;
        }

        .file-upload-wrapper input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-upload-content {
            color: var(--text-light);
            pointer-events: none;
        }

        .file-upload-content i {
            font-size: 2rem;
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
            display: block;
        }

        .file-selected {
            border-color: #10b981 !important;
            background: #ecfdf5 !important;
        }

        .file-selected .file-upload-content {
            color: #065f46;
        }

        .file-selected i {
            color: #10b981 !important;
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

        .navigation-links {
            margin-top: 1rem;
            padding-top: 1rem;
            text-align: center;
        }

        .navigation-links a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            margin: 0 1rem;
            transition: color 0.3s ease;
        }

        .navigation-links a:hover {
            color: var(--hover-blue);
            text-decoration: underline;
        }

        .divider {
            margin: 1.5rem 0;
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

        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        @media (max-width: 768px) {
            .form-card {
                margin: 1rem;
                padding: 2rem 1.5rem;
            }

            .header-section h1 {
                font-size: 1.875rem;
            }

            .navigation-links a {
                display: block;
                margin: 0.5rem 0;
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
                        <h1><i class="bi bi-shop me-2"></i>สร้างบัญชีร้านค้า</h1>
                        <p>เริ่มต้นขายสินค้าออนไลน์กับเราวันนี้</p>
                    </div>

                    <form id="registerForm" action="./system/orther/register_shop.php" method="post" enctype="multipart/form-data">
                        
                        <div class="section-title">
                            <i class="bi bi-person-circle"></i>
                            ข้อมูลบัญชี
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="username" name="username" placeholder="ชื่อผู้ใช้" maxlength="255" required autocomplete="username">
                                    <label for="username">ชื่อผู้ใช้</label>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="อีเมล" maxlength="255" required autocomplete="email">
                                    <label for="email">อีเมล</label>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password" class="form-control" id="password" name="password" placeholder="รหัสผ่าน" minlength="5" maxlength="255" required autocomplete="new-password">
                                    <label for="password">รหัสผ่าน</label>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password" class="form-control" id="confirm" name="confirm" placeholder="ยืนยันรหัสผ่าน" minlength="5" maxlength="255" required autocomplete="new-password">
                                    <label for="confirm">ยืนยันรหัสผ่าน</label>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="section-divider">
                            <div class="section-title">
                                <i class="bi bi-person-vcard"></i>
                                ข้อมูลส่วนตัว
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="first_name" name="first_name" placeholder="ชื่อจริง" minlength="3" maxlength="255" required>
                                        <label for="first_name">ชื่อจริง (ไม่ต้องใส่คำนำหน้า)</label>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="last_name" name="last_name" placeholder="นามสกุล" minlength="3" maxlength="255" required>
                                        <label for="last_name">นามสกุล</label>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="tel" name="tel" placeholder="เบอร์โทรติดต่อ" minlength="10" maxlength="10" required pattern="[0-9]{10}" title="กรุณากรอกเบอร์โทร 10 หลัก" autocomplete="tel">
                                        <label for="tel">เบอร์โทรติดต่อ</label>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="national_id_card" name="national_id_card" placeholder="รหัสบัตรประชาชน" minlength="13" maxlength="13" pattern="\d{13}" required>
                                        <label for="national_id_card">รหัสบัตรประชาชน 13 หลัก</label>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="section-divider">
                            <div class="section-title">
                                <i class="bi bi-shop-window"></i>
                                ข้อมูลร้านค้า
                            </div>

                            <div class="form-floating">
                                <input type="text" class="form-control" id="shop_name" name="shop_name" placeholder="ชื่อร้าน" minlength="3" maxlength="255" required>
                                <label for="shop_name">ชื่อร้าน</label>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="section-divider">
                            <div class="section-title">
                                <i class="bi bi-bank"></i>
                                ข้อมูลธนาคาร
                            </div>

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="book_bank_id" name="book_bank_id" placeholder="เลขที่บัญชีธนาคาร" minlength="10" maxlength="15" required>
                                        <label for="book_bank_id">เลขที่บัญชีธนาคาร</label>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <select class="form-select" id="bank_name" name="bank_name" required>
                                            <option value="">-- เลือกธนาคาร --</option>
                                            <option value="bangkok_bank">ธนาคารกรุงเทพ</option>
                                            <option value="kasikornbank">ธนาคารกสิกรไทย</option>
                                            <option value="krung_thai_bank">ธนาคารกรุงไทย</option>
                                            <option value="tmbthanachart_bank">ธนาคารทหารไทยธนชาต</option>
                                            <option value="siam_commercial_bank">ธนาคารไทยพาณิชย์</option>
                                            <option value="bank_of_ayudhya">ธนาคารกรุงศรีอยุธยา</option>
                                            <option value="kiatnakin_bank">ธนาคารเกียรตินาคิน</option>
                                            <option value="cimb_thai_bank">ธนาคารซีไอเอ็มบีไทย</option>
                                            <option value="tisco_bank">ธนาคารทิสโก้</option>
                                            <option value="united_overseas_bank">ธนาคารยูโอบี</option>
                                            <option value="standard_chartered_bank">ธนาคารสแตนดาร์ดชาร์เตอร์ด (ไทย)</option>
                                            <option value="thai_credit_retail_bank">ธนาคารไทยเครดิตเพื่อรายย่อย</option>
                                            <option value="land_and_houses_bank">ธนาคารแลนด์ แอนด์ เฮาส์</option>
                                            <option value="icbc">ธนาคารไอซีบีซี (ไทย)</option>
                                            <option value="thai_sme_development_bank">ธนาคารพัฒนาวิสาหกิจขนาดกลางและขนาดย่อมแห่งประเทศไทย</option>
                                            <option value="bank_for_agriculture_and_agricultural_cooperatives">ธนาคารเพื่อการเกษตรและสหกรณ์การเกษตร</option>
                                            <option value="government_savings_bank">ธนาคารออมสิน</option>
                                            <option value="government_housing_bank">ธนาคารอาคารสงเคราะห์</option>
                                            <option value="islamic_bank_of_thailand">ธนาคารอิสลามแห่งประเทศไทย</option>
                                            <option value="bank_of_china">ธนาคารแห่งประเทศจีน</option>
                                            <option value="sumitomo_mitsui_trust_bank">ธนาคารซูมิโตโม มิตซุย ทรัสต์ (ไทย)</option>
                                            <option value="the_hongkong_and_shanghai_banking_corporation_limited">ธนาคารฮ่องกงและเซี้ยงไฮ้แบงกิ้งคอร์ปอเรชั่น จำกัด</option>
                                        </select>
                                        <label for="bank_name">ธนาคาร</label>
                                        <div class="invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="section-divider">
                            <div class="section-title">
                                <i class="bi bi-cloud-upload"></i>
                                อัปโหลดเอกสาร
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label" style="color: var(--text-dark); font-weight: 500; margin-bottom: 0.5rem;">รูปบัตรประชาชน</label>
                                    <div class="file-upload-wrapper" onclick="document.getElementById('national_card').click()">
                                        <div class="file-upload-content">
                                            <i class="bi bi-card-text"></i>
                                            <div>คลิกเพื่อเลือกไฟล์</div>
                                            <small>JPG, JPEG, PNG</small>
                                        </div>
                                        <input type="file" id="national_card" name="national_card" accept=".jpg, .jpeg, .png" style="display: none;" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" style="color: var(--text-dark); font-weight: 500; margin-bottom: 0.5rem;">รูปสมุดบัญชีธนาคาร</label>
                                    <div class="file-upload-wrapper" onclick="document.getElementById('book_bank').click()">
                                        <div class="file-upload-content">
                                            <i class="bi bi-journal-bookmark"></i>
                                            <div>คลิกเพื่อเลือกไฟล์</div>
                                            <small>JPG, JPEG, PNG</small>
                                        </div>
                                        <input type="file" id="book_bank" name="book_bank" accept=".jpg, .jpeg, .png" style="display: none;" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" style="color: var(--text-dark); font-weight: 500; margin-bottom: 0.5rem;">รูปยืนยันตัวตน</label>
                                    <div class="file-upload-wrapper" onclick="document.getElementById('user_verification').click()">
                                        <div class="file-upload-content">
                                            <i class="bi bi-camera"></i>
                                            <div>คลิกเพื่อเลือกไฟล์</div>
                                            <small>JPG, JPEG, PNG</small>
                                        </div>
                                        <input type="file" id="user_verification" name="user_verification" accept=".jpg, .jpeg, .png" style="display: none;" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="accept" name="accept" required>
                            <label class="form-check-label" for="accept">
                                ยอมรับ <a href="./agreement_shop.php" target="_blank">ข้อตกลงและเงื่อนไขการใช้งาน</a>
                            </label>
                            <div class="invalid-feedback"></div>
                        </div>

                        <button type="submit" name="register_shop" class="btn btn-primary" id="submitBtn">
                            <span class="loading-spinner spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            <span class="btn-text">
                                <i class="bi bi-shop me-2"></i>
                                สมัครบัญชีร้านค้า
                            </span>
                        </button>
                    </form>

                    <div class="divider">
                        <span>หรือ</span>
                    </div>

                    <div class="navigation-links">
                        <a href="./register.php">
                            <i class="bi bi-person me-1"></i>สมัครทั่วไป
                        </a>
                        <a href="./login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i>มีบัญชีอยู่แล้ว
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

    <script>
    // ตรวจสอบสถานะการแจ้งเตือนจาก PHP Session
    <?php if (isset($_SESSION['alert'])) { ?>
        const alertStatus = '<?php echo $_SESSION['alert']; ?>';
        let icon;
        let title;
        let text;

        // กำหนดข้อความและไอคอนตามสถานะที่ได้รับ
        switch (alertStatus) {
            case 'success':
                icon = 'success';
                title = 'สมัครสมาชิกสำเร็จ!';
                text = 'การลงทะเบียนร้านค้าของคุณเสร็จสมบูรณ์แล้ว';
                break;
            case 'n_match':
                icon = 'error';
                title = 'รหัสผ่านไม่ตรงกัน';
                text = 'กรุณาตรวจสอบการยืนยันรหัสผ่านอีกครั้ง';
                break;
            case 'unsuccess':
                icon = 'error';
                title = 'เกิดข้อผิดพลาด!';
                text = 'ไม่สามารถลงทะเบียนได้ในขณะนี้ กรุณาลองใหม่อีกครั้ง';
                break;
            case 'upload_fail':
                icon = 'error';
                title = 'อัปโหลดไฟล์ไม่สำเร็จ!';
                text = 'เกิดข้อผิดพลาดในการอัปโหลดไฟล์ กรุณาลองใหม่อีกครั้ง';
                break;
            case 'n_file_type':
                icon = 'warning';
                title = 'ชนิดไฟล์ไม่ถูกต้อง!';
                text = 'อนุญาตเฉพาะไฟล์รูปภาพ (jpg, jpeg, png, gif) เท่านั้น';
                break;
            default:
                icon = 'info';
                title = 'แจ้งเตือน';
                text = 'มีบางอย่างเกิดขึ้น';
                break;
        }

        // แสดง SweetAlert2
        Swal.fire({
            icon: icon,
            title: title,
            text: text,
            showConfirmButton: false,
            timer: 3000
        });

        // ลบ Session alert ทิ้ง เพื่อไม่ให้แสดงซ้ำ
        <?php unset($_SESSION['alert']); ?>
    <?php } ?>

    // โค้ด validation เดิม (รหัสผ่านไม่ตรงกัน)
    const form = document.querySelector('form');
    const password = document.getElementById('password');
    const confirm = document.getElementById('confirm');
    const submitBtn = document.getElementById('submit-btn');

    // Form submit
    form.addEventListener('submit', function(e) {
        // Basic password match validation
        if (password.value !== confirm.value) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'รหัสผ่านไม่ตรงกัน',
                text: 'รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน'
            });
            return;
        }

        // Show loading spinner
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;
    });

    // Remove custom validity on input change
    const passwordFields = [password, confirm];
    passwordFields.forEach(field => {
        field.addEventListener('input', () => {
            field.setCustomValidity('');
        });
    });

    // File upload event listener
    document.querySelectorAll('.file-upload-wrapper').forEach(wrapper => {
        const input = wrapper.querySelector('input[type="file"]');
        const fileContentDiv = wrapper.querySelector('.file-content');

        input.addEventListener('change', function() {
            if (this.files.length > 0) {
                wrapper.classList.add('file-selected');
                fileContentDiv.textContent = this.files[0].name;
            } else {
                wrapper.classList.remove('file-selected');
                fileContentDiv.textContent = 'คลิกเพื่อเลือกไฟล์';
            }
        });
    });
</script>
</body>
</html>