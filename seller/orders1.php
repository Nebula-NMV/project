<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";


// Get shop_id from session (update to match your system)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller' || !isset($_SESSION['shop_id'])) {
    header("Location: ../login.php");
    exit;
}
$shop_id = $_SESSION['shop_id'] ;

// --- โค้ดที่เพิ่มเข้ามา: จัดการการส่งฟอร์มในไฟล์เดียวกัน ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_order'])) {
    if (!isset($_POST['shipping_data']) || empty($_POST['shipping_data']) || !isset($_POST['order_id']) || !isset($_POST['item_id'])) {
        $_SESSION['alert'] = "error";
    } else {
        $order_id = $_POST['order_id'];
        $item_id = $_POST['item_id'];
        $shipping_data = $_POST['shipping_data'];
        $from_email = "webmaster@yourdomain.com";
        $subject = "อัปเดตสถานะการจัดส่งคำสั่งซื้อ #" . str_pad($order_id, 6, '0', STR_PAD_LEFT);
        $message = "เรียนลูกค้า, \n\n" .
            "คำสั่งซื้อของคุณหมายเลข #" . str_pad($order_id, 6, '0', STR_PAD_LEFT) . " ได้รับการดำเนินการแล้ว\n" .
            "รายละเอียดการจัดส่ง: " . $shipping_data . "\n\n" .
            "ขอบคุณที่ใช้บริการของเรา";

        // คำสั่ง SQL เพื่อดึงอีเมลลูกค้าและจำนวนสินค้าที่สั่งซื้อ
        $sql = "SELECT DISTINCT m.email, oi.amount
                FROM orders o
                INNER JOIN member m ON o.user_id = m.user_id
                INNER JOIN order_items oi ON o.order_id = oi.order_id
                WHERE o.shop_id = ? AND o.order_id = ? AND oi.item_id = ?";

        $emails_and_amounts = [];

        if ($stmt = $connect->prepare($sql)) {
            $stmt->bind_param("iii", $shop_id, $order_id, $item_id);
            $stmt->execute();
            $result_emails = $stmt->get_result();

            if ($result_emails->num_rows > 0) {
                while ($row = $result_emails->fetch_assoc()) {
                    $emails_and_amounts[] = $row;
                }
            }
            $stmt->close();
        }

        // กำหนด headers สำหรับการส่งอีเมล
        $headers = "From: " . $from_email . "\r\n" .
            "Reply-To: " . $from_email . "\r\n" .
            "X-Mailer: PHP/" . phpversion();

        $success = false;
        if (!empty($emails_and_amounts)) {
            foreach ($emails_and_amounts as $row) {
                $email = $row['email'];
                $amount_bought = $row['amount'];

                // การส่งอีเมล (สมมติว่าสำเร็จเพื่อการทดสอบ)
                // if (mail($email, $subject, $message, $headers)) {
                if (true) { // แทนที่ด้วย mail() จริง
                    // Update the order_items status
                    $update_order_sql = "UPDATE order_items SET status = 'success' WHERE order_id = ? AND item_id = ?";
                    if ($update_stmt = $connect->prepare($update_order_sql)) {
                        $update_stmt->bind_param("ii", $order_id, $item_id);
                        $update_stmt->execute();
                        $update_stmt->close();
                    }

                    // Update the item stock
                    $update_item_sql = "UPDATE item SET amount = amount - ? WHERE item_id = ?";
                    if ($update_item_stmt = $connect->prepare($update_item_sql)) {
                        $update_item_stmt->bind_param("ii", $amount_bought, $item_id);
                        $update_item_stmt->execute();
                        $update_item_stmt->close();
                    }
                    $success = true;
                } else {
                    $success = false;
                    break;
                }
            }
        }

        if ($success) {
            $_SESSION['alert'] = "success";
        } else {
            $_SESSION['alert'] = "error";
        }
        header("Location: orders1.php");
        exit();
    }
    // ลบการ Redirect ออก
    // header("Location: orders1.php");
    // exit();
}

// Query pending orders with proper joins based on new database structure
$sql = "SELECT
    o.order_id,
    o.status_order,
    o.payment,
    o.created_at,
    oi.amount,
    oi.price,
    i.item_name,
    i.img_item,
    i.item_id,
    m.username,
    m.email
