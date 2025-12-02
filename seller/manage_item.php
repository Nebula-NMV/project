<?php

/**
 * manage_item.php
 *
 * @description หน้าสำหรับจัดการสินค้าของร้านค้า
 * - เพิ่มสินค้าใหม่
 * - ค้นหาสินค้า
 * - แสดงและแก้ไขข้อมูลสินค้า
 */

// 1. เริ่มเซสชันและเชื่อมต่อฐานข้อมูล
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";
// กำหนด shop_id (หากต้องการใช้ session ให้เปลี่ยนตรงนี้)
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller' || !isset($_SESSION['shop_id'])) {
//     header("Location: ../login.php");
//     exit;
// }
$shop_id = $_SESSION['shop_id'] ;

// 2. การจัดการการค้นหาสินค้า
$search_condition = "";
$search_params = [];

if (isset($_GET['btn_search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $search_type = $_GET['type'] ?? 'item_name';

    switch ($search_type) {
        case 'item_name':
            $search_condition = " AND item_name LIKE ?";
            $search_params[] = "%$search%";
            break;
        case 'item_id':
            $search_condition = " AND item_id = ?";
            $search_params[] = $search;
            break;
        case 'status':
            $search_condition = " AND status_item = ?";
            $search_params[] = $search;
            break;
    }
}

// 3. คิวรีข้อมูลสินค้าโดยใช้ Prepared Statements เพื่อความปลอดภัย
$sql = "SELECT * FROM item WHERE shop_id = ? $search_condition ORDER BY created_at DESC";

$stmt = $connect->prepare($sql);
if (!$stmt) {
    die("Prepared Statement Error: " . $connect->error);
}

$stmt->bind_param("s" . str_repeat("s", count($search_params)), $shop_id, ...$search_params);

$stmt->execute();
$result = $stmt->get_result();
if (!$result) {
    die("Query Execution Error: " . $stmt->error);
}

// 4. Helper Functions
/**
 * ตรวจสอบว่าไฟล์รูปภาพมีอยู่จริงหรือไม่
 */
function imageExists($filename)
{
    $filepath = __DIR__ . '/../system/asset/photo/item/' . $filename;
    return file_exists($filepath) && is_file($filepath);
}

/**
 * สร้าง Path ของรูปภาพสำหรับแสดงผล
 */
function getImagePath($filename)
{
    return htmlspecialchars('../system/asset/photo/item/' . $filename);
}

$default_image_path = '../system/asset/photo/item/default.png';

?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการสินค้า - E-Marketplace</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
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

        .card-header h2,
        .card-header h5 {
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

        .search-section {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 2px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .search-title {
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-floating {
            margin-bottom: 1.5rem;
        }

        .form-floating>.form-control,
        .form-floating>.form-select {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            height: 3.5rem;
            background: #ffffff;
            transition: all 0.3s ease;
            box-shadow: none;
        }

        .form-floating>.form-control:focus,
        .form-floating>.form-select:focus {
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

        .btn-outline-primary {
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: var(--primary-blue);
            color: white;
        }

        .file-upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem;
            border: 2px dashed var(--border-color);
            border-radius: 16px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: #f9fafb;
        }

        .file-upload-label:hover {
            border-color: var(--primary-blue);
            background-color: #eff6ff;
        }

        .item-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .item-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .item-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
        }

        .item-card-image {
            height: 220px;
            width: 100%;
            object-fit: cover;
        }

        .item-card-body {
            padding: 1.5rem;
        }

        .item-card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .item-card-info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            margin-bottom: 1rem;
        }

        .item-card-info span {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .item-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--success-color);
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

        .status-badge.enable {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.hidden {
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.disable {
            background: #fee2e2;
            color: #991b1b;
        }

        .item-card-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-sm {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
        }

        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            border: none;
        }

        .modal-footer {
            border: none;
            padding: 1.5rem;
        }

        .no-products {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-light);
            background: var(--bg-white);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .no-products i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: var(--border-color);
        }

        @media (max-width: 768px) {
            .item-grid {
                grid-template-columns: 1fr;
            }

            .main-container {
                padding: 0 0.5rem;
            }

            .page-header,
            .card-body,
            .search-section {
                padding: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="page-header">
            <h1><i class="bi bi-box-seam"></i>จัดการสินค้า</h1>
            <p class="text-muted mb-0">เพิ่ม, แก้ไข และจัดการสินค้าในร้านค้าของคุณ</p>
        </div>

        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-plus-circle"></i>เพิ่มสินค้าใหม่</h5>
            </div>
            <div class="card-body">
                <form action="../system/seller/manage_item.php" method="post" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label for="item_img" class="file-upload-label">
                            <i class="bi bi-images" style="font-size: 3rem; color: var(--text-light);"></i>
                            <span class="fw-bold mt-2">คลิกเพื่อเลือกรูปสินค้า</span>
                            <small class="text-muted">JPG, JPEG, PNG (สามารถเลือกหลายไฟล์)</small>
                            <input type="file" name="item_img[]" id="item_img" accept="image/*" multiple required style="display:none;">
                        </label>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="item_name" name="item_name" placeholder="ชื่อสินค้า" required>
                                <label for="item_name">ชื่อสินค้า</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select class="form-select" id="stock_type" name="stock_type" required>
                                    <option value="">-- เลือกประเภทสินค้า --</option>
                                    <option value="have">มีสต็อก</option>
                                    <option value="dont_have">ส่งสินค้าเอง(ไม่มีสต็อก)</option>
                                </select>
                                <label for="stock_type">ประเภทสินค้า</label>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" class="form-control" id="amount" name="amount" placeholder="จำนวน" min="0" required>
                                <label for="amount">จำนวน</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="number" class="form-control" id="price" name="price" placeholder="ราคา" min="1" step="0.01" required>
                                <label for="price">ราคา (บาท)</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <select class="form-select" id="status" name="status" required>
                                    <option value="">-- เลือกสถานะ --</option>
                                    <option value="enable">เปิดใช้งาน</option>
                                    <option value="hidden">ซ่อนสินค้า</option>
                                    <option value="disable">ปิดใช้งาน</option>
                                </select>
                                <label for="status">สถานะ</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea class="form-control" placeholder="รายละเอียดสินค้า" id="description" name="description" style="height: 120px;" required></textarea>
                        <label for="description">รายละเอียดสินค้า</label>
                    </div>
                    <button type="submit" name="shop_insert" class="btn btn-primary w-100 py-3">
                        <i class="bi bi-plus-circle me-2"></i>เพิ่มสินค้า
                    </button>
                </form>
            </div>
        </div>

        <div class="search-section">
            <div class="search-title">
                <i class="bi bi-search"></i>
                ค้นหาสินค้า
            </div>
            <form method="get" class="row g-3">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="search" class="form-control" name="search" id="search" placeholder="ค้นหา..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                        <label for="search">ค้นหา</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating">
                        <select class="form-select" name="type" id="type">
                            <option value="item_name" <?= ($_GET['type'] ?? '') == 'item_name' ? 'selected' : '' ?>>ชื่อสินค้า</option>
                            <option value="item_id" <?= ($_GET['type'] ?? '') == 'item_id' ? 'selected' : '' ?>>รหัสสินค้า</option>
                            <option value="status" <?= ($_GET['type'] ?? '') == 'status' ? 'selected' : '' ?>>สถานะ</option>
                        </select>
                        <label for="type">ประเภท</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="submit" name="btn_search" class="btn btn-primary w-100 h-100">
                        <i class="bi bi-search me-2"></i>ค้นหา
                    </button>
                </div>
            </form>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="item-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="item-card">
                        <?php
                        $images = explode(",", $row['img_item']);
                        $first_image = '';
                        foreach ($images as $img) {
                            if (imageExists(trim($img))) {
                                $first_image = getImagePath(trim($img));
                                break;
                            }
                        }
                        if (empty($first_image)) {
                            $first_image = $default_image_path;
                        }
                        ?>
                        <img src="<?= $first_image ?>" class="item-card-image" alt="รูปสินค้า">

                        <div class="item-card-body">
                            <div class="item-card-title"><?= htmlspecialchars($row['item_name']) ?></div>

                            <div class="item-card-info">
                                <span>รหัสสินค้า: #<?= htmlspecialchars($row['item_id']) ?></span>
                                <span>จำนวน: <?= number_format($row['amount']) ?> ชิ้น</span>
                                <div class="item-price">฿<?= number_format($row['price'], 2) ?></div>
                            </div>

                            <div class="item-card-actions">
                                <span class="status-badge <?= $row['status_item'] ?>">
                                    <?php
                                    $statusTexts = [
                                        'enable' => 'เปิดใช้งาน',
                                        'hidden' => 'ซ่อนสินค้า',
                                        'disable' => 'ปิดใช้งาน'
                                    ];
                                    echo $statusTexts[$row['status_item']] ?? $row['status_item'];
                                    ?>
                                </span>

                                <div class="action-buttons">
                                    <?php if ($row['stock_type'] == 'have'): ?>
                                        <form action="./manage_stocks.php" method="get" class="d-inline">
                                            <input type="hidden" name="item_id" value="<?= htmlspecialchars($row['item_id']) ?>">
                                            <button type="submit" name="manage_stock" class="btn btn-primary btn-sm">
                                                สต็อก
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['item_id'] ?>">
                                        แก้ไข
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="editModal<?= $row['item_id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $row['item_id'] ?>" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel<?= $row['item_id'] ?>">
                                        <i class="bi bi-pencil me-2"></i>แก้ไขสินค้า: <?= htmlspecialchars($row['item_name']) ?>
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="../system/seller/manage_item.php" method="post" enctype="multipart/form-data">
                                        <input type="hidden" name="item_id" value="<?= htmlspecialchars($row['item_id']) ?>">

                                        <div class="mb-4">
                                            <label for="edit_item_img_<?= $row['item_id'] ?>" class="file-upload-label">
                                                <i class="bi bi-images" style="font-size: 3rem; color: var(--text-light);"></i>
                                                <span class="fw-bold mt-2">คลิกเพื่อเปลี่ยนรูปสินค้า</span>
                                                <small class="text-muted">JPG, JPEG, PNG (หากไม่เลือก จะใช้รูปเดิม)</small>
                                                <input type="file" name="item_img[]" id="edit_item_img_<?= $row['item_id'] ?>" accept="image/*" multiple style="display:none;">
                                            </label>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-8">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control" name="item_name" value="<?= htmlspecialchars($row['item_name']) ?>" required>
                                                    <label>ชื่อสินค้า</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <select class="form-select" name="stock_type" required>
                                                        <option value="have" <?= $row['stock_type'] == 'have' ? 'selected' : '' ?>>มีสต็อก</option>
                                                        <option value="dont_have" <?= $row['stock_type'] == 'dont_have' ? 'selected' : '' ?>>ส่งสินค้าเอง(ไม่มีสต็อก)</option>
                                                    </select>
                                                    <label>ประเภทสินค้า</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <input type="number" class="form-control" name="amount" value="<?= htmlspecialchars($row['amount']) ?>" min="0" required>
                                                    <label>จำนวน</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <input type="number" class="form-control" name="price" value="<?= htmlspecialchars($row['price']) ?>" step="0.01" min="1" required>
                                                    <label>ราคา (บาท)</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <select class="form-select" name="status" required>
                                                        <option value="enable" <?= $row['status_item'] == 'enable' ? 'selected' : '' ?>>เปิดใช้งาน</option>
                                                        <option value="hidden" <?= $row['status_item'] == 'hidden' ? 'selected' : '' ?>>ซ่อนสินค้า</option>
                                                        <option value="disable" <?= $row['status_item'] == 'disable' ? 'selected' : '' ?>>ปิดใช้งาน</option>
                                                    </select>
                                                    <label>สถานะ</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <textarea class="form-control" name="description" style="height: 120px;" required><?= htmlspecialchars($row['description']) ?></textarea>
                                            <label>รายละเอียดสินค้า</label>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                                            <button type="submit" name="shop_update" class="btn btn-primary">
                                                </i>บันทึกการแก้ไข
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-products">
                <i class="bi bi-box"></i>
                <h4 class="mt-3">ยังไม่มีสินค้า</h4>
                <p>เริ่มต้นเพิ่มสินค้าแรกของคุณเลย</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // File upload feedback
            document.querySelectorAll('input[type="file"]').forEach(input => {
                input.addEventListener('change', function() {
                    const label = this.closest('.file-upload-label');
                    const textSpan = label.querySelector('span.fw-bold');
                    if (this.files.length > 0) {
                        label.style.borderColor = 'var(--success-color)';
                        textSpan.textContent = `เลือกแล้ว ${this.files.length} ไฟล์`;
                    } else {
                        label.style.borderColor = 'var(--border-color)';
                        textSpan.textContent = 'คลิกเพื่อเลือกรูปสินค้า';
                    }
                });
            });

            // Handle stock type logic
            function handleStockType(selectElement) {
                const form = selectElement.closest('form');
                const amountInput = form.querySelector('input[name="amount"]');
                const isHaveStock = selectElement.value === 'have';

                if (isHaveStock) {
                    amountInput.readOnly = false;
                    amountInput.classList.remove('bg-light');
                    if (amountInput.value === '9999999') {
                        amountInput.value = '1';
                    }
                } else {
                    amountInput.readOnly = true;
                    amountInput.classList.add('bg-light');
                    amountInput.value = '9999999';
                }
            }

            // Initial call and event listener for all stock type selects
            document.querySelectorAll('select[name="stock_type"]').forEach(select => {
                handleStockType(select);
                select.addEventListener('change', () => handleStockType(select));
            });

            // SweetAlert2 notifications
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');
            const message = urlParams.get('message');

            if (status && message) {
                const icon = status === 'success' ? 'success' : 'error';
                Swal.fire({
                    icon: icon,
                    title: decodeURIComponent(message),
                    showConfirmButton: true,
            confirmButtonText: 'ตกลง'
                });
                
            }
        });
    </script>
    <?php 
unset($_SESSION['alert']);
    ?>
</body>

</html>