<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller' || !isset($_SESSION['shop_id'])) {
    header("Location: ../login.php");
    exit;
}

// Display alerts
if (!empty($_SESSION['alert'])) {
    $alerts = explode(',', $_SESSION['alert']);
    foreach ($alerts as $alert) {
        echo "<div class='alert alert-info'>แจ้งเตือน: $alert</div>";
    }
    unset($_SESSION['alert']);
}

// Get shop_id from session (update to match your system)
$shop_id = $_SESSION['shop_id'] ;

// Query coupons
$sql = "SELECT * FROM codes WHERE code_type = 'shop' AND shop_id = $shop_id ";
if (!empty($_GET['search'])) {
    $search = $connect->real_escape_string($_GET['search']);
    $type = $connect->real_escape_string($_GET['type']);
    $sql .= " AND `$type` LIKE '%$search%'";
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
    <title>จัดการคูปอง - E-Marketplace</title>
    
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
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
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
        }

        .page-header {
            background: white;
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
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            color: white;
            border-radius: 16px 16px 0 0 !important;
            padding: 1.5rem;
            border: none;
        }

        .card-header h2 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-body {
            padding: 2rem;
        }

        .form-floating {
            margin-bottom: 1.5rem;
        }

        .form-floating > .form-control,
        .form-floating > .form-select {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            height: 3.5rem;
            background: #ffffff;
            transition: all 0.3s ease;
            box-shadow: none;
        }

        .form-floating > .form-control:focus,
        .form-floating > .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-floating > label {
            color: var(--text-light);
            font-weight: 500;
        }

        .btn {
            border-radius: 12px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--hover-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-1px);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
        }

        .coupon-item {
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .coupon-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
        }

        .coupon-item:hover {
            border-color: var(--primary-blue);
            box-shadow: 0 8px 15px -3px rgba(37, 99, 235, 0.1);
            transform: translateY(-2px);
        }

        .coupon-code {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
        }

        .coupon-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .coupon-detail {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .coupon-detail strong {
            color: var(--text-dark);
            font-weight: 600;
        }

        .coupon-actions {
            display: flex;
            gap: 0.5rem;
            justify-content: flex-end;
        }

        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            padding: 1.5rem;
            border: none;
        }

        .modal-title {
            font-weight: 600;
            margin: 0;
        }

        .btn-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            opacity: 0.8;
        }

        .btn-close:hover {
            opacity: 1;
        }

        .modal-body {
            padding: 2rem;
        }

        .search-section {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 2px solid var(--border-color);
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }

        .alert-info {
            background: #eff6ff;
            color: #1e40af;
            border-left: 4px solid var(--primary-blue);
        }

        .no-data {
            text-align: center;
            padding: 3rem;
            color: var(--text-light);
        }

        .no-data i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--border-color);
        }

        @media (max-width: 768px) {
            .coupon-actions {
                justify-content: flex-start;
                flex-wrap: wrap;
            }
            
            .btn {
                font-size: 0.875rem;
                padding: 0.5rem 1rem;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="bi bi-ticket-perforated"></i>จัดการคูปอง</h1>
    </div>

    <!-- Search Section -->
    <div class="search-section">
        <form action="" method="get" class="row g-3">
            <div class="col-md-8">
                <div class="form-floating">
                    <input type="search" name="search" class="form-control" id="search" placeholder="ค้นหาคูปอง" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    <label for="search">ค้นหาคูปอง</label>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-floating">
                    <select name="type" class="form-select" id="searchType">
                        <option value="code" <?= ($_GET['type'] ?? '') === 'code' ? 'selected' : '' ?>>รหัสคูปอง</option>
                        <option value="discount" <?= ($_GET['type'] ?? '') === 'discount' ? 'selected' : '' ?>>ส่วนลด</option>
                        <option value="minimum" <?= ($_GET['type'] ?? '') === 'minimum' ? 'selected' : '' ?>>มูลค่าขั้นต่ำ</option>
                    </select>
                    <label for="searchType">ประเภทการค้นหา</label>
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary h-100 w-100">
                    <i class="bi bi-search me-2"></i>ค้นหา
                </button>
            </div>
        </form>
    </div>

    <!-- Add Coupon Form -->
    <div class="card">
        <div class="card-header">
            <h2><i class="bi bi-plus-circle"></i>เพิ่มคูปองใหม่</h2>
        </div>
        <div class="card-body">
            <form action="../system/seller/manage_code.php" method="post" class="row g-3">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" name="code" class="form-control" id="couponCode" placeholder="รหัสคูปอง" required>
                        <label for="couponCode">รหัสคูปอง</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="number" name="amount" class="form-control" id="couponAmount" placeholder="จำนวนคูปอง" min="1" required>
                        <label for="couponAmount">จำนวนคูปอง</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="number" name="discount" class="form-control" id="discount" placeholder="ส่วนลด" min="1" required>
                        <label for="discount">ส่วนลด (บาท)</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="number" name="min_value" class="form-control" id="minValue" placeholder="มูลค่าซื้อต่ำสุด" min="0" required>
                        <label for="minValue">มูลค่าซื้อต่ำสุด (บาท)</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="datetime-local" name="event_time" class="form-control" id="expireDate" required>
                        <label for="expireDate">วันที่หมดอายุ</label>
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" name="shop_add_coupon" class="btn btn-success w-100">
                        <i class="bi bi-plus-circle me-2"></i>เพิ่มคูปอง
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Coupon List -->
    <div class="card">
        <div class="card-header">
            <h2><i class="bi bi-list-ul"></i>รายการคูปอง</h2>
        </div>
        <div class="card-body">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="coupon-item">
                        <div class="coupon-code"><?= htmlspecialchars($row['code']) ?></div>
                        <div class="coupon-details">
                            <div class="coupon-detail">
                                <strong>จำนวน:</strong> <?= htmlspecialchars($row['amount']) ?>
                            </div>
                            <div class="coupon-detail">
                                <strong>ส่วนลด:</strong> <?= htmlspecialchars($row['discount']) ?> บาท
                            </div>
                            <div class="coupon-detail">
                                <strong>มูลค่าขั้นต่ำ:</strong> <?= htmlspecialchars($row['minimum']) ?> บาท
                            </div>
                            <div class="coupon-detail">
                                <strong>หมดอายุ:</strong> <?= htmlspecialchars($row['expires']) ?>
                            </div>
                        </div>
                        <div class="coupon-actions">
                            <button type="button" class="btn btn-warning btn-sm" onclick="openEditModal(
                                '<?= htmlspecialchars($row['code']) ?>',
                                '<?= htmlspecialchars($row['amount']) ?>',
                                '<?= htmlspecialchars($row['discount']) ?>',
                                '<?= htmlspecialchars($row['minimum']) ?>',
                                '<?= htmlspecialchars($row['expires']) ?>'
                            )">
                                <i class="bi bi-pencil me-1"></i>แก้ไข
                            </button>
                            <form action="../system/seller/manage_code.php" method="post" style="display:inline;" onsubmit="return confirm('คุณต้องการลบคูปองนี้หรือไม่?')">
                                <input type="hidden" name="code" value="<?= htmlspecialchars($row['code']) ?>">
                                <button type="submit" name="shop_delete_coupon" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash me-1"></i>ลบ
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-data">
                    <i class="bi bi-ticket-perforated"></i>
                    <h4>ไม่พบคูปอง</h4>
                    <p>ยังไม่มีคูปองในระบบ เริ่มต้นสร้างคูปองแรกของคุณ</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">แก้ไขคูปอง</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="../system/seller/manage_code.php" method="post" id="editForm">
                    <input type="hidden" name="original_code" id="edit_original_code">
                    
                    <div class="form-floating mb-3">
                        <input type="text" name="code" class="form-control" id="edit_code" placeholder="รหัสคูปอง" required>
                        <label for="edit_code">รหัสคูปอง</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="number" name="amount" class="form-control" id="edit_amount" placeholder="จำนวนคูปอง" min="1" required>
                        <label for="edit_amount">จำนวนคูปอง</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="number" name="discount" class="form-control" id="edit_discount" placeholder="ส่วนลด" min="1" required>
                        <label for="edit_discount">ส่วนลด (บาท)</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="number" name="min_value" class="form-control" id="edit_min_value" placeholder="มูลค่าซื้อต่ำสุด" min="0" required>
                        <label for="edit_min_value">มูลค่าซื้อต่ำสุด (บาท)</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="datetime-local" name="event_time" class="form-control" id="edit_event_time" required>
                        <label for="edit_event_time">วันที่หมดอายุ</label>
                    </div>
                    
                    <button type="submit" name="shop_update_coupon" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle me-2"></i>บันทึกการแก้ไข
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

<script>
function openEditModal(code, amount, discount, min_value, expires) {
    document.getElementById('edit_original_code').value = code;
    document.getElementById('edit_code').value = code;
    document.getElementById('edit_amount').value = amount;
    document.getElementById('edit_discount').value = discount;
    document.getElementById('edit_min_value').value = min_value;
    document.getElementById('edit_event_time').value = expires;
    
    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}

// Set default date to tomorrow
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);
    const tomorrowStr = tomorrow.toISOString().split('T')[0];
    
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        if (!input.value) {
            input.min = tomorrowStr;
            input.value = tomorrowStr;
        }
    });
});
</script>

</body>
</html>