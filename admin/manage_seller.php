<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT shop.*, member.username, member.tel, member.email, member.status as member_status, member.created_at as member_created 
        FROM shop 
        INNER JOIN member ON member.user_id = shop.user_id 
        WHERE member.role = 'seller'";

$allowedTypes = ['shop_id', 'username', 'tel', 'email', 'shop_name', 'national_id_card', 'book_bank_id', 'status'];

if (!empty($_GET['search']) && !empty($_GET['type'])) {
    $search = $connect->real_escape_string($_GET['search']);
    $type = $_GET['type'];

    if (in_array($type, $allowedTypes)) {
        if ($type === 'shop_id') {
            $sql .= " AND shop.shop_id = " . intval($search);
        } elseif ($type === 'status') {
            $sql .= " AND member.status LIKE '%$search%'";
        } elseif (in_array($type, ['username', 'tel', 'email'])) {
            $sql .= " AND member.`$type` LIKE '%$search%'";
        } else {
            $sql .= " AND shop.`$type` LIKE '%$search%'";
        }
    }
}

$sql .= " ORDER BY shop.created_at DESC";

$result = $connect->query($sql);
if (!$result) {
    die("Query Error: " . $connect->error);
}

$banks = [
    'bangkok_bank' => 'ธนาคารกรุงเทพ',
    'kasikornbank' => 'ธนาคารกสิกรไทย',
    'krung_thai_bank' => 'ธนาคารกรุงไทย',
    'tmbthanachart_bank' => 'ธนาคารทหารไทยธนชาต',
    'siam_commercial_bank' => 'ธนาคารไทยพาณิชย์',
    'bank_of_ayudhya' => 'ธนาคารกรุงศรีอยุธยา',
    'kiatnakin_bank' => 'ธนาคารเกียรตินาคิน',
    'cimb_thai_bank' => 'ธนาคารซีไอเอ็มบีไทย',
    'tisco_bank' => 'ธนาคารทิสโก้',
    'united_overseas_bank' => 'ธนาคารยูโอบี',
    'standard_chartered_bank' => 'ธนาคารสแตนดาร์ดชาร์เตอร์ด (ไทย)',
    'thai_credit_retail_bank' => 'ธนาคารไทยเครดิตเพื่อรายย่อย',
    'land_and_houses_bank' => 'ธนาคารแลนด์ แอนด์ เฮาส์',
    'icbc' => 'ธนาคารไอซีบีซี (ไทย)',
    'thai_sme_development_bank' => 'ธนาคารพัฒนาวิสาหกิจขนาดกลางและขนาดย่อมแห่งประเทศไทย',
    'bank_for_agriculture_and_agricultural_cooperatives' => 'ธนาคารเพื่อการเกษตรและสหกรณ์การเกษตร',
    'government_savings_bank' => 'ธนาคารออมสิน',
    'government_housing_bank' => 'ธนาคารอาคารสงเคราะห์',
    'islamic_bank_of_thailand' => 'ธนาคารอิสลามแห่งประเทศไทย',
    'bank_of_china' => 'ธนาคารแห่งประเทศจีน',
    'sumitomo_mitsui_trust_bank' => 'ธนาคารซูมิโตโม มิตซุย ทรัสต์ (ไทย)',
    'the_hongkong_and_shanghai_banking_corporation_limited' => 'ธนาคารฮ่องกงและเซี้ยงไฮ้แบงกิ้งคอร์ปอเรชั่น จำกัด',
];

