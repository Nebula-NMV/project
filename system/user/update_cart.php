<?php
session_start();
require __DIR__ . "/../connect.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit();
}

$cart_id = $_POST['cart_id'] ?? null;
$amount = $_POST['amount'] ?? null;

if (empty($cart_id) || empty($amount) || !is_numeric($amount) || $amount < 1) {
    echo json_encode(['success' => false, 'error' => 'Invalid cart ID or amount.']);
    exit();
}

// Step 1: Get the current stock amount for the item
$sql_check_stock = "
    SELECT 
        i.amount AS stock_amount
    FROM cart_items ci
    INNER JOIN item i ON ci.item_id = i.item_id
    WHERE ci.cart_id = ?
";

$stmt = $connect->prepare($sql_check_stock);
$stmt->bind_param("i", $cart_id);
$stmt->execute();
$result_check = $stmt->get_result();

if ($result_check->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Item not found in cart.']);
    exit();
}

$item_data = $result_check->fetch_assoc();
$stock_amount = $item_data['stock_amount'];

// Step 2: Validate the requested amount against the stock
if ($amount > $stock_amount) {
    // If the requested amount exceeds stock, update it to the maximum available stock
    $amount_to_update = $stock_amount;
    // Optionally, you could also return a success flag with a warning message
    // echo json_encode(['success' => true, 'warning' => 'Updated amount to max stock due to limit.']);
} else {
    $amount_to_update = $amount;
}

// Step 3: Update the cart_items table with the validated amount
$sql_update = "
    UPDATE cart_items
    SET amount = ?
    WHERE cart_id = ?
";

$stmt_update = $connect->prepare($sql_update);
$stmt_update->bind_param("ii", $amount_to_update, $cart_id);

if ($stmt_update->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $connect->error]);
}

$stmt->close();
$stmt_update->close();
$connect->close();
?>