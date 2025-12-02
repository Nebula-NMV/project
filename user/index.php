<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

$sql = "SELECT * FROM item INNER JOIN shop ON shop.shop_id = item.shop_id WHERE status_item = 'enable' ";
if (!empty($_GET['search']) && !emptyt($_GET['type'])) {
    $search = $connect->real_escape_string($_GET['search']);
    $type = $connect->real_escape_string($_GET['type']);
    $sql .= "AND $type = '$search'  ";
}
$sql .= "ORDER BY RAND()";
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
    <title>Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
        }
        
        .page-header {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 50%, #1e40af 100%);
            color: white;
            border-radius: 1.5rem;
            padding: 3rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="80" cy="40" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="40" cy="80" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .search-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%);
            border-radius: 1rem;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.1);
            padding: 2rem;
        }
        
        .search-input {
            border: 2px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 0.875rem 1.25rem;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        
        .search-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }
        
        .search-select {
            border: 2px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 0.875rem 1.25rem;
            transition: all 0.3s ease;
        }
        
        .search-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }
        
        .btn-search {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 50%, #1e40af 100%);
            border: none;
            border-radius: 0.75rem;
            padding: 0.875rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
        }
        
        .btn-search:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 50%, #1e3a8a 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
            color: white;
        }
        
        .product-card {
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.1);
            transition: all 0.3s ease;
            overflow: hidden;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.15);
            border-color: rgba(59, 130, 246, 0.2);
        }
        
        .card-img-container {
            position: relative;
            height: 256px;
            overflow: hidden;
            border-radius: 1rem 1rem 0 0;
        }
        
        .carousel-inner .carousel-item img {
            height: 256px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .product-card:hover .carousel-inner .carousel-item img {
            transform: scale(1.05);
        }
        
        .product-title {
            color: #1e293b;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.75rem;
        }
        
        .product-price {
            color: #1e40af;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .btn-view-details {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
        }
        
        .btn-view-details:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
            color: white;
        }
        
        .empty-state {
            background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%);
            border-radius: 2rem;
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.1);
            padding: 4rem 2rem;
            text-align: center;
        }
        
        .empty-icon {
            color: #94a3b8;
            font-size: 5rem;
            margin-bottom: 2rem;
        }
        
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.4;
            max-height: 2.8em;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <!-- Page Header -->
        

        <!-- Search Section -->
        <div class="search-card mb-4">
            <form action="" method="get" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label text-dark fw-semibold mb-2">ค้นหาสินค้า</label>
                    <input type="search" name="search" 
                           placeholder="ค้นหาสินค้าที่ต้องการ..." 
                           value="<?= !empty($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
                           class="form-control search-input">
                </div>
                <div class="col-md-3">
                    <label class="form-label text-dark fw-semibold mb-2">ประเภทการค้นหา</label>
                    <select name="type" class="form-select search-select">
                        <option value="item_name" <?= !empty($_GET['type']) && $_GET['type'] == 'item_name' ? 'selected' : '' ?>>สินค้า</option>
                        <option value="shop_name" <?= !empty($_GET['type']) && $_GET['type'] == 'shop_name' ? 'selected' : '' ?>>ร้านค้า</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" name="btn_search" class="btn btn-search w-100">
                        <i class="fas fa-search me-2"></i>
                        ค้นหา
                    </button>
                </div>
            </form>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <!-- Products Grid -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col">
                        <div class="product-card">
                            <div class="card-img-container">
                                <?php
                                $defaultImg = "default.png";
                                $images = !empty($row['img_item']) ? explode(",", $row['img_item']) : [];
                                $hasMultipleImages = count(array_filter($images, 'trim')) > 1;

                                if (empty($images) || trim($row['img_item']) === "") {
                                    echo '<img src="../system/asset/photo/item/' . $defaultImg . '" class="w-100 h-100" alt="รูปสินค้า" style="object-fit: cover;">';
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

                            <div class="card-body d-flex flex-column p-3">
                                <h5 class="product-title line-clamp-2"><?= htmlspecialchars($row['item_name']) ?></h5>
                                <div class="d-flex align-items-center justify-content-between mb-3 mt-auto">
                                    <span class="product-price"><?= number_format($row['price'], 2) ?> บาท</span>
                                </div>
                                <form action="./item.php" method="GET" class="mt-auto">
                                    <input type="hidden" name="item_id" value="<?= htmlspecialchars($row['item_id']) ?>">
                                    <button type="submit" class="btn btn-view-details w-100">
                                        ดูรายละเอียด
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="empty-state">
                <i class="fas fa-box-open empty-icon"></i>
                <h3 class="h2 fw-bold text-dark mb-3">ไม่มีสินค้าในระบบ</h3>
                <p class="text-muted fs-5 mb-0">ขณะนี้ยังไม่มีสินค้าให้ดู กรุณาลองใหม่อีกครั้งในภายหลัง</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>