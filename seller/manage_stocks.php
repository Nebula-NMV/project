<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

// if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller' || !isset($_SESSION['shop_id'])) {
//     header("Location: ../login.php");
//     exit;
// }
// กำหนด shop_id (ถ้าจะใช้ session ให้แก้ตรงนี้)
$shop_id = $_SESSION['shop_id'] ;

// รับ item_id จาก URL
$item_id = isset($_GET['item_id']) ? $connect->real_escape_string($_GET['item_id']) : '';

if (empty($item_id)) {
    // header("Location: manage_item.php");
    exit();
}

// ดึงข้อมูลสินค้า
$sql_item = "SELECT * FROM item WHERE item_id = '$item_id' AND shop_id = '$shop_id' AND stock_type = 'have'";
$result_item = $connect->query($sql_item);

if (!$result_item || $result_item->num_rows == 0) {
    // header("Location: manage_item.php");
    exit();
}

$item = $result_item->fetch_assoc();

// ดึงข้อมูล stocks
$sql_stocks = "SELECT * FROM stocks WHERE item_id = '$item_id' ORDER BY created_at DESC";
$result_stocks = $connect->query($sql_stocks);
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>จัดการ Stock - <?= htmlspecialchars($item['item_name']) ?></title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">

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
            --purple-color: #8b5cf6;
            --indigo-color: #6366f1;
        }

        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: var(--text-dark);
            line-height: 1.6;
        }

        .main-container {
            padding-top: 0rem;
            padding-bottom: 4rem;
        }

        .page-header {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .page-header h1 {
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
        }

        .breadcrumb {
            background: none;
            padding: 0;
            margin-bottom: 1rem;
        }

        .breadcrumb-item a {
            color: var(--primary-blue);
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: var(--text-light);
        }

        .form-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid var(--border-color);
            padding: 2rem;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
            transform: translateY(-2px);
        }

        .section-title {
            color: var(--primary-blue);
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .product-info {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .product-info h3 {
            color: var(--primary-blue);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-floating {
            margin-bottom: 1.5rem;
        }

        .form-floating>.form-control,
        .form-floating>.form-select,
        .form-floating>.form-control:focus,
        .form-floating>.form-select:focus {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 1rem;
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
            font-size: 0.95rem;
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label,
        .form-floating>.form-select:focus~label {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .stock-type-selector {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stock-type-card {
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .stock-type-card:hover {
            border-color: var(--primary-blue);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
        }

        .stock-type-card.active {
            border-color: var(--primary-blue);
            background: #eff6ff;
        }

        .stock-type-card i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: block;
        }

        .stock-type-card.user_pass i {
            color: var(--success-color);
        }

        .stock-type-card.gift i {
            color: var(--warning-color);
        }

        .stock-type-card.link i {
            color: var(--purple-color);
        }

        .stock-type-card h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .stock-type-card p {
            color: var(--text-light);
            font-size: 0.9rem;
            margin: 0;
        }

        .dynamic-fields {
            display: none;
        }

        .dynamic-fields.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--light-blue) 100%);
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            padding: 0.875rem 1.5rem;
            transition: all 0.3s ease;
            text-transform: none;
            letter-spacing: 0.025em;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--hover-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 15px -3px rgba(37, 99, 235, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
            color: white;
        }

        .stock-item {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .stock-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transform: translateY(-1px);
        }

        .stock-item.sold {
            background: #fafafa;
            border-color: #d1d5db;
            opacity: 0.7;
        }

        .stock-status {
            padding: 0.25rem 0.75rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
            display: inline-block;
        }

        .status-sell {
            background: #dcfce7;
            color: #166534;
        }

        .status-sold {
            background: #fee2e2;
            color: #991b1b;
        }

        .stock-details {
            background: var(--bg-light);
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
            font-size: 0.9rem;
            word-break: break-all;
        }

        .stock-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .no-stocks {
            text-align: center;
            padding: 3rem;
            color: var(--text-light);
        }

        .no-stocks i {
            font-size: 4rem;
            color: var(--border-color);
            margin-bottom: 1rem;
            display: block;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid var(--border-color);
        }

        .stats-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-card.total h3 {
            color: var(--primary-blue);
        }

        .stats-card.available h3 {
            color: var(--success-color);
        }

        .stats-card.sold h3 {
            color: var(--danger-color);
        }

        .stats-card p {
            color: var(--text-light);
            margin: 0;
            font-weight: 500;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        /* SweetAlert2 custom styles */
        .swal2-popup {
            border-radius: 12px !important;
        }

        .swal2-title {
            font-weight: 700 !important;
            color: var(--text-dark) !important;
        }

        .swal2-html-container {
            font-family: 'Inter', sans-serif !important;
            color: var(--text-dark) !important;
        }

        .swal2-styled.swal2-confirm {
            background-color: var(--primary-blue) !important;
            border-radius: 8px !important;
        }
        
        .swal2-styled.swal2-cancel {
            background-color: var(--border-color) !important;
            color: var(--text-dark) !important;
            border-radius: 8px !important;
        }

        @media (max-width: 768px) {
            .form-card {
                margin: 1rem;
                padding: 1.5rem;
            }

            .page-header {
                margin: 1rem;
                padding: 1.5rem;
            }

            .stock-type-selector {
                grid-template-columns: 1fr;
            }

            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid main-container">
        <div class="row justify-content-center">
            <div class="col-12" style="max-width: 1000px;">
                
                <div class="page-header">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="manage_item.php">จัดการสินค้า</a></li>
                            <li class="breadcrumb-item active">จัดการ Stock</li>
                        </ol>
                    </nav>
                    <h1><i class="bi bi-box me-2"></i>จัดการ Stock</h1>
                    
                    <div class="product-info">
                        <h3><?= htmlspecialchars($item['item_name']) ?></h3>
                        <p class="mb-0">รหัสสินค้า: #<?= $item['item_id'] ?> | ราคา: <?= number_format($item['price'], 2) ?> บาท</p>
                    </div>
                </div>

                <?php
                $total_stocks = $result_stocks->num_rows;
                $available_stocks = 0;
                $sold_stocks = 0;
                
                $result_stocks->data_seek(0);
                while ($stock = $result_stocks->fetch_assoc()) {
                    if ($stock['status'] == 'sell') {
                        $available_stocks++;
                    } else {
                        $sold_stocks++;
                    }
                }
                $result_stocks->data_seek(0);
                ?>
                
                <div class="stats-cards">
                    <div class="stats-card total">
                        <h3><?= $total_stocks ?></h3>
                        <p>Stock ทั้งหมด</p>
                    </div>
                    <div class="stats-card available">
                        <h3><?= $available_stocks ?></h3>
                        <p>Stock ว่าง</p>
                    </div>
                    <div class="stats-card sold">
                        <h3><?= $sold_stocks ?></h3>
                        <p>Stock ขายแล้ว</p>
                    </div>
                </div>

                <div class="form-card">
                    <div class="section-title">
                        <i class="bi bi-plus-circle"></i>
                        เพิ่ม Stock ใหม่
                    </div>
                    
                    <form action="../system/seller/manage_stocks.php" method="post" id="stockForm">
                        <input type="hidden" name="item_id" value="<?= $item_id ?>">
                        
                        <div class="stock-type-selector">
                            <div class="stock-type-card user_pass" onclick="selectStockType('user_pass')">
                                <i class="bi bi-person-check"></i>
                                <h4>Username/Password</h4>
                                <p>สำหรับบัญชีที่ต้องล็อกอิน</p>
                            </div>
                            <div class="stock-type-card gift" onclick="selectStockType('gift')">
                                <i class="bi bi-gift"></i>
                                <h4>Gift Code</h4>
                                <p>รหัสของขวัญหรือโค้ด</p>
                            </div>
                            <div class="stock-type-card link" onclick="selectStockType('link')">
                                <i class="bi bi-link-45deg"></i>
                                <h4>Link</h4>
                                <p>ลิงก์ดาวน์โหลดหรือเข้าถึง</p>
                            </div>
                        </div>
                        
                        <input type="hidden" name="type" id="selected_type">
                        
                        <div class="form-floating">
                            <textarea class="form-control" name="details" id="details" placeholder="รายละเอียดเพิ่มเติม" required></textarea>
                            <label for="details">รายละเอียดเพิ่มเติม (คำแนะนำการใช้งาน)</label>
                        </div>
                        
                        <div id="user_pass_fields" class="dynamic-fields">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="username" placeholder="Username">
                                        <label>Username</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="password" placeholder="Password">
                                        <label>Password</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div id="gift_fields" class="dynamic-fields">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="gift" placeholder="รหัสของขวัญ">
                                <label>รหัสของขวัญ/โค้ด</label>
                            </div>
                        </div>
                        
                        <div id="link_fields" class="dynamic-fields">
                            <div class="form-floating">
                                <input type="url" class="form-control" name="link" placeholder="https://example.com">
                                <label>ลิงก์</label>
                            </div>
                        </div>
                        
                        <button type="submit" name="add_stock" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle me-2"></i>
                            เพิ่ม Stock
                        </button>
                    </form>
                </div>

                <div class="form-card">
                    <div class="section-title">
                        <i class="bi bi-list-ul"></i>
                        รายการ Stock
                        <?php if ($total_stocks > 0): ?>
                            <span class="badge bg-primary ms-2"><?= $total_stocks ?> รายการ</span>
                        <?php endif; ?>
                    </div>

                    <?php if ($total_stocks > 0): ?>
                        <?php while ($stock = $result_stocks->fetch_assoc()): ?>
                            <div class="stock-item <?= $stock['status'] == 'sold' ? 'sold' : '' ?>">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <strong>
                                            <?php
                                            switch($stock['type']) {
                                                case 'user_pass':
                                                    echo '<i class="bi bi-person-check text-success me-2"></i>Username/Password';
                                                    break;
                                                case 'gift':
                                                    echo '<i class="bi bi-gift text-warning me-2"></i>Gift Code';
                                                    break;
                                                case 'link':
                                                    echo '<i class="bi bi-link-45deg text-primary me-2"></i>Link';
                                                    break;
                                            }
                                            ?>
                                        </strong>
                                    </div>
                                    <div class="d-flex gap-2 align-items-center">
                                        <span class="stock-status status-<?= $stock['status'] ?>">
                                            <?= $stock['status'] == 'sell' ? 'ว่าง' : 'ขายแล้ว' ?>
                                        </span>
                                        <?php if ($stock['status'] == 'sell'): ?>
                                            <button class="btn btn-danger btn-sm" onclick="deleteStock(<?= $stock['stock_id'] ?>)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="stock-details">
                                    <?php if ($stock['type'] == 'user_pass'): ?>
                                        <div><strong>Username:</strong> <?= htmlspecialchars($stock['username']) ?></div>
                                        <div><strong>Password:</strong> <?= htmlspecialchars($stock['password']) ?></div>
                                    <?php elseif ($stock['type'] == 'gift'): ?>
                                        <div><strong>Gift Code:</strong> <?= htmlspecialchars($stock['gift']) ?></div>
                                    <?php elseif ($stock['type'] == 'link'): ?>
                                        <div><strong>Link:</strong> <a href="<?= htmlspecialchars($stock['link']) ?>" target="_blank"><?= htmlspecialchars($stock['link']) ?></a></div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($stock['details'])): ?>
                                        <div class="mt-2"><strong>รายละเอียด:</strong><br><?= nl2br(htmlspecialchars($stock['details'])) ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="stock-meta">
                                    <small>
                                        <i class="bi bi-calendar me-1"></i>
                                        เพิ่มเมื่อ: <?= date('d/m/Y H:i', strtotime($stock['created_at'])) ?>
                                    </small>
                                    <?php if ($stock['status'] == 'sold' && $stock['buy_at']): ?>
                                        <small class="text-success">
                                            <i class="bi bi-check-circle me-1"></i>
                                            ขายแล้วเมื่อ: <?= date('d/m/Y H:i', strtotime($stock['buy_at'])) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="no-stocks">
                            <i class="bi bi-box"></i>
                            <h4>ยังไม่มี Stock</h4>
                            <p>เริ่มต้นเพิ่ม Stock แรกของคุณ</p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>

    <script>
        let selectedType = null;

        function selectStockType(type) {
            // Remove active class from all cards
            document.querySelectorAll('.stock-type-card').forEach(card => {
                card.classList.remove('active');
            });
            
            // Add active class to selected card
            document.querySelector(`.stock-type-card.${type}`).classList.add('active');
            
            // Hide all dynamic fields
            document.querySelectorAll('.dynamic-fields').forEach(field => {
                field.classList.remove('active');
            });
            
            // Show selected fields
            document.getElementById(`${type}_fields`).classList.add('active');
            
            // Set hidden input value
            document.getElementById('selected_type').value = type;
            selectedType = type;
            
            // Update required attributes
            updateRequiredFields(type);
        }

        function updateRequiredFields(type) {
            // Remove required from all dynamic fields
            document.querySelectorAll('.dynamic-fields input').forEach(input => {
                input.removeAttribute('required');
            });
            
            // Add required to active fields
            if (type === 'user_pass') {
                document.querySelector('input[name="username"]').setAttribute('required', '');
                document.querySelector('input[name="password"]').setAttribute('required', '');
            } else if (type === 'gift') {
                document.querySelector('input[name="gift"]').setAttribute('required', '');
            } else if (type === 'link') {
                document.querySelector('input[name="link"]').setAttribute('required', '');
            }
        }

        function deleteStock(stockId) {
            Swal.fire({
                title: 'คุณแน่ใจหรือไม่?',
                text: "Stock นี้จะถูกลบอย่างถาวร!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'ใช่, ลบเลย!',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Create form and submit
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '../system/seller/manage_stocks.php';
                    
                    const itemIdInput = document.createElement('input');
                    itemIdInput.type = 'hidden';
                    itemIdInput.name = 'item_id';
                    itemIdInput.value = '<?= $item_id ?>';
                    
                    const stockIdInput = document.createElement('input');
                    stockIdInput.type = 'hidden';
                    stockIdInput.name = 'stock_id';
                    stockIdInput.value = stockId;
                    
                    const actionInput = document.createElement('input');
                    actionInput.type = 'hidden';
                    actionInput.name = 'delete_stock';
                    actionInput.value = '1';
                    
                    form.appendChild(itemIdInput);
                    form.appendChild(stockIdInput);
                    form.appendChild(actionInput);
                    
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Form validation
        document.getElementById('stockForm').addEventListener('submit', function(e) {
            if (!selectedType) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'ข้อผิดพลาด',
                    text: 'กรุณาเลือกประเภท Stock ก่อน'
                });
                return;
            }
        });

        // Auto-resize textareas
        document.querySelectorAll('textarea').forEach(textarea => {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = this.scrollHeight + 'px';
            });
        });

        // Check for SweetAlert session and display it
        <?php if (isset($_SESSION['sweet_alert'])): ?>
            Swal.fire({
                icon: '<?= $_SESSION['sweet_alert']['icon'] ?>',
                title: '<?= $_SESSION['sweet_alert']['title'] ?>',
                text: '<?= $_SESSION['sweet_alert']['text'] ?>',
                showConfirmButton: false,
                timer: 2000
            });
            <?php unset($_SESSION['sweet_alert']); ?>
        <?php endif; ?>
    </script>

</body>
</html>