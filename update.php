<?php
include "db.php";

/* GET DATA FROM FORM */
if (isset($_POST['update_transaction'])) {

    $loan_id = $_POST['loan_id'];
    $borrower = $_POST['borrower'];
    $asset = $_POST['asset'];
    $date_borrow = $_POST['date_borrow'];
    $date_return = $_POST['date_return'];
    $status = $_POST['status'];

    /* UPDATE QUERY */
    $stmt = $conn->prepare("UPDATE borrowing 
        SET borrower_name = ?, 
            asset_name = ?, 
            date_borrowed = ?, 
            date_return = ?, 
            status = ?
        WHERE loan_id = ?");

    $stmt->bind_param(
        "sssssi",
        $borrower,
        $asset,
        $date_borrow,
        $date_return,
        $status,
        $loan_id
    );

    $stmt->execute();
}

/* DELETE */
if (isset($_POST['delete_transaction'])) {

    $loan_id = $_POST['loan_id'];

    $stmt = $conn->prepare("DELETE FROM borrowing WHERE loan_id = ?");
    $stmt->bind_param("i", $loan_id);
    $stmt->execute();
}

header("Location: transactions.php");
exit();
?>