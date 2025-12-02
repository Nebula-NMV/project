<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}
// Set a dummy user ID for demonstration. In a real application, use a session variable.
$user_id = $_SESSION['user_id'];

// Check if selected cart IDs were passed via POST (first visit from cart page) or Session (redirect from discount application).
$selected_cart_ids = $_POST['cart_id'] ?? $_SESSION['selected_cart_ids'] ?? [];

if (empty($selected_cart_ids)) {
    die("<div class='container py-5'><div class='card shadow-sm p-5 text-center'><p class='text-danger fs-5'>❌ กรุณาเลือกสินค้าที่ต้องการสั่งซื้อ</p></div></div>");
        header("Location: ./cart.php");
        exit;
}

// Clear the session variable after use to avoid issues on page refresh.
unset($_SESSION['selected_cart_ids']);

// Build the SQL query and placeholders for the selected cart items.
$placeholders = implode(',', array_fill(0, count($selected_cart_ids), '?'));
$types = str_repeat('i', count($selected_cart_ids));

$sql = "SELECT ci.cart_id, ci.amount AS cart_amount, i.item_name, i.img_item, i.price, s.shop_name
        FROM cart_items ci
        INNER JOIN item i ON ci.item_id = i.item_id
        INNER JOIN shop s ON ci.shop_id = s.shop_id
        WHERE ci.user_id = ? AND ci.cart_id IN ($placeholders)";