function getImagePath($fileName)
{
    $basePath = __DIR__ . "/../system/asset/photo/data/";
    $webPath  = "../system/asset/photo/data/";
    $default  = $webPath . "default.png";

    if (!empty($fileName) && file_exists($basePath . $fileName)) {
        return $webPath . $fileName;
    }
    return $default;
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการร้านค้า - E-Marketplace Admin</title>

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

        .form-floating>.form-control,
        .form-floating>.form-select {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            height: 3.5rem;
            background: var(--bg-white);
            transition: all 0.3s ease;
            box-shadow: none;
        }

        .form-floating>.form-control:focus,
        .form-floating>.form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            background: var(--bg-white);
        }

        .form-floating>label {
            color: var(--text-light);
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label,
        .form-floating>.form-select:focus~label,
        .form-floating>.form-select:not([value=""])~label {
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

        .shop-name {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .shop-id {
            color: var(--text-light);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .owner-name {
            color: var(--text-dark);
            font-weight: 500;
        }

        .contact-info {
            color: var(--text-light);
            font-size: 0.85rem;
            font-weight: 500;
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

        .status-badge.wait {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-yellow);
        }

        .status-badge.fix {
            background: rgba(139, 69, 19, 0.1);
            color: #8b4513;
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
            max-height: 70vh;
            overflow-y: auto;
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

        .document-preview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .document-item {
            text-align: center;
        }

        .document-item label {
            display: block;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .document-item img {
            max-width: 100%;
            max-height: 150px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            object-fit: cover;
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

        .no-shops {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--bg-white);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .no-shops i {
            font-size: 4rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .no-shops h5 {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .no-shops p {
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

            .table th,
            .table td {
                padding: 0.75rem 0.5rem;
                font-size: 0.8rem;
            }

            .btn-edit-sm {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }

            .modal-body {
                max-height: 60vh;
            }

            .document-preview {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php
    if (!empty($_SESSION['alert'])) {
        $alertMessage = htmlspecialchars($_SESSION['alert']);
        $icon = 'info';
        $title = 'แจ้งเตือน!';
        $text = $alertMessage;

        // Check for specific keywords to change icon and title
        if (strpos($alertMessage, 'อัปเดต') !== false) {
            $icon = 'success';
            $title = 'สำเร็จ!';
        } elseif (strpos($alertMessage, 'ข้อผิดพลาด') !== false || strpos($alertMessage, 'ไม่สำเร็จ') !== false) {
            $icon = 'error';
            $title = 'เกิดข้อผิดพลาด!';
        }
    
        echo "<script>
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
    ?>
    <div class="main-container">
        <div class="page-header">
            <h1>
                <i class="bi bi-shop"></i>
                จัดการร้านค้า
            </h1>
            <p class="text-muted mb-0">จัดการข้อมูลและสถานะของร้านค้าในระบบ E-Marketplace</p>
        </div>

        <div class="search-section">
    <div class="search-title">
        <i class="bi bi-search"></i>
        ค้นหาร้านค้า
    </div>
    <form action="" method="get">
        <div class="input-group">
            <input type="search" class="form-control" name="search" 
                   placeholder="ค้นหาร้านค้า" 
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            
            <select name="type" class="form-select w-auto" style="max-width: 15%;" required>
                <option value="shop_name" <?= (($_GET['type'] ?? '') === 'shop_name') ? 'selected' : '' ?>>ชื่อร้านค้า</option>
                <option value="shop_id" <?= (($_GET['type'] ?? '') === 'shop_id') ? 'selected' : '' ?>>รหัสร้านค้า</option>
                <option value="username" <?= (($_GET['type'] ?? '') === 'username') ? 'selected' : '' ?>>ชื่อผู้ใช้</option>
                <option value="tel" <?= (($_GET['type'] ?? '') === 'tel') ? 'selected' : '' ?>>เบอร์โทร</option>
                <option value="email" <?= (($_GET['type'] ?? '') === 'email') ? 'selected' : '' ?>>อีเมล</option>
                <option value="national_id_card" <?= (($_GET['type'] ?? '') === 'national_id_card') ? 'selected' : '' ?>>บัตรประชาชน</option>
                <option value="book_bank_id" <?= (($_GET['type'] ?? '') === 'book_bank_id') ? 'selected' : '' ?>>เลขบัญชี</option>
                <option value="status" <?= (($_GET['type'] ?? '') === 'status') ? 'selected' : '' ?>>สถานะ</option>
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
                    <h3>รายการร้านค้าทั้งหมด (<?= $result->num_rows ?> ร้านค้า)</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ข้อมูลร้านค้า</th>
                                <th>เจ้าของ</th>
                                <th>ติดต่อ</th>
                                <th class="text-center">วันที่สมัคร</th>
                                <th class="text-center">สถานะ</th>
                                <th class="text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div class="shop-name"><?= htmlspecialchars($row['shop_name']) ?></div>
                                        <div class="shop-id">Shop ID: <?= $row['shop_id'] ?></div>
                                    </td>
                                    <td>
                                        <div class="owner-name"><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></div>
                                    </td>
                                    <td>
                                        <div class="contact-info"><i class="bi bi-telephone me-1"></i><?= htmlspecialchars($row['tel']) ?></div>
                                        <div class="contact-info"><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($row['email']) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <div class="date-cell"><?= date('d/m/Y', strtotime($row['created_at'])) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="status-badge <?= $row['member_status'] ?>">
                                            <?php
                                            $statusIcons = [
                                                'enable' => 'bi-check-circle',
                                                'disable' => 'bi-x-circle',
                                                'wait' => 'bi-clock',
                                                'fix' => 'bi-tools'
                                            ];
                                            $statusTexts = [
                                                'enable' => 'อนุมัติแล้ว',
                                                'disable' => 'ปิดใช้งาน',
                                                'wait' => 'รออนุมัติ',
                                                'fix' => 'ต้องแก้ไข'
                                            ];
                                            ?>
                                            <i class="bi <?= $statusIcons[$row['member_status']] ?? 'bi-question-circle' ?>"></i>
                                            <?= $statusTexts[$row['member_status']] ?? $row['member_status'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn-edit-sm" onclick="openModal(
                                            '<?= $row['user_id'] ?>',
                                            '<?= htmlspecialchars($row['shop_id'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['img_national'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['img_book_bank'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['user_verification'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['shop_name'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['username'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['first_name'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['last_name'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['tel'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['email'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['national_id_card'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['book_bank_id'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['bank_name'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['member_status'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($row['description'], ENT_QUOTES) ?>'
                                        )">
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
            <div class="no-shops">
                <i class="bi bi-shop"></i>
                <h5>ไม่พบร้านค้า</h5>
                <p>ไม่มีร้านค้าในระบบหรือไม่พบข้อมูลที่ค้นหา</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">
                        <i class="bi bi-shop me-2"></i>
                        รายละเอียดร้านค้า
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="document-preview">
                        <div class="document-item">
                            <label>รูปบัตรประชาชน</label>
                            <img id="modal_img_national"
                                src="../system/asset/photo/data/default.png"
                                alt="รูปบัตรประชาชน">
                        </div>
                        <div class="document-item">
                            <label>รูปสมุดบัญชีธนาคาร</label>
                            <img id="modal_img_book_bank"
                                src="../system/asset/photo/data/default.png"
                                alt="รูปสมุดบัญชีธนาคาร">
                        </div>
                        <div class="document-item">
                            <label>รูปยืนยันตัวตน</label>
                            <img id="modal_user_verification"
                                src="../system/asset/photo/data/default.png"
                                alt="รูปยืนยันตัวตน">
                        </div>
                    </div>

                    <form action="../system/admin/manage_seller.php" method="post">
                        <input type="hidden" name="user_id" id="modal_user_id">
                        <input type="hidden" name="shop_id" id="modal_shop_id">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="shop_name" id="modal_shop_name"
                                        placeholder="ชื่อร้าน" readonly>
                                    <label for="modal_shop_name">ชื่อร้าน</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="username" id="modal_username"
                                        placeholder="ชื่อผู้ใช้" readonly>
                                    <label for="modal_username">ชื่อผู้ใช้</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="first_name" id="modal_first_name"
                                        placeholder="ชื่อจริง" readonly>
                                    <label for="modal_first_name">ชื่อจริง</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="last_name" id="modal_last_name"
                                        placeholder="นามสกุล" readonly>
                                    <label for="modal_last_name">นามสกุล</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="tel" class="form-control" name="tel" id="modal_tel"
                                        placeholder="เบอร์โทร" pattern="[0-9]{10}" maxlength="10" readonly>
                                    <label for="modal_tel">เบอร์โทรติดต่อ</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control" name="email" id="modal_email"
                                        placeholder="อีเมล" readonly>
                                    <label for="modal_email">อีเมล</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="national_id_card" id="modal_national_id_card"
                                        placeholder="รหัสบัตรประชาชน" pattern="\d{13}" maxlength="13" readonly>
                                    <label for="modal_national_id_card">รหัสบัตรประชาชน</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" name="book_bank_id" id="modal_book_bank_id"
                                        placeholder="เลขที่บัญชีธนาคาร" readonly>
                                    <label for="modal_book_bank_id">เลขที่บัญชีธนาคาร</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select class="form-select" name="bank_name" id="modal_bank_name" disabled>
                                        <option value="">-- เลือกธนาคาร --</option>
                                        <?php foreach ($banks as $key => $value): ?>
                                            <option value="<?= $key ?>"><?= $value ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="modal_bank_name">ธนาคาร</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select class="form-select" name="status" id="modal_status" required>
                                        <option value="">-- เลือกสถานะ --</option>
                                        <option value="enable">อนุมัติ (เปิดใช้งาน)</option>
                                        <option value="disable">ปิดใช้งาน</option>
                                        <option value="wait">รออนุมัติ</option>
                                        <option value="fix">ต้องแก้ไข</option>
                                    </select>
                                    <label for="modal_status">สถานะร้านค้า</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control" name="description" id="modal_description" 
                                placeholder="คำอธิบายร้าน" style="height: 100px" readonly></textarea>
                            <label for="modal_description">คำอธิบายร้าน</label>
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
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script>
        function openModal(user_id, shop_id, img_national, img_book_bank, user_verification,
            shop_name, username, first_name, last_name, tel, email,
            national_id_card, book_bank_id, bank_name, status, description) {

            // ใส่ค่าในฟอร์ม
            document.getElementById('modal_user_id').value = user_id;
            document.getElementById('modal_shop_id').value = shop_id;
            document.getElementById('modal_shop_name').value = shop_name;
            document.getElementById('modal_username').value = username;
            document.getElementById('modal_first_name').value = first_name;
            document.getElementById('modal_last_name').value = last_name;
            document.getElementById('modal_tel').value = tel;
            document.getElementById('modal_email').value = email;
            document.getElementById('modal_national_id_card').value = national_id_card;
            document.getElementById('modal_book_bank_id').value = book_bank_id;
            document.getElementById('modal_bank_name').value = bank_name;
            document.getElementById('modal_status').value = status;
            document.getElementById('modal_description').value = description;

            // รูปภาพ
            setImageOrDefault(document.getElementById('modal_img_national'), img_national);
            setImageOrDefault(document.getElementById('modal_img_book_bank'), img_book_bank);
            setImageOrDefault(document.getElementById('modal_user_verification'), user_verification);

            // เปิด Modal
            const modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        }

        function setImageOrDefault(imgElement, fileName) {
            const basePath = "../system/asset/photo/data/";
            const defaultImg = basePath + "default.png";

            if (!fileName || fileName.trim() === "") {
                imgElement.src = defaultImg;
                return;
            }

            imgElement.src = basePath + fileName;
            imgElement.onerror = () => {
                imgElement.src = defaultImg;
            };
        }

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const telInput = document.getElementById('modal_tel');
            const nationalIdInput = document.getElementById('modal_national_id_card');
            const bankAccountInput = document.getElementById('modal_book_bank_id');

            // Phone number validation
            if (telInput) {
                telInput.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    if (this.value.length > 10) {
                        this.value = this.value.slice(0, 10);
                    }
                });
            }

            // National ID validation
            if (nationalIdInput) {
                nationalIdInput.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    if (this.value.length > 13) {
                        this.value = this.value.slice(0, 13);
                    }
                });
            }

            // Bank account validation
            if (bankAccountInput) {
                bankAccountInput.addEventListener('input', function() {
                    this.value = this.value.replace(/[^0-9]/g, '');
                });
            }
        });
    </script>
</body>

</html>