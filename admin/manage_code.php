<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Display alert messages using SweetAlert2
if (!empty($_SESSION['alert'])) {
    $alert_type = $_SESSION['alert'];
    $title = '';
    $text = '';
    $icon = '';

    switch ($alert_type) {
        case 'success':
            $title = 'สำเร็จ!';
            $text = 'ดำเนินการสำเร็จแล้ว';
            $icon = 'success';
            break;
        case 'unsuccess':
            $title = 'เกิดข้อผิดพลาด!';
            $text = 'ไม่สามารถดำเนินการได้ โปรดลองอีกครั้ง';
            $icon = 'error';
            break;
        case 'missing_fields':
            $title = 'ข้อมูลไม่ครบถ้วน!';
            $text = 'กรุณากรอกข้อมูลให้ครบทุกช่อง';
            $icon = 'warning';
            break;
        case 'duplicate_code':
            $title = 'รหัสซ้ำ!';
            $text = 'รหัสคูปองนี้มีในระบบอยู่แล้ว';
            $icon = 'error';
            break;
        case 'invalid_number':
            $title = 'ตัวเลขไม่ถูกต้อง!';
            $text = 'กรุณาตรวจสอบค่าตัวเลขอีกครั้ง';
            $icon = 'error';
            break;
        case 'min_value':
            $title = 'เงื่อนไขไม่ถูกต้อง!';
            $text = 'ส่วนลดต้องน้อยกว่ามูลค่าซื้อขั้นต่ำ';
            $icon = 'error';
            break;
        case 'missing_code':
            $title = 'ไม่พบข้อมูล!';
            $text = 'ไม่พบรหัสคูปองที่ต้องการลบ';
            $icon = 'warning';
            break;
        default:
            $title = 'แจ้งเตือน';
            $text = $alert_type;
            $icon = 'info';
            break;
    }

    echo "
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '{$title}',
                text: '{$text}',
                icon: '{$icon}',
                confirmButtonText: 'ตกลง'
            });
        });
    </script>";
    unset($_SESSION['alert']);
}

