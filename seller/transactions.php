<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

// Get shop_id from session (update to match your system)
// $user_id = $_SESSION['user_id'] ?? 1;
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller' || !isset($_SESSION['shop_id'])) {
    header("Location: ../login.php");
    exit;
}
$user_id = $_SESSION['user_id'] ;

// Calculate total income for this shop
$sql_total_income = "SELECT SUM(amount) AS total_income FROM transactions WHERE user_id = $user_id AND transaction_type = 'deposit' AND status = 'completed'";
$total_income = $connect->query($sql_total_income)->fetch_assoc()['total_income'] ?? 0;

// Calculate already withdrawn amount
$sql_withdrawn = "SELECT SUM(amount) AS withdrawn FROM transactions WHERE user_id = $user_id AND transaction_type = 'withdraw' AND status = 'completed'";
$withdrawn = $connect->query($sql_withdrawn)->fetch_assoc()['withdrawn'] ?? 0;

// Calculate already withdrawn amount
$sql_pending = "SELECT SUM(amount) AS withdrawn FROM transactions WHERE user_id = $user_id AND transaction_type = 'withdraw' AND status = 'pending'";
$pending = $connect->query($sql_pending)->fetch_assoc()['withdrawn'] ?? 0;



// Calculate withdrawable amount
$withdrawable = $total_income - $withdrawn - $pending;

// Get all transactions
$sql = "SELECT * FROM transactions WHERE user_id = $user_id ORDER BY created_at DESC";
if (!empty($_GET['search'])) {
    $search = $connect->real_escape_string($_GET['search']);
    $type = $connect->real_escape_string($_GET['type']);
    $sql = "SELECT * FROM transactions WHERE user_id = $user_id AND `$type` LIKE '%$search%' ORDER BY created_at DESC";
}
$result = $connect->query($sql);
if (!$result) {
    die("Query Error: " . $connect->error);
}

