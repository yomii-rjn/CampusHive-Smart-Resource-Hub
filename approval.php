<<?php
include "db.php";

$loanID = (int) $_POST['loan_id'];

/* =========================
   GET DATA
========================= */
$stmt = $conn->prepare("
    SELECT date_borrowed, equipment_id
    FROM borrowing
    WHERE loan_id = ?
");
$stmt->bind_param("i", $loanID);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    die("Loan not found.");
}


$equipmentID = $row['equipment_id'];

date_default_timezone_set('Asia/Manila');

$dateBorrow = new DateTime($row['date_borrowed']);
$now = new DateTime();

if ($dateBorrow->getTimestamp() > $now->getTimestamp()) {
    $newStatus = "Reservation";
    $equipmentStatus = "Reservation";
} else {
    $newStatus = "In-use";
    $equipmentStatus = "In-use";
}

/* =========================
   UPDATE BORROWING
========================= */
$stmt = $conn->prepare("
    UPDATE borrowing 
    SET status = ?
    WHERE loan_id = ?
");
$stmt->bind_param("si", $newStatus, $loanID);
$stmt->execute();

/* =========================
   UPDATE EQUIPMENT
========================= */
$stmt2 = $conn->prepare("
    UPDATE equipment 
    SET status = ?
    WHERE equipment_id = ?
");
$stmt2->bind_param("si", $equipmentStatus, $equipmentID);
$stmt2->execute();

header("Location: requests.php");
exit();
?>