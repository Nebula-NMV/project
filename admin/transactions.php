<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// คำนวณข้อมูลการเงิน
function getFinancialData($connect, $sql)
{
    $result = $connect->query($sql);
    if ($result) {
        $row = $result->fetch_assoc();
        return array_values($row)[0] ?? 0;
    }
    return 0;
}

// ดึงข้อมูลการเงินต่างๆ
$total_revenue = getFinancialData($connect, "SELECT COALESCE(SUM(oi.price * oi.amount), 0) FROM order_items oi INNER JOIN orders o ON oi.order_id = o.order_id WHERE o.status_order = 'completed'");
$pending_transactions = getFinancialData($connect, "SELECT COUNT(*) FROM transactions WHERE status = 'pending'");
$completed_transactions = getFinancialData($connect, "SELECT COUNT(*) FROM transactions WHERE status = 'completed'");
$total_expenses = getFinancialData($connect, "SELECT COALESCE(SUM(expense_amount), 0) FROM expenses");

// คำนวณค่าคอมมิชชั่น (สมมติ 5%)
$platform_commission = $total_revenue * 0.05;
$seller_revenue = $total_revenue - $platform_commission;

// รายการถอนเงิน - ปรับให้ตรงกับฐานข้อมูลใหม่
$sql = "SELECT t.*, m.username, s.shop_name, s.book_bank_id, s.bank_name, s.first_name, s.last_name 
        FROM transactions t 
        INNER JOIN member m ON m.user_id = t.user_id 
        LEFT JOIN shop s ON s.user_id = t.user_id 
        WHERE t.transaction_type = 'withdraw' AND t.status = 'pending'";

if (!empty($_GET['search']) && !empty($_GET['filter_by'])) {
    $search = $connect->real_escape_string($_GET['search']);
    $filter_by = $connect->real_escape_string($_GET['filter_by']);

    if ($filter_by === 'shop_name') {
        $sql .= " AND s.shop_name LIKE '%$search%'";
    } elseif ($filter_by === 'username') {
        $sql .= " AND m.username LIKE '%$search%'";
    } elseif ($filter_by === 'transaction_id') {
        $sql .= " AND t.transaction_id = " . intval($search);
    }
}

