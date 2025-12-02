<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการคำสั่งซื้อ - E-Marketplace Admin</title>
    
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
            max-height: 70vh;
            overflow-y: auto;
        }

        .table {
            margin: 0;
            border: none;
            font-size: 0.9rem;
        }

        .table th {
            background: var(--bg-light);
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem 0.75rem;
            border: none;
            position: sticky;
            top: 0;
            z-index: 10;
            white-space: nowrap;
        }

        .table td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
            border-top: 1px solid #f1f5f9;
        }

        .table tbody tr:hover {
            background-color: rgba(37, 99, 235, 0.02);
        }

        .order-number {
            font-weight: 600;
            color: var(--primary-blue);
            font-size: 0.95rem;
        }

        .order-id {
            color: var(--text-light);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .customer-info {
            color: var(--text-dark);
            font-weight: 500;
        }

        .customer-id {
            color: var(--text-light);
            font-size: 0.8rem;
        }

        .shop-info {
            color: var(--text-dark);
            font-weight: 500;
        }

        .shop-id {
            color: var(--text-light);
            font-size: 0.8rem;
        }

        .total-amount {
            color: var(--success-green);
            font-weight: 600;
            font-size: 1rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.8rem;
            border-radius: 16px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            white-space: nowrap;
        }

        .status-badge.pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-yellow);
        }

        .status-badge.paid {
            background: rgba(59, 130, 246, 0.1);
            color: var(--light-blue);
        }

        .status-badge.shipped {
            background: rgba(139, 69, 19, 0.1);
            color: #8b4513;
        }

        .status-badge.completed {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .status-badge.cancelled {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .payment-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.7rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .payment-badge.promptpay {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .payment-badge.creditcard {
            background: rgba(59, 130, 246, 0.1);
            color: var(--light-blue);
        }

        .payment-badge.cod {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-yellow);
        }

        .items-detail {
            max-width: 300px;
            font-size: 0.8rem;
            line-height: 1.4;
            color: var(--text-light);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .items-detail:hover {
            white-space: normal;
            background: var(--bg-light);
            padding: 0.5rem;
            border-radius: 6px;
            position: relative;
            z-index: 5;
        }

        .date-cell {
            color: var(--text-light);
            font-size: 0.85rem;
            white-space: nowrap;
        }

        .btn-edit-sm {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-edit-sm:hover {
            background: linear-gradient(135deg, var(--hover-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px -2px rgba(37, 99, 235, 0.3);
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

        .no-orders {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--bg-white);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .no-orders i {
            font-size: 4rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .no-orders h5 {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .no-orders p {
            color: var(--text-light);
            margin: 0;
        }

        .detail-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            padding: 0.25rem 0;
        }

        .detail-icon {
            width: 18px;
            color: var(--primary-blue);
            flex-shrink: 0;
            margin-top: 0.1rem;
        }

        .detail-content {
            flex: 1;
            min-width: 0;
        }

        .detail-label {
            font-weight: 600;
            color: var(--text-dark);
            display: block;
            margin-bottom: 0.25rem;
            font-size: 0.9rem;
        }

        .detail-value {
            color: var(--text-light);
            font-weight: 400;
            word-break: break-word;
            font-size: 0.9rem;
        }

        .items-detail-modal {
            background: var(--bg-light);
            border-radius: 8px;
            padding: 0.75rem;
            font-size: 0.85rem;
            line-height: 1.4;
            max-height: 120px;
            overflow-y: auto;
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
        
        @media (max-width: 1200px) {
            .items-detail {
                max-width: 200px;
            }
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
                font-size: 0.75rem;
            }

            .items-detail {
                max-width: 150px;
            }

            .status-badge,
            .payment-badge {
                font-size: 0.7rem;
                padding: 0.3rem 0.6rem;
            }
        }
    </style>
</head>

<body>
    <?php
    // Query หลัก - ใช้ตาราง orders, order_items และ JOIN กับตารางอื่น
    $allowedTypes = [
        'order_id', 
        'user_id', 
        'shop_id',
        'status_order',
        'payment'
    ];

    $sql = "SELECT 
                o.order_id, 
                o.user_id, 
                o.shop_id, 
                o.status_order, 
                o.payment, 
                o.created_at as order_date,
                m.username, 
                s.shop_name,
                GROUP_CONCAT(CONCAT(i.item_name, ' (', oi.amount, ' ชิ้น @', oi.price, ' บาท)') SEPARATOR ', ') as items_detail,
                SUM(oi.amount * oi.price) as total_amount
            FROM orders o 
            INNER JOIN member m ON m.user_id = o.user_id 
            INNER JOIN shop s ON s.shop_id = o.shop_id
            LEFT JOIN order_items oi ON oi.order_id = o.order_id
            LEFT JOIN item i ON i.item_id = oi.item_id
            WHERE 1";
    
    if (!empty($_GET['search']) && !empty($_GET['type'])) {
        $search = $connect->real_escape_string($_GET['search']);
        $type = $_GET['type'];

        if (in_array($type, $allowedTypes)) {
            if (in_array($type, ['order_id', 'user_id', 'shop_id'])) {
                $sql .= " AND o.$type = " . intval($search);
            } else {
                $sql .= " AND o.$type LIKE '%$search%'";
            }
        }
    }

    $sql .= " GROUP BY o.order_id ORDER BY o.created_at DESC";

    $result = $connect->query($sql);

    if (!$result) {
        die("Query Error: " . $connect->error);
    }
    ?>

    <?php
    if (!empty($_SESSION['success'])) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'สำเร็จ!',
                    text: '{$_SESSION['success']}',
                    icon: 'success',
                    confirmButtonText: 'ตกลง'
                });
            });
        </script>";
        unset($_SESSION['success']);
    } elseif (!empty($_SESSION['error'])) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'เกิดข้อผิดพลาด!',
                    text: '{$_SESSION['error']}',
                    icon: 'error',
                    confirmButtonText: 'ตกลง'
                });
            });
        </script>";
        unset($_SESSION['error']);
    }
    ?>

    <div class="main-container">
        <div class="page-header">
            <h1>
                <i class="bi bi-receipt"></i>
                จัดการคำสั่งซื้อ
            </h1>
            <p class="text-muted mb-0">จัดการและติดตามสถานะคำสั่งซื้อในระบบ E-Marketplace</p>
        </div>

        <div class="search-section">
            <div class="search-title">
                <i class="bi bi-search"></i>
                ค้นหาคำสั่งซื้อ
            </div>
            <form action="" method="get">
                <div class="input-group">
                    <input type="search" class="form-control" name="search" 
                           placeholder="ค้นหา..." 
                           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    
                    <select name="type" class="form-select w-auto" style="max-width: 15%;" required>
                        <option value="order_id" <?= (($_GET['type'] ?? '') === 'order_id') ? 'selected' : '' ?>>รหัสคำสั่งซื้อ</option>
                        <option value="user_id" <?= (($_GET['type'] ?? '') === 'user_id') ? 'selected' : '' ?>>รหัสลูกค้า</option>
                        <option value="shop_id" <?= (($_GET['type'] ?? '') === 'shop_id') ? 'selected' : '' ?>>รหัสร้านค้า</option>
                        <option value="status_order" <?= (($_GET['type'] ?? '') === 'status_order') ? 'selected' : '' ?>>สถานะ</option>
                        <option value="payment" <?= (($_GET['type'] ?? '') === 'payment') ? 'selected' : '' ?>>การชำระเงิน</option>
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
                    <h3>รายการคำสั่งซื้อทั้งหมด (<?= $result->num_rows ?> รายการ)</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="min-width: 120px;">คำสั่งซื้อ</th>
                                <th style="min-width: 140px;">ลูกค้า</th>
                                <th style="min-width: 140px;">ร้านค้า</th>
                                <th style="min-width: 300px;">รายการสินค้า</th>
                                <th class="text-end" style="min-width: 100px;">ยอดรวม</th>
                                <th class="text-center" style="min-width: 100px;">การชำระเงิน</th>
                                <th class="text-center" style="min-width: 120px;">สถานะ</th>
                                <th class="text-center" style="min-width: 120px;">วันที่</th>
                                <th class="text-center" style="min-width: 80px;">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr data-order_id="<?= htmlspecialchars($row['order_id']) ?>"
                                    data-user_id="<?= htmlspecialchars($row['user_id']) ?>"
                                    data-username="<?= htmlspecialchars($row['username']) ?>"
                                    data-shop_id="<?= htmlspecialchars($row['shop_id']) ?>"
                                    data-shop_name="<?= htmlspecialchars($row['shop_name']) ?>"
                                    data-status_order="<?= htmlspecialchars($row['status_order']) ?>"
                                    data-payment="<?= htmlspecialchars($row['payment']) ?>"
                                    data-total_amount="<?= htmlspecialchars($row['total_amount'] ?? 0) ?>"
                                    data-items_detail="<?= htmlspecialchars($row['items_detail'] ?? '') ?>"
                                    data-order_date="<?= date('d/m/Y H:i', strtotime($row['order_date'])) ?>">
                                    <td>
                                        <div class="order-number">#<?= str_pad($row['order_id'], 6, '0', STR_PAD_LEFT) ?></div>
                                        <div class="order-id">ID: <?= $row['order_id'] ?></div>
                                    </td>

                                    <td>
                                        <div class="customer-info"><?= htmlspecialchars($row['username']) ?></div>
                                        <div class="customer-id">ID: <?= $row['user_id'] ?></div>
                                    </td>

                                    <td>
                                        <div class="shop-info"><?= htmlspecialchars($row['shop_name']) ?></div>
                                        <div class="shop-id">ID: <?= $row['shop_id'] ?></div>
                                    </td>

                                    <td>
                                        <div class="items-detail" title="<?= htmlspecialchars($row['items_detail'] ?? 'ไม่มีรายการสินค้า') ?>">
                                            <?= htmlspecialchars($row['items_detail'] ?? 'ไม่มีรายการสินค้า') ?>
                                        </div>
                                    </td>

                                    <td class="text-end">
                                        <?php if (!empty($row['total_amount']) && floatval($row['total_amount']) > 0): ?>
                                            <div class="total-amount"><?= number_format($row['total_amount'], 2) ?> บาท</div>
                                        <?php else: ?>
                                            <div class="text-muted">ไม่ระบุ</div>
                                        <?php endif; ?>
                                    </td>


                                    <td class="text-center">
                                        <span class="payment-badge <?= $row['payment'] ?>">
                                            <?php
                                            $paymentIcons = [
                                                'promptpay' => 'bi-phone',
                                                'creditcard' => 'bi-credit-card',
                                                'cod' => 'bi-cash'
                                            ];
                                            $paymentTexts = [
                                                'promptpay' => 'PromptPay',
                                                'creditcard' => 'บัตรเครดิต',
                                                'cod' => 'เก็บเงินปลายทาง'
                                            ];
                                            ?>
                                            <i class="bi <?= $paymentIcons[$row['payment']] ?? 'bi-question-circle' ?>"></i>
                                            <?= $paymentTexts[$row['payment']] ?? $row['payment'] ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="status-badge <?= $row['status_order'] ?>">
                                            <?php
                                            $statusIcons = [
                                                'pending' => 'bi-clock',
                                                'paid' => 'bi-check-circle',
                                                'shipped' => 'bi-truck',
                                                'completed' => 'bi-check-circle-fill',
                                                'cancelled' => 'bi-x-circle'
                                            ];
                                            $statusTexts = [
                                                'pending' => 'รอดำเนินการ',
                                                'paid' => 'ชำระเงินแล้ว',
                                                'shipped' => 'จัดส่งแล้ว',
                                                'completed' => 'เสร็จสิ้น',
                                                'cancelled' => 'ยกเลิก'
                                            ];
                                            ?>
                                            <i class="bi <?= $statusIcons[$row['status_order']] ?? 'bi-question-circle' ?>"></i>
                                            <?= $statusTexts[$row['status_order']] ?? $row['status_order'] ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="date-cell"><?= date('d/m/Y H:i', strtotime($row['order_date'])) ?></div>
                                    </td>

                                    <td class="text-center">
                                        <button class="btn-edit-sm" onclick="openEditModal(this.closest('tr'))">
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
            <div class="no-orders">
                <i class="bi bi-receipt"></i>
                <h5>ไม่พบคำสั่งซื้อ</h5>
                <p>ไม่มีคำสั่งซื้อในระบบหรือไม่พบข้อมูลที่ค้นหา</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">
                        <i class="bi bi-receipt-cutoff me-2"></i>
                        แก้ไขข้อมูลคำสั่งซื้อ
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="../system/admin/manage_orders.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="order_id" id="modal_order_id">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="user_id" id="modal_user_id" 
                                           placeholder="รหัสลูกค้า" readonly>
                                    <label for="modal_user_id">รหัสลูกค้า</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="username" id="modal_username" 
                                           placeholder="ชื่อลูกค้า" readonly>
                                    <label for="modal_username">ชื่อลูกค้า</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                             <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="shop_id" id="modal_shop_id" 
                                           placeholder="รหัสร้านค้า" readonly>
                                    <label for="modal_shop_id">รหัสร้านค้า</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="shop_name" id="modal_shop_name" 
                                           placeholder="ชื่อร้านค้า" readonly>
                                    <label for="modal_shop_name">ชื่อร้านค้า</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="total_amount" id="modal_total_amount" 
                                           placeholder="ยอดรวม" readonly>
                                    <label for="modal_total_amount">ยอดรวม (บาท)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="order_date" id="modal_order_date" 
                                           placeholder="วันที่สั่งซื้อ" readonly>
                                    <label for="modal_order_date">วันที่สั่งซื้อ</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-floating mb-3">
                             <textarea class="form-control" name="items_detail" id="modal_items_detail" 
                                      placeholder="รายการสินค้า" style="height: 100px" readonly></textarea>
                            <label for="modal_items_detail">รายการสินค้า</label>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select class="form-select" name="status_order" id="modal_status_order" required>
                                        <option value="">-- เลือกสถานะ --</option>
                                        <option value="pending">รอดำเนินการ</option>
                                        <option value="paid">ชำระเงินแล้ว</option>
                                        <option value="shipped">จัดส่งแล้ว</option>
                                        <option value="completed">เสร็จสิ้น</option>
                                        <option value="cancelled">ยกเลิก</option>
                                    </select>
                                    <label for="modal_status_order">สถานะคำสั่งซื้อ</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select class="form-select" name="payment" id="modal_payment" required>
                                        <option value="">-- เลือกการชำระเงิน --</option>
                                        <option value="promptpay">PromptPay</option>
                                        <option value="creditcard">บัตรเครดิต</option>
                                        <option value="cod">เก็บเงินปลายทาง</option>
                                    </select>
                                    <label for="modal_payment">วิธีการชำระเงิน</label>
                                </div>
                            </div>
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
        function openEditModal(row) {
            if (!row) return;

            // Get data from row's data attributes
            const order_id = row.getAttribute('data-order_id');
            const user_id = row.getAttribute('data-user_id');
            const username = row.getAttribute('data-username');
            const shop_id = row.getAttribute('data-shop_id');
            const shop_name = row.getAttribute('data-shop_name');
            const status_order = row.getAttribute('data-status_order');
            const payment = row.getAttribute('data-payment');
            const total_amount = row.getAttribute('data-total_amount');
            const items_detail = row.getAttribute('data-items_detail');
            const order_date = row.getAttribute('data-order_date');

            // Populate the modal form fields
            document.getElementById('modal_order_id').value = order_id;
            document.getElementById('modal_user_id').value = user_id;
            document.getElementById('modal_username').value = username;
            document.getElementById('modal_shop_id').value = shop_id;
            document.getElementById('modal_shop_name').value = shop_name;
            document.getElementById('modal_status_order').value = status_order;
            document.getElementById('modal_payment').value = payment;
            document.getElementById('modal_order_date').value = order_date;
            document.getElementById('modal_items_detail').value = items_detail;
            
            // Format total amount with 2 decimal places and THB currency
            const formattedTotal = parseFloat(total_amount) > 0 ? parseFloat(total_amount).toLocaleString('th-TH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) : 'ไม่ระบุ';
            document.getElementById('modal_total_amount').value = formattedTotal + (formattedTotal !== 'ไม่ระบุ' ? ' บาท' : '');

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        }
    </script>
</body>
</html>