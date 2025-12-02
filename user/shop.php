<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";


// ตรวจสอบว่าได้รับ shop_id มาหรือยัง
if (empty($_GET['shop_id'])) {
    header('Location: index.php');
    exit;
}

$shop_id = $connect->real_escape_string($_GET['shop_id']);

// ดึงข้อมูลร้านค้า (ชื่อร้าน + โลโก้ + คำอธิบาย)
$sql_shop = "SELECT shop_name, img_logo, description FROM shop WHERE shop_id = '$shop_id'";
$result_shop = $connect->query($sql_shop);
if (!$result_shop || $result_shop->num_rows == 0) {
    die("ไม่พบร้านค้านี้ในระบบ");
}
$shop_data = $result_shop->fetch_assoc();
$shop_name = $shop_data['shop_name'];
$description = $shop_data['description'];
$img_logo = $shop_data['img_logo'];

// ดึงรายการสินค้าในร้านนี้ (เฉพาะสินค้าที่เปิดใช้งาน)
$sql = "SELECT * FROM item WHERE shop_id = '$shop_id' AND status_item = 'enable'";
if (!empty($_GET['search'])) {
    $search = $connect->real_escape_string($_GET['search']);
    $sql .= " AND item_name LIKE '%$search%'";
}
$sql .= " ORDER BY created_at DESC";
$result = $connect->query($sql);
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($shop_name) ?> - ร้านค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        .shop-header {
            background-image: linear-gradient(to right, #1e3a8a, #4f46e5);
            color: white;
            padding: 3rem;
            border-radius: 1rem;
        }

        .product-card-hover {
            transition: all 0.3s ease;
        }

        .product-card-hover:hover {
            transform: translateY(-0.25rem);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .carousel-item img {
            height: 12rem; /* h-48 equivalent */
            object-fit: cover;
        }
    </style>
</head>

<body class="bg-light min-vh-100">
    <div class="container py-5">
        <div class="bg-white rounded-3 shadow-lg overflow-hidden mb-4">
            <div class="p-4 p-md-5">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-center justify-content-md-start space-y-3 space-md-y-0 space-md-x-4">
                    <div class="flex-shrink-0">
                        <?php
$defaultLogo = "default.png";
$logoImage = $defaultLogo;

if (!empty($img_logo)) {
    $filePath = __DIR__ . "/../system/asset/photo/logo/" . $img_logo;
    if (file_exists($filePath) && is_file($filePath)) {
        $logoImage = $img_logo;
    }
}
?>
<div class="flex-shrink-0">
    <img src="../system/asset/photo/logo/<?= htmlspecialchars($logoImage) ?>"
         alt="โลโก้ร้าน"
         class="img-fluid rounded-3 border border-3 border-secondary shadow-sm"
         style="width: 128px; height: 128px; object-fit: cover;"
         onerror="this.src='../system/asset/photo/logo/default.png'" />
</div>

                    </div>
                    <div class="flex-grow-1 text-center text-md-start mt-3 mt-md-0">
                        <h1 class="display-5 fw-bold text-dark mb-2">
                            <?= htmlspecialchars($shop_name) ?>
                        </h1>
                        
                        <p class="text-secondary lead">
                            <?= !empty($description) ? nl2br(htmlspecialchars($description)) : 'ร้านค้าออนไลน์ที่จำหน่ายสินค้าคุณภาพดี' ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
            <form action="" method="get" class="d-flex flex-column flex-sm-row gap-3">
                <input type="hidden" name="shop_id" value="<?= htmlspecialchars($shop_id) ?>">
                <div class="flex-grow-1">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="search" 
                               name="search" 
                               placeholder="ค้นหาสินค้าในร้านนี้..."
                               value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
                               class="form-control border-start-0 ps-0">
                    </div>
                </div>
                <button type="submit" 
                        class="btn btn-lg text-white" 
                        style="background: linear-gradient(to right, #2563eb, #8b5cf6);">
                    <i class="fas fa-search me-2"></i>
                    ค้นหา
                </button>
            </form>
        </div>

        <div class="bg-white rounded-3 shadow-lg p-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="h4 fw-bold text-dark">รายการสินค้า</h2>
                <?php if ($result && $result->num_rows > 0): ?>
                    <span class="badge bg-primary rounded-pill">
                        พบ <?= $result->num_rows ?> รายการ
                    </span>
                <?php endif; ?>
            </div>

            <?php if ($result && $result->num_rows > 0): ?>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="col">
                            <div class="card rounded-3 shadow-sm product-card-hover h-100">
                                <div class="card-img-top">
                                    <?php
                                    $defaultImg = "default.png";
                                    $images = !empty($row['img_item']) ? explode(",", $row['img_item']) : [];
                                    $hasMultipleImages = count(array_filter($images, 'trim')) > 1;

                                    if (empty($images) || trim($row['img_item']) === "") {
                                        echo '<img src="../system/asset/photo/item/' . $defaultImg . '" class="w-100" alt="รูปสินค้า" style="height: 12rem; object-fit: cover;">';
                                    } else {
                                        echo '<div id="carousel-item-' . htmlspecialchars($row['item_id']) . '" class="carousel slide" data-bs-interval="false">';
                                        echo '<div class="carousel-inner">';
                                        $first = true;
                                        foreach ($images as $img) {
                                            $img = trim($img);
                                            if ($img !== "") {
                                                $filePath = __DIR__ . "/../system/asset/photo/item/" . $img;
                                                $imgSrc = file_exists($filePath) ? htmlspecialchars($img) : $defaultImg;
                                                echo '<div class="carousel-item ' . ($first ? 'active' : '') . '">';
                                                echo '<img src="../system/asset/photo/item/' . $imgSrc . '" class="d-block w-100" alt="รูปสินค้า">';
                                                echo '</div>';
                                                $first = false;
                                            }
                                        }
                                        echo '</div>';
                                        if ($hasMultipleImages) {
                                            echo '<button class="carousel-control-prev" type="button" data-bs-target="#carousel-item-' . htmlspecialchars($row['item_id']) . '" data-bs-slide="prev">';
                                            echo '<span class="carousel-control-prev-icon" aria-hidden="true"></span>';
                                            echo '<span class="visually-hidden">Previous</span>';
                                            echo '</button>';
                                            echo '<button class="carousel-control-next" type="button" data-bs-target="#carousel-item-' . htmlspecialchars($row['item_id']) . '" data-bs-slide="next">';
                                            echo '<span class="carousel-control-next-icon" aria-hidden="true"></span>';
                                            echo '<span class="visually-hidden">Next</span>';
                                            echo '</button>';
                                        }
                                        echo '</div>';
                                    }
                                    ?>
                                </div>
                                
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold text-dark mb-2 line-clamp-2">
                                        <?= htmlspecialchars($row['item_name']) ?>
                                    </h5>

                                    <div class="d-flex align-items-center justify-content-between mb-3 mt-auto">
                                        <div>
                                            <span class="fs-4 fw-bold text-primary">
                                                <?= number_format($row['price'], 2) ?>
                                            </span>
                                            <span class="text-secondary ms-1">บาท</span>
                                        </div>
                                        <div class="text-sm text-muted">
                                            คงเหลือ <?= $row['amount'] ?> ชิ้น
                                        </div>
                                    </div>

                                    <form action="./item.php" method="GET" class="w-100">
                                        <input type="hidden" name="item_id" value="<?= htmlspecialchars($row['item_id']) ?>">
                                        <button type="submit" 
                                                name="see" 
                                                class="btn btn-primary w-100"
                                                style="background: linear-gradient(to right, #2563eb, #8b5cf6); border: none;">
                                            ดูรายละเอียด
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-5x text-secondary mb-3"></i>
                    <h3 class="h4 fw-bold text-dark mb-2">ไม่มีสินค้าในร้านนี้</h3>
                    <p class="text-secondary mx-auto" style="max-width: 400px;">
                        <?php if (!empty($_GET['search'])): ?>
                            ไม่พบสินค้าที่ตรงกับคำค้นหา "<?= htmlspecialchars($_GET['search']) ?>" ในร้านนี้
                        <?php else: ?>
                            ร้านค้านี้ยังไม่มีสินค้าในระบบ กรุณาติดตามอัพเดตใหม่ๆ
                        <?php endif; ?>
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mt-4">
                        <?php if (!empty($_GET['search'])): ?>
                            <a href="?shop_id=<?= htmlspecialchars($shop_id) ?>" 
                               class="btn btn-outline-primary">
                                <i class="fas fa-sync-alt me-2"></i>
                                ดูสินค้าทั้งหมด
                            </a>
                        <?php endif; ?>
                        <a href="./index.php" 
                           class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>
                            กลับหน้าหลัก
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-4 text-center">
            <a href="./index.php" 
               class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                กลับหน้าหลัก
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>