$result = $connect->query($sql);
if (!$result) {
    die("Query Error: " . $connect->error);
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลการเงิน - E-Marketplace Admin</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">

    <style>
        :root {
            --primary-blue: #2563eb;
            --light-blue: #3b82f6;
            --hover-blue: #1d4ed8;
            --success-green: #10b981;
            --warning-yellow: #f59e0b;
            --danger-red: #ef4444;
            --text-dark: #374151;
            --text-light: #6b7280;
            --border-color: #e5e7eb;
            --bg-light: #f8fafc;
            --bg-white: #ffffff;
        }

        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: var(--text-dark);
            line-height: 1.6;
            padding-top: 0rem;
            padding-bottom: 2rem;
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .page-header {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .page-header h1 {
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .financial-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .finance-card {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .finance-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .finance-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue) 0%, var(--light-blue) 100%);
        }

        .finance-card.success::before {
            background: linear-gradient(90deg, var(--success-green) 0%, #34d399 100%);
        }

        .finance-card.warning::before {
            background: linear-gradient(90deg, var(--warning-yellow) 0%, #fbbf24 100%);
        }

        .finance-card.danger::before {
            background: linear-gradient(90deg, var(--danger-red) 0%, #f87171 100%);
        }

        .finance-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.75rem;
        }

        .finance-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: var(--bg-white);
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
        }

        .finance-card.success .finance-icon {
            background: linear-gradient(135deg, var(--success-green) 0%, #34d399 100%);
        }

        .finance-card.warning .finance-icon {
            background: linear-gradient(135deg, var(--warning-yellow) 0%, #fbbf24 100%);
        }

        .finance-card.danger .finance-icon {
            background: linear-gradient(135deg, var(--danger-red) 0%, #f87171 100%);
        }

        .finance-title {
            color: var(--text-light);
            font-size: 0.9rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .finance-amount {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1;
            margin-bottom: 0.25rem;
        }

        .finance-description {
            color: var(--text-light);
            font-size: 0.85rem;
            font-weight: 500;
        }

        .search-section {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .search-title {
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
            background: var(--bg-white);
            transition: all 0.3s ease;
            box-shadow: none;
        }

        .form-floating>.form-control:focus,
        .form-floating>.form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            background: var(--bg-white);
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

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            text-transform: none;
            letter-spacing: 0.025em;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--hover-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 15px -3px rgba(37, 99, 235, 0.3);
        }

        .withdrawal-section {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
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

        .withdrawals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 1.5rem;
        }

        .withdrawal-card {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .withdrawal-card:hover {
            background: var(--bg-white);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .withdrawal-header {
            display: flex;
            justify-content: between;
            align-items: flex-start;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border-color);
        }

        .withdrawal-id {
            color: var(--primary-blue);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .withdrawal-details {
            margin-bottom: 1.5rem;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
            padding: 0.25rem 0;
        }

        .detail-label {
            color: var(--text-light);
            font-weight: 500;
            font-size: 0.9rem;
        }

        .detail-value {
            color: var(--text-dark);
            font-weight: 500;
            text-align: right;
        }

        .withdrawal-amount {
            color: var(--success-green);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .btn-upload {
            background: linear-gradient(135deg, var(--success-green) 0%, #34d399 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            padding: 0.75rem 1rem;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-upload:hover {
            background: linear-gradient(135deg, #059669 0%, var(--success-green) 100%);
            transform: translateY(-1px);
        }

        .file-input-group {
            position: relative;
            margin-bottom: 1rem;
        }

        .file-input-group input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-input-display {
            border: 2px dashed var(--border-color);
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            background: var(--bg-light);
            transition: all 0.3s ease;
        }

        .file-input-display:hover {
            border-color: var(--primary-blue);
            background: #eff6ff;
        }

        .file-input-display.has-file {
            border-color: var(--success-green);
            background: #ecfdf5;
            color: var(--success-green);
        }

        .no-withdrawals {
            text-align: center;
            padding: 3rem;
            color: var(--text-light);
        }

        .no-withdrawals i {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .financial-overview {
                grid-template-columns: 1fr;
            }

            .withdrawals-grid {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 1.5rem;
            }

            .finance-amount {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="page-header">
            <h1>
                <i class="bi bi-graph-up-arrow"></i>
                ข้อมูลการเงินของระบบ
            </h1>
            <p class="text-muted mb-0">ภาพรวมและการจัดการข้อมูลการเงินของ E-Marketplace</p>
        </div>

        <div class="financial-overview">
            <div class="finance-card success">
                <div class="finance-header">
                    <div>
                        <div class="finance-title">รายได้รวมทั้งหมด</div>
                    </div>
                    <div class="finance-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
                <div class="finance-amount"><?= number_format($total_revenue, 2) ?></div>
                <div class="finance-description">บาท (จากออเดอร์ที่เสร็จสิ้น)</div>
            </div>

            <div class="finance-card">
                <div class="finance-header">
                    <div>
                        <div class="finance-title">รายได้ของผู้ขาย</div>
                    </div>
                    <div class="finance-icon">
                        <i class="bi bi-shop"></i>
                    </div>
                </div>
                <div class="finance-amount"><?= number_format($seller_revenue, 2) ?></div>
                <div class="finance-description">บาท (หลังหักค่าคอมมิชชั่น)</div>
            </div>

            <div class="finance-card warning">
                <div class="finance-header">
                    <div>
                        <div class="finance-title">รายได้ของระบบ</div>
                    </div>
                    <div class="finance-icon">
                        <i class="bi bi-percent"></i>
                    </div>
                </div>
                <div class="finance-amount"><?= number_format($platform_commission, 2) ?></div>
                <div class="finance-description">บาท (ค่าคอมมิชชั่น 5%)</div>
            </div>

            <div class="finance-card danger">
                <div class="finance-header">
                    <div>
                        <div class="finance-title">รายจ่ายทั้งหมด</div>
                    </div>
                    <div class="finance-icon">
                        <i class="bi bi-arrow-down-circle"></i>
                    </div>
                </div>
                <div class="finance-amount"><?= number_format($total_expenses, 2) ?></div>
                <div class="finance-description">บาท (ค่าใช้จ่ายระบบ)</div>
            </div>

            <div class="finance-card warning">
                <div class="finance-header">
                    <div>
                        <div class="finance-title">รายการรอถอน</div>
                    </div>
                    <div class="finance-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
                <div class="finance-amount"><?= number_format($pending_transactions) ?></div>
                <div class="finance-description">รายการ (รอดำเนินการ)</div>
            </div>

            <div class="finance-card success">
                <div class="finance-header">
                    <div>
                        <div class="finance-title">ธุรกรรมสำเร็จ</div>
                    </div>
                    <div class="finance-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
                <div class="finance-amount"><?= number_format($completed_transactions) ?></div>
                <div class="finance-description">รายการ (ดำเนินการแล้ว)</div>
            </div>
        </div>

        <div class="search-section">
    <div class="search-title">
        <i class="bi bi-search"></i>
        ค้นหารายการถอนเงิน
    </div>
    <form action="" method="get">
        <div class="input-group">
            <input type="search" class="form-control" name="search" placeholder="ค้นหาร้านค้า"
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

            <select name="filter_by" class="form-select w-auto" style="max-width: 15%;">
                <option value="transaction_id" <?= (($_GET['filter_by'] ?? '') === 'transaction_id') ? 'selected' : '' ?>>รหัสธุรกรรม</option>
                <option value="shop_name" <?= (($_GET['filter_by'] ?? '') === 'shop_name') ? 'selected' : '' ?>>ชื่อร้านค้า</option>
                <option value="username" <?= (($_GET['filter_by'] ?? '') === 'username') ? 'selected' : '' ?>>ชื่อผู้ใช้</option>
            </select>

            <button type="submit" name="btn_search" class="btn btn-primary">
                <i class="bi bi-search me-1"></i>ค้นหา
            </button>
        </div>
    </form>
</div>


        <div class="withdrawal-section">
            <div class="section-title">
                <i class="bi bi-bank"></i>
                รายการถอนเงิน (รอดำเนินการ)
            </div>

            <?php if ($result->num_rows > 0): ?>
                <div class="withdrawals-grid">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="withdrawal-card">
                            <form action="../system/admin/transactions.php" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="transaction_id" value="<?= $row['transaction_id'] ?>">

                                <div class="withdrawal-header">
                                    <div class="withdrawal-id">
                                        <?= str_pad($row['transaction_id'], 6, '0', STR_PAD_LEFT) ?>
                                    </div>
                                </div>

                                <div class="withdrawal-details">
                                    <div class="detail-row">
                                        <span class="detail-label">ชื่อ-นามสกุล:</span>
                                        <span class="detail-value"><?= htmlspecialchars(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')) ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">เลขบัญชี:</span>
                                        <span class="detail-value"><?= htmlspecialchars($row['book_bank_id']) ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">ธนาคาร:</span>
                                        <span class="detail-value"><?= htmlspecialchars($row['bank_name']) ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">ชื่อร้าน:</span>
                                        <span class="detail-value"><?= htmlspecialchars($row['shop_name'] ?? 'ไม่ระบุ') ?></span>
                                    </div>
                                    
                                    
                                    <div class="detail-row">
                                        <span class="detail-label">ยอดที่ขอถอน:</span>
                                        <span class="detail-value withdrawal-amount"><?= number_format($row['amount'], 2) ?> บาท</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">วันที่ขอ:</span>
                                        <span class="detail-value"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">ประเภท:</span>
                                        <span class="detail-value">
                                            <?= $row['transaction_type'] === 'withdraw' ? 'ถอนเงิน' : 'ฝากเงิน' ?>
                                        </span>
                                    </div>
                                </div>

                                <?php if ($row['status'] === 'pending'): ?>
                                    <div class="file-input-group">
                                        <label class="form-label">อัปโหลดสลิปการโอนเงิน:</label>
                                        <div class="file-input-display" id="fileDisplay<?= $row['transaction_id'] ?>"
                                            onclick="document.getElementById('fileInput<?= $row['transaction_id'] ?>').click()">
                                            <i class="bi bi-cloud-upload fs-4 mb-2 d-block"></i>
                                            <div class="file-text">คลิกเพื่อเลือกไฟล์ สลิป</div>
                                            <small class="text-muted">รองรับ JPG, JPEG, PNG</small>
                                        </div>
                                        <input type="file" id="fileInput<?= $row['transaction_id'] ?>"
                                            name="slip" accept=".jpg,.jpeg,.png" required
                                            onchange="updateFileDisplay(this, <?= $row['transaction_id'] ?>)"
                                            style="display: none;">

                                    </div>
                                    <button type="submit" name="update" class="btn-upload">
                                        <i class="bi bi-upload me-1"></i>ส่งสลิปการโอน
                                    </button>
                                <?php else: ?>
                                    <div class="alert alert-success mb-0">
                                        <i class="bi bi-check-circle me-2"></i>ดำเนินการแล้ว
                                    </div>
                                <?php endif; ?>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-withdrawals">
                    <i class="bi bi-wallet2"></i>
                    <h5>ไม่มีรายการถอนเงิน</h5>
                    <p>ยังไม่มีรายการขอถอนเงินที่รอดำเนินการ</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function updateFileDisplay(input, transactionId) {
            const display = document.getElementById('fileDisplay' + transactionId);
            const fileText = display.querySelector('.file-text');

            if (input.files && input.files[0]) {
                display.classList.add('has-file');
                fileText.textContent = input.files[0].name;
                display.querySelector('i').className = 'bi bi-file-earmark-check fs-4 mb-2 d-block';
            } else {
                display.classList.remove('has-file');
                fileText.textContent = 'คลิกเพื่อเลือกไฟล์ สลิป';
                display.querySelector('i').className = 'bi bi-cloud-upload fs-4 mb-2 d-block';
            }
        }

        // Add hover effect for file inputs
        document.addEventListener('DOMContentLoaded', function() {
            const fileInputs = document.querySelectorAll('input[type="file"]');
            fileInputs.forEach(input => {
                const display = input.previousElementSibling;

                input.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    display.style.borderColor = 'var(--primary-blue)';
                    display.style.backgroundColor = '#eff6ff';
                });

                input.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    if (!input.files || input.files.length === 0) {
                        display.style.borderColor = 'var(--border-color)';
                        display.style.backgroundColor = 'var(--bg-light)';
                    }
                });

                input.addEventListener('drop', function(e) {
                    e.preventDefault();
                    display.style.borderColor = 'var(--success-green)';
                    display.style.backgroundColor = '#ecfdf5';
                });
            });
        });

        // SweetAlert2 Integration
        <?php
if (!empty($_SESSION['alert'])) {
    $alert = htmlspecialchars($_SESSION['alert']);
    $icon = 'info';
    $title = 'แจ้งเตือน!';
    $text = '';
    
    switch ($alert) {
        case 'upload_success':
            $text = "อัปโหลดสลิปการโอนเงินสำเร็จ";
            $icon = 'success';
            $title = 'สำเร็จ!';
            break;
        case 'upload_failed':
            $text = "เกิดข้อผิดพลาดในการอัปโหลดสลิป";
            $icon = 'error';
            $title = 'เกิดข้อผิดพลาด!';
            break;
        case 'missing_fields':
            $text = "ข้อมูลไม่ครบถ้วน กรุณาตรวจสอบอีกครั้ง";
            $icon = 'warning';
            $title = 'คำเตือน!';
            break;
        default:
            $text = "เกิดข้อผิดพลาดที่ไม่ทราบสาเหตุ";
            $icon = 'error';
            $title = 'เกิดข้อผิดพลาด!';
            break;
    }
    
    echo "
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '{$title}',
                text: '{$text}',
                icon: '{$icon}',
                confirmButtonText: 'ตกลง'
            });
        });
    ";
    unset($_SESSION['alert']);
}
?>
    </script>
</body>

</html>