<?php
include "db.php";
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 🔥 block non-admins
if ($_SESSION['user_type'] !== 'Resource Manager') {
    header("Location: faculty_dashboard.php"); // redirect sa tamang page
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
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

            <li><a href="reports.php" data-label="Reports"><i class="fa-solid fa-chart-line"></i></a></li>

        </ul>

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

        <div class="profile">

            <div class="profile-icon">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="profile-dropdown">

                <!-- PROFILE CARD -->
                <div class="profile-info">
                    <p><b>Name:</b> <span><?= $user['Firstname'] . ' ' . $user['Lastname']; ?></span></p>
                    <p><b>Username:</b> <span><?= $user['Username']; ?></span></p>
                    <p><b>Email:</b> <span><?= $user['Email']; ?></span></p>
                    <p><b>Contact:</b> <span><?= $user['Contactnum']; ?></span></p>
                    <p><b>User Type:</b> <span>
                            <?= $user['Usertype']; ?>
                        </span> </p>
                </div>

                <hr>

                <!-- LOGOUT -->
                <a href="#" class="logout" onclick="confirmLogout(event)">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>

            </div>
        </div>


    </div>



    <div class="main-content">
        <h1>Welcome to CampusHive!</h1>
        <div class="user-info">
            <h2> Hi,
                <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; ?>
            </h2>
            <p> Date:
                <?php echo date("F d, Y - l"); ?>
            </p>
        </div>

        <div class="notification" onclick="toggleNotif(event)"><i class="fa-solid fa-bell"> </i>
            <span class="notif-badge" id="notifCount">0</span>



            <!-- 🔽 Notification Container -->
            <div class="notif-box" id="notifBox">
                <h4>Notifications</h4>


                <?php
                $hasNotif = false;
                $totalNotif = 0;

                // Pending
                $pendingList = mysqli_query($conn, " SELECT borrowing.*, users.Firstname, users.Lastname
                FROM borrowing
                LEFT JOIN users ON borrowing.UserID = users.UserID
                WHERE borrowing.status = 'Pending'");
                $totalNotif += mysqli_num_rows($pendingList);
                echo "<div class='pending-title'>Pending Requests</div>";

                if (mysqli_num_rows($pendingList) > 0) {

                    while ($p = mysqli_fetch_assoc($pendingList)) {

                        $hasNotif = true;

                        // walk-in
                        if (!empty($p['borrower_name'])) {
                            $name = $p['borrower_name'];
                        }
                        // registered user
                        else {
                            $name = $p['Firstname'] . ' ' . $p['Lastname'];
                        }

                        echo "<div class='notif-text pending'>📌 $name has a pending request</div>";
                    }

                } else {
                    echo "<div class='notif-text pending'>No pending request</div>";
                }

                // Overdue
                
                $overdueList = mysqli_query($conn, "
                SELECT borrowing.*, users.Firstname, users.Lastname
                FROM borrowing
                LEFT JOIN users ON borrowing.UserID = users.UserID
                WHERE borrowing.status = 'Overdue'
            ");
                $totalNotif += mysqli_num_rows($overdueList);

                echo "<h6>Overdue Assets</h6>";

                while ($o = mysqli_fetch_assoc($overdueList)) {

                    $hasNotif = true;

                    // walk-in
                    if (!empty($o['borrower_name'])) {
                        $name = $o['borrower_name'];
                    }
                    // registered user (from users table)
                    else {
                        $name = $o['Firstname'] . ' ' . $o['Lastname'];
                    }

                    echo "<div class='notif-text overdue'>⚠️ $name has overdue equipment</div>";
                }

                if (!$hasNotif) {
                    echo "<div class='notif-text'>No notifications</div>";
                }

                ?>



            </div>
            <script>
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
        <div class="search">
            <form method="GET" action="">
                <input type="text" name="q" placeholder="Search active borrowings...">
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>


            <?php
            $search = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

            $sql = "SELECT 
                            b.loan_id,
                            u.Firstname,
                            u.Lastname,
                            e.resource_name,
                            b.date_borrowed,
                            b.status
                        FROM borrowing b
                        JOIN users u ON u.UserID = b.UserID
                        JOIN equipment e ON e.equipment_id = b.equipment_id
                        WHERE b.status = 'active'";

            if (!empty($search)) {
                $sql .= " AND (
                                u.Firstname LIKE '%$search%' 
                                OR u.Lastname LIKE '%$search%' 
                                OR CONCAT(u.Firstname, ' ', u.Lastname) LIKE '%$search%'
                                OR e.resource_name LIKE '%$search%'
                                OR b.loan_id LIKE '%$search%'
                            )";
            }

            $result = $conn->query($sql);
            ?>
        </div>



        <div class="active-loans">
            <h4>Active Loans</h4>
            <table>
                <tr>
                    <th>Loan ID</th>
                    <th>Borrower</th>
                    <th>Asset</th>
                    <th>Date Borrow</th>
                    <th>Date Return</th>
                    <th>Status</th>
                </tr>

                <?php
                $sql = "SELECT 
                        b.loan_id,
                        CONCAT('LID-', LPAD(b.loan_id, 4, '0')) AS formatted_loan_id,

                        COALESCE(
                            CONCAT(u.firstname, ' ', u.lastname),
                            b.borrower_name
                        ) AS borrower_name,

                        e.resource_name AS asset_name,
                        b.date_borrowed,
                        b.date_return,
                        b.status

                    FROM borrowing b
                    LEFT JOIN users u ON b.UserID = u.UserID
                    JOIN equipment e ON b.equipment_id = e.equipment_id
                    WHERE b.status ='In-use'";


                if (!empty($search)) {
                    $sql .= " AND (
                u.firstname LIKE '%$search%' 
                OR u.lastname LIKE '%$search%' 
                OR CONCAT(u.firstname, ' ', u.lastname) LIKE '%$search%'
                OR b.asset_name LIKE '%$search%'
                OR b.loan_id LIKE '%$search%'
            )";
                }

                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) { ?>

                        <tr>

                            <td>
                                <?= $row['formatted_loan_id']; ?>
                            </td>
                            <td>
                                <?= $row['borrower_name']; ?>
                            </td>
                            <td>
                                <?= $row['asset_name']; ?>
                            </td>
                            <td>
                                <?= $row['date_borrowed']; ?>
                            </td>
                            <td>
                                <?= $row['date_return']; ?>
                            </td>
                            <td class="status-inuse">
                                <?= $row['status']; ?>
                            </td>

                        </tr>

                    <?php }
                } else {
                    echo "<tr><td colspan='6'>No data found</td></tr>";
                } ?>
            </table>
        </div>

        <div class="cards">
            <div class="total-card">
                <h3>Total Assets</h3>
                <p> <?php
                $totalassets = $conn->query("SELECT equipment_id FROM equipment")->num_rows;
                echo "$totalassets Asset";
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
                <p><?php
                $undermaintenance = $conn->query("SELECT equipment_id FROM equipment WHERE status = 'Under Maintenance'")->num_rows;
                echo "$undermaintenance Under Maintenance";
                ?>
                </p>
            </div>



        </div>


        <div class="new-assets">
            <h5> Overdue Assets: <?php
            $overdueassets = $conn->query("SELECT equipment_id FROM borrowing WHERE status = 'Overdue'")->num_rows;
            echo "$overdueassets Overdue Assets";
            ?></h5>
            <table>
                <tr>
                    <th>Loan ID</th>
                    <th>Borrower Name</th>
                    <th>Item Name</th>
                    <th>Date Borrowed</th>
                    <th>Date Return</th>


                </tr>
                <?php
                $sql = "SELECT 
                        b.loan_id,
                        CONCAT('LID-', LPAD(b.loan_id, 4, '0')) AS formatted_loan_id,

                        COALESCE(
                            CONCAT(u.firstname, ' ', u.lastname),
                            b.borrower_name
                        ) AS borrower_name,

                        e.resource_name AS asset_name,
                        b.date_borrowed,
                        b.date_return,
                        b.status

                    FROM borrowing b
                    LEFT JOIN users u ON b.UserID = u.UserID
                    JOIN equipment e ON b.equipment_id = e.equipment_id
                    WHERE b.status ='Overdue'";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?= $row['formatted_loan_id']; ?></td>
                            <td><?= $row['borrower_name']; ?></td>
                            <td><?= $row['asset_name']; ?></td>
                            <td><?= $row['date_borrowed']; ?></td>
                            <td><?= $row['date_return']; ?></td>

                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6'>No data found</td></tr>";
                }
                ?>

            </table>


        </div>


        <div class="chart-container">
            <canvas id="equipmentChart"></canvas>
        </div>

        <?php
        $sql = "SELECT 
                e.resource_name,
                COUNT(b.equipment_id) AS usage_count
            FROM equipment e
            LEFT JOIN borrowing b ON e.equipment_id = b.equipment_id
            GROUP BY e.equipment_id, e.resource_name
            ORDER BY usage_count DESC";

        $result = $conn->query($sql);

        $labels = [];
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $labels[] = $row['resource_name'];
            $data[] = (int) $row['usage_count'];
        }
        ?>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            const ctx = document.getElementById('equipmentChart');

            const colors = [
                '#4a90e2',
                '#ff6384',
                '#36a2eb',
                '#ffcd56',
                '#8e44ad',
                '#2ecc71',
                '#e67e22',
                '#e74c3c',
                '#1abc9c',
                '#34495e'
            ];

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?= json_encode($labels) ?>,
                    datasets: [{
                        label: 'Most Used Equipment',
                        data: <?= json_encode($data) ?>,
                        backgroundColor: colors,
                        borderRadius: 6,
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: true
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        </script>

        <script>
            window.addEventListener("load", () => {
                const loader = document.getElementById("loader");
                if (loader) loader.style.display = "none";
            });

            function confirmLogout(event) {
                event.preventDefault();

                let ok = confirm("Are you sure you want to logout?");

                if (ok) {
                    window.location.href = "logout.php";
                }
            }
        </script>
    </div>
</body>

</html>