<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Display alert messages using SweetAlert2
if (!empty($_SESSION['alert'])) {
    $alert_type = $_SESSION['alert'];
    $title = '';
    $text = '';
    $icon = '';

    switch ($alert_type) {
        case 'success':
            $title = 'สำเร็จ!';
            $text = 'ดำเนินการสำเร็จแล้ว';
            $icon = 'success';
            break;
        case 'unsuccess':
            $title = 'เกิดข้อผิดพลาด!';
            $text = 'ไม่สามารถดำเนินการได้ โปรดลองอีกครั้ง';
            $icon = 'error';
            break;
        case 'missing_fields':
            $title = 'ข้อมูลไม่ครบถ้วน!';
            $text = 'กรุณาเลือกสถานะที่ต้องการบันทึกก่อน';
            $icon = 'warning';
            break;
        default:
            $title = 'แจ้งเตือน';
            $text = $alert_type;
            $icon = 'info';
            break;
    }

    echo "
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '{$title}',
                text: '{$text}',
                icon: '{$icon}',
                confirmButtonText: 'ตกลง'
            });
        });
    </script>";
    unset($_SESSION['alert']);
}

// กำหนดประเภทการค้นหาที่อนุญาต (ตรงกับการขึ้นข้อมูลใหม่)
$allowedTypes = ['item_id', 'item_name', 'shop_name', 'status_item'];

$sql = "SELECT item.*, shop.shop_name FROM item INNER JOIN shop ON shop.shop_id = item.shop_id WHERE 1";

