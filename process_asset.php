<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $item = mysqli_real_escape_string($conn, $_POST['resource_name']);
    $category_id = intval($_POST['category_id']);
    $price = floatval($_POST['price']);
    $date = $_POST['date_added'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    if (empty($item) || empty($category_id) || empty($price) || empty($date) || empty($status)) {
        echo "All fields are required.";
        exit();
    }

    $sql = "INSERT INTO equipment (resource_name, category_id, price, date_added, status)
            VALUES ('$item', '$category_id', '$price', '$date', '$status')";

    if ($conn->query($sql) === TRUE) {

        // ✅ Redirect after successful insert
        header("Location: assets.php");
        exit();

    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>