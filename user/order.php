<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}
$user_id = $connect->real_escape_string($_SESSION['user_id']);
// $user_id = "7"; // Updated to match existing user in database

// Adjusting the SQL query to only show 'success' orders
$sql = "SELECT orders.*, order_items.*, item.*, member.username, order_items.amount as amount_from_order_items
        FROM orders
        INNER JOIN order_items ON orders.order_id = order_items.order_id
        INNER JOIN item ON item.item_id = order_items.item_id
        INNER JOIN member ON member.user_id = orders.user_id
        WHERE orders.user_id = '$user_id' AND orders.status_order = 'completed'
        ORDER BY orders.created_at DESC";

$result = $connect->query($sql);
if (!$result) {
    die("Query Error: " . $connect->error);
}

// คำนวณสถิติ
$totalOrders = 0;
$completedItems = 0;
$totalPrice = 0;
$pendingItems = 0;
$ordersData = [];

// Store data and calculate stats
$orderIds = []; // To store unique order IDs
while ($row = $result->fetch_assoc()) {
    $ordersData[] = $row;
    $totalPrice += $row['price'] * $row['amount_from_order_items'];

    // Count unique orders
    if (!in_array($row['order_id'], $orderIds)) {
        $orderIds[] = $row['order_id'];
        $totalOrders++;
    }

    // Count item statuses
    if ($row['status'] === 'success') {
        $completedItems++;
    } elseif ($row['status'] === 'unsuccess') {
        $pendingItems++;
    }
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ประวัติการสั่งซื้อ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .order-card-item:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }
    </style>
</head>