FROM orders o
INNER JOIN order_items oi ON o.order_id = oi.order_id
INNER JOIN item i ON oi.item_id = i.item_id
INNER JOIN member m ON o.user_id = m.user_id
WHERE o.shop_id = $shop_id AND o.status_order = 'completed'
AND oi.status = 'unsuccess'
ORDER BY o.created_at DESC";

if (!empty($_GET['search'])) {
    $search = $connect->real_escape_string($_GET['search']);
    $sql = "SELECT
        o.order_id,
        o.status_order,
        o.payment,
        o.created_at,
        oi.amount,
        oi.price,
        i.item_name,
        i.img_item,
        i.item_id,
        m.username,
        m.email
    FROM orders o
    INNER JOIN order_items oi ON o.order_id = oi.order_id
    INNER JOIN item i ON oi.item_id = i.item_id
    INNER JOIN member m ON o.user_id = m.user_id
    WHERE o.shop_id = $shop_id
    AND oi.status = 'unsuccess'
    AND (i.item_name LIKE '%$search%' OR m.username LIKE '%$search%' OR o.order_id LIKE '%$search%')
    ORDER BY o.created_at DESC";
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
    <title>จัดการคำสั่งซื้อ - รอดำเนินการ</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* CSS styles remain the same */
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

        .btn-success {
            background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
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

        .order-item {
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .order-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
        }

        .order-item:hover {
            border-color: var(--primary-blue);
            box-shadow: 0 8px 15px -3px rgba(37, 99, 235, 0.1);
            transform: translateY(-2px);
        }

        .carousel {
            position: relative;
            width: 150px;
            height: 150px;
            overflow: hidden;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            background: var(--bg-light);
        }

        .carousel-track {
            display: flex;
            transition: transform 0.3s ease-in-out;
            height: 100%;
        }

        .carousel img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .carousel button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.7);
            border: none;
            color: white;
            font-size: 18px;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .carousel button:hover {
            background: rgba(0, 0, 0, 0.9);
            transform: translateY(-50%) scale(1.1);
        }

        .carousel .prev {
            left: 8px;
        }

        .carousel .next {
            right: 8px;
        }

        .order-details {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 1.5rem;
            align-items: start;
        }

        .order-info {
            display: grid;
            gap: 0.75rem;
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-label {
            font-weight: 600;
            color: var(--text-dark);
            min-width: 120px;
        }

        .info-value {
            color: var(--text-light);
            word-break: break-word;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-paid {
            background: #dbeafe;
            color: #1e40af;
        }

        .payment-cod {
            background: #f3e8ff;
            color: #7c3aed;
        }

        .payment-promptpay {
            background: #ecfdf5;
            color: #065f46;
        }

        .shipping-form {
            background: var(--bg-light);
            padding: 1.5rem;
            border-radius: 12px;
            border: 2px dashed var(--border-color);
            margin-top: 1rem;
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

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        @media (max-width: 768px) {
            .order-details {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .carousel {
                width: 100%;
                max-width: 250px;
                margin: 0 auto 1rem;
            }

            .carousel img {
                width: 100%;
                height: 250px;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid px-4">
        <div class="page-header">
            <h1><i class="bi bi-hourglass-split"></i>จัดการคำสั่งซื้อ - รอดำเนินการ</h1>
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

        <div class="card">
            <div class="card-header">
                <h2><i class="bi bi-list-task"></i>คำสั่งซื้อที่รอดำเนินการ</h2>
            </div>
            <div class="card-body">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="order-item">
                            <form action="" method="post">
                                <input type="hidden" name="order_id" value="<?= htmlspecialchars($row['order_id'] ?? '') ?>" required>
                                <input type="hidden" name="item_id" value="<?= htmlspecialchars($row['item_id']) ?>" required>
                                <div class="order-details">
                                    <div>
                                        <?php
                                        $image_path_prefix = "../system/asset/photo/item/";
                                        $images_from_db = array_filter(array_map('trim', explode(",", $row['img_item'])));
                                        $images_to_display = [];

                                        if (!empty($images_from_db)) {
                                            foreach ($images_from_db as $img_name) {
                                                if (file_exists($image_path_prefix . $img_name)) {
                                                    $images_to_display[] = $img_name;
                                                }
                                            }
                                        }

                                        if (empty($images_to_display)) {
                                            $images_to_display[] = 'default.png';
                                        }

                                        $carouselId = "carousel_" . $row['order_id'] . '_' . $row['item_id'];
                                        ?>
                                        <div class="carousel" id="<?= $carouselId ?>">
                                            <div class="carousel-track">
                                                <?php foreach ($images_to_display as $img): ?>
                                                    <img src="<?= htmlspecialchars($image_path_prefix . $img) ?>"
                                                        alt="รูปสินค้า" loading="lazy">
                                                <?php endforeach; ?>
                                            </div>
                                            <?php if (count($images_to_display) > 1): ?>
                                                <button type="button" class="prev">&#10094;</button>
                                                <button type="button" class="next">&#10095;</button>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="order-info">
                                        <div class="info-row">
                                            <div class="info-label">รหัสคำสั่งซื้อ:</div>
                                            <div class="info-value">#<?= str_pad($row['order_id'], 6, '0', STR_PAD_LEFT) ?></div>
                                        </div>

                                        <div class="info-row">
                                            <div class="info-label">ลูกค้า:</div>
                                            <div class="info-value"><?= htmlspecialchars($row['username']) ?></div>
                                        </div>

                                        <div class="info-row">
                                            <div class="info-label">สินค้า:</div>
                                            <div class="info-value"><?= htmlspecialchars($row['item_name']) ?></div>
                                        </div>

                                        <div class="info-row">
                                            <div class="info-label">จำนวน:</div>
                                            <div class="info-value"><?= htmlspecialchars($row['amount']) ?> ชิ้น</div>
                                        </div>

                                        <div class="info-row">
                                            <div class="info-label">วันที่สั่งซื้อ:</div>
                                            <div class="info-value"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></div>
                                        </div>

                                        <div class="info-row">
                                            <div class="info-label">การชำระเงิน:</div>
                                            <div class="info-value">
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
                                            </div>
                                        </div>

                                        <div class="shipping-form">
                                            <div class="form-floating mb-3">
                                                <textarea id="shipping_data_<?= $row['order_id'] . '_' . $row['item_id'] ?>" name="shipping_data" class="form-control"
                                                    placeholder="รายละเอียดสินค้า" style="height: 100px" required></textarea>
                                                <label for="shipping_data_<?= $row['order_id'] . '_' . $row['item_id'] ?>">รายละเอียดสินค้า</label>
                                            </div>
                                            <button type="submit" name="btn_order" class="btn btn-success w-100">
                                                ส่งสินค้า
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-data">
                        <i class="bi bi-check-circle"></i>
                        <h4>ไม่มีคำสั่งซื้อที่รอดำเนินการ</h4>
                        <p>คำสั่งซื้อทั้งหมดได้รับการจัดการแล้ว</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // โค้ดสำหรับ SweetAlert2
            <?php if (isset($_SESSION['alert'])): ?>
                let status = "<?php echo $_SESSION['alert']; ?>";
                let message = '';
                let title = '';

                if (status === 'success') {
                    title = 'สำเร็จ!';
                    message = 'ส่งอีเมลเรียบร้อยแล้ว';
                } else if (status === 'error') {
                    title = 'ผิดพลาด!';
                    message = 'เกิดข้อผิดพลาดในการดำเนินการ กรุณาลองใหม่อีกครั้ง';
                }

                if (message) {
                    Swal.fire({
                        icon: status,
                        title: title,
                        text: message,
                        showConfirmButton: false,
                        timer: 2000
                    });
                }

                // ลบ session alert ออกหลังจากการแสดงผล
                <?php unset($_SESSION['alert']); ?>
            <?php endif; ?>

            // โค้ด JavaScript เดิมสำหรับ carousel
            document.querySelectorAll('.carousel').forEach(carousel => {
                const track = carousel.querySelector('.carousel-track');
                const images = carousel.querySelectorAll('img');
                const prevBtn = carousel.querySelector('.prev');
                const nextBtn = carousel.querySelector('.next');

                if (images.length <= 1) return; // Skip if only one image

                let index = 0;

                function updateCarousel() {
                    track.style.transform = `translateX(-${index * 150}px)`;
                }

                if (prevBtn) {
                    prevBtn.addEventListener('click', () => {
                        index = (index > 0) ? index - 1 : images.length - 1;
                        updateCarousel();
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', () => {
                        index = (index < images.length - 1) ? index + 1 : 0;
                        updateCarousel();
                    });
                }
            });
        });
    </script>

</body>

</html>