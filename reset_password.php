<?php
include "db.php";

if (isset($_POST['username'])) {

    $username = $_POST['username'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // redirect to change password page
        header("Location: new_password.php?username=" . urlencode($username));
        exit();
    } else {
        echo "User not found!";
    }
}
?>