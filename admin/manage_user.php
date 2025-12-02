<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT * FROM member WHERE role = 'user'";
$allowedTypes = ['user_id', 'username', 'tel', 'email', 'status'];

if (!empty($_GET['search']) && !empty($_GET['type'])) {
    $search = $connect->real_escape_string($_GET['search']);
    $type = $_GET['type'];

    if (in_array($type, $allowedTypes)) {
        if ($type === 'user_id') {
            $sql .= " AND user_id = " . intval($search);
        } else {
            $sql .= " AND `$type` LIKE '%$search%'";
        }
    }
}

$sql .= " ORDER BY created_at DESC";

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
    <title>จัดการผู้ใช้งาน - E-Marketplace Admin</title>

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

        /* Table Styles */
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
        
        .user-info {
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .user-id {
            color: var(--text-light);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .contact-info {
            color: var(--text-light);
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 0.2rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.8rem;
            border-radius: 16px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .status-badge.enable {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .status-badge.disable {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .status-badge.wait {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-yellow);
        }

        .status-badge.fix {
            background: rgba(139, 69, 19, 0.1);
            color: #8b4513;
        }

        .btn-edit-sm {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-edit-sm:hover {
            background: linear-gradient(135deg, var(--hover-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px -2px rgba(37, 99, 235, 0.3);
        }

        .date-cell {
            color: var(--text-light);
            font-size: 0.85rem;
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

        .btn-success {
            background: linear-gradient(135deg, var(--success-green) 0%, #34d399 100%);
            border: none;
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1.5rem;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, var(--success-green) 100%);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #6b7280;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1.5rem;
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
        
        .no-users {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--bg-white);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        
        .no-users i {
            font-size: 4rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }
        
        .no-users h5 {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .no-users p {
            color: var(--text-light);
            margin: 0;
        }
        /* New styles for floating input and select fields */
        .form-floating .form-control[readonly],
        .form-floating .form-select[disabled] {
            background-color: var(--bg-light);
            opacity: 0.8;
            cursor: not-allowed;
        }

        .form-floating .form-control[readonly]:focus {
            box-shadow: none;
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

            .btn-edit-sm {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }
        }
    </style>
</head>

<body>
    <?php
    if (!empty($_SESSION['alert'])) {
        $alert = htmlspecialchars($_SESSION['alert']);
        $alerts = explode(',', $alert);
        $icon = 'info';
        $title = 'แจ้งเตือน!';
        $text = '';
        
        foreach ($alerts as $a) {
            switch ($a) {
                case 'have_username':
                    $text .= "ชื่อผู้ใช้ถูกใช้งานแล้ว, ";
                    $icon = 'error';
                    $title = 'เกิดข้อผิดพลาด!';
                    break;
                case 'have_tel':
                    $text .= "เบอร์โทรศัพท์ถูกใช้งานแล้ว, ";
                    $icon = 'error';
                    $title = 'เกิดข้อผิดพลาด!';
                    break;
                case 'have_email':
                    $text .= "อีเมลถูกใช้งานแล้ว, ";
                    $icon = 'error';
                    $title = 'เกิดข้อผิดพลาด!';
                    break;
                case 'update_success':
                    $text = "อัปเดตข้อมูลผู้ใช้งานสำเร็จ";
                    $icon = 'success';
                    $title = 'สำเร็จ!';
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
        }
        
        // Remove the trailing comma and space
        $text = rtrim($text, ', ');
        
        echo "<script>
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
    ?>
    <div class="main-container">
        <div class="page-header">
            <h1>
                <i class="bi bi-people"></i>
                จัดการผู้ใช้งาน
            </h1>
            <p class="text-muted mb-0">จัดการข้อมูลและสถานะของผู้ใช้งานทั่วไปในระบบ</p>
        </div>

        <div class="search-section">
    <div class="search-title">
        <i class="bi bi-search"></i>
        ค้นหาผู้ใช้งาน
    </div>
    <form action="" method="get">
        <div class="input-group">
            <input type="search" class="form-control" name="search"
                   placeholder="ค้นหาผู้ใช้งาน"
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <select name="type" class="form-select w-auto" style="max-width: 15%;" required>
                <option value="username" <?= (($_GET['type'] ?? '') === 'username') ? 'selected' : '' ?>>ชื่อผู้ใช้</option>
                <option value="user_id" <?= (($_GET['type'] ?? '') === 'user_id') ? 'selected' : '' ?>>รหัสผู้ใช้</option>
                <option value="tel" <?= (($_GET['type'] ?? '') === 'tel') ? 'selected' : '' ?>>เบอร์โทร</option>
                <option value="email" <?= (($_GET['type'] ?? '') === 'email') ? 'selected' : '' ?>>อีเมล</option>
                <option value="status" <?= (($_GET['type'] ?? '') === 'status') ? 'selected' : '' ?>>สถานะ</option>
            </select>
            <button type="submit" name="btn_search" class="btn btn-primary">
                <i class="bi bi-search me-1"></i>ค้นหา
            </button>
        </div>
    </form>
</div>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-container">
                <div class="table-header">
                    <i class="bi bi-table"></i>
                    <h3>รายการผู้ใช้งานทั้งหมด (<?= $result->num_rows ?> ผู้ใช้งาน)</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ข้อมูลผู้ใช้งาน</th>
                                <th>ติดต่อ</th>
                                <th class="text-center">วันที่สมัคร</th>
                                <th class="text-center">สถานะ</th>
                                <th class="text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div class="user-info"><?= htmlspecialchars($row['username']) ?></div>
                                        <div class="user-id">ID: <?= $row['user_id'] ?></div>
                                    </td>
                                    <td>
                                        <div class="contact-info"><i class="bi bi-telephone me-1"></i><?= htmlspecialchars($row['tel']) ?></div>
                                        <div class="contact-info"><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($row['email']) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <div class="date-cell"><?= date('d/m/Y', strtotime($row['created_at'])) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="status-badge <?= $row['status'] ?>">
                                            <?php
                                            $statusIcons = [
                                                'enable' => 'bi-check-circle',
                                                'disable' => 'bi-x-circle',
                                                'wait' => 'bi-clock',
                                                'fix' => 'bi-tools'
                                            ];
                                            $statusTexts = [
                                                'enable' => 'เปิดใช้งาน',
                                                'disable' => 'ปิดใช้งาน',
                                                'wait' => 'รอดำเนินการ',
                                                'fix' => 'แก้ไข'
                                            ];
                                            ?>
                                            <i class="bi <?= $statusIcons[$row['status']] ?? 'bi-question-circle' ?>"></i>
                                            <?= $statusTexts[$row['status']] ?? $row['status'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn-edit-sm" onclick="openModal(
                                            '<?= $row['user_id'] ?>',
                                            '<?= htmlspecialchars($row['username'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['tel'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['email'], ENT_QUOTES) ?>',
                                            '<?= $row['status'] ?>'
                                        )">
                                            <i class="bi bi-pencil me-1"></i>แก้ไข
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="no-users">
                <i class="bi bi-people"></i>
                <h5>ไม่พบผู้ใช้งาน</h5>
                <p>ไม่มีผู้ใช้งานในระบบหรือไม่พบข้อมูลที่ค้นหา</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">
                        <i class="bi bi-person-gear me-2"></i>
                        แก้ไขข้อมูลผู้ใช้งาน
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="../system/admin/manage_user.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="modal_user_id">

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="username" id="modal_username"
                                   placeholder="ชื่อผู้ใช้" readonly>
                            <label for="modal_username">ชื่อผู้ใช้</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="tel" class="form-control" name="tel" id="modal_tel"
                                   placeholder="เบอร์โทร" pattern="[0-9]{10}" maxlength="10" readonly>
                            <label for="modal_tel">เบอร์โทรติดต่อ</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" name="email" id="modal_email"
                                   placeholder="อีเมล" readonly>
                            <label for="modal_email">อีเมล</label>
                        </div>

                        <div class="form-floating">
                            <select class="form-select" name="status" id="modal_status" required>
                                <option value="">-- เลือกสถานะ --</option>
                                <option value="enable">เปิดใช้งาน</option>
                                <option value="disable">ปิดใช้งาน</option>

                            </select>
                            <label for="modal_status">สถานะผู้ใช้งาน</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>ยกเลิก
                        </button>
                        <button type="submit" name="update" class="btn btn-success">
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
        function openModal(user_id, username, tel, email, status) {
            document.getElementById('modal_user_id').value = user_id;
            document.getElementById('modal_username').value = username;
            document.getElementById('modal_tel').value = tel;
            document.getElementById('modal_email').value = email;
            document.getElementById('modal_status').value = status;

            const modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        }

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const telInput = document.getElementById('modal_tel');

            telInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value.length > 10) {
                    this.value = this.value.slice(0, 10);
                }
            });
        });
    </script>
</body>
</html>