<body class="bg-light min-vh-100">
    <div class="container py-5">
        <div class="mb-4">
            <h1 class="h3 font-weight-bold text-dark mb-1">ประวัติการสั่งซื้อ</h1>
            <p class="text-secondary">ดูประวัติคำสั่งซื้อและสถานะการสั่งซื้อทั้งหมด</p>
        </div>

        <?php if (!empty($ordersData)): ?>
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-3">
                    <div class="card p-4 h-100">
                        <div class="d-flex align-items-center">
                            <div class="p-3 bg-primary-subtle text-primary rounded-circle">
                                <i class="bi bi-file-text-fill h4 mb-0"></i>
                            </div>
                            <div class="ms-3">
                                <p class="mb-0 text-secondary">คำสั่งซื้อทั้งหมด</p>
                                <p class="h5 fw-bold text-dark mb-0"><?= $totalOrders ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="card p-4 h-100">
                        <div class="d-flex align-items-center">
                            <div class="p-3 bg-warning-subtle text-warning rounded-circle">
                                <i class="bi bi-clock-fill h4 mb-0"></i>
                            </div>
                            <div class="ms-3">
                                <p class="mb-0 text-secondary">รอดำเนินการ</p>
                                <p class="h5 fw-bold text-dark mb-0"><?= $pendingItems ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="card p-4 h-100">
                        <div class="d-flex align-items-center">
                            <div class="p-3 bg-success-subtle text-success rounded-circle">
                                <i class="bi bi-check-circle-fill h4 mb-0"></i>
                            </div>
                            <div class="ms-3">
                                <p class="mb-0 text-secondary">สำเร็จแล้ว</p>
                                <p class="h5 fw-bold text-dark mb-0"><?= $completedItems ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="card p-4 h-100">
                        <div class="d-flex align-items-center">
                            
                            <div class="ms-3">
                                <p class="mb-0 text-secondary">ยอดรวมทั้งหมด</p>
                                <p class="h5 fw-bold text-dark mb-0"><?= number_format($totalPrice, 2) ?> ฿</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="list-group">
                <?php foreach ($ordersData as $row): ?>
                    <div class="card mb-3 order-card-item">
                        <div class="card-body">
                            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between mb-4">
                                <div class="d-flex align-items-center mb-3 mb-lg-0">
                                    <?php
                                    $defaultImage = "default.png";
                                    $firstImage = $defaultImage;

                                    if (!empty($row['img_item'])) {
                                        $images = explode(",", $row['img_item']);
                                        $candidate = trim($images[0]);
                                        $filePath = __DIR__ . "/../system/asset/photo/item/" . $candidate;
                                        if (file_exists($filePath) && is_file($filePath)) {
                                            $firstImage = $candidate;
                                        }
                                    }
                                    ?>
                                    <img src="../system/asset/photo/item/<?= htmlspecialchars($firstImage) ?>"
                                        alt="รูปสินค้า" class="img-thumbnail rounded me-3" style="width: 80px; height: 80px; object-fit: cover;">
                                    <div>
                                        <h5 class="card-title fw-semibold mb-1"><?= htmlspecialchars($row['item_name']) ?></h5>
                                        <div class="d-flex align-items-center text-secondary small">
                                            <span class="me-3">คำสั่งซื้อ: <span class="fw-medium">#<?= htmlspecialchars($row['order_id']) ?></span></span>
                                            <span class="me-3">จำนวน: <span class="fw-medium"><?= htmlspecialchars($row['amount_from_order_items']) ?> ชิ้น</span></span>
                                            <span>ราคา: <span class="fw-medium text-primary"><?= number_format($row['price'], 2) ?> ฿</span></span>
                                        </div>
                                        <small class="text-muted mt-1 d-block">
                                            วันที่สั่งซื้อ: <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
                                        </small>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center">
                                    <?php
                                    $itemStatus = $row['status'];
                                    $statusClass = '';
                                    $statusText = '';
                                    $statusIcon = '';

                                    switch ($itemStatus) {
                                        case 'unsuccess':
                                            $statusClass = 'bg-warning-subtle text-warning border-warning';
                                            $statusText = 'รอร้านค้าดำเนินการ';
                                            $statusIcon = '<i class="bi bi-clock-fill me-1"></i>';
                                            break;
                                        case 'success':
                                            $statusClass = 'bg-success-subtle text-success border-success';
                                            $statusText = 'สำเร็จแล้ว';
                                            $statusIcon = '<i class="bi bi-check-circle-fill me-1"></i>';
                                            break;
                                        default:
                                            $statusClass = 'bg-secondary-subtle text-secondary border-secondary';
                                            $statusText = htmlspecialchars($itemStatus);
                                            $statusIcon = '<i class="bi bi-info-circle-fill me-1"></i>';
                                    }
                                    ?>

                                    <span class="badge rounded-pill border py-2 px-3 <?= $statusClass ?> d-flex align-items-center me-3">
                                        <?= $statusIcon ?>
                                        <span><?= $statusText ?></span>
                                    </span>

                                    <div class="text-end">
                                        <div class="h5 fw-bold text-dark mb-0"><?= number_format($row['price'] * $row['amount_from_order_items'], 2) ?> ฿</div>
                                        <div class="small text-secondary">ยอดรวม</div>
                                    </div>
                                </div>
                            </div>

                            <?php if ($row['status'] == 'success'): ?>
                                <hr class="my-4">
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                                    <div class="d-flex align-items-center text-success small mb-3 mb-md-0">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        สินค้าได้รับเรียบร้อยแล้ว
                                    </div>

                                    <form action="../system/user/order.php" method="post" class="d-flex flex-column flex-md-row align-items-md-center justify-content-end w-100">
                                        <input type="hidden" name="order_id" value="<?= htmlspecialchars($row['order_id']) ?>">
                                        <input type="hidden" name="item_id" value="<?= htmlspecialchars($row['item_id']) ?>">
                                        <div class="d-flex align-items-center w-100 mb-2 mb-md-0 me-md-3">
                                            <select name="rating" required class="form-select me-2">
                                                <option value="">เลือกดาว</option>
                                                <option value="5">⭐⭐⭐⭐⭐ (5 ดาว)</option>
                                                <option value="4">⭐⭐⭐⭐ (4 ดาว)</option>
                                                <option value="3">⭐⭐⭐ (3 ดาว)</option>
                                                <option value="2">⭐⭐ (2 ดาว)</option>
                                                <option value="1">⭐ (1 ดาว)</option>
                                            </select>
                                            <input type="text" name="comment" placeholder="เขียนรีวิวสินค้า..." required
                                                class="form-control me-2">
                                        </div>
                                        <button type="submit" name="btn_submit"
                                            class="btn btn-primary w-50 w-md-auto">
                                            ส่งรีวิว
                                        </button>
                                    </form>
                                </div>
                            <?php endif ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <div class="card p-5 text-center">
                <div class="d-flex justify-content-center mb-4">
                    <i class="bi bi-file-earmark-text-fill display-1 text-secondary"></i>
                </div>
                <h3 class="h5 fw-medium text-dark mb-2">ไม่มีประวัติการสั่งซื้อ</h3>
                <p class="text-secondary mb-4">คุณยังไม่เคยสั่งซื้อสินค้า เริ่มเลือกซื้อสินค้าได้เลย</p>
                <a href="./index.php" class="btn btn-primary d-inline-flex align-items-center justify-content-center px-4 py-2 mx-auto">
                    <i class="bi bi-cart-fill me-2"></i>
                    เลือกซื้อสินค้า
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Add smooth animations
        document.addEventListener('DOMContentLoaded', function() {
            const orders = document.querySelectorAll('.order-card-item');
            orders.forEach((order, index) => {
                order.style.opacity = '0';
                order.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    order.style.transition = 'all 0.5s ease';
                    order.style.opacity = '1';
                    order.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Review form validation
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const reviewInput = this.querySelector('input[name="comment"]');
                const ratingSelect = this.querySelector('select[name="rating"]');

                if (reviewInput && reviewInput.value.trim() === '') {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'ข้อผิดพลาด',
                        text: 'กรุณาเขียนรีวิวก่อนส่ง'
                    });
                    return;
                }

                if (ratingSelect && ratingSelect.value === '') {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'ข้อผิดพลาด',
                        text: 'กรุณาเลือกคะแนนดาว'
                    });
                    return;
                }
            });
        });

        // แสดง SweetAlert2 จาก $_SESSION['alert_message'] และ $_SESSION['alert_icon']
        <?php if (isset($_SESSION['alert_message'])): ?>
            Swal.fire({
                title: 'แจ้งเตือน',
                text: '<?= htmlspecialchars($_SESSION['alert_message']) ?>',
                icon: '<?= htmlspecialchars($_SESSION['alert_icon']) ?>',
                confirmButtonText: 'ตกลง'
            });
            <?php
            // ลบ Session ทิ้งหลังจากแสดงแล้ว
            unset($_SESSION['alert_message']);
            unset($_SESSION['alert_icon']);
            ?>
        <?php endif; ?>
    </script>
</body>

</html>