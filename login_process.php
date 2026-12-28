<?php
session_start();
include 'db.php'; // make sure this connects to your database

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $user_type = trim($_POST['user_type']);

    if (empty($username) || empty($password) || empty($user_type)) {
        die("All fields are required.");
    }

    // Prepare SQL (SAFE)
    $stmt = $conn->prepare("SELECT UserID, Username, Password, Usertype FROM users WHERE Username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // ✅ VERIFY HASHED PASSWORD
        if (password_verify($password, $user['Password'])) {

            if ($user_type === $user['Usertype']) {

                // ✅ SESSION DATA HERE (ITO ANG TAMANG LUGAR)
                $_SESSION['user_id'] = $user['UserID'];
                $_SESSION['username'] = $user['Username'];
                $_SESSION['user_type'] = $user['Usertype'];

                if ($user_type == "Resource Manager") {
                    header("Location: Dashboard.php");
                } elseif ($user_type == "faculty") {
                    header("Location: faculty_dashboard.php");
                } else {
                    header("Location: student_dashboard.php");
                }
                exit();

            } else {
                die("<script>
                alert('User type does not match.');
                window.location='Login.php';
            </script>");
            }

        } else {
            die("<script>
            alert('Incorrect Password');
            window.location='Login.php';
        </script>");
        }
    } else {
        die("<script>
                alert('User not found');
                window.location='Login.php';
                </script>");
        ;
    }

    $stmt->close();
    $conn->close();

} else {
    header("Location: Login.php");
    exit();
}
?>