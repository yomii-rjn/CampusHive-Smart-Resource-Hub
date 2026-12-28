<?php
include "db.php";

if (isset($_POST['username']) && isset($_POST['new_password'])) {

    $username = $_POST['username'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $new_password, $username);

    if ($stmt->execute()) {
        echo "Password updated successfully!";
        header("Location: login.php");
    } else {
        echo "Error updating password.";
    }
}
?>