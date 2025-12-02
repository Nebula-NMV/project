<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
//     header("Location: ../login.php");
//     exit;
// }

date_default_timezone_set('Asia/Bangkok');
// ดึงข้อมูลทั้งหมดด้วย SQL
function getCount($connect, $sql) {
    $result = $connect->query($sql);
    if ($result) {
        $row = $result->fetch_assoc();
        return array_values($row)[0] ?? 0;
    }
    return 0;
}

// ดึงข้อมูลแต่ละประเภท (ใช้ตารางที่มีจริงในฐานข้อมูล)
$total_users = getCount($connect, "SELECT COUNT(*) FROM member");
$total_sellers = getCount($connect, "SELECT COUNT(*) FROM member WHERE role = 'seller'");
$total_buyers = getCount($connect, "SELECT COUNT(*) FROM member WHERE role = 'user'");
$total_admins = getCount($connect, "SELECT COUNT(*) FROM member WHERE role = 'admin'");
$total_items = getCount($connect, "SELECT COUNT(*) FROM item");
$disabled_items = getCount($connect, "SELECT COUNT(*) FROM item WHERE status_item = 'disable'");
$hidden_items = getCount($connect, "SELECT COUNT(*) FROM item WHERE status_item = 'hidden'");
$pending_orders = getCount($connect, "SELECT COUNT(*) FROM orders WHERE status_order = 'pending'");
$paid_orders = getCount($connect, "SELECT COUNT(*) FROM orders WHERE status_order = 'paid'");
$shipped_orders = getCount($connect, "SELECT COUNT(*) FROM orders WHERE status_order = 'shipped'");
$completed_orders = getCount($connect, "SELECT COUNT(*) FROM orders WHERE status_order = 'completed'");
$cancelled_orders = getCount($connect, "SELECT COUNT(*) FROM orders WHERE status_order = 'cancelled'");

// ยอดเงินต่างๆ
$total_revenue = getCount($connect, "SELECT COALESCE(SUM(oi.price * oi.amount), 0) FROM order_items oi INNER JOIN orders o ON oi.order_id = o.order_id WHERE o.status_order = 'completed'");
$pending_transactions = getCount($connect, "SELECT COUNT(*) FROM transactions WHERE status = 'pending'");
$total_shops = getCount($connect, "SELECT COUNT(*) FROM shop");
$total_reviews = getCount($connect, "SELECT COUNT(*) FROM reviews");
$total_expenses = getCount($connect, "SELECT COALESCE(SUM(expense_amount), 0) FROM expenses");

// สินค้าในตะกร้า
$total_cart_items = getCount($connect, "SELECT COUNT(*) FROM cart_items");

