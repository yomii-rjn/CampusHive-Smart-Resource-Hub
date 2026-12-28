<?php
include 'db.php';

if (isset($_POST['update'])) {

    $equipmentID = (int) $_POST['equipment_id'];
    $name = $conn->real_escape_string($_POST['resource_name']);
    $category = (int) $_POST['category_id'];
    $date = $_POST['date_added'];
    $status = $_POST['status'];

    // 1. UPDATE equipment
    $conn->query("
        UPDATE equipment SET
            resource_name = '$name',
            category_id = $category,
            date_added = '$date',
            status = '$status'
        WHERE equipment_id = $equipmentID
    ");

    // 2. IF Under Maintenance → insert sa maintenance table
    if ($status === 'Under Maintenance') {

        // pwede mong lagyan ng default reason
        $reason = "Updated to maintenance";

        $conn->query("
            INSERT INTO maintenance (equipment_id, reason)
            VALUES ($equipmentID, '$reason')
        ");

        // redirect to maintenance page
        header("Location: Maintenance.php?equipment_id=" . $equipmentID);
        exit();
    }

    // 3. default redirect (kung hindi maintenance)
    header("Location: assets.php");
    exit();
}
?>