<?php
session_start();
require __DIR__ . "/../system/connect.php";
include __DIR__ . "/nav.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
// $user_id = "7"; // Updated to match existing user in database

// ดึงข้อมูลตะกร้าสินค้าของผู้ใช้
$sql = "
    SELECT 
    cart_items.cart_id,
    cart_items.item_id,
    cart_items.amount AS cart_amount,
    item.item_name,
    item.img_item,
    item.price,
    item.status_item,
    item.amount AS stock_amount,
    item.shop_id,
    shop.shop_name
FROM cart_items
INNER JOIN item ON item.item_id = cart_items.item_id
INNER JOIN shop ON item.shop_id = shop.shop_id
WHERE cart_items.user_id = '$user_id' AND item.status_item = 'enable'
ORDER BY cart_items.cart_id DESC;
";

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
    <title>ตะกร้าสินค้า</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light min-vh-100">
    <div class="container py-4">
        <div class="mb-4">
            <h1 class="display-5 fw-bold text-dark mb-2">ตะกร้าสินค้า</h1>
            <p class="text-secondary">จัดการสินค้าในตะกร้าของคุณ</p>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <form method="POST" action="checkout.php" id="checkoutForm">
                <div class="card shadow-sm">
                    <div class="card-header text-white bg-primary">
                        <div class="row align-items-center">
                            <div class="col-1 text-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                </div>
                            </div>
                            <div class="col-4">สินค้า</div>
                            <div class="col-2 text-center">จำนวน</div>
                            <div class="col-2 text-center">ราคา</div>
                            <div class="col-2 text-center">รวม</div>
                            <div class="col-1 text-center">ลบ</div>
                        </div>
                    </div>

                    <div class="list-group list-group-flush">
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <div class="list-group-item cart-item">
                                <div class="row align-items-center">
                                    <div class="col-1 text-center">
                                        <div class="form-check">
                                            <input class="form-check-input item-checkbox" type="checkbox"
                                                name="cart_id[]" value="<?= htmlspecialchars($row['cart_id']) ?>"
                                                data-price="<?= $row['price'] ?>"
                                                data-amount="<?= $row['cart_amount'] ?>">
                                        </div>
                                    </div>

                                    <div class="col-4 d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <?php
                                            $defaultImage = "default.png"; // รูป fallback
                                            $firstImage = $defaultImage;

                                            if (!empty($row['img_item'])) {
                                                $images = explode(",", $row['img_item']);
                                                $candidate = trim($images[0]); // เอารูปแรก

                                                $filePath = __DIR__ . "/../system/asset/photo/item/" . $candidate; // path จริงใน server
                                                if (file_exists($filePath) && is_file($filePath)) {
                                                    $firstImage = $candidate;
                                                }
                                            }
                                            ?>
                                            <img src="../system/asset/photo/item/<?= htmlspecialchars($firstImage) ?>"
                                                alt="รูปสินค้า" class="img-thumbnail rounded"
                                                style="width: 64px; height: 64px; object-fit: cover;">
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="my-0 fs-6 fw-bold text-truncate"><?= htmlspecialchars($row['item_name']) ?></h5>
                                            <p class="mb-0 text-muted small"><?= htmlspecialchars($row['shop_name']) ?></p>
                                        </div>
                                    </div>

                                    <div class="col-2 text-center">
                                        <input type="number"
                                            class="form-control form-control-sm text-center cart-qty"
                                            min="1" value="<?= htmlspecialchars($row['cart_amount']) ?>"
                                            data-cart-id="<?= $row['cart_id'] ?>" data-price="<?= $row['price'] ?>"
                                            data-stock-amount="<?= $row['stock_amount'] ?>"
                                            data-shop-id="<?= $row['shop_id'] ?>">
                                    </div>

                                    <div class="col-2 text-center">
                                        <span class="text-dark"><?= number_format($row['price'], 2) ?> ฿</span>
                                    </div>

                                    <div class="col-2 text-center">
                                        <span class="fw-bold text-dark item-total">
                                            <?= number_format($row['price'] * $row['cart_amount'], 2) ?> ฿
                                        </span>
                                    </div>

                                    <div class="col-1 text-center">
                                        <button type="button" class="btn btn-danger btn-sm delete-btn"
                                            data-cart-id="<?= $row['cart_id'] ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div class="card shadow-sm mt-4">
                    <div class="card-body">
                        <div class="d-sm-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="fs-5 fw-bold text-dark">สรุปยอดรวม</h3>
                                <div class="text-muted small">
                                    <span id="selectedCount">0</span> รายการที่เลือก
                                </div>
                            </div>
                            <div class="text-sm-end mt-3 mt-sm-0">
                                <div class="fs-4 fw-bold text-dark selected-total">0.00 บาท</div>
                            </div>
                        </div>

                        <div id="shopWarning" class="alert alert-danger mt-3 d-none text-center" role="alert">
                            กรุณาเลือกสินค้าจากร้านเดียวกันเพื่อดำเนินการต่อ
                        </div>

                        <div class="mt-4 d-grid gap-2 d-sm-flex">
                            <a href="./index.php" class="btn btn-secondary flex-grow-1">
                                เลือกซื้อสินค้าต่อ
                            </a>
                            <button type="submit" id="checkoutBtn" disabled
                                class="btn btn-primary flex-grow-1">
                                ดำเนินการสั่งซื้อ
                            </button>
                        </div>
                    </div>
                </div>
            </form>

        <?php else: ?>
            <div class="card shadow-sm text-center py-5">
                <div class="card-body">
                    <i class="bi bi-cart mx-auto" style="font-size: 96px; color: #adb5bd;"></i>
                    <h3 class="mt-3 fs-5 fw-bold text-dark mb-2">ตะกร้าสินค้าว่างเปล่า</h3>
                    <p class="text-secondary mb-4">คุณยังไม่มีสินค้าในตะกร้า เริ่มเลือกซื้อสินค้าได้เลย</p>
                    <a href="./index.php" class="btn btn-primary">
                        <svg class="me-2" style="width: 20px; height: 20px;" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l-1 12H6L5 9z"></path>
                        </svg>
                        เลือกซื้อสินค้า
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <?php
        if (isset($_SESSION['alert']) && $_SESSION['alert'] === 'cancel') {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'ยกเลิกคำสั่งซื้อแล้ว!',
                        text: 'รายการสั่งซื้อของคุณถูกยกเลิกเรียบร้อยแล้ว.',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'ตกลง'
                    });
                </script>";
            unset($_SESSION['alert']); // Remove the session variable after displaying the alert
        }
        ?>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const selectAllCheckbox = document.getElementById("selectAll");
            const itemCheckboxes = document.querySelectorAll(".item-checkbox");
            const qtyInputs = document.querySelectorAll(".cart-qty");
            const itemTotals = document.querySelectorAll(".item-total");
            const selectedTotalEl = document.querySelector(".selected-total");
            const selectedCountEl = document.getElementById("selectedCount");
            const checkoutBtn = document.getElementById("checkoutBtn");
            const deleteButtons = document.querySelectorAll(".delete-btn");

            // Select All functionality
            selectAllCheckbox.addEventListener("change", () => {
                itemCheckboxes.forEach(checkbox => {
                    checkbox.checked = selectAllCheckbox.checked;
                });
                updateSelectedTotal();
            });

            // Individual checkbox functionality
            itemCheckboxes.forEach(checkbox => {
                checkbox.addEventListener("change", () => {
                    updateSelectAllState();
                    updateSelectedTotal();
                });
            });

            // Quantity input functionality
            qtyInputs.forEach((input, index) => {
                input.addEventListener("input", () => {
                    const stockAmount = parseInt(input.dataset.stockAmount);
                    let qty = parseInt(input.value) || 0;

                    if (qty > stockAmount) {
                        qty = stockAmount;
                        input.value = qty; // Update the input field with the new value
                        Swal.fire({
                            icon: 'warning',
                            title: 'จำนวนเกินสต็อก!',
                            text: 'จำนวนสินค้าสูงสุดที่สามารถสั่งซื้อได้คือ ' + stockAmount,
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'ตกลง'
                        });
                    }

                    const price = parseFloat(input.dataset.price);
                    const itemTotal = price * qty;


                    // Update individual item total
                    itemTotals[index].textContent = itemTotal.toLocaleString("th-TH", {
                        minimumFractionDigits: 2
                    }) + " ฿";

                    // Update checkbox data
                    const checkbox = input.closest('.cart-item').querySelector('.item-checkbox');
                    checkbox.dataset.amount = qty;

                    // Update selected total
                    updateSelectedTotal();

                    // Send AJAX request to update database
                    const cartId = input.dataset.cartId;
                    const amount = input.value;

                    fetch("../system/user/update_cart.php", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/x-www-form-urlencoded"
                            },
                            body: "cart_id=" + cartId + "&amount=" + amount
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (!data.success) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'อัปเดตไม่สำเร็จ!',
                                    text: 'ไม่สามารถอัปเดตจำนวนสินค้าได้: ' + data.error,
                                    confirmButtonColor: '#3085d6',
                                    confirmButtonText: 'ตกลง'
                                });
                            }
                        })
                        .catch(err => console.error("Fetch error:", err));
                });
            });

            // Delete button functionality
            deleteButtons.forEach(button => {
                button.addEventListener("click", () => {
                    const cartId = button.dataset.cartId;
                    Swal.fire({
                        title: 'ยืนยันการลบสินค้า',
                        text: "คุณต้องการลบสินค้านี้ออกจากตะกร้าหรือไม่?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'ลบ',
                        cancelButtonText: 'ยกเลิก'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch("../system/user/cart.php", {
                                    method: "POST",
                                    headers: {
                                        "Content-Type": "application/x-www-form-urlencoded"
                                    },
                                    body: "cart_id=" + cartId + "&delete=1"
                                })
                                .then(res => res.text())
                                .then(() => {
                                    Swal.fire(
                                        'ลบสำเร็จ!',
                                        'สินค้าถูกลบออกจากตะกร้าแล้ว.',
                                        'success'
                                    ).then(() => {
                                        location.reload(); // Reload the page after success
                                    });
                                })
                                .catch(err => {
                                    console.error("Delete error:", err);
                                    Swal.fire(
                                        'เกิดข้อผิดพลาด!',
                                        'ไม่สามารถลบสินค้าได้ กรุณาลองใหม่อีกครั้ง',
                                        'error'
                                    );
                                });
                        }
                    });
                });
            });


            // Update select all state
            function updateSelectAllState() {
                const checkedCount = document.querySelectorAll(".item-checkbox:checked").length;
                const totalCount = itemCheckboxes.length;

                selectAllCheckbox.checked = checkedCount === totalCount && totalCount > 0;
                selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < totalCount;
            }



            // Update selected total
            function updateSelectedTotal() {
                let selectedTotal = 0;
                let selectedCount = 0;

                itemCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        const price = parseFloat(checkbox.dataset.price);
                        const amount = parseInt(checkbox.dataset.amount);
                        selectedTotal += price * amount;
                        selectedCount++;
                    }
                });

                selectedTotalEl.textContent = selectedTotal.toLocaleString("th-TH", {
                    minimumFractionDigits: 2
                }) + " บาท";

                selectedCountEl.textContent = selectedCount;

                // Enable/disable checkout button
                checkoutBtn.disabled = selectedCount === 0;
            }


            // Update selected total and check shop consistency
            function updateSelectedTotal() {
                let selectedTotal = 0;
                let selectedCount = 0;

                itemCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        const price = parseFloat(checkbox.dataset.price);
                        const amount = parseInt(checkbox.dataset.amount);
                        selectedTotal += price * amount;
                        selectedCount++;
                    }
                });

                selectedTotalEl.textContent = selectedTotal.toLocaleString("th-TH", {
                    minimumFractionDigits: 2
                }) + " บาท";

                selectedCountEl.textContent = selectedCount;

                // Enable/disable checkout button and check shop consistency
                updateCheckoutButton();
            }

            // Function to check shop consistency and update checkout button state
            // Function to check shop consistency and update checkout button state
            function updateCheckoutButton() {
                const selectedCheckboxes = document.querySelectorAll(".item-checkbox:checked");
                const checkoutBtn = document.getElementById("checkoutBtn");
                const shopWarning = document.getElementById("shopWarning");
                const shopIds = new Set();
                let selectedTotal = 0; // เพิ่มตัวแปรเพื่อเก็บยอดรวมของสินค้าที่เลือก

                selectedCheckboxes.forEach(checkbox => {
                    const shopId = checkbox.closest('.cart-item').querySelector('.cart-qty').dataset.shopId;
                    const price = parseFloat(checkbox.dataset.price);
                    const amount = parseInt(checkbox.dataset.amount);
                    selectedTotal += price * amount; // คำนวณยอดรวม

                    shopIds.add(shopId);
                });

                // Hide the warning by default
                if (shopWarning) {
                    shopWarning.classList.add('d-none');
                }

                if (selectedCheckboxes.length > 0) {
                    if (shopIds.size > 1) {
                        checkoutBtn.disabled = true;
                        if (shopWarning) {
                            shopWarning.classList.remove('d-none');
                        }
                    } else if (selectedTotal < 10) { // เพิ่มเงื่อนไขตรวจสอบยอดรวม
                        checkoutBtn.disabled = true;
                        // Optionally, you can add a warning message for the minimum amount
                        // For example: alert("ยอดรวมต้องไม่ต่ำกว่า 10 บาท");
                    } else {
                        checkoutBtn.disabled = false;
                    }
                } else {
                    checkoutBtn.disabled = true;
                }
            }

            // Initial load
            updateSelectAllState();
            updateSelectedTotal();
        });
    </script>
</body>

</html>