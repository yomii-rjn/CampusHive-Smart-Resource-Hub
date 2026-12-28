<?php
include "db.php";

$loan_id = $_POST['loan_id'];

// 1. kunin muna equipment_id from borrowing
$stmt = $conn->prepare("SELECT equipment_id FROM borrowing WHERE loan_id = ?");
$stmt->bind_param("i", $loan_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    die("Loan not found");
}

$equipment_id = $row['equipment_id'];

// 2. update borrowing → Returned (history)
$stmt = $conn->prepare("UPDATE borrowing SET status = 'Returned' WHERE loan_id = ?");
$stmt->bind_param("i", $loan_id);
$stmt->execute();

// 3. update equipment → Available
$stmt = $conn->prepare("UPDATE equipment SET status = 'Available' WHERE equipment_id = ?");
$stmt->bind_param("i", $equipment_id);
$stmt->execute();

// 4. redirect back
header("Location: faculty_transactions.php");
exit();
?>