// Handle withdrawal request
if (isset($_POST['submit'])) {
    $withdraw_amount = floatval($_POST['withdraw']);
    if ($withdraw_amount > 0 && $withdraw_amount <= $withdrawable) {
        $sql_withdraw = "INSERT INTO transactions (user_id, amount, transaction_type, status) VALUES ($user_id, $withdraw_amount, 'withdraw', 'pending')";
        if ($connect->query($sql_withdraw)) {
            $_SESSION['alert'] = 'success,ส่งคำขอถอนเงินแล้ว รอการอนุมัติ';
        } else {
            $_SESSION['alert'] = 'error,ไม่สามารถส่งคำขอถอนเงินได้';
        }
    } else {
        $_SESSION['alert'] = 'error,จำนวนเงินไม่ถูกต้อง';
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบการเงิน - E-Marketplace</title>
    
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
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .stat-card.income::before {
            background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
        }

        .stat-card.withdrawn::before {
            background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
        }

        .stat-card.available::before {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
        }

        .income .stat-icon {
            background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
        }

        .withdrawn .stat-icon {
            background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
        }

        .available .stat-icon {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .stat-label {
            font-size: 1rem;
            color: var(--text-light);
            font-weight: 500;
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
        
        .transaction-id {
            color: var(--text-light);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .transaction-type-label {
            font-weight: 600;
            color: var(--text-dark);
        }

        .transaction-date-label {
            color: var(--text-light);
            font-size: 0.85rem;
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

        .status-badge.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.failed {
            background: #fee2e2;
            color: #991b1b;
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
            border-left: 4px solid var(--success-color);
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border-left: 4px solid var(--danger-color);
        }

        .no-data {
            text-align: center;
            padding: 3rem;
            color: var(--text-light);
            background: var(--bg-white);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .no-data i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--border-color);
        }

        .search-section {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 2px solid var(--border-color);
        }

        /* Table styles from manage_user.php */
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

        .amount-deposit {
            color: var(--success-color);
            font-weight: 600;
        }

        .amount-withdraw {
            color: var(--danger-color);
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="main-container">
    <div class="page-header">
        <h1><i class="bi bi-wallet2"></i>ระบบการเงิน</h1>
        <p class="text-muted mb-0">จัดการข้อมูลและสถานะการเงินในระบบ</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card income">
            <div class="stat-icon">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div class="stat-value"><?= number_format($total_income, 2) ?> ฿</div>
            <div class="stat-label">รายได้ทั้งหมด</div>
        </div>
        
        <div class="stat-card withdrawn">
            <div class="stat-icon">
                <i class="bi bi-arrow-down-circle"></i>
            </div>
            <div class="stat-value"><?= number_format($withdrawn, 2) ?> ฿</div>
            <div class="stat-label">ยอดที่ถอนไปแล้ว</div>
        </div>
        
        <div class="stat-card available">
            <div class="stat-icon">
                <i class="bi bi-cash-coin"></i>
            </div>
            <div class="stat-value"><?= number_format($withdrawable, 2) ?> ฿</div>
            <div class="stat-label">ยอดที่ถอนได้</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="bi bi-cash-stack"></i>ขอถอนเงิน</h2>
        </div>
        <div class="card-body">
            <form action="" method="post" class="row g-3">
                <div class="col-md-8">
                    <div class="form-floating">
                        <input type="number" name="withdraw" class="form-control" id="withdrawAmount" 
                               placeholder="ยอดเงินที่ต้องการถอน" min="10" max="<?= $withdrawable ?>" 
                               step="0.01" required>
                        <label for="withdrawAmount">ยอดเงินที่ต้องการถอน (ขั้นต่ำ 10 บาท)</label>
                    </div>
                    <small class="text-muted">ยอดที่สามารถถอนได้: <?= number_format($withdrawable, 2) ?> บาท</small>
                </div>
                <div class="col-md-4 d-flex align-items-start">
                    <button type="submit" name="submit" class="btn btn-primary w-100 h-100" 
                            <?= $withdrawable <= 0 ? 'disabled' : '' ?>>
                        <i class="bi bi-send me-2"></i>ส่งคำขอถอน
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="search-section">
        <div class="search-title">
            <i class="bi bi-search"></i>
            ค้นหาธุรกรรม
        </div>
        <form action="" method="get" class="row g-3">
            <div class="col-md-6">
                <div class="form-floating">
                    <input type="search" name="search" class="form-control" id="search" 
                           placeholder="ค้นหาธุรกรรม" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    <label for="search">ค้นหาข้อมูล</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-floating">
                    <select name="type" class="form-select" id="searchType">
                        <option value="transaction_type" <?= ($_GET['type'] ?? '') === 'transaction_type' ? 'selected' : '' ?>>ประเภท</option>
                        <option value="status" <?= ($_GET['type'] ?? '') === 'status' ? 'selected' : '' ?>>สถานะ</option>
                        <option value="amount" <?= ($_GET['type'] ?? '') === 'amount' ? 'selected' : '' ?>>จำนวนเงิน</option>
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

    <div class="table-container">
        <div class="table-header">
            <h3><i class="bi bi-list-ul"></i>ประวัติการทำธุรกรรม (<?= $result->num_rows ?> รายการ)</h3>
        </div>
        <div class="table-responsive">
            <?php if ($result->num_rows > 0): ?>
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ข้อมูลธุรกรรม</th>
                            <th>จำนวนเงิน</th>
                            <th class="text-center">วันที่</th>
                            <th class="text-center">สถานะ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="transaction-type-label">
                                        <?php if ($row['transaction_type'] === 'deposit'): ?>
                                            เงินเข้า
                                        <?php else: ?>
                                            ถอนเงิน
                                        <?php endif; ?>
                                    </div>
                                    <div class="transaction-id">
                                        รหัส: #<?= str_pad($row['transaction_id'], 6, '0', STR_PAD_LEFT) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="<?= ($row['transaction_type'] === 'deposit') ? 'amount-deposit' : 'amount-withdraw' ?>">
                                        <?= ($row['transaction_type'] === 'withdraw' ? '-' : '+') . number_format($row['amount'], 2) ?> ฿
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="transaction-date-label">
                                        <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="status-badge <?= $row['status'] ?>">
                                        <?php
                                        $statusIcons = [
                                            'pending' => 'bi-clock',
                                            'completed' => 'bi-check-circle',
                                            'failed' => 'bi-x-circle'
                                        ];
                                        $statusTexts = [
                                            'pending' => 'รอดำเนินการ',
                                            'completed' => 'สำเร็จ',
                                            'failed' => 'ล้มเหลว'
                                        ];
                                        ?>
                                        <i class="bi <?= $statusIcons[$row['status']] ?? 'bi-question-circle' ?>"></i>
                                        <?= $statusTexts[$row['status']] ?? $row['status'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-data">
                    <i class="bi bi-receipt"></i>
                    <h4>ไม่พบข้อมูลการทำธุรกรรม</h4>
                    <p>ยังไม่มีประวัติการทำธุรกรรม</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<?php if (!empty($_SESSION['alert'])): ?>
    <?php 
    list($status, $message) = explode(',', $_SESSION['alert'], 2);
    $icon = ($status === 'success') ? 'success' : 'error';
    $title = ($status === 'success') ? 'สำเร็จ' : 'เกิดข้อผิดพลาด';
    ?>
    <script>
        Swal.fire({
            icon: '<?= $icon ?>',
            title: '<?= $title ?>',
            text: '<?= htmlspecialchars($message) ?>',
            confirmButtonText: 'ตกลง'
        });
    </script>
    <?php unset($_SESSION['alert']); ?>
<?php endif; ?>

</body>
</html>