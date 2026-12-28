<?php
include "db.php";

if (isset($_POST['loan_id'])) {

    $loan_id = (int) $_POST['loan_id'];

    // 1. kunin muna equipment_id
    $stmt = $conn->prepare("
        SELECT equipment_id 
        FROM borrowing 
        WHERE loan_id = ?
    ");
    $stmt->bind_param("i", $loan_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {

        $equipment_id = $row['equipment_id'];

        // 2. hide notif
        $stmt = $conn->prepare("
            UPDATE borrowing 
            SET notif_hidden = 1 
            WHERE loan_id = ?
        ");
        $stmt->bind_param("i", $loan_id);
        $stmt->execute();

        // 3. set equipment back to AVAILABLE
        $stmt = $conn->prepare("
            UPDATE equipment 
            SET status = 'Available' 
            WHERE equipment_id = ?
        ");
        $stmt->bind_param("i", $equipment_id);
        $stmt->execute();
    }
}
?>