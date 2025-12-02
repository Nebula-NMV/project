<?php
require __DIR__ . "/../connect.php";

if (isset($_POST['insert'])) {
    if (!empty($_POST['expense_title']) && !empty($_POST['expense_detail']) && !empty($_POST['expense_amount']) && !empty($_POST['expense_date'])) {
        $title = $connect->real_escape_string($_POST['expense_title']);
        $detail = $connect->real_escape_string($_POST['expense_detail']);
        $amount = $connect->real_escape_string($_POST['expense_amount']);
        $date = $connect->real_escape_string($_POST['expense_date']);

        $sql = "INSERT INTO `expenses`(`expense_title`, `expense_detail`, `expense_amount`, `expense_date`) 
        VALUES ('$title','$detail','$amount','$date')";
        if ($connect->query($sql)) {
            $_SESSION['alert'] = 'success';
        } else {
            $_SESSION['alert'] = 'unsuccess';
        }
        header('Location: ../../admin/expense.php');
        exit();
    }
} elseif (isset($_POST['update'])) {
    if (!empty($_POST['expense_title']) && !empty($_POST['expense_detail']) && !empty($_POST['expense_amount']) && !empty($_POST['expense_date']) && !empty($_POST['expense_id'])) {
        $expense_id = $connect->real_escape_string($_POST['expense_id']);
        $title = $connect->real_escape_string($_POST['expense_title']);
        $detail = $connect->real_escape_string($_POST['expense_detail']);
        $amount = $connect->real_escape_string($_POST['expense_amount']);
        $date = $connect->real_escape_string($_POST['expense_date']);

        $sql = "UPDATE `expenses` SET `expense_title`='$title',`expense_detail`='$detail',`expense_amount`='$amount',`expense_date`='$date' WHERE `expense_id` = '$expense_id' ";
        if ($connect->query($sql)) {
            $_SESSION['alert'] = 'success';
        } else {
            $_SESSION['alert'] = 'unsuccess';
        }
        header('Location: ../../admin/expense.php');
        exit();
    }
}elseif (isset($_POST['delete'])) {
    if (!empty($_POST['expense_id'])) {
        $expense_id = $connect->real_escape_string($_POST['expense_id']);
        $sql = "DELETE FROM `expenses` WHERE `expense_id` = '$expense_id' ";
        if ($connect->query($sql)) {
            $_SESSION['alert'] = 'success';
        } else {
            $_SESSION['alert'] = 'unsuccess';
        }
        header('Location: ../../admin/expense.php');
        exit();
    }
}