$stmt = $connect->prepare($sql);
$params = array_merge([$user_id], $selected_cart_ids);
$stmt->bind_param('i' . $types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total_price = 0;
while ($row = $result->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['cart_amount'];
    $total_price += $row['subtotal'];
    $cart_items[] = $row;
}

// Retrieve discount and error from session, if they exist.
$discount = $_SESSION['discount'] ?? 0;
$discount_error = $_SESSION['discount_error'] ?? '';
$discount_code_applied = $_SESSION['discount_code_applied'] ?? '';

// Clear the session variables to prevent them from showing on a new page load.
unset($_SESSION['discount']);
unset($_SESSION['discount_error']);
unset($_SESSION['discount_code_applied']);

$final_price = max($total_price - $discount, 0);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ชำระเงิน - Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-header-product {
            background: linear-gradient(to right, #0d6efd, #6610f2);
            color: white;
        }
        
        
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            border-color: #0d6efd;
        }
        .btn-apply-code {
            background: linear-gradient(to right, #198754, #20c997);
            transition: all 0.2s ease;
            transform: scale(1);
        }
        .btn-apply-code:hover {
            background: linear-gradient(to right, #157347, #1cbb8e);
            transform: scale(1.05);
        }
        .btn-confirm-order {
            background: linear-gradient(to right, #0d6efd, #6610f2);
            transition: all 0.2s ease;
            transform: scale(1);
        }
        .btn-confirm-order:hover {
            background: linear-gradient(to right, #0b5ed7, #5c0fd6);
            transform: scale(1.05);
        }
        .price-summary-row {
            background-color: #f1f1f1;
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            margin: 0 -1.5rem;
        }
        .payment-radio-label {
            cursor: pointer;
            transition: border-color 0.2s ease;
        }
        .payment-radio-label:hover {
            border-color: #0d6efd;
        }
        .payment-icon {
            background: linear-gradient(to right, #0d6efd, #6610f2);
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="bg-light min-vh-100">
    <div class="container py-5">
        <div class="mb-4">
            <h1 class="fs-3 fw-bold text-dark mb-2">ชำระเงิน</h1>
            <p class="text-secondary">ตรวจสอบรายการสินค้าและดำเนินการชำระเงิน</p>
        </div>

        <?php if (count($cart_items) === 0): ?>
            <div class="card shadow-sm p-5 text-center">
                <p class="text-danger fs-5">❌ ตะกร้าว่าง</p>
            </div>
        <?php else: ?>
            <form action="../system/user/checkout.php" method="POST" class="d-grid gap-4">
                <?php foreach ($selected_cart_ids as $cart_id_post): ?>
                    <input type="hidden" name="cart_id[]" value="<?= htmlspecialchars($cart_id_post) ?>">
                <?php endforeach; ?>
                
                <div class="card shadow-sm overflow-hidden">
                    <div class="card-header card-header-product">
                        <h2 class="fs-5 fw-semibold m-0">รายการสินค้า</h2>
                    </div>
                    
                    <ul class="list-group list-group-flush">
                        <?php foreach ($cart_items as $item): ?>
                            <li class="list-group-item">
                                <div class="row align-items-center g-3">
                                    <div class="col-12 col-md-5 d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <?php
                                            $defaultImage = "default.png";
                                            $firstImage = $defaultImage;
                                            if (!empty($item['img_item'])) {
                                                $images = explode(",", $item['img_item']);
                                                $candidate = trim($images[0]);
                                                $filePath = __DIR__ . "/../system/asset/photo/item/" . $candidate;
                                                if (file_exists($filePath) && is_file($filePath)) {
                                                    $firstImage = $candidate;
                                                }
                                            }
                                            ?>
                                            <img src="../system/asset/photo/item/<?= htmlspecialchars($firstImage) ?>"
                                                alt="รูปสินค้า"
                                                class="img-fluid rounded border border-secondary" style="width: 4rem; height: 4rem; object-fit: cover;">
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h3 class="fs-6 fw-medium text-dark"><?= htmlspecialchars($item['item_name']) ?></h3>
                                            <p class="text-muted small m-0"><?= htmlspecialchars($item['shop_name']) ?></p>
                                        </div>
                                    </div>

                                    <div class="col-4 col-md-2 text-center">
                                        <span class="text-dark fw-medium"><?= $item['cart_amount'] ?> ชิ้น</span>
                                    </div>

                                    <div class="col-4 col-md-2 text-center">
                                        <span class="text-dark"><?= number_format($item['price'],2) ?> ฿</span>
                                    </div>

                                    <div class="col-4 col-md-3 text-center">
                                        <span class="fw-semibold text-dark"><?= number_format($item['subtotal'],2) ?> ฿</span>
                                    </div>
                                    
                                    <input type="hidden" name="cart_ids[]" value="<?= $item['cart_id'] ?>">
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="card shadow-sm overflow-hidden">
                    <div class="card-header card-header-product">
                        <h2 class="fs-5 fw-semibold m-0">ส่วนลด</h2>
                    </div>
                    <div class="card-body">
                        <div class="input-group mb-2">
                            <input type="text" 
                                   name="discount_code" 
                                   placeholder="ใส่โค้ดส่วนลด" 
                                   class="form-control" 
                                   value="<?= htmlspecialchars($discount_code_applied) ?>">
                            <button type="submit" 
                                    name="apply_code" 
                                    class="btn text-white fw-medium btn-apply-code">
                                ใช้โค้ด
                            </button>
                        </div>
                        <?php if (!empty($discount_error)): ?>
                            <p class="text-danger mt-2 d-flex align-items-center">
                                <svg class="me-2" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <?= $discount_error ?>
                            </p>
                        <?php elseif ($discount > 0): ?>
                            <p class="text-success mt-2 d-flex align-items-center">
                                <svg class="me-2" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                ส่วนลด <?= number_format($discount,2) ?> บาท
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card shadow-sm overflow-hidden">
                    <div class="card-header card-header-product">
                        <h2 class="fs-5 fw-semibold m-0">สรุปยอดชำระ</h2>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center py-2">
                            <span class="text-secondary">รวมทั้งหมด:</span>
                            <span class="text-dark fw-medium"><?= number_format($total_price,2) ?> บาท</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2">
                            <span class="text-secondary">ส่วนลด:</span>
                            <span class="text-success fw-medium">-<?= number_format($discount,2) ?> บาท</span>
                        </div>
                        <hr class="text-secondary">
                        <div class="d-flex justify-content-between align-items-center py-3 price-summary-row">
                            <span class="fs-5 fw-bold text-dark">ยอดชำระทั้งหมด:</span>
                            <span class="fs-4 fw-bold text-primary"><?= number_format($final_price,2) ?> บาท</span>
                        </div>
                        <input type="hidden" name="final_price" value="<?= $final_price ?>">
                    </div>
                </div>

                <div class="card shadow-sm overflow-hidden">
                    <div class="card-header card-header-product">
                        <h2 class="fs-5 fw-semibold m-0">เลือกวิธีชำระเงิน</h2>
                    </div>
                    <div class="card-body">
                        <div class="border border-2 rounded p-3 d-flex align-items-center payment-radio-label">
                            <input class="form-check-input me-3" 
                                   type="radio" 
                                   name="payment" 
                                   id="promptpay" 
                                   value="promptpay" 
                                   checked>
                            <label class="form-check-label d-flex align-items-center" for="promptpay">
                                <div class="payment-icon me-3">
                                    <svg class="text-white" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-dark fw-medium">PromptPay</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-grid d-sm-flex gap-3">
    <a href="./cart.php"
       class="btn btn-secondary py-3 px-4 fw-medium flex-fill">
        กลับไปตะกร้า
    </a>

    <?php if ($final_price >= 10): ?>
        <button type="submit" 
                name="buy" 
                class="btn text-white py-3 px-4 fw-medium flex-fill btn-confirm-order">
            ยืนยันการสั่งซื้อ
        </button>
    <?php else: ?>
        <button type="button" 
                class="btn btn-secondary py-3 px-4 fw-medium flex-fill" 
                disabled>
            ยอดชำระขั้นต่ำ 10 บาท
        </button>
    <?php endif; ?>
</div>
            </form>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>