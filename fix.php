<?php
session_start();
require __DIR__ . '/system/connect.php';
// $user_id = $connect->real_escape_string($_SESSION['user_id']);
// $user_id = 4;
// $sql = "SELECT * FROM shop INNER JOIN member ON member.user_id = shop.user_id WHERE user_id = '$user_id' ";
// $result = $connect->query($sql);
// $row = $result->fetch_assoc()
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <title>แก้ไขข้อมูลร้านค้า | e-Marketplace</title>
    <meta name="description" content="แก้ไขข้อมูลร้านค้าและอัปเดตเอกสารยืนยันตัวตนของคุณ">

    <!-- Open Graph -->
    <meta property="og:title" content="แก้ไขข้อมูลร้านค้า | e-Marketplace">
    <meta property="og:description" content="แก้ไขข้อมูลร้านค้าและอัปเดตเอกสารยืนยันตัวตนของคุณ">
    <meta property="og:type" content="website">

    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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

        .current-value {
            background: #f1f5f9;
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .current-value strong {
            color: var(--text-dark);
        }
    </style>
</head>

<body>
    <div class="container-fluid main-container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="form-card">
                    <!-- Header Section -->
                    <div class="header-section">
                        <h1><i class="bi bi-pencil-square me-2"></i>แก้ไขข้อมูลร้านค้า</h1>
                        <p>อัปเดตข้อมูลและเอกสารของร้านค้าของคุณ</p>
                    </div>

                    <!-- Edit Form -->
                    <form id="editForm" action="./system/register.php" method="post" enctype="multipart/form-data">
                        
                        <!-- Account Information Section -->
                        <div class="section-title">
                            <i class="bi bi-person-circle"></i>
                            ข้อมูลบัญชี
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="username" name="username" placeholder="ชื่อผู้ใช้" maxlength="255" required value="<?= !empty($row['username']) ? htmlspecialchars($row['username']) : '' ?>">
                                    <label for="username">ชื่อผู้ใช้</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="อีเมล" maxlength="255" required value="<?= !empty($row['email']) ? htmlspecialchars($row['email']) : '' ?>">
                                    <label for="email">อีเมล</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-floating">
                            <input type="tel" class="form-control" id="tel" name="tel" placeholder="เบอร์โทรติดต่อ" minlength="10" maxlength="10" required pattern="[0-9]{10}" title="กรุณากรอกเบอร์โทร 10 หลัก" value="<?= !empty($row['tel']) ? htmlspecialchars($row['tel']) : '' ?>">
                            <label for="tel">เบอร์โทรติดต่อ</label>
                        </div>

                        <!-- Shop Information Section -->
                        <div class="section-divider">
                            <div class="section-title">
                                <i class="bi bi-shop-window"></i>
                                ข้อมูลร้านค้า
                            </div>

                            <div class="form-floating">
                                <input type="text" class="form-control" id="shop_name" name="shop_name" placeholder="ชื่อร้าน" minlength="3" maxlength="255" required value="<?= !empty($row['shop_name']) ? htmlspecialchars($row['shop_name']) : '' ?>">
                                <label for="shop_name">ชื่อร้าน</label>
                            </div>
                        </div>

                        <!-- Personal Information Section -->
                        <div class="section-divider">
                            <div class="section-title">
                                <i class="bi bi-person-vcard"></i>
                                ข้อมูลส่วนตัว
                            </div>

                            <div class="form-floating">
                                <input type="text" class="form-control" id="national_id_card" name="national_id_card" placeholder="รหัสบัตรประชาชน" minlength="13" maxlength="13" pattern="\d{13}" required value="<?= !empty($row['national_id_card']) ? htmlspecialchars($row['national_id_card']) : '' ?>">
                                <label for="national_id_card">รหัสบัตรประชาชน 13 หลัก</label>
                            </div>
                        </div>

                        <!-- Banking Information Section -->
                        <div class="section-divider">
                            <div class="section-title">
                                <i class="bi bi-bank"></i>
                                ข้อมูลธนาคาร
                            </div>

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="book_bank_id" name="book_bank_id" placeholder="เลขที่บัญชีธนาคาร" minlength="10" maxlength="15" required value="<?= !empty($row['book_bank_id']) ? htmlspecialchars($row['book_bank_id']) : '' ?>">
                                        <label for="book_bank_id">เลขที่บัญชีธนาคาร</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <select class="form-select" id="bank_name" name="bank_name" required>
                                            <option value="">-- เลือกธนาคาร --</option>
                                            <option value="bangkok_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'bangkok_bank' ? 'selected' : '' ?>>ธนาคารกรุงเทพ</option>
                                            <option value="kasikornbank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'kasikornbank' ? 'selected' : '' ?>>ธนาคารกสิกรไทย</option>
                                            <option value="krung_thai_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'krung_thai_bank' ? 'selected' : '' ?>>ธนาคารกรุงไทย</option>
                                            <option value="tmbthanachart_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'tmbthanachart_bank' ? 'selected' : '' ?>>ธนาคารทหารไทยธนชาต</option>
                                            <option value="siam_commercial_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'siam_commercial_bank' ? 'selected' : '' ?>>ธนาคารไทยพาณิชย์</option>
                                            <option value="bank_of_ayudhya" <?= !empty($row['bank_name']) && $row['bank_name'] == 'bank_of_ayudhya' ? 'selected' : '' ?>>ธนาคารกรุงศรีอยุธยา</option>
                                            <option value="kiatnakin_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'kiatnakin_bank' ? 'selected' : '' ?>>ธนาคารเกียรตินาคิน</option>
                                            <option value="cimb_thai_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'cimb_thai_bank' ? 'selected' : '' ?>>ธนาคารซีไอเอ็มบีไทย</option>
                                            <option value="tisco_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'tisco_bank' ? 'selected' : '' ?>>ธนาคารทิสโก้</option>
                                            <option value="united_overseas_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'united_overseas_bank' ? 'selected' : '' ?>>ธนาคารยูโอบี</option>
                                            <option value="standard_chartered_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'standard_chartered_bank' ? 'selected' : '' ?>>ธนาคารสแตนดาร์ดชาร์เตอร์ด (ไทย)</option>
                                            <option value="thai_credit_retail_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'thai_credit_retail_bank' ? 'selected' : '' ?>>ธนาคารไทยเครดิตเพื่อรายย่อย</option>
                                            <option value="land_and_houses_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'land_and_houses_bank' ? 'selected' : '' ?>>ธนาคารแลนด์ แอนด์ เฮาส์</option>
                                            <option value="icbc" <?= !empty($row['bank_name']) && $row['bank_name'] == 'icbc' ? 'selected' : '' ?>>ธนาคารไอซีบีซี (ไทย)</option>
                                            <option value="thai_sme_development_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'thai_sme_development_bank' ? 'selected' : '' ?>>ธนาคารพัฒนาวิสาหกิจขนาดกลางและขนาดย่อมแห่งประเทศไทย</option>
                                            <option value="bank_for_agriculture_and_agricultural_cooperatives" <?= !empty($row['bank_name']) && $row['bank_name'] == 'bank_for_agriculture_and_agricultural_cooperatives' ? 'selected' : '' ?>>ธนาคารเพื่อการเกษตรและสหกรณ์การเกษตร</option>
                                            <option value="government_savings_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'government_savings_bank' ? 'selected' : '' ?>>ธนาคารออมสิน</option>
                                            <option value="government_housing_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'government_housing_bank' ? 'selected' : '' ?>>ธนาคารอาคารสงเคราะห์</option>
                                            <option value="islamic_bank_of_thailand" <?= !empty($row['bank_name']) && $row['bank_name'] == 'islamic_bank_of_thailand' ? 'selected' : '' ?>>ธนาคารอิสลามแห่งประเทศไทย</option>
                                            <option value="bank_of_china" <?= !empty($row['bank_name']) && $row['bank_name'] == 'bank_of_china' ? 'selected' : '' ?>>ธนาคารแห่งประเทศจีน</option>
                                            <option value="sumitomo_mitsui_trust_bank" <?= !empty($row['bank_name']) && $row['bank_name'] == 'sumitomo_mitsui_trust_bank' ? 'selected' : '' ?>>ธนาคารซูมิโตโม มิตซุย ทรัสต์ (ไทย)</option>
                                            <option value="the_hongkong_and_shanghai_banking_corporation_limited" <?= !empty($row['bank_name']) && $row['bank_name'] == 'the_hongkong_and_shanghai_banking_corporation_limited' ? 'selected' : '' ?>>ธนาคารฮ่องกงและเซี้ยงไฮ้แบงกิ้งคอร์ปอเรชั่น จำกัด</option>
                                        </select>
                                        <label for="bank_name">ธนาคาร</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Document Upload Section -->
                        <div class="section-divider">
                            <div class="section-title">
                                <i class="bi bi-cloud-upload"></i>
                                อัปโหลดเอกสารใหม่
                            </div>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                หากต้องการเปลี่ยนเอกสาร กรุณาอัปโหลดไฟล์ใหม่ ถ้าไม่ต้องการเปลี่ยนให้ปล่อยว่างไว้
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label" style="color: var(--text-dark); font-weight: 500; margin-bottom: 0.5rem;">รูปบัตรประชาชน</label>
                                    <div class="file-upload-wrapper" onclick="document.getElementById('national_card').click()">
                                        <div class="file-upload-content">
                                            <i class="bi bi-card-text"></i>
                                            <div>คลิกเพื่อเลือกไฟล์ใหม่</div>
                                            <small>JPG, JPEG, PNG</small>
                                        </div>
                                        <input type="file" id="national_card" name="national_card" accept=".jpg, .jpeg, .png">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" style="color: var(--text-dark); font-weight: 500; margin-bottom: 0.5rem;">รูปสมุดบัญชีธนาคาร</label>
                                    <div class="file-upload-wrapper" onclick="document.getElementById('book_bank').click()">
                                        <div class="file-upload-content">
                                            <i class="bi bi-journal-bookmark"></i>
                                            <div>คลิกเพื่อเลือกไฟล์ใหม่</div>
                                            <small>JPG, JPEG, PNG</small>
                                        </div>
                                        <input type="file" id="book_bank" name="book_bank" accept=".jpg, .jpeg, .png">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" style="color: var(--text-dark); font-weight: 500; margin-bottom: 0.5rem;">รูปยืนยันตัวตน</label>
                                    <div class="file-upload-wrapper" onclick="document.getElementById('user_verification').click()">
                                        <div class="file-upload-content">
                                            <i class="bi bi-camera"></i>
                                            <div>คลิกเพื่อเลือกไฟล์ใหม่</div>
                                            <small>JPG, JPEG, PNG</small>
                                        </div>
                                        <input type="file" id="user_verification" name="user_verification" accept=".jpg, .jpeg, .png">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" name="update_data" class="btn btn-primary" id="submitBtn">
                            <span class="loading-spinner spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            <span class="btn-text">
                                <i class="bi bi-check-lg me-2"></i>
                                บันทึกข้อมูล
                            </span>
                        </button>
                    </form>

                    <!-- Display edit status if available -->
                    <?php if (!empty($row['edit'])): ?>
                        <div class="alert alert-info mt-3">
                            <i class="bi bi-info-circle me-2"></i>
                            <?= htmlspecialchars($row['edit']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

    <script>
        // Form validation and enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editForm');
            const submitBtn = document.getElementById('submitBtn');

            // File input visual feedback
            document.querySelectorAll('input[type="file"]').forEach(function(input) {
                input.addEventListener('change', function() {
                    const wrapper = this.closest('.file-upload-wrapper');
                    if (this.files && this.files.length > 0) {
                        wrapper.classList.add('file-selected');
                        wrapper.querySelector('.file-upload-content div').textContent = this.files[0].name;
                    } else {
                        wrapper.classList.remove('file-selected');
                        wrapper.querySelector('.file-upload-content div').textContent = 'คลิกเพื่อเลือกไฟล์ใหม่';
                    }
                });
            });

            // Form submit
            form.addEventListener('submit', function(e) {
                // Show loading spinner
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
            });
        });
    </script>
</body>
</html>