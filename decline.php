<?php
include "db.php";

if (isset($_POST['update_transaction'])) {

    $loan_id = (int) $_POST['loan_id'];
    $new_status = trim($_POST['new_status']); // Declined

    // GET equipment_id
    $stmt = $conn->prepare("SELECT equipment_id FROM borrowing WHERE loan_id = ?");
    $stmt->bind_param("i", $loan_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row) {
        die("Loan not found");
    }

    $equipment_id = $row['equipment_id'];

    // 1. UPDATE borrowing → DECLINED
    $stmt = $conn->prepare("UPDATE borrowing SET status = ? WHERE loan_id = ?");
    $stmt->bind_param("si", $new_status, $loan_id);
    $stmt->execute();

    // 2. IF DECLINED → equipment becomes AVAILABLE
    if ($new_status === "Declined") {

        $status = "Available";

        $stmt = $conn->prepare("
            UPDATE equipment 
            SET status = ? 
            WHERE equipment_id = ?
        ");
        $stmt->bind_param("si", $status, $equipment_id);
        $stmt->execute();
    }
}

header("Location: requests.php");
exit();
?>