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
        exit;
    }

    // 2. Name validation (letters only)
    if (!preg_match("/^[a-zA-Z\s]+$/", $Firstname)) {
        echo "<script>alert('Firstname must contain letters only');</script>";
        exit;
    }

    if (!preg_match("/^[a-zA-Z\s]+$/", $Lastname)) {
        echo "<script>alert('Lastname must contain letters only');</script>";
        exit;
    }

    // 3. Contact number validation (numbers only, max 11 digits)
    if (!preg_match("/^[0-9]{1,11}$/", $Contactnum)) {
        echo "<script>alert('Contact number must be numbers only and max 11 digits');</script>";
        exit;
    }

    // 4. Password match
    if ($password !== $confirmpassword) {
        echo "<script>alert('Password does not match');</script>";
        exit;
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>CampusHive</title>

<body>
    <div class="container2">
        <div class="logo">
            <div class="icon">⬢</div>
            <h1>CampusHive</h1>
            <p>SMART RESOURCE HUB</p>
        </div>
        <form method="post" class="login-form2" onsubmit="return validateForm()">

            <div class="form-group full">
                <input type="text" id="fname" name="Firstname" placeholder="First Name"
                    value="<?php echo $Firstname; ?>" required>
                <small class="error" id="fnameError"></small>
            </div>

            <div class="form-group full">
                <input type="text" id="lname" name="Lastname" placeholder="Last Name" value="<?php echo $Lastname; ?>"
                    required>
                <small class="error" id="lnameError"></small>
            </div>

            <div class="form-group full">
                <input type="tel" id="contact" name="Contactnum" placeholder="Contact Number" required>
                <small class="error" id="contactError"></small>
            </div>

            <div class="form-group full">
                <input type="email" id="email" name="email" placeholder="Email"
                    value="<?php echo isset($email) ? $email : ''; ?>" required>
                <small class="error" id="emailError"></small>
            </div>

            <div class="form-group full">
                <input type="text" name="Username" placeholder="Username"
                    value="<?php echo isset($username) ? $username : ''; ?>" required>
            </div>

            <div class="form-group password full">
                <input type="password" id="password" name="Password" placeholder="Password" required>
                <i class="fa fa-eye" onclick="togglePassword('password', this)"></i>
            </div>

            <div class="form-group password full">
                <input type="password" id="confirmpassword" name="confirmpassword" placeholder="Confirm Password"
                    required>
                <i class="fa fa-eye" onclick="togglePassword('confirmpassword', this)"></i>
            </div>

            <div class="form-group full">
                <small class="error" id="passError"></small>
            </div>

            <div class="form-group full">
                <select name="Usertype" required>
                    <option value="">Select User Type</option>
                    <option value="faculty">Faculty</option>

                </select>
            </div>

            <button type="submit" name="register" class="full">Register</button>

        </form>

        <script>
            function validateForm() {

                let valid = true;

                let fname = document.getElementById("fname").value.trim();
                let lname = document.getElementById("lname").value.trim();
                let contact = document.getElementById("contact").value.trim();
                let email = document.getElementById("email").value.trim();
                let pass = document.getElementById("password").value;
                let confirm = document.getElementById("confirmpassword").value;

                // clear errors
                document.getElementById("fnameError").innerText = "";
                document.getElementById("lnameError").innerText = "";
                document.getElementById("contactError").innerText = "";
                document.getElementById("emailError").innerText = "";
                document.getElementById("passError").innerText = "";

                // NAME (letters only)
                let nameRegex = /^[A-Za-z\s]+$/;

                if (!nameRegex.test(fname)) {
                    document.getElementById("fnameError").innerText = "Letters only";
                    valid = false;
                }

                if (!nameRegex.test(lname)) {
                    document.getElementById("lnameError").innerText = "Letters only";
                    valid = false;
                }

                // CONTACT (numbers only, max 11 digits)
                let contactRegex = /^[0-9]{1,11}$/;

                if (!contactRegex.test(contact)) {
                    document.getElementById("contactError").innerText = "Numbers only (max 11 digits)";
                    valid = false;
                }

                // EMAIL
                let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (!emailRegex.test(email)) {
                    document.getElementById("emailError").innerText = "Invalid email format";
                    valid = false;
                }

                // PASSWORD MATCH
                if (pass !== confirm) {
                    document.getElementById("passError").innerText = "Passwords do not match";
                    valid = false;
                }

                return valid;
            }
        </script>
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

        function togglePassword(id, icon) {
            const input = document.getElementById(id);

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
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