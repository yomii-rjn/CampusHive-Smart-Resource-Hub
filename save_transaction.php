<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    die("User not logged in");
}

$userID = $_SESSION['user_id']; // 🔥 important

$name = $_POST['resource_name'];
$type = $_POST['type'];
$return = $_POST['return_date'];

// kunin equipment_id (better practice)
$get = $conn->query("SELECT equipment_id FROM equipment WHERE resource_name = '$name'");
$row = $get->fetch_assoc();
$equipmentID = $row['equipment_id'];

if ($type === 'request') {

    $stmt = $conn->prepare("
        INSERT INTO borrowing (equipment_id, UserID, date_borrowed, date_return, status)
        VALUES (?, ?,NOW(), ?, 'Pending')
    ");
    $stmt->bind_param("iis", $equipmentID, $userID, $return);

} else {

    $borrow = $_POST['borrow_date'];

    $stmt = $conn->prepare("
        INSERT INTO borrowing (equipment_id, UserID, date_borrowed, date_return, status)
        VALUES (?, ?, ?, ?, 'Pending')
    ");
    $stmt->bind_param("iiss", $equipmentID, $userID, $borrow, $return);
}

$stmt->execute();
$conn->query("
    UPDATE equipment 
    SET status = 'Pending'
    WHERE equipment_id = '$equipmentID'
");

header("Location: faculty_request.php");
exit();

?>