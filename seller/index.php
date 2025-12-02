<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

// Enforce seller session and use dynamic shop_id
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'seller' || !isset($_SESSION['shop_id'])) {
    header("Location: ../login.php");
    exit;
}
$shop_id = (int) $_SESSION['shop_id'];

// Calculate sales statistics
$sql_total_sales = "SELECT 
    COUNT(DISTINCT o.order_id) as total_orders,
    COALESCE(SUM(oi.amount * oi.price), 0) as total_sales,
    CASE 
        WHEN COUNT(DISTINCT o.order_id) = 0 THEN 0 
        ELSE COALESCE(SUM(oi.amount * oi.price), 0) / COUNT(DISTINCT o.order_id) 
    END as avg_order_value
FROM orders o 
INNER JOIN order_items oi ON o.order_id = oi.order_id 
WHERE o.shop_id = $shop_id AND o.status_order = 'completed'";
$sales_result = $connect->query($sql_total_sales);
$sales_data = $sales_result->fetch_assoc();

// Today's sales
$sql_today_sales = "SELECT 
    COUNT(DISTINCT o.order_id) as today_orders,
    COALESCE(SUM(oi.amount * oi.price), 0) as today_sales
FROM orders o 
INNER JOIN order_items oi ON o.order_id = oi.order_id 
WHERE o.shop_id = $shop_id 
AND o.status_order = 'completed' 
AND DATE(o.created_at) = CURDATE()";
$today_result = $connect->query($sql_today_sales);
$today_data = $today_result->fetch_assoc();

// This month's sales
$sql_month_sales = "SELECT 
    COUNT(DISTINCT o.order_id) as month_orders,
    COALESCE(SUM(oi.amount * oi.price), 0) as month_sales
FROM orders o 
INNER JOIN order_items oi ON o.order_id = oi.order_id 
WHERE o.shop_id = $shop_id 
AND o.status_order = 'completed' 
AND MONTH(o.created_at) = MONTH(CURDATE()) 
AND YEAR(o.created_at) = YEAR(CURDATE())";
$month_result = $connect->query($sql_month_sales);
$month_data = $month_result->fetch_assoc();

// Low stock products (amount < 10)
$sql_low_stock = "SELECT * FROM item 
WHERE shop_id = $shop_id 
AND amount < 10 
AND status_item = 'enable'
ORDER BY amount ASC
LIMIT 10";
$low_stock_result = $connect->query($sql_low_stock);

// Recent orders (grouped by order to avoid duplicates)
$sql_recent_orders = "SELECT 
    o.*, 
    m.username,
    SUM(oi.amount) AS items_count,
    SUM(oi.amount * oi.price) AS order_total,
    MIN(i.img_item) AS img_item,
    MIN(i.item_name) AS item_name
