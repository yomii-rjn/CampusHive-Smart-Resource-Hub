<?php
include 'db.php';

if (isset($_POST['update'])) {

    $id = $_POST['UserID'];
    $fname = $_POST['Firstname'];
    $lname = $_POST['Lastname'];
    $Contactnum = $_POST['Contactnum'];
    $email = $_POST['Email'];
    $username = $_POST['Username'];

    $sql = "UPDATE users SET 
        Firstname='$fname',
        Lastname='$lname',
        Contactnum='$Contactnum',
        Email='$email',
        Username='$username'
        WHERE UserID='$id'";

    if ($conn->query($sql)) {
        header("Location: users.php?updated=1");
        exit();
    } else {
        echo "Update failed: " . $conn->error;
    }
}

if (isset($_POST['delete'])) {

    $id = $_POST['UserID'];

    // delete borrowing records
    $stmt1 = $conn->prepare("DELETE FROM borrowing WHERE UserID = ?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();

    // delete user
    $stmt2 = $conn->prepare("DELETE FROM users WHERE UserID = ?");
    $stmt2->bind_param("i", $id);

    if ($stmt2->execute()) {
        header("Location: users.php?deleted=1");
        exit();
    } else {
        echo "Delete failed: " . $stmt2->error;
    }
}
?>