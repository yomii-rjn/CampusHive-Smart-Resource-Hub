<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 🔥 block admin
if ($_SESSION['user_type'] === 'Resource Manager') {
    header("Location: Dashboard.php");
    exit();
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="faculty.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <div class="sidebar">
        <div class="logo">
            <div class="icon"><i class="fa-solid fa-cube"></i></div>
        </div>

        <ul class="menu">
            <li><a href="faculty_Dashboard.php" data-label="Dashboard"><i class="fa-solid fa-house"></i></a></li>
            <li><a href="faculty_transactions.php" data-label="Transactions"><i
                        class="fa-solid fa-arrow-right-arrow-left"></i></a></li>
            <li><a href="faculty_request.php" data-label="Requests"><i class="fa-solid fa-envelope"></i></a></li>

        </ul>
    </div>

    <div class="profile">
        <div class="profile-icon">
            <i class="fa-solid fa-user"></i>
        </div>

        <div class="profile-dropdown">
            <?php
            $user_id = $_SESSION['user_id'];

            $stmt = $conn->prepare("
                SELECT Firstname, Lastname, Contactnum, Email, Username, Usertype
                FROM users
                WHERE UserID = ?
            ");

            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            ?>
            <div class="profile-info">
                <p><b>Name:</b> <span><?= $user['Firstname'] . ' ' . $user['Lastname']; ?></span></p>
                <p><b>Username:</b> <span><?= $user['Username']; ?></span></p>
                <p><b>Email:</b> <span><?= $user['Email']; ?></span></p>
                <p><b>Contact:</b> <span><?= $user['Contactnum']; ?></span></p>
                <p><b>User Type:</b> <span>
                        <?= $user['Usertype']; ?></span> </p>
            </div>


            <!-- UPDATED LOGOUT -->
            <a href="#" class="logout" onclick="confirmLogout(event)">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>
    </div>
    <script>
        function confirmLogout(event) {
            event.preventDefault();

            let ok = confirm("Are you sure you want to logout?");

            if (ok) {
                window.location.href = "logout.php";
            }
        }
    </script>



    <div class="main-content">
        <h1>Faculty Dashboard</h1>
        <div class="notification" onclick="toggleNotif(event)"><i class="fa-solid fa-bell"> </i>
            <span class="notif-badge" id="notifCount">0</span>
            <div class="notif-box" id="notifBox">
                <h4>Notifications</h4>

                <?php
                $user_id = $_SESSION['user_id'];
                $totalNotif = 0;

                /* OVERDUE */
                $overdueList = mysqli_query($conn, "
                        SELECT borrowing.*, users.Firstname, users.Lastname
                        FROM borrowing
                        LEFT JOIN users ON borrowing.UserID = users.UserID
                        WHERE borrowing.status = 'Overdue'
                        AND borrowing.UserID = '$user_id'
                        AND borrowing.notif_hidden = 0
                    ");

                if (mysqli_num_rows($overdueList) > 0) {
                    echo "<div class='pending-title'>Overdue Items</div>";

                    while ($o = mysqli_fetch_assoc($overdueList)) {
                        $totalNotif++;

                        echo "<div class='notif-text overdue'>
                                    ⚠️ You are overdue on borrowed equipment

                                    <button type='button' class='x-btn' onclick='hideNotif(" . $o['loan_id'] . ")'>✖</button>
                                </div>";
                    }
                }

                /* DECLINED */
                $declinedList = mysqli_query($conn, "
                        SELECT borrowing.*, users.Firstname, users.Lastname
                        FROM borrowing
                        LEFT JOIN users ON borrowing.UserID = users.UserID
                        WHERE borrowing.status = 'Declined'
                        AND borrowing.UserID = '$user_id'
                        AND borrowing.notif_hidden = 0
                    ");

                if (mysqli_num_rows($declinedList) > 0) {
                    echo "<div class='pending-title'>Declined Requests</div>";

                    while ($d = mysqli_fetch_assoc($declinedList)) {
                        $totalNotif++;

                        echo "<div class='notif-text declined'>
                                    ❌ Your request was declined

                                    <button type='button' class='x-btn' onclick='hideNotif(" . $d['loan_id'] . ")'>✖</button>
                                </div>";
                    }
                }

                /* EMPTY */
                if ($totalNotif == 0) {
                    echo "<div class='notif-text'>No notifications</div>";
                }
                ?>

            </div>
            <script>

                function hideNotif(loan_id) {

                    fetch("hide_notif.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        body: "loan_id=" + loan_id
                    })
                        .then(() => {
                            location.reload(); // refresh notif box
                        });
                }

                document.addEventListener("DOMContentLoaded", function () {
                    let count = <?php echo $totalNotif; ?>;
                    let badge = document.getElementById("notifCount");

                    if (badge) {
                        if (count > 0) {
                            badge.style.display = "flex";
                            badge.innerText = count;
                        } else {
                            badge.style.display = "none";
                        }
                    }
                });
                function toggleNotif(event) {
                    event.stopPropagation();

                    let notif = document.getElementById("notifBox");

                    if (notif.style.display === "block") {
                        notif.style.display = "none";
                    } else {
                        notif.style.display = "block";
                    }
                }

                // close when clicking outside
                window.addEventListener("click", function (event) {
                    let notif = document.getElementById("notifBox");
                    let bell = document.querySelector(".notification");

                    if (!bell.contains(event.target)) {
                        notif.style.display = "none";
                    }
                });
            </script>



        </div>



        <div class="user-info">
            <h2> Hi,
                <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; ?>
            </h2>
            <p> Date:
                <?php echo date("F d, Y - l"); ?>
            </p>
        </div>

        <div class="search">
            <form method="GET" action="">
                <input type="text" name="q" placeholder="Search active borrowings...">
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            <?php
            $search = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

            $sql = "SELECT 
                    e.equipment_id, 
                    e.resource_name, 
                    c.category_name, 
                    e.status
                FROM equipment e
                JOIN categories c 
                    ON e.category_id = c.category_id
                WHERE e.status = 'Available'";

            if (!empty($search)) {
                $sql .= " AND (
                                e.resource_name LIKE '%$search%' 
                                OR c.category_name LIKE '%$search%' 
                                OR e.status LIKE '%$search%'
                            )";
            }

            $result = $conn->query($sql);
            ?>
        </div>

        <div class="active-loans">
            <h4>Available Assets</h4>
            <table>
                <tr>
                    <th>Equipment ID</th>
                    <th>Asset Name</th>
                    <th>Category</th>
                    <th>Status</th>
                </tr>
                <?php
                $sql = "SELECT 
            e.equipment_id, 
            e.resource_name, 
            c.category_name, 
            e.status
        FROM equipment e
        JOIN categories c 
            ON e.category_id = c.category_id
        WHERE e.status = 'Available'";

                if (!empty($search)) {
                    $sql .= " AND (
                                e.resource_name LIKE '%$search%' 
                                OR c.category_name LIKE '%$search%' 
                                OR e.status LIKE '%$search%'
                            )";
                }

                $result = $conn->query($sql);
                if ($result->num_rows > 0):
                    while ($row = $result->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?= $row['equipment_id']; ?>
                            </td>
                            <td>
                                <?= $row['resource_name']; ?>
                            </td>
                            <td>
                                <?= $row['category_name']; ?>
                            </td>
                            <td>
                                <span class="status-active"><?= $row['status'] ?></span>
                            </td>


                        </tr>


                        <?php
                    endwhile;
                else:
                    ?>
                    <tr>
                        <td colspan="2">No available Classroom/Classroom Items</td>
                    </tr>
                <?php endif; ?>

            </table>
        </div>


        <div class="cards">
            <div class="total-card">
                <h3>Total Assets</h3>
                <p>
                    <?php
                    $totalassets = $conn->query("SELECT equipment_id FROM equipment")->num_rows;
                    echo "$totalassets Assets";
                    ?>
                </p>
            </div>

            <div class="available-card">
                <h3>Available Assets</h3>
                <p>
                    <?php
                    $availassets = $conn->query("SELECT equipment_id FROM equipment WHERE status = 'Available'")->num_rows;
                    echo "$availassets Available ";
                    ?>
                </p>
            </div>
            <div class="request-card">
                <h3>Pending Requests</h3>
                <p>
                    <?php
                    $pendingreqs = $conn->query("SELECT equipment_id FROM equipment WHERE status = 'Pending'")->num_rows;
                    echo "$pendingreqs Pending Requests";
                    ?>
                </p>
            </div>
            <div class="repair-card">
                <h3>Repairing Assets</h3>
                <p>
                    <?php
                    $undermaintenance = $conn->query("SELECT equipment_id FROM equipment WHERE status = 'Under Maintenance'")->num_rows;
                    echo "$undermaintenance Under Maintenance";
                    ?>
                </p>
            </div>
        </div>

        <div class="new-assets">
            <h5> Recent New Assets</h5>
            <table>
                <tr>
                    <th>Item ID</th>
                    <th>Item Name</th>
                    <th>Price</th>
                    <th>Date bought</th>

                </tr>
                <?php
                $sql = "SELECT 
            CONCAT('AID-', LPAD(e.equipment_id, 4, '0')) AS formatted_asset_id,
            e.resource_name,
            e.price,
            e.date_added
        FROM equipment e
        JOIN categories c ON e.category_id = c.category_id";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?= $row['formatted_asset_id']; ?></td>
                            <td><?= $row['resource_name']; ?></td>
                            <td>₱<?= $row['price']; ?></td>
                            <td><?= $row['date_added']; ?></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5'>No data found</td></tr>";
                }
                ?>

            </table>















        </div>
</body>

</html>