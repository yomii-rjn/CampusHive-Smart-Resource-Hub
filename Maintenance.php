<?php
include 'db.php';

$selectedID = isset($_GET['equipment_id']) ? (int) $_GET['equipment_id'] : 0;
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
            <li><a href="Maintenance.php" data-label="Maintenance"> <i class="fa-solid fa-screwdriver-wrench"></i></a>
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
                <script>
                    function confirmLogout(event) {
                        event.preventDefault();

                        let ok = confirm("Are you sure you want to logout?");

                        if (ok) {
                            window.location.href = "logout.php";
                        }
                    }
                </script>
            </div>
        </div>


    </div>



    <div class="main-content2">
        <h1>Under Maintenance</h1>
        <div class="maincards">
            <?php
            $under = $conn->query("SELECT equipment_id FROM equipment WHERE status='Under Maintenance'")->num_rows;
            $available = $conn->query("SELECT equipment_id FROM equipment WHERE status='Available'")->num_rows;
            ?>
            <div class="Under">
                <p>Under Maintenance:<?= $under ?> Assets</p>
            </div>
            <div class="Avail">
                <p>Available: <?= $available ?> Assets</p>
            </div>
        </div>
        <div class="maintenance">
            <h5>Under Maintenance Assets</h5>
            <table>
                <tr>
                    <th>Item ID</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Date bought</th>
                    <th>Reason</th>
                    <th>Action</th>

                </tr>
                <?php
                $sql = "SELECT 
                e.equipment_id,
                CONCAT('AID-', LPAD(e.equipment_id, 4, '0')) AS formatted_asset_id,
                e.resource_name,
                c.category_name,
                e.price,
                e.date_added,
                m.reason
            FROM equipment e
            JOIN categories c ON e.category_id = c.category_id
            LEFT JOIN maintenance m ON e.equipment_id = m.equipment_id
            WHERE e.status = 'Under Maintenance'";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?= $row['formatted_asset_id']; ?></td>
                            <td><?= $row['resource_name']; ?></td>
                            <td><?= $row['category_name']; ?></td>
                            <td>₱<?= $row['price']; ?></td>
                            <td><?= $row['date_added']; ?></td>
                            <td>
                                <?= $row['reason']; ?>
                            </td>
                            <td>
                                <form action="maintenance_action.php" method="post">
                                    <input type="hidden" name="equipment_id" value="<?= $row['equipment_id']; ?>">

                                    <button class="btn-markfixed" type="submit" name="repair_done">
                                        Mark as Fixed
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5'>No data found</td></tr>";
                }
                ?>

            </table>


        </div>



        <div class="maintenance-form">
            <h4>Send Asset to Maintenance</h4>

            <form action="maintenance_action.php" method="post">

                <select class="select" name="equipment_id" required>
                    <option value="">Select Asset</option>
                    <?php
                    $assets = $conn->query("SELECT equipment_id, resource_name FROM equipment WHERE status = 'Available'");
                    while ($a = $assets->fetch_assoc()) {
                        echo "<option value='{$a['equipment_id']}'>{$a['resource_name']}</option>";
                    }
                    ?>
                </select>

                <select class="reason" name="reason">
                    <option value="Repair">Repair</option>
                    <option value="Damage">Damage</option>
                    <option value="Upgrade">Upgrade</option>
                </select>

                <button type="submit" name="send_maintenance">Send to Maintenance</button>

            </form>
        </div>

















    </div>















</body>

</html>