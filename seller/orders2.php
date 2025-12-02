<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller' || !isset($_SESSION['shop_id'])) {
    header("Location: ../login.php");
    exit;
}
// Get shop_id from session (update to match your system)
$shop_id = $_SESSION['shop_id'] ;

// Query delivered orders with proper joins based on new database structure
$sql = "SELECT 
    o.order_id,
    o.status_order,
    o.payment,
    o.created_at,
    oi.amount,
    oi.price,
    i.item_name,
    m.username
FROM orders o 
INNER JOIN order_items oi ON o.order_id = oi.order_id
INNER JOIN item i ON oi.item_id = i.item_id 
INNER JOIN member m ON o.user_id = m.user_id
WHERE o.shop_id = $shop_id 
AND o.status_order = 'completed'";

if (!empty($_GET['search'])) {
    $search = $connect->real_escape_string($_GET['search']);
    $sql .= " AND (i.item_name LIKE '%$search%' OR m.username LIKE '%$search%' OR o.order_id LIKE '%$search%')";
}

$sql .= " ORDER BY o.created_at DESC";

$result = $connect->query($sql);
if (!$result) {
    die("Query Error: " . $connect->error);
}

// Re-run query for calculation to avoid issues with data_seek()
$temp_result_calc = $connect->query($sql);
$total_orders = $temp_result_calc->num_rows;
$total_revenue = 0;
while ($temp_row = $temp_result_calc->fetch_assoc()) {
    $total_revenue += ($temp_row['amount'] * $temp_row['price']);
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการคำสั่งซื้อ - สำเร็จแล้ว</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .page-header h1 {
            color: var(--success-green);
            font-weight: 700;
            font-size: 2rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .search-section {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 2px solid var(--border-color);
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
        }

        .form-floating>label {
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

        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            border: 2px solid var(--border-color);
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: var(--success-green);
            transform: translateY(-2px);
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--success-green);
            margin: 0;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 0.875rem;
            margin-top: 0.25rem;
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
            background: linear-gradient(135deg, var(--success-green) 0%, #059669 100%);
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
            background-color: rgba(16, 185, 129, 0.02);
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

        .payment-cod {
            background: #f3e8ff;
            color: #7c3aed;
        }

        .payment-promptpay {
            background: #ecfdf5;
            color: #065f46;
        }

        .payment-creditcard {
            background: #dbeafe;
            color: #1e40af;
        }

        .no-data {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--bg-white);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .no-data i {
            font-size: 4rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .no-data h5 {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .no-data p {
            color: var(--text-light);
            margin: 0;
        }
    </style>
</head>

<body>
<div class="main-container">
    <div class="page-header">
        <h1><i class="bi bi-check-circle"></i>จัดการคำสั่งซื้อ - สำเร็จแล้ว</h1>
    </div>

    <div class="stats-summary">
        <div class="stat-card">
            <div class="stat-value"><?= $total_orders ?></div>
            <div class="stat-label">คำสั่งซื้อสำเร็จ</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= number_format($total_revenue, 2) ?> ฿</div>
            <div class="stat-label">รายได้รวม</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= $total_orders > 0 ? number_format($total_revenue / $total_orders, 2) : '0.00' ?> ฿</div>
            <div class="stat-label">รายได้เฉลี่ยต่อคำสั่งซื้อ</div>
        </div>
    </div>

    <div class="search-section">
        <form action="" method="get" class="row g-3">
            <div class="col-md-10">
                <div class="form-floating">
                    <input type="search" name="search" class="form-control" id="search"
                        placeholder="ค้นหาคำสั่งซื้อ" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    <label for="search">ค้นหาจากชื่อสินค้า, ชื่อลูกค้า หรือรหัสคำสั่งซื้อ</label>
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" name="btn_search" class="btn btn-primary h-100 w-100">
                    <i class="bi bi-search me-2"></i>ค้นหา
                </button>
            </div>
        </form>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-container">
            <div class="table-header">
                <h3><i class="bi bi-list-check"></i>รายการคำสั่งซื้อที่สำเร็จแล้ว</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>รหัสคำสั่งซื้อ</th>
                            <th>ลูกค้า</th>
                            <th>สินค้า</th>
                            <th class="text-end">จำนวน</th>
                            <th class="text-end">ราคารวม</th>
                            <th>การชำระเงิน</th>
                            <th>วันที่สั่งซื้อ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= str_pad($row['order_id'], 6, '0', STR_PAD_LEFT) ?></td>
                                <td><?= htmlspecialchars($row['username']) ?></td>
                                <td><?= htmlspecialchars($row['item_name']) ?></td>
                                <td class="text-end"><?= number_format($row['amount']) ?></td>
                                <td class="text-end">
                                    <strong><?= number_format($row['amount'] * $row['price'], 2) ?> ฿</strong>
                                </td>
                                <td>
                                    <span class="status-badge payment-<?= $row['payment'] ?>">
                                        <?php
                                        switch ($row['payment']) {
                                            case 'promptpay':
                                                echo 'PromptPay';
                                                break;
                                            case 'creditcard':
                                                echo 'บัตรเครดิต';
                                                break;
                                            case 'cod':
                                                echo 'เก็บเงินปลายทาง';
                                                break;
                                            default:
                                                echo $row['payment'];
                                        }
                                        ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="no-data">
            <i class="bi bi-inbox"></i>
            <h5>ไม่มีคำสั่งซื้อที่สำเร็จ</h5>
            <p>ยังไม่มีคำสั่งซื้อที่เสร็จสิ้นแล้ว</p>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>