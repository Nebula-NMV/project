<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

// ถ้าไม่มี item_id ให้ redirect กลับหน้า index
if (empty($_GET['item_id'])) {
    header('Location: index.php');
    exit;
}

$item_id = $connect->real_escape_string($_GET['item_id']);

// ดึงข้อมูลสินค้าและร้านค้า โดยตั้งชื่อ alias ให้กับคอลัมน์ description ที่ซ้ำกัน
$sql_item = "SELECT 
                item.*, 
                item.description AS item_description, 
                shop.description AS shop_description, 
                shop.img_logo, 
                shop.shop_name
             FROM item 
             INNER JOIN shop ON shop.shop_id = item.shop_id 
             WHERE item.item_id = '$item_id'";
$result_item = $connect->query($sql_item);
if (!$result_item) {
    die("Query Error (สินค้า): " . $connect->error);
}

// ดึงข้อมูลรีวิว
$sql_review = "SELECT * FROM reviews 
               INNER JOIN item ON item.item_id = reviews.item_id 
               INNER JOIN member ON member.user_id = reviews.user_id 
               WHERE reviews.item_id = '$item_id'";
$result_review = $connect->query($sql_review);
if (!$result_review) {
    die("Query Error (รีวิว): " . $connect->error);
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>รายละเอียดสินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .image-container {
            position: relative;
            overflow: hidden;
            height: 400px;
            /* Fixed height for image container */
        }
        .image-wrapper {
            display: flex;
            transition: transform 0.3s ease-in-out;
            height: 100%;
        }
        .image-wrapper img {
            width: 100%;
            object-fit: cover;
            flex-shrink: 0;
        }
        .nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.8;
            transition: opacity 0.2s;
        }
        .nav-btn:hover {
            opacity: 1;
        }
        .prev-btn {
            left: 1rem;
        }
        .next-btn {
            right: 1rem;
        }
    </style>
</head>

