<?php
include 'db.php';

if (isset($_POST['send_maintenance'])) {

    $equipmentID = (int) $_POST['equipment_id'];
    $reason = $conn->real_escape_string($_POST['reason']); // galing sa form

    // INSERT to maintenance table
    $conn->query("
        INSERT INTO maintenance (equipment_id, reason)
        VALUES ($equipmentID, '$reason')
    ");

    // UPDATE STATUS
    $conn->query("
        UPDATE equipment 
        SET status = 'Under Maintenance'
        WHERE equipment_id = $equipmentID
    ");

    header("Location: Maintenance.php");
    exit();
}

if (isset($_POST['repair_done'])) {

    $equipmentID = (int) $_POST['equipment_id'];

    // UPDATE STATUS
    $conn->query("
        UPDATE equipment 
        SET status = 'Available'
        WHERE equipment_id = $equipmentID
    ");

    header("Location: Maintenance.php");
    exit();
}
?>