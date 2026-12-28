<?php
include "db.php";

$Firstname = "";
$Lastname = "";
$Contactnum = "";
$email = "";
$username = "";

if (isset($_POST['register'])) {

    $Firstname = $_POST['Firstname'];
    $Lastname = $_POST['Lastname'];
    $Contactnum = $_POST['Contactnum'];
    $email = $_POST['email'];
    $username = $_POST['Username'];
    $password = $_POST['Password'];
    $confirmpassword = $_POST['confirmpassword'];
    $usertype = $_POST['Usertype'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format');</script>";
    } elseif ($password != $confirmpassword) {
        echo "<script>alert('Password does not match');</script>";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users 
        (Firstname, Lastname, Contactnum, Email, Username, Password, Usertype)
        VALUES('$Firstname','$Lastname','$Contactnum','$email','$username','$hashedPassword','$usertype')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Registered Successfully'); window.location='register.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>CampusHive</title>

<body>
    <div class="container2">
        <div class="logo">
            <div class="icon">⬢</div>
            <h1>CampusHive</h1>
            <p>ADMIN REGISTRATION ONLY</p>
        </div>
        <form method="post" class="login-form2">
            <input type="text" name="Firstname" placeholder="First Name" value="<?php echo $Firstname; ?>" required
                pattern="[A-Za-z\s]+" title="Letters only">
            <input type="text" name="Lastname" placeholder="Last Name" value="<?php echo $Lastname; ?>" required
                pattern="[A-Za-z\s]+" title="Letters only">
            <input type="tel" name="Contactnum" placeholder="Contact Number" required>

            <input type="email" name="email" placeholder="Email" value="<?php echo isset($email) ? $email : ''; ?>"
                required>

            <input type="text" name="Username" placeholder="Username"
                value="<?php echo isset($username) ? $username : ''; ?>" required>

            <input type="password" name="Password" placeholder="Password" required>

            <input type="password" name="confirmpassword" placeholder="Confirm Password" required>

            <select name="Usertype" required>
                <option value="">Select User Type</option>
                <option value="faculty">Faculty</option>
                <option value="Resource Manager">Resource Manager</option>
            </select>

            <button type="submit" name="register">Register</button>

        </form>
        <p>Already have an account? <a href="Login.php">Login here</a></p>
    </div>
    <div class="bg-boxes">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>
    <script>
        const boxContainer = document.querySelector('.bg-boxes');

        for (let i = 0; i < 100; i++) {  // 🔥 change to 150 kung gusto mo pa
            const span = document.createElement('span');

            const size = Math.random() * 40 + 10;

            span.style.left = Math.random() * 100 + '%';
            span.style.width = size + 'px';
            span.style.height = size + 'px';

            span.style.animationDuration = (10 + Math.random() * 20) + 's';
            span.style.animationDelay = Math.random() * 10 + 's';

            boxContainer.appendChild(span);
        }
    </script>

</body>


</html>