<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css?v=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <title>CampusHive</title>

<body>
    <div class="loader-wrapper" id="loader">
        <div class="spinner"></div>
    </div>
    <div class="container">
        <div class="logo">
            <div class="icon">⬢</div>
            <h1>CampusHive</h1>
            <p>SMART RESOURCE HUB</p>
        </div>
        <form action="login_process.php" method="post" class="login-form" onsubmit="return showLoader()">
            <input type="text" name="username" placeholder="Username" required>
            <div class="password">
                <input type="password" id="password" name="password" placeholder="Password" required>

                <i class="fa fa-eye" id="toggleIcon" onclick="togglePassword()"></i>
            </div>

            <p class="forgot">
                <a href="forgot_password.php">Forgot Password?</a>
            </p>
            <select name="user_type" required>
                <option value="">Select User Type</option>
                <option value="Resource Manager">Resource Manager</option>
                <option value="faculty">Faculty</option>

            </select>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
    <div class="courtesy">© Made by F4: Jedrick, Romeo, Chris and Ryan</div>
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

        function togglePassword() {
            const input = document.getElementById("password");
            const icon = document.getElementById("toggleIcon");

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

        function showLoader() {
            const loader = document.getElementById("loader");
            loader.style.display = "flex";

            // ⏳ delay bago mag-submit
            setTimeout(() => {
                document.querySelector(".login-form").submit();
            }, 300);

            return false; // stop default submit
        }
    </script>



    </div>
</body>


</html>