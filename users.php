<?php
include 'db.php';
?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="users.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <div class="sidebar">
        <div class="logo">
            <div class="icon"><i class="fa-solid fa-cube"></i></div>
        </div>

        <ul class="menu">
            <li><a href="Dashboard.php" data-label="Dashboard"><i class="fa-solid fa-house"></i></a></li>
            <li><a href="transactions.php" data-label="Transactions"><i
                        class="fa-solid fa-arrow-right-arrow-left"></i></a></li>
            <li><a href="assets.php" data-label="Assets"><i class="fa-solid fa-box"></i></a></li>
            <li><a href="requests.php" data-label="Requests"><i class="fa-solid fa-envelope"></i></a></li>
            <li><a href="users.php" data-label="Users"><i class="fa-solid fa-users"></i></a></li>
            <li><a href="maintenance.php" data-label="Maintenance"> <i class="fa-solid fa-screwdriver-wrench"></i></a>
            </li>
            <li><a href="reports.php" data-label="Reports"><i class="fa-solid fa-chart-line"></i></a></li>

        </ul>
        <div class="profile">
            <div class="profile-icon">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="profile-dropdown">


                <!-- UPDATED LOGOUT -->
                <a href="#" class="logout" onclick="confirmLogout(event)">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>

        <div class='update-user' id="updateBox" style="display:none;">
            <h3>Update Asset</h3>

            <form action="process_user.php" method="post">
                <input type="hidden" name="UserID" id="UserID">

                <input type="text" name="Firstname" id="Firstname" required>
                <input type="text" name="Lastname" id="Lastname" required>
                <input type="number" name="Contactnum" id="Contactnum" required>
                <input type="email" name="Email" id="Email" required>
                <input type="text" name="Username" id="Username" required>


                <button type="submit" name="update">Update</button>
                <button class="btn-canc" type="button" onclick="closeForm()">Cancel</button>
            </form>
        </div>
        <script>
            function confirmLogout(event) {
                event.preventDefault(); // stop default link behavior

                let ok = confirm("Are you sure you want to logout?");

                if (ok) {
                    window.location.href = "logout.php";
                }
            }
        </script>
    </div>
    </div>
    <div class="main-content">
        <h1>User Management</h1>
        <div class="search">
            <form method="GET" action="">
                <input type="text" name="q" placeholder="Search users...">
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            <?php
            $search = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

            $sql = "SELECT 
                        UserID,
                        CONCAT('UID-', LPAD(UserID, 4, '0')) AS formatted_user_id,
                        Firstname,
                        Lastname,
                        Contactnum,
                        Email,
                        Username                     
                        FROM users
                        WHERE Usertype = 'faculty'";

            if (!empty($search)) {
                $sql .= " AND (
                        Firstname LIKE '%$search%' 
                        OR Lastname LIKE '%$search%' 
                        OR Email LIKE '%$search%' 
                        OR Username LIKE '%$search%' 
                        OR Contactnum LIKE '%$search%'
                    )";
            }

            $result = $conn->query($sql);
            ?>
        </div>
        <div class="User-management">
            <h4>User Management - Faculty</h4>
            <table>
                <tr>
                    <th>User ID</th>
                    <th>Last Name</th>
                    <th>First Name</th>
                    <th>Contact Number</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Action</th>


                </tr>
                <?php
                $sql = "SELECT 
                        UserID,
                        CONCAT('UID-', LPAD(UserID, 4, '0')) AS formatted_user_id,
                        Firstname,
                        Lastname,
                        Contactnum,
                        Email,
                        Username                     
                        FROM users
                        WHERE Usertype = 'faculty'";

                if (!empty($search)) {
                    $sql .= " AND (
                                    Firstname LIKE '%$search%' 
                                    OR Lastname LIKE '%$search%' 
                                    OR Email LIKE '%$search%' 
                                    OR Username LIKE '%$search%' 
                                    OR Contactnum LIKE '%$search%'
                                )";
                }




                $result = $conn->query($sql);

                while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td>
                            <?= $row['formatted_user_id']; ?>
                        </td>
                        <td>
                            <?= $row['Firstname']; ?>
                        </td>
                        <td>
                            <?= $row['Lastname']; ?>
                        </td>
                        <td>
                            <?= $row['Contactnum']; ?>
                        </td>
                        <td>
                            <?= $row['Email']; ?>
                        </td>
                        <td>
                            <?= $row['Username']; ?>
                        </td>
                        <td>
                            <!-- UPDATE -->
                            <button class="btn-update" onclick="openUpdateForm(
                                '<?= $row['UserID']; ?>',
                                '<?= addslashes($row['Firstname']); ?>',
                                '<?= addslashes($row['Lastname']); ?>',
                                '<?= $row['Contactnum']; ?>',
                                '<?= $row['Email']; ?>',
                                '<?= $row['Username']; ?>'
                            )">Update</button>

                            <!-- DELETE -->
                            <form action="process_user.php" method="post" style="display:inline;">
                                <input type="hidden" name="UserID" value="<?= $row['UserID']; ?>">
                                <button class="btn-delete" name="delete" onclick="return confirm('Delete this asset?')">
                                    Delete
                                </button>
                            </form>
                            <script>
                                function openUpdateForm(id, fname, Lname, contactnum, email, uname) {
                                    document.getElementById("updateBox").style.display = "block";

                                    document.getElementById("UserID").value = id;
                                    document.getElementById("Firstname").value = fname;
                                    document.getElementById("Lastname").value = Lname;
                                    document.getElementById("Contactnum").value = contactnum;
                                    document.getElementById("Email").value = email;
                                    document.getElementById("Username").value = uname;
                                }

                                function closeForm() {
                                    document.getElementById("updateBox").style.display = "none";
                                }
                            </script>
                        </td>






                    </tr>

                <?php } ?>


            </table>




        </div>






    </div>

</body>

</html>