<?php
include 'db.php';
?>
<!DOCTYPE>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="reports.css?v=1">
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

    <div class="main-content">
        <h1>Reports</h1>
        <button class="reports" onclick="window.location.href='generate_report.php'"> Generate Reports </button>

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


        <div class="borrow-trend">

            <?php
            $filter = $_GET['filter'] ?? 'day';


            switch ($filter) {
                case 'week':
                    $groupFormat = "YEARWEEK(date_borrowed)";
                    $labelFormat = "CONCAT(YEAR(date_borrowed), '-W', WEEK(date_borrowed))";
                    break;

                case 'month':
                    $groupFormat = "DATE_FORMAT(date_borrowed, '%Y-%m')";
                    $labelFormat = $groupFormat;
                    break;

                case 'year':
                    $groupFormat = "YEAR(date_borrowed)";
                    $labelFormat = $groupFormat;
                    break;

                default:
                    $groupFormat = "DATE(date_borrowed)";
                    $labelFormat = $groupFormat;
                    break;
            }

            $sql = "SELECT 
                 $labelFormat AS label,
                    COUNT(*) AS total
                      FROM borrowing
                      GROUP BY $groupFormat
                      ORDER BY $groupFormat ASC";

            $result = $conn->query($sql);

            $labels = [];
            $data = [];

            while ($row = $result->fetch_assoc()) {
                $labels[] = $row['label'];
                $data[] = (int) $row['total'];
            }
            ?>

            <h3>📈 Borrowing Trends</h3>

            <select id="filterType" onchange="updateChart()">
                <option value="day" <?= $filter == 'day' ? 'selected' : '' ?>>Per Day</option>
                <option value="week" <?= $filter == 'week' ? 'selected' : '' ?>>Per Week</option>
                <option value="month" <?= $filter == 'month' ? 'selected' : '' ?>>Per Month</option>
                <option value="year" <?= $filter == 'year' ? 'selected' : '' ?>>Per Year</option>
            </select>

            <div class="chart-container2">
                <canvas id="trendChart"></canvas>
            </div>
            <script>
                window.addEventListener("load", function () {
                    const canvas = document.getElementById('trendChart');

                    if (!canvas) {
                        console.error("Canvas not found");
                        return;
                    }

                    new Chart(canvas, {
                        type: 'line',
                        data: {
                            labels: <?= json_encode($labels) ?>,
                            datasets: [{
                                label: 'Borrowing Trends',
                                data: <?= json_encode($data) ?>,
                                borderColor: '#4a90e2',
                                backgroundColor: 'rgba(74,144,226,0.2)',
                                fill: true,
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false
                        }
                    });
                });

                function updateChart() {
                    const filter = document.getElementById("filterType").value;

                    const url = new URL(window.location.href);
                    url.searchParams.set('filter', filter);

                    window.location.href = url.toString();
                }
            </script>

        </div>

        <div class="chart-container3" style="position: relative; height: 400px;">
            <canvas id="userChart"></canvas>
        </div>

        <?php
        // MOST BORROWING USERS
        $sql = "SELECT 
                        u.Lastname,
                        COUNT(b.loan_id) AS borrow_count
                    FROM users u
                    LEFT JOIN borrowing b ON u.UserID = b.UserID
                    GROUP BY u.UserID, u.Lastname
                    ORDER BY borrow_count DESC
                    LIMIT 10";

        $result = $conn->query($sql);

        $labels = [];
        $data = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $labels[] = $row['Lastname'];
                $data[] = (int) $row['borrow_count'];
            }
        }
        ?>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            const canvas = document.getElementById('userChart');

            if (canvas) {
                const ctx = canvas.getContext('2d');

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
                            label: 'Most Borrowing Users',
                            data: <?= json_encode($data) ?>,
                            backgroundColor: colors
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            }
        </script>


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
            <div class="reservation-card">
                <h3>Reservation Requests</h3>
                <p><?php
                $reservations = $conn->query("SELECT equipment_id FROM borrowing WHERE status = 'Pending'")->num_rows;
                echo "$reservations Pending Reservations";
                ?>
                </p>
            </div>

            <div class="user-card">
                <h3>Users</h3>
                <p><?php
                $user = $conn->query("SELECT DISTINCT UserID FROM users")->num_rows;
                echo "$user Users";
                ?>
                </p>
            </div>
            <div class="faculty-card">
                <h3>Faculty</h3>
                <p><?php
                $faculty = $conn->query("SELECT DISTINCT UserID FROM users WHERE Usertype = 'faculty'")->num_rows;
                echo "$faculty Faculty Members";
                ?>
                </p>
            </div>

            <div class="resource-card">
                <h3>Resource Manager</h3>
                <p><?php
                $user = $conn->query("SELECT DISTINCT UserID FROM users WHERE Usertype = 'Resource Manager'")->num_rows;
                echo "$user Resource Managers";
                ?>
                </p>
            </div>


        </div>

    </div>

















    </div>













    < </div>
</body>

</html>