<?php
include 'db.php';

date_default_timezone_set('Asia/Manila');

// 1. Reservation → In-use
$query1 = "UPDATE borrowing 
           SET status = 'In-use' 
           WHERE date_borrowed <= NOW()
           AND date_return > NOW()
           AND status = 'Reservation'";

mysqli_query($conn, $query1);

// 2. In-use → Overdue
$query2 = "UPDATE borrowing 
           SET status = 'Overdue' 
           WHERE date_return <= NOW()
           AND status = 'In-use'";

mysqli_query($conn, $query2);
?>