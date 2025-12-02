<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT t.*, m.username, s.shop_name, s.first_name, s.last_name, s.book_bank_id 
        FROM transactions t 
        INNER JOIN member m ON m.user_id = t.user_id 
        LEFT JOIN shop s ON s.user_id = t.user_id 
        WHERE t.status = 'completed' AND t.transaction_type = 'withdraw'";

if (!empty($_GET['search'])) {
    $search = $connect->real_escape_string($_GET['search']);
    $sql .= " AND s.shop_name LIKE '%$search%'";
}

$result = $connect->query($sql);
if (!$result) {
    die("Query Error: " . $connect->error);
}

// Handle slip upload
if ($_POST && isset($_POST['upload'])) {
    $transaction_id = $_POST['transaction_id'];
    
    if (isset($_FILES['slip']) && $_FILES['slip']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['slip']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            $newname = 'slip_' . $transaction_id . '_' . time() . '.' . $filetype;
            $upload_path = '../system/asset/photo/slip/' . $newname;
            
            if (move_uploaded_file($_FILES['slip']['tmp_name'], $upload_path)) {
                // Update transaction with slip filename
                $update_sql = "UPDATE transactions SET slip = ? WHERE transaction_id = ?";
                $stmt = $connect->prepare($update_sql);
                $stmt->bind_param("si", $newname, $transaction_id);
                
                if ($stmt->execute()) {
                    $_SESSION['alert'] = 'success';
                    header("Location: " . $_SERVER['PHP_SELF']);
                    exit;
                } else {
                    $_SESSION['alert'] = 'upload_fail';
                }
            } else {
                $_SESSION['alert'] = 'upload_fail';
            }
        } else {
            $_SESSION['alert'] = 'n_file_type';
        }
    } else {
        $_SESSION['alert'] = 'n_file_type';
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>อัปโหลดสลิปการถอนเงิน | E-Marketplace Admin</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        :root {
            --primary-blue: #2563eb;
            --light-blue: #3b82f6;
            --hover-blue: #1d4ed8;
            --text-dark: #374151;
            --text-light: #6b7280;
            --border-color: #e5e7eb;
            --bg-light: #f8fafc;
            --success-green: #10b981;
            --danger-red: #ef4444;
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
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            padding: 2rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .page-header h1 {
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .page-header p {
            color: var(--text-light);
            margin: 0;
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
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

        .form-floating>.form-control {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
            height: 3.5rem;
            background: var(--bg-white);
            transition: all 0.3s ease;
            box-shadow: none;
        }

        .form-floating>.form-control:focus {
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
        .form-floating>.form-control:not(:placeholder-shown)~label {
            color: var(--primary-blue);
            font-weight: 600;
        }
        
        .btn-search {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            border: none;
            border-radius: 12px;
            color: white;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-search:hover {
            background: linear-gradient(135deg, var(--hover-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-1px);
        }

        .transaction-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            padding: 2rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .transaction-card:hover {
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .slip-preview {
            text-align: center;
            margin-bottom: 2rem;
        }

        .slip-image {
            border-radius: 12px;
            border: 3px solid var(--border-color);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            width: 100%;
            max-width: 300px;
        }

        .slip-image:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }
        
        .card-actions {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .btn-action {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            border: none;
            border-radius: 8px;
            color: white;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            background: linear-gradient(135deg, var(--hover-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-1px);
        }

        .btn-action.btn-change {
            background: linear-gradient(135deg, var(--success-green) 0%, #059669 100%);
        }

        .btn-action.btn-change:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-1px);
        }
        
        .no-data-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            padding: 3rem;
            text-align: center;
            color: var(--text-light);
        }

        .no-data-icon {
            font-size: 3rem;
            color: var(--border-color);
            margin-bottom: 1rem;
        }

        /* Modal styles from manage_seller.php */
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
            padding: 1rem 1rem 2rem;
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

        .file-upload-section {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 1.5rem;
            border: 2px dashed var(--border-color);
            transition: all 0.3s ease;
        }

        .file-upload-section:hover {
            border-color: var(--primary-blue);
            background: #eff6ff;
        }

        .file-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .file-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .form-floating .form-control[readonly],
        .form-floating .form-select[disabled] {
            background-color: var(--bg-light);
            opacity: 0.8;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <?php if (isset($_SESSION['alert'])): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                let icon = '';
                let title = '';
                let text = '';
                
                const alertType = '<?= htmlspecialchars($_SESSION['alert']) ?>';

                switch (alertType) {
                    case 'success':
                        icon = 'success';
                        title = 'สำเร็จ!';
                        text = 'เปลี่ยนสลิปสำเร็จ';
                        break;
                    case 'upload_fail':
                        icon = 'error';
                        title = 'เกิดข้อผิดพลาด!';
                        text = 'อัปโหลดไฟล์ล้มเหลว กรุณาลองใหม่';
                        break;
                    case 'n_file_type':
                        icon = 'warning';
                        title = 'คำเตือน!';
                        text = 'ไฟล์ที่อัปโหลดต้องเป็น JPG, JPEG หรือ PNG เท่านั้น';
                        break;
                    default:
                        icon = 'info';
                        title = 'แจ้งเตือน!';
                        text = 'เกิดข้อผิดพลาดที่ไม่ทราบสาเหตุ';
                        break;
                }
                
                Swal.fire({
                    title: title,
                    text: text,
                    icon: icon,
                    confirmButtonText: 'ตกลง'
                });
            });
        </script>
        <?php unset($_SESSION['alert']); ?>
    <?php endif; ?>

    <div class="container-fluid main-container">
        <div class="page-header">
            <h1>
                <i class="bi bi-receipt"></i>
                อัปโหลดสลิปการถอนเงิน
            </h1>
            <p>จัดการและอัปโหลดสลิปการโอนเงินให้กับผู้ขาย</p>
        </div>

        <div class="search-section">
    <div class="search-title">
        <i class="bi bi-search"></i>
        ค้นหาสลิป
    </div>
    <form action="" method="get">
        <div class="input-group">
            <input type="search" class="form-control" name="search" 
                   placeholder="ค้นหาสลิป" 
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <button type="submit" name="btn_search" class="btn btn-primary">
                <i class="bi bi-search me-1"></i>ค้นหา
            </button>
        </div>
    </form>
</div>

        <?php if ($result->num_rows > 0): ?>
            <div class="row">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="transaction-card h-100">
                            <div class="slip-preview">
                                <img src="../system/asset/photo/slip/<?= htmlspecialchars($row['slip'] ?? 'default.png') ?>" 
                                    alt="สลิปการโอนเงิน" 
                                    class="slip-image" 
                                    onclick="window.open(this.src, '_blank')">
                            </div>
                            <div class="card-actions">
                                <button class="btn-action" onclick="openModal(
                                    '<?= htmlspecialchars($row['transaction_id']) ?>',
                                    '<?= htmlspecialchars($row['shop_name'] ?? 'ไม่ระบุ') ?>',
                                    '<?= htmlspecialchars(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')) ?>',
                                    '<?= htmlspecialchars($row['book_bank_id'] ?? 'ไม่ระบุ') ?>',
                                    '<?= number_format($row['amount'], 2) ?>'
                                )">
                                    <i class="bi bi-info-circle me-1"></i>ดูข้อมูล
                                </button>
                                <button class="btn-action btn-change" onclick="openChangeModal(
                                    '<?= htmlspecialchars($row['transaction_id']) ?>',
                                    '<?= htmlspecialchars($row['slip'] ?? 'default.png') ?>'
                                )">
                                    <i class="bi bi-arrow-repeat me-1"></i>เปลี่ยนรูป
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-data-card">
                <div class="no-data-icon">
                    <i class="bi bi-inbox"></i>
                </div>
                <h3>ไม่มีรายการถอนเงิน</h3>
                <p>ยังไม่มีร้านค้าที่ขอถอนเงินในขณะนี้</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">
                        <i class="bi bi-info-circle me-2"></i>
                        รายละเอียดการถอนเงิน
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="modal_transaction_id" placeholder="หมายเลขรายการ" readonly>
                                <label for="modal_transaction_id">หมายเลขรายการ</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="modal_shop_name" placeholder="ชื่อร้าน" readonly>
                                <label for="modal_shop_name">ชื่อร้าน</label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="modal_full_name" placeholder="ชื่อผู้ขอถอน" readonly>
                                <label for="modal_full_name">ชื่อผู้ขอถอน</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="modal_book_bank_id" placeholder="เลขที่บัญชีธนาคาร" readonly>
                                <label for="modal_book_bank_id">เลขที่บัญชีธนาคาร</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="modal_amount" placeholder="ยอดที่ถอน" readonly>
                        <label for="modal_amount">ยอดที่ถอน</label>
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>ปิด
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="changeModal" tabindex="-1" aria-labelledby="changeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="changeModalLabel">
                        <i class="bi bi-image-fill me-2"></i>
                        เปลี่ยนรูปสลิป
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="transaction_id" id="change_transaction_id">
                        
                        <div class="file-upload-section">
                            <label for="slip_file" class="info-label text-center d-block mb-3">
                                <i class="bi bi-cloud-upload me-2"></i>แนบสลิปการโอนเงิน ใหม่
                            </label>
                            <input type="file" 
                                name="slip" 
                                id="slip_file" 
                                class="file-input" 
                                accept=".jpg,.jpeg,.png"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>ยกเลิก
                        </button>
                        <button type="submit" name="upload" class="btn btn-success">
                            <i class="bi bi-upload me-1"></i>อัปโหลดสลิป
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        function openModal(transaction_id, shop_name, full_name, book_bank_id, amount) {
            document.getElementById('modal_transaction_id').value = '#' + transaction_id;
            document.getElementById('modal_shop_name').value = shop_name;
            document.getElementById('modal_full_name').value = full_name;
            document.getElementById('modal_book_bank_id').value = book_bank_id;
            document.getElementById('modal_amount').value = '฿' + amount;
            
            // ลบการตั้งค่ารูปภาพออกจากฟังก์ชัน openModal แล้ว
            // const slipImagePath = "../system/asset/photo/slip/" + slip;
            // const slipImgElement = document.getElementById('modal_slip_preview');
            // slipImgElement.src = slipImagePath;
            
            // slipImgElement.onerror = () => {
            //     slipImgElement.src = "../system/asset/photo/slip/default.png";
            // };

            const modal = new bootstrap.Modal(document.getElementById('viewModal'));
            modal.show();
        }

        function openChangeModal(transaction_id) {
            document.getElementById('change_transaction_id').value = transaction_id;
            const changeModal = new bootstrap.Modal(document.getElementById('changeModal'));
            changeModal.show();
        }
    </script>
</body>
</html>