if (!empty($_GET['search']) && !empty($_GET['type']) && in_array($_GET['type'], $allowedTypes)) {
    $search = $connect->real_escape_string($_GET['search']);
    $type = $_GET['type'];

    if ($type === 'item_id') {
        $sql .= " AND item.item_id = " . intval($search);
    } else {
        $sql .= " AND `$type` LIKE '%$search%'";
    }
}
$sql .= " ORDER BY item.created_at DESC";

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
    <title>จัดการสินค้า - E-Marketplace Admin</title>
    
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
            background-color: rgba(37, 99, 235, 0.02);
        }

        .product-image-cell {
            width: 80px;
            text-align: center;
        }

        .product-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            flex-shrink: 0;
            overflow: hidden;
            margin: 0 auto;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

        .product-name {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .product-id {
            color: var(--text-light);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .shop-name {
            color: var(--text-dark);
            font-weight: 500;
        }

        .price-value {
            color: var(--success-green);
            font-weight: 600;
            font-size: 1rem;
        }

        .amount-value {
            color: var(--text-dark);
            font-weight: 500;
        }

        .stock-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .stock-badge.have {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .stock-badge.dont_have {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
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
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-green);
        }

        .status-badge.disable {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-red);
        }

        .status-badge.hidden {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-yellow);
        }

        .btn-edit-sm {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-edit-sm:hover {
            background: linear-gradient(135deg, var(--hover-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px -2px rgba(37, 99, 235, 0.3);
        }

        .date-cell {
            color: var(--text-light);
            font-size: 0.85rem;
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

        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
        }

        .alert-info {
            background: #eff6ff;
            color: #1e40af;
            border-left: 4px solid var(--primary-blue);
        }

        .no-products {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--bg-white);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .no-products i {
            font-size: 4rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .no-products h5 {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .no-products p {
            color: var(--text-light);
            margin: 0;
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

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.5rem;
            }
            
            .product-image-cell {
                width: 60px;
            }

            .product-image {
                width: 45px;
                height: 45px;
                font-size: 1.2rem;
            }

            .table th,
            .table td {
                padding: 0.75rem 0.5rem;
                font-size: 0.8rem;
            }

            .btn-edit-sm {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="page-header">
            <h1>
                <i class="bi bi-box-seam"></i>
                จัดการสินค้า
            </h1>
            <p class="text-muted mb-0">จัดการข้อมูลและสถานะของสินค้าในระบบ E-Marketplace</p>
        </div>

        <div class="search-section">
    <div class="search-title">
        <i class="bi bi-search"></i>
        ค้นหาสินค้า
    </div>
    <form action="" method="get">
        <div class="input-group">
            <input type="search" class="form-control" name="search" 
                   placeholder="ค้นหาสินค้า" 
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            
            <select name="type" class="form-select w-auto" style="max-width: 15%;" required>
                <option value="item_name" <?= (($_GET['type'] ?? '') === 'item_name') ? 'selected' : '' ?>>ชื่อสินค้า</option>
                <option value="item_id" <?= (($_GET['type'] ?? '') === 'item_id') ? 'selected' : '' ?>>รหัสสินค้า</option>
                <option value="shop_name" <?= (($_GET['type'] ?? '') === 'shop_name') ? 'selected' : '' ?>>ชื่อร้านค้า</option>
                <option value="status_item" <?= (($_GET['type'] ?? '') === 'status_item') ? 'selected' : '' ?>>สถานะ</option>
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
                    <h3>รายการสินค้าทั้งหมด (<?= $result->num_rows ?> รายการ)</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="product-image-cell">รูปภาพ</th>
                                <th>ข้อมูลสินค้า</th>
                                <th>ร้านค้า</th>
                                <th class="text-end">ราคา</th>
                                <th class="text-center">จำนวน</th>
                                <th class="text-center">สต็อก</th>
                                <th class="text-center">สถานะ</th>
                                <th class="text-center">วันที่</th>
                                <th class="text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr data-item_id="<?= htmlspecialchars($row['item_id']) ?>"
                                    data-item_name="<?= htmlspecialchars($row['item_name']) ?>"
                                    data-shop_name="<?= htmlspecialchars($row['shop_name']) ?>"
                                    data-amount="<?= htmlspecialchars($row['amount']) ?>"
                                    data-price="<?= htmlspecialchars($row['price']) ?>"
                                    data-stock_type="<?= htmlspecialchars($row['stock_type']) ?>"
                                    data-status_item="<?= htmlspecialchars($row['status_item']) ?>"
                                    data-description="<?= htmlspecialchars($row['description']) ?>"
                                    data-img_item="<?= htmlspecialchars($row['img_item']) ?>">
                                    
                                    <td class="product-image-cell">
    <div class="product-image">
        <?php
        $imagePathPrefix = '../system/asset/photo/item/';
        $imageDefault = 'default.png'; 
        
        $imageToDisplay = $imageDefault; // กำหนดรูปภาพเริ่มต้นเป็น default
        
        // ตรวจสอบว่ามีชื่อไฟล์รูปภาพในฐานข้อมูลหรือไม่
        if (!empty($row['img_item'])) {
            // แยกชื่อไฟล์รูปภาพ ถ้ามีหลายรูป
            $images = explode(",", $row['img_item']);
            $firstImage = trim($images[0]); // เอาชื่อรูปแรก
        
            // สร้าง path จริงของไฟล์บน server
            $serverFilePath = __DIR__ . '/../system/asset/photo/item/' . $firstImage;
        
            // ตรวจสอบว่าไฟล์มีอยู่จริงบน server หรือไม่
            if (file_exists($serverFilePath) && is_file($serverFilePath)) {
                $imageToDisplay = $firstImage; // ถ้ามีอยู่จริง ให้ใช้ชื่อไฟล์นั้น
            }
        }
        ?>
        <img src="<?= htmlspecialchars($imagePathPrefix . $imageToDisplay) ?>" alt="รูปสินค้า" class="w-16 h-16 object-cover rounded-lg border border-gray-200">
    </div>
</td>

                                    <td>
                                        <div class="product-name"><?= htmlspecialchars($row['item_name']) ?></div>
                                        <div class="product-id">ID: <?= $row['item_id'] ?></div>
                                    </td>

                                    <td>
                                        <div class="shop-name"><?= htmlspecialchars($row['shop_name']) ?></div>
                                    </td>

                                    <td class="text-end">
                                        <div class="price-value"><?= number_format($row['price'], 2) ?> บาท</div>
                                    </td>

                                    <td class="text-center">
                                        <div class="amount-value"><?= number_format($row['amount']) ?> ชิ้น</div>
                                    </td>

                                    <td class="text-center">
                                        <span class="stock-badge <?= $row['stock_type'] ?>">
                                            <?php
                                            $stockIcons = [
                                                'have' => 'bi-check-circle',
                                                'dont_have' => 'bi-x-circle'
                                            ];
                                            $stockTexts = [
                                                'have' => 'มีสินค้า',
                                                'dont_have' => 'ส่งสินค้าเอง'
                                            ];
                                            ?>
                                            <i class="bi <?= $stockIcons[$row['stock_type']] ?? 'bi-question-circle' ?>"></i>
                                            <?= $stockTexts[$row['stock_type']] ?? $row['stock_type'] ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="status-badge <?= $row['status_item'] ?>">
                                            <?php
                                            $statusIcons = [
                                                'enable' => 'bi-check-circle',
                                                'disable' => 'bi-x-circle',
                                                'hidden' => 'bi-eye-slash'
                                            ];
                                            $statusTexts = [
                                                'enable' => 'เปิดขาย',
                                                'disable' => 'ปิดขาย',
                                                'hidden' => 'ซ่อน'
                                            ];
                                            ?>
                                            <i class="bi <?= $statusIcons[$row['status_item']] ?? 'bi-question-circle' ?>"></i>
                                            <?= $statusTexts[$row['status_item']] ?? $row['status_item'] ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="date-cell"><?= date('d/m/Y', strtotime($row['created_at'])) ?></div>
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
            <div class="no-products">
                <i class="bi bi-box-seam"></i>
                <h5>ไม่พบสินค้า</h5>
                <p>ไม่มีสินค้าในระบบหรือไม่พบข้อมูลที่ค้นหา</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">
                        <i class="bi bi-pencil-square me-2"></i>
                        แก้ไขข้อมูลสินค้า
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="../system/admin/manage_item.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="item_id" id="modal_item_id">

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="item_name" id="modal_item_name" 
                                           placeholder="ชื่อสินค้า" readonly >
                                    <label for="modal_item_name">ชื่อสินค้า</label>
                                </div>
                            </div>
                            <div class="col-md-4">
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
                                    <input type="number" class="form-control" name="amount" id="modal_amount" 
                                           placeholder="จำนวน" min="0" readonly required>
                                    <label for="modal_amount">จำนวนสินค้า</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="number" class="form-control" name="price" id="modal_price" 
                                           placeholder="ราคา" min="0" step="0.01" readonly required>
                                    <label for="modal_price">ราคา (บาท)</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select class="form-select" name="stock_type" id="modal_stock_type" disabled required>
                                        <option value="">-- เลือกสถานะสต็อก --</option>
                                        <option value="have">มีสินค้า</option>
                                        <option value="dont_have">ส่งสินค้าเอง</option>
                                    </select>
                                    <label for="modal_stock_type">สถานะสต็อก</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select class="form-select" name="status_item" id="modal_status_item"  required>
                                        <option value="">-- เลือกสถานะสินค้า --</option>
                                        <option value="enable">เปิดขาย</option>
                                        <option value="disable">ปิดขาย</option>
                                        <option value="hidden">ซ่อนสินค้า</option>
                                    </select>
                                    <label for="modal_status_item">สถานะสินค้า</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control" name="description" id="modal_description" 
                                      placeholder="คำอธิบายสินค้า" style="height: 100px" readonly></textarea>
                            <label for="modal_description">คำอธิบายสินค้า</label>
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

            // ดึงข้อมูลจาก data attributes
            const item_id = row.getAttribute('data-item_id');
            const item_name = row.getAttribute('data-item_name');
            const shop_name = row.getAttribute('data-shop_name');
            const amount = row.getAttribute('data-amount');
            const price = row.getAttribute('data-price');
            const stock_type = row.getAttribute('data-stock_type');
            const status_item = row.getAttribute('data-status_item');
            const description = row.getAttribute('data-description');

            // ใส่ข้อมูลใน modal form
            document.getElementById('modal_item_id').value = item_id;
            document.getElementById('modal_item_name').value = item_name;
            document.getElementById('modal_shop_name').value = shop_name;
            document.getElementById('modal_amount').value = amount;
            document.getElementById('modal_price').value = price;
            document.getElementById('modal_stock_type').value = stock_type;
            document.getElementById('modal_status_item').value = status_item;
            document.getElementById('modal_description').value = description;

            // แสดง modal
            const modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        }

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const priceInput = document.getElementById('modal_price');
            const amountInput = document.getElementById('modal_amount');
            
            // Price validation - ensure positive numbers
            if (priceInput) {
                priceInput.addEventListener('input', function() {
                    if (this.value < 0) {
                        this.value = 0;
                    }
                });
            }

            // Amount validation - ensure positive integers
            if (amountInput) {
                amountInput.addEventListener('input', function() {
                    if (this.value < 0) {
                        this.value = 0;
                    }
                    // Remove decimal places for amount
                    this.value = Math.floor(this.value);
                });
            }
        });
    </script>
</body>
</html>