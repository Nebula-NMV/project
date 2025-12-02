<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}


require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

// Updated SQL query according to new database structure
$sql = "SELECT s.*, m.username, m.email, m.tel
        FROM shop s
        INNER JOIN member m ON m.user_id = s.user_id
        WHERE m.status = 'wait'";

// Whitelist field ที่สามารถค้นหาได้
$allowedTypes = ['username', 'email', 'shop_name', 'tel'];

if (!empty($_GET['search']) && !empty($_GET['type'])) {
    $search = $connect->real_escape_string($_GET['search']);
    $type = $_GET['type'];

    if (in_array($type, $allowedTypes)) {
        if ($type === 'shop_name') {
            $sql .= " AND s.shop_name LIKE '%$search%'";
        } else {
            $sql .= " AND m.$type LIKE '%$search%'";
        }
    }
}

$result = $connect->query($sql);
if (!$result) {
    die("Query Error: " . $connect->error);
}

// Handle alert messages
$alertMessages = [];
if (isset($_SESSION['alert'])) {
    $alerts = explode(',', $_SESSION['alert']);
    $messages = [
        'approved' => 'อนุมัติผู้ขายสำเร็จ',
        'denied' => 'ปฏิเสธผู้ขายสำเร็จ',
        'unsuccess' => 'เกิดข้อผิดพลาด กรุณาลองใหม่'
    ];

    foreach ($alerts as $alert) {
        if (isset($messages[$alert])) {
            $alertMessages[] = $messages[$alert];
        }
    }
    unset($_SESSION['alert']);
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>อนุมัติผู้ขาย | E-Marketplace Admin</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        .page-header,
        .search-section {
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

        .search-title {
            color: var(--primary-blue);
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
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

        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border-left: 4px solid var(--success-green);
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border-left: 4px solid var(--danger-red);
        }

        .no-data-card {
            background: var(--bg-white);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 4rem 2rem;
            text-align: center;
            color: var(--text-light);
        }

        .no-data-icon {
            font-size: 4rem;
            color: var(--border-color);
            margin-bottom: 1rem;
        }

        /* New Card and Modal Styles */
        .seller-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
        }

        .seller-card {
            background: var(--bg-white);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            padding: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .seller-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .id-card-image {
            width: 100%;
            max-width: 250px;
            height: 150px;
            object-fit: cover;
            border-radius: 12px;
            border: 3px solid var(--border-color);
            margin-bottom: 1rem;
        }

        .seller-name {
            font-weight: 600;
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .seller-shop-name {
            color: var(--text-light);
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .info-list {
            list-style: none;
            padding: 0;
            margin: 0 0 1.5rem 0;
            width: 100%;
        }

        .info-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .info-list li:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-light);
            font-weight: 500;
        }

        .info-value {
            color: var(--text-dark);
            font-weight: 600;
            text-align: right;
        }

        .action-buttons {
            display: flex;
            gap: 0.75rem;
            width: 100%;
            margin-top: auto;
        }

        .btn-approve,
        .btn-reject {
            flex: 1;
            padding: 0.75rem;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-approve {
            background: linear-gradient(135deg, var(--success-green) 0%, #059669 100%);
        }

        .btn-approve:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-1px);
        }

        .btn-reject {
            background: linear-gradient(135deg, var(--danger-red) 0%, #dc2626 100%);
        }

        .btn-reject:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-1px);
        }

        /* Modal styles */
        .modal-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            color: white;
            border-radius: 16px 16px 0 0;
            padding: 1.5rem 2rem;
            border-bottom: none;
        }

        .modal-title {
            font-weight: 600;
            margin: 0;
        }

        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .btn-close {
            filter: brightness(0) invert(1);
        }

        .document-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .document-item {
            text-align: center;
        }

        .document-image {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid var(--border-color);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .document-image:hover {
            border-color: var(--primary-blue);
            transform: scale(1.02);
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="page-header">
            <h1>
                <i class="bi bi-person-check"></i>
                อนุมัติผู้ขาย
            </h1>
            <p class="text-muted mb-0">ตรวจสอบและอนุมัติใบสมัครผู้ขายในระบบ</p>
        </div>

        <?php if (!empty($alertMessages)): ?>
            <div id="alertPlaceholder" style="display:none;">
                <input type="hidden" id="alert-messages-data" value="<?= htmlspecialchars(json_encode($alertMessages)) ?>">
            </div>
        <?php endif; ?>

        <div class="search-section">
            <div class="search-title">
                <i class="bi bi-search"></i>
                ค้นหาผู้ขาย
            </div>
            <form action="" method="get">
                <div class="input-group">
                    <input type="search" class="form-control" name="search"
                        placeholder="คำค้นหา..."
                        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

                    <select name="type" class="form-select w-auto" style="max-width: 15%;" required>
                        <option value="username" <?= (($_GET['type'] ?? '') === 'username') ? 'selected' : '' ?>>ชื่อผู้ใช้</option>
                        <option value="email" <?= (($_GET['type'] ?? '') === 'email') ? 'selected' : '' ?>>อีเมล</option>
                        <option value="shop_name" <?= (($_GET['type'] ?? '') === 'shop_name') ? 'selected' : '' ?>>ชื่อร้านค้า</option>
                        <option value="tel" <?= (($_GET['type'] ?? '') === 'tel') ? 'selected' : '' ?>>เบอร์โทร</option>
                    </select>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>ค้นหา
                    </button>
                </div>
            </form>
        </div>


        <?php if ($result->num_rows > 0): ?>
            <div class="seller-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="seller-card" onclick="openDetailsModal(this)"
                        data-user_id="<?= htmlspecialchars($row['user_id']) ?>"
                        data-username="<?= htmlspecialchars($row['username']) ?>"
                        data-email="<?= htmlspecialchars($row['email']) ?>"
                        data-tel="<?= htmlspecialchars($row['tel']) ?>"
                        data-shop_name="<?= htmlspecialchars($row['shop_name']) ?>"
                        data-first_name="<?= htmlspecialchars($row['first_name']) ?>"
                        data-last_name="<?= htmlspecialchars($row['last_name']) ?>"
                        data-national_id_card="<?= htmlspecialchars($row['national_id_card']) ?>"
                        data-book_bank_id="<?= htmlspecialchars($row['book_bank_id']) ?>"
                        data-bank_name="<?= htmlspecialchars($row['bank_name']) ?>"
                        data-description="<?= htmlspecialchars($row['description']) ?>"
                        data-img_national="<?= htmlspecialchars($row['img_national']) ?>"
                        data-img_book_bank="<?= htmlspecialchars($row['img_book_bank']) ?>"
                        data-user_verification="<?= htmlspecialchars($row['user_verification']) ?>">

                        <img src="../system/asset/photo/data/<?= htmlspecialchars($row['img_national'] ?? 'default.png') ?>"
                            alt="บัตรประชาชน" class="id-card-image">

                        <div class="seller-name">
                            <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($row['username']) ?>
                        </div>
                        <div class="seller-shop-name">
                            <i class="bi bi-shop me-1"></i><?= htmlspecialchars($row['shop_name']) ?>
                        </div>

                        <ul class="info-list">
                            <li>
                                <span class="info-label">อีเมล</span>
                                <span class="info-value"><?= htmlspecialchars($row['email']) ?></span>
                            </li>
                            <li>
                                <span class="info-label">เบอร์โทร</span>
                                <span class="info-value"><?= htmlspecialchars($row['tel']) ?></span>
                            </li>
                        </ul>

                        <div class="action-buttons">
                            <button class="btn-approve" onclick="event.stopPropagation(); approveSeller(<?= $row['user_id'] ?>);">
                                <i class="bi bi-check-circle me-1"></i>อนุมัติ
                            </button>
                            <button class="btn-reject" onclick="event.stopPropagation(); openRejectModal(<?= $row['user_id'] ?>);">
                                <i class="bi bi-x-circle me-1"></i>ปฏิเสธ
                            </button>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-data-card">
                <i class="bi bi-person-x no-data-icon"></i>
                <h5>ไม่มีใบสมัครรออนุมัติ</h5>
                <p>ยังไม่มีร้านค้าที่รออนุมัติในขณะนี้</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailsModalLabel">
                        <i class="bi bi-info-circle me-2"></i>รายละเอียดใบสมัคร
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="document-gallery" id="documentGallery">
                    </div>

                    <div class="p-3 bg-light rounded-3 mb-3">
                        <h6 class="mb-3 text-primary"><i class="bi bi-person me-1"></i>ข้อมูลผู้สมัคร</h6>
                        <ul class="list-unstyled row g-2">
                            <li class="col-md-6"><strong>ชื่อผู้ใช้:</strong> <span id="modal_username"></span></li>
                            <li class="col-md-6"><strong>อีเมล:</strong> <span id="modal_email"></span></li>
                            <li class="col-md-6"><strong>ชื่อ-นามสกุล:</strong> <span id="modal_fullname"></span></li>
                            <li class="col-md-6"><strong>เบอร์โทร:</strong> <span id="modal_tel"></span></li>
                            <li class="col-md-6"><strong>รหัสบัตรประชาชน:</strong> <span id="modal_national_id"></span></li>
                            <li class="col-md-6"><strong>ชื่อร้านค้า:</strong> <span id="modal_shop_name"></span></li>
                            <li class="col-md-6"><strong>เลขบัญชี:</strong> <span id="modal_book_bank_id"></span></li>
                            <li class="col-md-6"><strong>ชื่อธนาคาร:</strong> <span id="modal_bank_name"></span></li>
                        </ul>
                    </div>

                    <div class="p-3 bg-light rounded-3">
                        <h6 class="mb-3 text-primary"><i class="bi bi-journal-text me-1"></i>รายละเอียดเพิ่มเติม</h6>
                        <p id="modal_description"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <form id="approveForm" action="../system/admin/approve.php" method="post" style="display: none;">
                        <input type="hidden" name="user_id" id="modal_approve_user_id">
                        <input type="hidden" name="action" value="approve">
                    </form>

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>ปิด
                    </button>
                    <button type="submit" form="approveForm" class="btn btn-success" id="approveBtnModal">
                        <i class="bi bi-check-lg me-1"></i>อนุมัติ
                    </button>
                    <button type="button" class="btn btn-danger" id="rejectBtnModal"
                        onclick="openRejectModalFromDetails()">
                        <i class="bi bi-x-lg me-1"></i>ปฏิเสธ
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="rejectModalLabel">
                        <i class="bi bi-exclamation-triangle me-2"></i>ปฏิเสธใบสมัคร
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="rejectForm" method="post" action="../system/admin/approve.php">
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="rejectUserId">
                        <input type="hidden" name="action" value="deny">
                        <div class="mb-3">
                            <label for="reason" class="form-label">เหตุผลในการปฏิเสธ</label>
                            <textarea name="reason" id="reason" class="form-control" rows="4"
                                placeholder="กรุณาระบุเหตุผล เช่น เอกสารไม่ครบถ้วน, รูปภาพไม่ชัดเจน, ข้อมูลไม่ถูกต้อง..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>ยกเลิก
                        </button>
                        <button type="submit" name="send" class="btn btn-danger">
                            <i class="bi bi-send me-1"></i>ส่งการปฏิเสธ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content bg-transparent border-0" data-bs-dismiss="modal" style="cursor: pointer;">
                <div class="modal-body text-center p-0">
                    <img id="modalFullImage" src="" class="img-fluid rounded-3" style="max-height: 90vh; border: 4px solid white;">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

    <script>
        const imagePathPrefix = '../system/asset/photo/data/';

        function openDetailsModal(card) {
            const userId = card.getAttribute('data-user_id');
            const username = card.getAttribute('data-username');
            const email = card.getAttribute('data-email');
            const tel = card.getAttribute('data-tel');
            const shopName = card.getAttribute('data-shop_name');
            const firstName = card.getAttribute('data-first_name');
            const lastName = card.getAttribute('data-last_name');
            const nationalId = card.getAttribute('data-national_id_card');
            const bookBankId = card.getAttribute('data-book_bank_id');
            const bankName = card.getAttribute('data-bank_name');
            const description = card.getAttribute('data-description');
            const imgNational = card.getAttribute('data-img_national');
            const imgBookBank = card.getAttribute('data-img_book_bank');
            const userVerification = card.getAttribute('data-user_verification');

            // Populate text fields
            document.getElementById('modal_username').textContent = username;
            document.getElementById('modal_email').textContent = email;
            document.getElementById('modal_tel').textContent = tel;
            document.getElementById('modal_shop_name').textContent = shopName;
            document.getElementById('modal_fullname').textContent = `${firstName} ${lastName}`;
            document.getElementById('modal_national_id').textContent = nationalId;
            document.getElementById('modal_book_bank_id').textContent = bookBankId;
            document.getElementById('modal_bank_name').textContent = bankName;
            document.getElementById('modal_description').textContent = description;

            // Set user ID for action buttons
            document.getElementById('modal_approve_user_id').value = userId;
            document.getElementById('rejectBtnModal').setAttribute('onclick', `openRejectModal(${userId})`);

            // Populate images
            const gallery = document.getElementById('documentGallery');
            gallery.innerHTML = ''; // Clear previous images

            const imageItems = [{
                    src: imgNational,
                    alt: 'บัตรประชาชน',
                    icon: 'bi-card-text'
                },
                {
                    src: imgBookBank,
                    alt: 'บัญชีธนาคาร',
                    icon: 'bi-bank'
                },
                {
                    src: userVerification,
                    alt: 'รูปยืนยันตัวตน',
                    icon: 'bi-person-badge'
                }
            ];

            imageItems.forEach(item => {
                const imgPath = imagePathPrefix + (item.src || 'default.png');
                const div = document.createElement('div');
                div.className = 'document-item';
                div.innerHTML = `
                    <img src="${imgPath}" alt="${item.alt}" class="document-image"
                         onclick="showFullImage('${imgPath}')">
                    <div class="document-label">
                        <i class="bi ${item.icon} me-1"></i>${item.alt}
                    </div>
                `;
                gallery.appendChild(div);
            });

            // Show modal
            const detailsModal = new bootstrap.Modal(document.getElementById('detailsModal'));
            detailsModal.show();
        }

        function showFullImage(src) {
            const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            document.getElementById('modalFullImage').src = src;
            imageModal.show();
        }

        function approveSeller(userId) {
            Swal.fire({
                title: 'ยืนยันการอนุมัติ?',
                text: 'คุณต้องการอนุมัติผู้ขายรายนี้ใช่หรือไม่?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'อนุมัติ',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '../system/admin/approve.php';

                    const userIdInput = document.createElement('input');
                    userIdInput.type = 'hidden';
                    userIdInput.name = 'user_id';
                    userIdInput.value = userId;
                    form.appendChild(userIdInput);

                    const actionInput = document.createElement('input');
                    actionInput.type = 'hidden';
                    actionInput.name = 'action';
                    actionInput.value = 'approve';
                    form.appendChild(actionInput);

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        function openRejectModal(userId) {
            // Close details modal if it's open
            const detailsModalElement = document.getElementById('detailsModal');
            if (detailsModalElement) {
                const detailsModalInstance = bootstrap.Modal.getInstance(detailsModalElement);
                if (detailsModalInstance) {
                    detailsModalInstance.hide();
                }
            }

            document.getElementById('rejectUserId').value = userId;
            const rejectModal = new bootstrap.Modal(document.getElementById('rejectModal'));
            rejectModal.show();
        }

        function openRejectModalFromDetails() {
            const userId = document.getElementById('modal_approve_user_id').value;
            openRejectModal(userId);
        }

        // Handle form submission with SweetAlert
        // document.getElementById('rejectForm').addEventListener('submit', function(e) {
        //     const reason = document.getElementById('reason').value.trim();
        //     if (reason.length < 10) {
        //         e.preventDefault();
        //         Swal.fire({
        //             title: 'ข้อผิดพลาด!',
        //             text: 'กรุณาระบุเหตุผลในการปฏิเสธอย่างน้อย 10 ตัวอักษร',
        //             icon: 'error',
        //             confirmButtonText: 'ตกลง',
        //             confirmButtonColor: '#2563eb'
        //         });
        //     }
        // });

        // Display messages from PHP using SweetAlert2
        document.addEventListener('DOMContentLoaded', () => {
            const alertDataElement = document.getElementById('alert-messages-data');
            if (alertDataElement) {
                try {
                    const messages = JSON.parse(alertDataElement.value);
                    if (messages && messages.length > 0) {
                        const messageType = messages[0].includes('สำเร็จ') ? 'success' : 'error';
                        Swal.fire({
                            title: messages.join(', '),
                            icon: messageType,
                            confirmButtonText: 'ตกลง',
                            confirmButtonColor: '#2563eb'
                        });
                    }
                } catch (e) {
                    console.error('Failed to parse alert messages:', e);
                }
            }
        });
    </script>
</body>

</html>