<body class="bg-light min-vh-100">
    <div class="container my-5">
        <?php if ($result_item->num_rows > 0): ?>
            <?php while ($item = $result_item->fetch_assoc()): ?>
                <div class="card shadow-lg mb-4">
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-12 col-lg-6">
                                <div class="image-container rounded-3 bg-light">
                                    <div class="image-wrapper">
                                        <?php
                                        $defaultImg = "default.png";
                                        if (!empty($item['img_item'])) {
                                            $images = explode(",", $item['img_item']);
                                            $hasValidImage = false;
                                            foreach ($images as $img) {
                                                $img = trim($img);
                                                if ($img !== "") {
                                                    $filePath = __DIR__ . "/../system/asset/photo/item/" . $img;
                                                    if (file_exists($filePath)) {
                                                        echo '<img src="../system/asset/photo/item/' . htmlspecialchars($img) . '" alt="รูปสินค้า" class="img-fluid">';
                                                        $hasValidImage = true;
                                                    }
                                                }
                                            }
                                            if (!$hasValidImage) {
                                                echo '<img src="../system/asset/photo/item/' . $defaultImg . '" alt="default" class="img-fluid">';
                                            }
                                        } else {
                                            echo '<img src="../system/asset/photo/item/' . $defaultImg . '" alt="default" class="img-fluid">';
                                        }
                                        ?>
                                    </div>
                                    <button type="button" class="nav-btn prev-btn">
                                        <i class="bi bi-chevron-left"></i>
                                    </button>
                                    <button type="button" class="nav-btn next-btn">
                                        <i class="bi bi-chevron-right"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 d-flex flex-column justify-content-between">
                                <div>
                                    <h1 class="h3 fw-bold text-dark mb-3"><?= htmlspecialchars($item['item_name']) ?></h1>
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="text-warning">
                                            </div>
                                        <span class="ms-2 text-muted small">(<?= $result_review->num_rows ?> รีวิว)</span>
                                    </div>
                                    <div class="border-top border-bottom py-3 mb-4">
                                        <div class="d-grid gap-2">
                                            <div>
                                                <span class="h2 fw-bold text-primary"><?= number_format($item['price'], 2) ?></span>
                                                <span class="text-muted ms-1">บาท</span>
                                            </div>
                                            <div class="text-muted small">
                                                <span>จำนวนในสต็อก: </span>
                                                <span class="fw-semibold <?= $item['amount'] > 0 ? 'text-success' : 'text-danger' ?>">
                                                    <?= $item['amount'] > 0 ? $item['amount'] . ' ชิ้น' : 'สินค้าหมด' ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <form action="../system/user/item.php" method="post" class="needs-validation" novalidate>
                                        <input type="hidden" name="item_id" value="<?= htmlspecialchars($item_id) ?>">
                                        <div class="mb-3">
                                            <label for="amount" class="form-label small text-muted mb-1">จำนวน</label>
                                            <div class="d-flex align-items-center">
                                                <input type="number" name="amount" min="1" max="<?= $item['amount'] ?>" value="1"
                                                    class="form-control me-2" style="width: 80px;"
                                                    <?= $item['amount'] <= 0 ? 'disabled' : '' ?>>
                                                <span class="text-muted small">ชิ้น</span>
                                            </div>
                                        </div>

                                        <?php if ($item['amount'] > 0): ?>
                                            <div class="d-flex flex-column flex-sm-row gap-2 pt-3">
                                                <button type="submit" name="cart" class="btn btn-primary flex-grow-1">
                                                    เพิ่มในตะกร้า
                                                </button>
                                                <button type="submit" name="buy" class="btn btn-success flex-grow-1">
                                                    สั่งซื้อเลย
                                                </button>
                                            </div>
                                        <?php else: ?>
                                            <div class="pt-3">
                                                <div class="alert alert-danger text-center" role="alert">
                                                    <i class="bi bi-x-circle-fill fs-4 mb-2"></i>
                                                    <h5 class="alert-heading fw-medium">สินค้าหมดแล้ว</h5>
                                                    <p class="small mb-0">สินค้านี้ไม่สามารถสั่งซื้อได้ในขณะนี้</p>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-lg mb-4">
                    <div class="card-body">
                        <h2 class="h4 fw-bold mb-3">รายละเอียดสินค้า</h2>
                        <div class="text-muted">
                            <?= nl2br(htmlspecialchars($item['item_description'])) ?>
                        </div>
                    </div>
                </div>

                <div class="card shadow-lg mb-4">
                    <div class="card-body">
                        <h2 class="h4 fw-bold mb-3">ข้อมูลร้านค้า</h2>
                        <form action="./shop.php" method="get">
                            <input type="hidden" name="shop_id" value="<?= htmlspecialchars($item['shop_id']) ?>">
                            <button type="submit" class="btn btn-outline-secondary w-100 text-start p-3 d-flex align-items-center">
                                <?php
                                $defaultLogo = "default.png";
                                $logoImage = $defaultLogo;
                                $img_logo_from_db = $item['img_logo'];

                                if (!empty($img_logo_from_db)) {
                                    $filePath = __DIR__ . "/../system/asset/photo/logo/" . $img_logo_from_db;
                                    if (file_exists($filePath) && is_file($filePath)) {
                                        $logoImage = $img_logo_from_db;
                                    }
                                }
                                ?>
                                <img src="../system/asset/photo/logo/<?= htmlspecialchars($logoImage) ?>" alt="โลโก้ร้าน"
                                    class="img-fluid rounded me-3" style="width: 64px; height: 64px; object-fit: cover;"
                                    onerror="this.src='../system/asset/photo/logo/default.png'" />
                                <div>
                                    <h3 class="h5 mb-0 text-dark"><?= htmlspecialchars($item['shop_name']) ?></h3>
                                    <p class="text-muted mb-0">ดูสินค้าทั้งหมดของร้าน</p>
                                </div>
                                <div class="ms-auto">
                                    <i class="bi bi-chevron-right text-muted"></i>
                                </div>
                            </button>
                        </form>
                    </div>
                </div>

            <?php endwhile; ?>
        <?php else: ?>
            <div class="card shadow-lg p-5 text-center">
                <i class="bi bi-box-seam-fill text-muted display-1 mb-4"></i>
                <h3 class="h4 fw-medium text-dark mb-2">ไม่พบสินค้า</h3>
                <p class="text-muted mb-4">สินค้าที่คุณต้องการดูไม่มีในระบบ</p>
                <a href="./index.php" class="btn btn-primary d-inline-block mx-auto" style="max-width: 200px;">
                    กลับหน้าหลัก
                </a>
            </div>
        <?php endif; ?>

        <div class="card shadow-lg mb-4">
            <div class="card-body">
                <h2 class="h4 fw-bold mb-3">รีวิวจากลูกค้า</h2>
                <?php if ($result_review->num_rows > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php while ($review = $result_review->fetch_assoc()): ?>
                            <div class="list-group-item list-group-item-action border rounded-3 mb-3 p-4">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px;">
                                            <?= strtoupper(substr(htmlspecialchars($review['username']), 0, 1)) ?>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h5 class="h6 fw-semibold text-dark mb-0"><?= htmlspecialchars($review['username']) ?></h5>
                                            <div class="text-warning small">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="bi bi-star<?= $i <= $review['rating'] ? '-fill' : '' ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <p class="text-muted mb-1"><?= nl2br(htmlspecialchars($review['comment'])) ?></p>
                                        <p class="small text-muted mb-0 mt-2"><?= date('d/m/Y H:i', strtotime($review['comment_date'])) ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-chat-dots-fill text-muted display-4 mb-3"></i>
                        <h5 class="fw-medium text-dark mb-2">ยังไม่มีรีวิว</h5>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image slider functionality
        document.addEventListener('DOMContentLoaded', () => {
            const slider = document.querySelector('.card-body');
            if (slider) {
                const wrapper = slider.querySelector('.image-wrapper');
                const images = wrapper?.querySelectorAll('img');
                const nextBtn = slider.querySelector('.next-btn');
                const prevBtn = slider.querySelector('.prev-btn');

                if (images && images.length > 1) {
                    let index = 0;
                    const imageWidth = images[0].offsetWidth; // Get width of a single image

                    if (nextBtn) {
                        nextBtn.addEventListener('click', () => {
                            if (index < images.length - 1) index++;
                            wrapper.style.transform = `translateX(-${index * imageWidth}px)`;
                        });
                    }

                    if (prevBtn) {
                        prevBtn.addEventListener('click', () => {
                            if (index > 0) index--;
                            wrapper.style.transform = `translateX(-${index * imageWidth}px)`;
                        });
                    }
                } else {
                    // Hide navigation buttons if only one image
                    if (nextBtn) nextBtn.style.display = 'none';
                    if (prevBtn) prevBtn.style.display = 'none';
                }
            }
        });
    </script>
    <?php
    if (isset($_SESSION['success'])) {
        echo "<script>
            Swal.fire({
                title: 'สำเร็จ!',
                text: '{$_SESSION['success']}',
                icon: 'success',
                confirmButtonText: 'ตกลง'
            });
        </script>";
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo "<script>
            Swal.fire({
                title: 'เกิดข้อผิดพลาด!',
                text: '{$_SESSION['error']}',
                icon: 'error',
                confirmButtonText: 'ตกลง'
            });
        </script>";
        unset($_SESSION['error']);
    }
    ?>
</body>

</html>