// Updated SQL query according to new database structure
$sql = "SELECT * FROM codes  WHERE code_type = 'platform'";
if (!empty($_GET['search'])) {
    $search = $connect->real_escape_string($_GET['search']);
    // Default search by code name if no type specified
    $sql .= " AND code LIKE '%$search%'";
}
$sql .= "ORDER BY created_at DESC";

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
    <title>จัดการคูปอง | E-Marketplace Admin</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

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
            text-align: center;
        }

        .page-header h1 {
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .page-header p {
            color: var(--text-light);
            margin: 0;
        }

        .search-section, .form-card {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .search-title, .section-title {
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

        .form-floating > .form-control,
        .form-floating > .form-select {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            height: 3.5rem;
            background: var(--bg-white);
            transition: all 0.3s ease;
            box-shadow: none;
        }

        .form-floating > .form-control:focus,
        .form-floating > .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            background: var(--bg-white);
        }

        .form-floating > label {
            color: var(--text-light);
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label,
        .form-floating > .form-select:focus ~ label,
        .form-floating > .form-select:not([value=""]) ~ label {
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

        .btn-success {
            background: linear-gradient(135deg, var(--success-green) 0%, #34d399 100%);
            border: none;
            border-radius: 12px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            color: white;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, var(--success-green) 100%);
            transform: translateY(-1px);
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--warning-yellow) 0%, #d97706 100%);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            transform: translateY(-1px);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger-red) 0%, #dc2626 100%);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-1px);
        }

        .table-container {
            background: var(--bg-white);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .table-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            color: white;
            padding: 1.5rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .table-header h3 {
            margin: 0;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .table-responsive {
            border-radius: 0;
        }

        .table {
            margin: 0;
            border: none;
        }

        .table th {
            background: var(--bg-light);
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem 0.75rem;
            border: none;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
            border-top: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }

        .table tbody tr:hover {
            background-color: rgba(37, 99, 235, 0.02);
        }

        .price-value, .detail-value {
            color: var(--success-green);
            font-weight: 600;
            font-size: 1rem;
        }

        .detail-value {
            color: var(--text-dark);
            font-weight: 500;
        }
        
        .code-cell {
            font-weight: 600;
            color: var(--primary-blue);
        }
        
        .date-cell {
            color: var(--text-light);
            font-size: 0.85rem;
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
        }

        .alert-info {
            background: #eff6ff;
            color: #1e40af;
            border-left: 4px solid var(--primary-blue);
        }

        .no-products {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--bg-white);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .no-products i {
            font-size: 4rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .no-products h5 {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .no-products p {
            color: var(--text-light);
            margin: 0;
        }

        /* Modal styles */
        .modal {
            backdrop-filter: blur(4px);
        }

        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            padding: 1.5rem 2rem;
            border-bottom: none;
        }

        .modal-header h5 {
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            padding: 1rem 2rem 2rem;
            border-top: none;
        }

        .btn-close {
            filter: brightness(0) invert(1);
        }

        .btn-secondary {
            background: #6b7280;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1.5rem;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.5rem;
            }
            .table th,
            .table td {
                padding: 0.75rem 0.5rem;
                font-size: 0.8rem;
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="page-header">
            <h1>
                <i class="bi bi-percent"></i>
                จัดการคูปองส่วนลด
            </h1>
            <p class="text-muted mb-0">สร้างและจัดการคูปองส่วนลดสำหรับแพลตฟอร์ม</p>
        </div>

        <div class="form-card">
            <div class="section-title">
                <i class="bi bi-plus-circle"></i>
                เพิ่มคูปองใหม่
            </div>
            <form action="../system/admin/manage_code.php" method="post">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="code" name="code" placeholder="รหัสคูปอง" required>
                            <label for="code">รหัสคูปอง</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" id="amount" name="amount" placeholder="จำนวนคูปอง" min="1" required>
                            <label for="amount">จำนวนคูปอง</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" id="discount" name="discount" placeholder="ส่วนลด" min="1" required>
                            <label for="discount">ส่วนลด (บาท)</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" id="min_value" name="min_value" placeholder="มูลค่าซื้อต่ำสุด" min="0" required>
                            <label for="min_value">มูลค่าซื้อต่ำสุด (บาท)</label>
                        </div>
                    </div>
                </div>

                <div class="form-floating mb-3">
                    <input type="datetime-local" class="form-control" id="event_time" name="event_time" required>
                    <label for="event_time">วันที่หมดอายุ</label>
                </div>

                <button type="submit" name="admin_add_coupon" class="btn btn-success w-100">
                    <i class="bi bi-plus-lg me-2"></i>เพิ่มคูปอง
                </button>
            </form>
        </div>

        <div class="search-section">
    <div class="search-title">
        <i class="bi bi-search"></i> ค้นหาคูปอง
    </div>
    <form action="" method="get">
        <div class="row">
            <div class="col-md-12">
                <div class="input-group">
                    <input type="search" class="form-control" id="search" name="search" 
                           placeholder="ค้นหารหัสคูปอง..." 
                           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    <button type="submit" name="btn_search" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> ค้นหา
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

        
        <?php if ($result->num_rows > 0): ?>
            <div class="table-container">
                <div class="table-header">
                    <i class="bi bi-table"></i>
                    <h3>รายการคูปองทั้งหมด (<?= $result->num_rows ?> รายการ)</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>รหัสคูปอง</th>
                                <th class="text-center">ส่วนลด</th>
                                <th class="text-center">มูลค่าซื้อต่ำสุด</th>
                                <th class="text-center">จำนวนคงเหลือ</th>
                                <th class="text-center">หมดอายุ</th>
                                <th class="text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="code-cell"><?= htmlspecialchars($row['code']) ?></td>
                                    <td class="text-center">
                                        <div class="price-value">
                                            <?= number_format($row['discount']) ?> บาท
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="detail-value">
                                            <?= number_format($row['minimum']) ?> บาท
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="detail-value">
                                            <?= number_format($row['amount']) ?> ใบ
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="date-cell">
                                            <?= date('d/m/Y H:i', strtotime($row['expires'])) ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-warning btn-sm"
                                                onclick="openEditModal(
                                                    '<?= htmlspecialchars($row['code']) ?>',
                                                    '<?= $row['amount'] ?>',
                                                    '<?= $row['discount'] ?>',
                                                    '<?= $row['minimum'] ?>',
                                                    '<?= date('Y-m-d\TH:i', strtotime($row['expires'])) ?>'
                                                )">
                                            <i class="bi bi-pencil me-1"></i>แก้ไข
                                        </button>
                                        <button class="btn btn-danger btn-sm"
                                                onclick="confirmDelete('<?= htmlspecialchars($row['code']) ?>')">
                                            <i class="bi bi-trash me-1"></i>ลบ
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="no-products">
                <i class="bi bi-ticket"></i>
                <h5>ไม่พบคูปอง</h5>
                <p>ยังไม่มีคูปองในระบบ เริ่มต้นสร้างคูปองแรกของคุณ</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">
                        <i class="bi bi-pencil-square me-2"></i>
                        แก้ไขคูปอง
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="../system/admin/manage_code.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="original_code" id="edit_original_code">

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="code" id="edit_code" placeholder="รหัสคูปอง" required>
                            <label for="edit_code">รหัสคูปอง</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" name="amount" id="edit_amount" placeholder="จำนวนคูปอง" min="1" required>
                            <label for="edit_amount">จำนวนคูปอง</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" name="discount" id="edit_discount" placeholder="ส่วนลด" min="1" required>
                            <label for="edit_discount">ส่วนลด (บาท)</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" name="min_value" id="edit_min_value" placeholder="มูลค่าซื้อต่ำสุด" min="0" required>
                            <label for="edit_min_value">มูลค่าซื้อต่ำสุด (บาท)</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="datetime-local" class="form-control" name="event_time" id="edit_event_time" required>
                            <label for="edit_event_time">วันที่หมดอายุ</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>ยกเลิก
                        </button>
                        <button type="submit" name="admin_update_coupon" class="btn btn-success">
                            <i class="bi bi-check-lg me-1"></i>บันทึกการแก้ไข
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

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

        function confirmDelete(code) {
            Swal.fire({
                title: 'คุณแน่ใจหรือไม่?',
                text: "คุณต้องการลบคูปอง " + code + " หรือไม่?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'ใช่, ลบเลย!',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'post';
                    form.action = '../system/admin/manage_code.php';
                    
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'admin_delete_coupon';
                    input.value = '1';
                    
                    const codeInput = document.createElement('input');
                    codeInput.type = 'hidden';
                    codeInput.name = 'code';
                    codeInput.value = code;
                    
                    form.appendChild(input);
                    form.appendChild(codeInput);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
</body>
</html>