// โค้ดส่วนลด
$active_codes = getCount($connect, "SELECT COUNT(*) FROM codes WHERE expires > NOW()");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Marketplace Admin</title>
    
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

        .dashboard-header {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .dashboard-header h1 {
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 2.25rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .dashboard-header p {
            color: var(--text-light);
            font-size: 1.1rem;
            margin: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue) 0%, var(--light-blue) 100%);
        }

        .stat-card.success::before {
            background: linear-gradient(90deg, var(--success-green) 0%, #34d399 100%);
        }

        .stat-card.warning::before {
            background: linear-gradient(90deg, var(--warning-yellow) 0%, #fbbf24 100%);
        }

        .stat-card.danger::before {
            background: linear-gradient(90deg, var(--danger-red) 0%, #f87171 100%);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.75rem;
        }

        .stat-title {
            color: var(--text-light);
            font-size: 0.9rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-icon {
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

        .stat-card.success .stat-icon {
            background: linear-gradient(135deg, var(--success-green) 0%, #34d399 100%);
        }

        .stat-card.warning .stat-icon {
            background: linear-gradient(135deg, var(--warning-yellow) 0%, #fbbf24 100%);
        }

        .stat-card.danger .stat-icon {
            background: linear-gradient(135deg, var(--danger-red) 0%, #f87171 100%);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1;
            margin-bottom: 0.25rem;
        }

        .stat-description {
            color: var(--text-light);
            font-size: 0.85rem;
            font-weight: 500;
        }

        .section-card {
            background: var(--bg-white);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            color: var(--primary-blue);
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .info-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: var(--bg-light);
            border-radius: 8px;
            border-left: 4px solid var(--primary-blue);
        }

        .info-item.success {
            border-left-color: var(--success-green);
        }

        .info-item.warning {
            border-left-color: var(--warning-yellow);
        }

        .info-item.danger {
            border-left-color: var(--danger-red);
        }

        .info-label {
            font-weight: 500;
            color: var(--text-dark);
        }

        .info-value {
            font-weight: 600;
            color: var(--primary-blue);
        }

        .info-item.success .info-value {
            color: var(--success-green);
        }

        .info-item.warning .info-value {
            color: var(--warning-yellow);
        }

        .info-item.danger .info-value {
            color: var(--danger-red);
        }

        .chart-placeholder {
            background: linear-gradient(135deg, var(--bg-light) 0%, #e2e8f0 100%);
            border-radius: 12px;
            padding: 3rem;
            text-align: center;
            border: 2px dashed var(--border-color);
            margin-top: 1rem;
        }

        .chart-placeholder i {
            font-size: 3rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .chart-placeholder p {
            color: var(--text-light);
            font-size: 1.1rem;
            font-weight: 500;
            margin: 0;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .dashboard-header h1 {
                font-size: 1.875rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .info-list {
                grid-template-columns: 1fr;
            }
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .badge-status.success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .badge-status.warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-yellow);
        }

        .badge-status.danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }
    </style>
</head>
<body>

    <div class="main-container">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <h1>
                <i class="bi bi-speedometer2"></i>
                แดชบอร์ดผู้ดูแลระบบ
            </h1>
            <p>ภาพรวมของระบบ E-Marketplace อัพเดตล่าสุด: <?= date('d/m/Y H:i:s') ?></p>
        </div>

        <!-- Statistics Grid -->
        <div class="stats-grid">
            <!-- Users Stats -->
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">ผู้ใช้ทั้งหมด</div>
                    <div class="stat-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
                <div class="stat-number"><?= number_format($total_users) ?></div>
                <div class="stat-description">ผู้ใช้ในระบบทั้งหมด</div>
            </div>

            <div class="stat-card success">
                <div class="stat-header">
                    <div class="stat-title">ผู้ขาย</div>
                    <div class="stat-icon">
                        <i class="bi bi-shop"></i>
                    </div>
                </div>
                <div class="stat-number"><?= number_format($total_sellers) ?></div>
                <div class="stat-description">ร้านค้าในระบบ</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-title">ผู้ซื้อ</div>
                    <div class="stat-icon">
                        <i class="bi bi-person"></i>
                    </div>
                </div>
                <div class="stat-number"><?= number_format($total_buyers) ?></div>
                <div class="stat-description">ลูกค้าทั่วไป</div>
            </div>

            <div class="stat-card warning">
                <div class="stat-header">
                    <div class="stat-title">ผู้ดูแลระบบ</div>
                    <div class="stat-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                </div>
                <div class="stat-number"><?= number_format($total_admins) ?></div>
                <div class="stat-description">แอดมินระบบ</div>
            </div>

            <!-- Products Stats -->
            <div class="stat-card success">
                <div class="stat-header">
                    <div class="stat-title">สินค้าทั้งหมด</div>
                    <div class="stat-icon">
                        <i class="bi bi-box"></i>
                    </div>
                </div>
                <div class="stat-number"><?= number_format($total_items) ?></div>
                <div class="stat-description">รายการสินค้าในระบบ</div>
            </div>

            <div class="stat-card danger">
                <div class="stat-header">
                    <div class="stat-title">สินค้าที่ถูกยกเลิก</div>
                    <div class="stat-icon">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>
                <div class="stat-number"><?= number_format($disabled_items) ?></div>
                <div class="stat-description">สินค้าที่ถูกยกเลิก</div>
            </div>

            <!-- Orders Stats -->
            <div class="stat-card warning">
                <div class="stat-header">
                    <div class="stat-title">คำสั่งรอดำเนินการ</div>
                    <div class="stat-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                </div>
                <div class="stat-number"><?= number_format($pending_orders) ?></div>
                <div class="stat-description">ออเดอร์ที่รอจ่าย</div>
            </div>

            <div class="stat-card success">
                <div class="stat-header">
                    <div class="stat-title">คำสั่งสำเร็จ</div>
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
                <div class="stat-number"><?= number_format($completed_orders) ?></div>
                <div class="stat-description">ออเดอร์เสร็จสิ้น</div>
            </div>
        </div>

        <!-- Detailed Statistics -->
        <div class="section-card">
            <div class="section-title">
                <i class="bi bi-bar-chart"></i>
                รายละเอียดสถิติระบบ
            </div>
            <div class="info-list">
                <div class="info-item success">
                    <span class="info-label">ยอดขายรวม</span>
                    <span class="info-value"><?= number_format($total_revenue, 2) ?> บาท</span>
                </div>
                <div class="info-item">
                    <span class="info-label">ร้านค้าทั้งหมด</span>
                    <span class="info-value"><?= number_format($total_shops) ?> ร้าน</span>
                </div>
                <div class="info-item success">
                    <span class="info-label">เสร็จสิ้น (Completed)</span>
                    <span class="info-value"><?= number_format($completed_orders) ?>รายการ</span>
                </div>
                <div class="info-item success">
                    <span class="info-label">จำนวนโค้ดส่วนลด</span>
                    <span class="info-value"><?= number_format($active_codes) ?> โค้ด</span>
                </div>
                <div class="info-item danger">
                    <span class="info-label">ค่าใช้จ่ายรวม</span>
                    <span class="info-value"><?= number_format($total_expenses, 2) ?> บาท</span>
                </div>
                <!-- <div class="info-item danger">
                    <span class="info-label">คำสั่งยกเลิก</span>
                    <span class="info-value"><?= number_format($cancelled_orders) ?> รายการ</span>
                </div> -->
            </div>
        </div>

        <!-- Orders Status Breakdown -->
        <!-- <div class="section-card">
            <div class="section-title">
                <i class="bi bi-list-check"></i>
                สถานะคำสั่งซื้อ
            </div>
            <div class="info-list">
                <div class="info-item warning">
                    <span class="info-label">รอดำเนินการ (Pending)</span>
                    <span class="info-value"><?= number_format($pending_orders) ?> รายการ</span>
                </div>
                <div class="info-item success">
                    <span class="info-label">เสร็จสิ้น (Completed)</span>
                    <span class="info-value"><?= number_format($completed_orders) ?> รายการ</span>
                </div>
                <div class="info-item danger">
                    <span class="info-label">ยกเลิก (Cancelled)</span>
                    <span class="info-value"><?= number_format($cancelled_orders) ?> รายการ</span>
                </div>
            </div>
        </div> -->

        <!-- Chart Section -->
        <!-- <div class="section-card">
            <div class="section-title">
                <i class="bi bi-graph-up"></i>
                กราฟยอดขาย
            </div>
            <p class="text-muted">แสดงยอดขายตามช่วงเวลา (สามารถเลือกดูได้หลายรูปแบบ)</p>
            
            <div class="row mt-3 mb-3">
                <div class="col-md-4">
                    <span class="badge-status success">
                        <i class="bi bi-calendar-day"></i>
                        รายวัน
                    </span>
                </div>
                <div class="col-md-4">
                    <span class="badge-status warning">
                        <i class="bi bi-calendar-week"></i>
                        รายสัปดาห์
                    </span>
                </div>
                <div class="col-md-4">
                    <span class="badge-status">
                        <i class="bi bi-calendar-month"></i>
                        รายเดือน
                    </span>
                </div>
            </div>
            
            <div class="chart-placeholder">
                <i class="bi bi-bar-chart-line"></i>
                <p>พื้นที่แสดงกราฟ (สามารถใช้ Chart.js หรือ Google Charts)</p>
            </div> -->
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>