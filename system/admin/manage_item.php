<?php
require __DIR__ . "/../connect.php";
session_start();
// print_r($_POST);

if (isset($_POST['update'])) {
    // if (!empty($_POST['item_id']) && !empty($_POST['item_name']) && !empty($_POST['shop_name']) && !empty($_POST['amount']) && !empty($_POST['price']) && !empty($_POST['stock_type']) && !empty($_POST['status_item']) && !empty($_POST['description'])) {
    if (!empty($_POST['item_id']) && !empty($_POST['status_item']) ) {
        $item_id = $connect->real_escape_string($_POST['item_id']);
        // $item_name = $connect->real_escape_string($_POST['item_name']);
        // $amount = $connect->real_escape_string($_POST['amount']);
        // $price = $connect->real_escape_string($_POST['price']);
        // $stock_type = $connect->real_escape_string($_POST['stock_type']);
        $status_item = $connect->real_escape_string($_POST['status_item']);
        // $description = $connect->real_escape_string($_POST['description']);

        $sql = "UPDATE item SET 
                    status_item = '$status_item'
                WHERE item_id = '$item_id'";
        // $sql = "UPDATE item SET 
        //             item_name = '$item_name',
        //             amount = '$amount',
        //             price = '$price',
        //             stock_type = '$stock_type',
        //             status_item = '$status_item',
        //             description = '$description'
        //         WHERE item_id = '$item_id'";

        if ($connect->query($sql)) {
            $_SESSION['alert'] = 'success';
        } else {
            $_SESSION['alert'] = 'unsuccess';
        }
        header('Location: ../../admin/manage_item.php');
    }
}
