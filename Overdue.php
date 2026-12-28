<?php
include 'db.php';

// Update status to Overdue if lampas na sa return_date
$query1 = "UPDATE borrowing 
          SET status = 'Overdue' 
          WHERE date_return < CURDATE() 
          AND status = 'In-use'";

mysqli_query($conn, $query1);

$query2 = "UPDATE equipment e
           JOIN borrowing b ON e.equipment_id = b.equipment_id
           SET e.status = 'Overdue'
           WHERE b.date_return < NOW()
           AND b.status = 'Overdue'";

mysqli_query($conn, $query2);
?>