FROM orders o
INNER JOIN order_items oi ON o.order_id = oi.order_id
INNER JOIN item i ON oi.item_id = i.item_id
INNER JOIN member m ON o.user_id = m.user_id
WHERE o.shop_id = $shop_id
GROUP BY o.order_id
ORDER BY o.created_at DESC
LIMIT 5";
$recent_orders_result = $connect->query($sql_recent_orders);
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แดชบอร์ดยอดขาย - E-Marketplace</title>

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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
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

        .stat-card.total::before {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
        }

        .stat-card.today::before {
            background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
        }

        .stat-card.month::before {
            background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
        }

        .stat-card.average::before {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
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

        .total .stat-icon {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
        }

        .today .stat-icon {
            background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .month .stat-icon {
            background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
        }

        .average .stat-icon {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .stat-label {
            font-size: 1rem;
            color: var(--text-light);
            font-weight: 500;
        }

        .stat-sublabel {
            font-size: 0.875rem;
            color: var(--text-light);
            margin-top: 0.25rem;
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

        .product-item,
        .order-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .product-item:hover,
        .order-item:hover {
            border-color: var(--primary-blue);
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.1);
            transform: translateY(-1px);
        }

        .product-image,
        .order-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid var(--border-color);
        }

        .product-info,
        .order-info {
            flex: 1;
        }

        .product-name,
        .order-customer {
            font-weight: 600;
            color: var(--text-dark);
            margin: 0 0 0.25rem 0;
            font-size: 1rem;
        }

        .product-details,
        .order-details {
            color: var(--text-light);
            font-size: 0.875rem;
        }

        .stock-warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .stock-critical {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
        }

        .order-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-paid {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-completed {
            background: #d1fae5;
            color: #065f46;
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
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .product-item,
            .order-item {
                flex-direction: column;
                text-align: center;
            }

            .product-image,
            .order-image {
                align-self: center;
            }
        }
    </style>
</head>

<body>

    <div class="main-container">
    <div class="page-header">
        <h1><i class="bi bi-bar-chart-fill"></i> แดชบอร์ดร้านค้า</h1>
        <p class="text-secondary">ข้อมูลสรุปยอดขายและสินค้าสำหรับร้านของคุณ</p>
    </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-icon">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div class="stat-value"><?= number_format($sales_data['total_sales'] ?? 0, 2) ?> ฿</div>
                <div class="stat-label">ยอดขายทั้งหมด</div>
                <div class="stat-sublabel"><?= number_format($sales_data['total_orders'] ?? 0) ?> คำสั่งซื้อ</div>
            </div>

            <div class="stat-card today">
                <div class="stat-icon">
                    <i class="bi bi-calendar-day"></i>
                </div>
                <div class="stat-value"><?= number_format($today_data['today_sales'] ?? 0, 2) ?> ฿</div>
                <div class="stat-label">ยอดขายวันนี้</div>
                <div class="stat-sublabel"><?= number_format($today_data['today_orders'] ?? 0) ?> คำสั่งซื้อ</div>
            </div>

            <div class="stat-card month">
                <div class="stat-icon">
                    <i class="bi bi-calendar-month"></i>
                </div>
                <div class="stat-value"><?= number_format($month_data['month_sales'] ?? 0, 2) ?> ฿</div>
                <div class="stat-label">ยอดขายเดือนนี้</div>
                <div class="stat-sublabel"><?= number_format($month_data['month_orders'] ?? 0) ?> คำสั่งซื้อ</div>
            </div>

            <div class="stat-card average">
                <div class="stat-icon">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div class="stat-value"><?= number_format($sales_data['avg_order_value'] ?? 0, 2) ?> ฿</div>
                <div class="stat-label">ยอดขายเฉลี่ยต่อออเดอร์</div>
                <div class="stat-sublabel">มูลค่าเฉลี่ย</div>
            </div>
        </div>

        <div class="row">
            <!-- Low Stock Products -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h2><i class="bi bi-exclamation-triangle"></i>สินค้าที่ใกล้หมดสต็อก</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($low_stock_result && $low_stock_result->num_rows > 0): ?>
                            <?php while ($row = $low_stock_result->fetch_assoc()): ?>
    <div class="product-item">
        <?php
        $defaultImage = "default.png"; // fallback
        $firstImage = $defaultImage;

        if (!empty($row['img_item'])) {
            $images = explode(",", $row['img_item']);
            $candidate = trim($images[0]); // เอารูปแรก

            $filePath = __DIR__ . "/../system/asset/photo/item/" . $candidate; // path จริงใน server
            if (file_exists($filePath) && is_file($filePath)) {
                $firstImage = $candidate;
            }
        }
        ?>
        <img src="../system/asset/photo/item/<?= htmlspecialchars($firstImage) ?>"
             alt="รูปภาพสินค้า" class="product-image">

        <div class="product-info">
            <div class="product-name"><?= htmlspecialchars($row['item_name']) ?></div>
            <div class="product-details">
                รหัสสินค้า: <?= htmlspecialchars($row['item_id']) ?> |
                ราคา: <?= number_format($row['price'], 2) ?> ฿
            </div>
        </div>
        <div class="stock-warning <?= $row['amount'] <= 10 ? 'stock-critical' : '' ?>">
            คงเหลือ: <?= $row['amount'] ?>
        </div>
    </div>
<?php endwhile; ?>

                        <?php else: ?>
                            <div class="no-data">
                                <i class="bi bi-check-circle"></i>
                                <h4>สต็อกสินค้าเพียงพอ</h4>
                                <p>ไม่มีสินค้าที่ใกล้หมดสต็อก</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h2><i class="bi bi-clock-history"></i>คำสั่งซื้อล่าสุด</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($recent_orders_result && $recent_orders_result->num_rows > 0): ?>
                            <?php while ($row = $recent_orders_result->fetch_assoc()): ?>
                                <div class="order-item">
                                    <?php
                                    $images = array_filter(array_map('trim', explode(",", $row['img_item'])));
                                    $first_image = !empty($images) ? $images[0] : 'default.jpg';
                                    ?>
                                    <?php
                                    $defaultImage = "default.png"; // รูป fallback
                                    $firstImage = $defaultImage;

                                    if (!empty($row['img_item'])) {
                                        $images = explode(",", $row['img_item']);
                                        $candidate = trim($images[0]); // เอารูปแรก

                                        $filePath = __DIR__ . "/../system/asset/photo/item/" . $candidate; // path จริงใน server
                                        if (file_exists($filePath) && is_file($filePath)) {
                                            $firstImage = $candidate;
                                        }
                                    }
                                    ?>

                                    <img src="../system/asset/photo/item/<?= htmlspecialchars($firstImage) ?>"
                                        alt="รูปภาพสินค้า" class="order-image">
                                    <div class="order-info">
                                        <div class="order-customer">
                                            <?= htmlspecialchars($row['username']) ?> - <?= htmlspecialchars($row['item_name']) ?>
                                        </div>
                                        <div class="order-details">
                                            จำนวน: <?= $row['items_count'] ?> |
                                            ราคา: <?= number_format($row['order_total'], 2) ?> ฿ |
                                            <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
                                        </div>
                                    </div>
                                    <div class="order-status status-<?= $row['status_order'] ?>">
                                        <?php
                                        switch ($row['status_order']) {
                                            case 'pending':
                                                echo 'รอการชำระ';
                                                break;
                                            case 'paid':
                                                echo 'ชำระแล้ว';
                                                break;
                                            case 'shipped':
                                                echo 'จัดส่งแล้ว';
                                                break;
                                            case 'completed':
                                                echo 'สำเร็จ';
                                                break;
                                            case 'cancelled':
                                                echo 'ยกเลิก';
                                                break;
                                            default:
                                                echo $row['status_order'];
                                        }
                                        ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="no-data">
                                <i class="bi bi-cart-x"></i>
                                <h4>ไม่มีคำสั่งซื้อ</h4>
                                <p>ยังไม่มีคำสั่งซื้อในระบบ</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>



        <!-- Bootstrap JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Add hover effects to stat cards
                const statCards = document.querySelectorAll('.stat-card');
                statCards.forEach(card => {
                    card.addEventListener('mouseenter', function() {
                        this.style.transform = 'translateY(-8px) scale(1.02)';
                    });

                    card.addEventListener('mouseleave', function() {
                        this.style.transform = 'translateY(-4px) scale(1)';
                    });
                });

                // Auto-refresh page every 5 minutes to keep data current
                setInterval(() => {
                    window.location.reload();
                }, 300000);
            });
        </script>

</body>

</html>