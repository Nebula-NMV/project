<?php
require __DIR__ . "/../connect.php";
if (isset($_POST['delete'])) {
    if (!empty($_POST['cart_id'])) {
        $cart_id = $connect->real_escape_string($_POST['cart_id']);
        $sql = "DELETE FROM cart_items WHERE cart_id = '$cart_id'";
        if ($connect->query($sql)) {
            header("Location: ../../user/cart.php");
            exit;
        } else {
            echo "เกิดข้อผิดพลาด: " . $connect->error;
            exit;
        }
    }
} elseif (isset($_POST['buy'])) {
    if (!empty($_POST['item_id'])) {
        $_SESSION['buy_item'] = $_POST['item_id'];
        header("Location: ../user/checkout.php");
    }
}
