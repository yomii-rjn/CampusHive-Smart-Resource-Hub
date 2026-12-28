<?php
$username = $_GET['username'];
?>

<!DOCTYPE html>
<html>
<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="login.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<head>
    <title>Reset Password</title>
</head>

<body>
   <div class="container2">
    <h2>Reset Password for
        <?php echo htmlspecialchars($username); ?>
    </h2>

    <form class="login-form" action="update_password.php" method="post">
        <input type="hidden" name="username" value="<?php echo $username; ?>">

        <input type="password" name="new_password" placeholder="New Password" required>

        <button type="submit">Update Password</button>
    </form>
    </div>
</body>

</html>