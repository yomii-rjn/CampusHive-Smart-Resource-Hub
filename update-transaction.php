<?php
include "db.php";

/* =========================
   UPDATE TRANSACTION
========================= */
if (isset($_POST['update_transaction'])) {

    $loan_id = $_POST['loan_id'];
    $status = $_POST['status'] ?? $_POST['new_status'];

    $date_borrow = $_POST['date_borrow'] ?? null;
    $date_return = $_POST['date_return'] ?? null;

    // ✅ CASE 1: With dates (from update form)
    if ($date_borrow && $date_return) {

        $stmt = $conn->prepare("
            UPDATE borrowing 
            SET 
                date_borrowed = ?,
                date_return = ?,
                status = ?
            WHERE loan_id = ?
        ");

        $stmt->bind_param("sssi", $date_borrow, $date_return, $status, $loan_id);

    } else {
        // ✅ CASE 2: Approve/Decline (NO date overwrite)
        $stmt = $conn->prepare("
            UPDATE borrowing 
            SET status = ?
            WHERE loan_id = ?
        ");

        $stmt->bind_param("si", $status, $loan_id);
    }

    if ($stmt->execute()) {

        // ===== KEEP YOUR EQUIPMENT SYNC =====
        $getEq = $conn->prepare("
            SELECT equipment_id 
            FROM borrowing 
            WHERE loan_id = ?
        ");
        $getEq->bind_param("i", $loan_id);
        $getEq->execute();
        $result = $getEq->get_result();
        $row = $result->fetch_assoc();

        if ($row) {
            $equipment_id = $row['equipment_id'];

            if ($status == "Returned") {
                $equipment_status = "Available";
            } elseif ($status == "In-use") {
                $equipment_status = "In-use";
            } elseif ($status == "Under Maintenance") {
                $equipment_status = "Under Maintenance";
            } elseif ($status == "Reservation") {
                $equipment_status = "'Reservation";
            } else {
                $equipment_status = "Available";
            }

            $sync = $conn->prepare("
                UPDATE equipment 
                SET status = ?
                WHERE equipment_id = ?
            ");
            $sync->bind_param("si", $equipment_status, $equipment_id);
            $sync->execute();
        }

        header("Location: transactions.php?msg=updated");
        exit();

    } else {
        echo "Error updating record: " . $stmt->error;
    }
}
if (isset($_POST['delete_transaction'])) {

    $loan_id = $_POST['loan_id'];

    // Optional: kunin muna equipment_id para ma-sync status
    $getEq = $conn->prepare("
        SELECT equipment_id 
        FROM borrowing 
        WHERE loan_id = ?
    ");
    $getEq->bind_param("i", $loan_id);
    $getEq->execute();
    $result = $getEq->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $equipment_id = $row['equipment_id'];

        // delete transaction first
        $stmt = $conn->prepare("
            DELETE FROM borrowing 
            WHERE loan_id = ?
        ");
        $stmt->bind_param("i", $loan_id);

        if ($stmt->execute()) {

            // optional: set equipment back to Available
            $sync = $conn->prepare("
                UPDATE equipment 
                SET status = 'Available'
                WHERE equipment_id = ?
            ");
            $sync->bind_param("i", $equipment_id);
            $sync->execute();

            header("Location: transactions.php?msg=deleted");
            exit();

        } else {
            echo "Error deleting record: " . $stmt->error;
        }
    } else {
        echo "Transaction not found.";
    }
}