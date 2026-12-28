<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets.css">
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

            <div class='update-asset' id="updateBox" style="display:none;">
                <h3>Update Asset</h3>

                <form action="process_update.php" method="post">
                    <input type="hidden" name="equipment_id" id="equipment_id">

                    <input type="text" name="resource_name" id="resource_name" required>

                    <select name="category_id" id="category_id" required>
                        <?php
                        $cat = $conn->query("SELECT * FROM categories");
                        while ($c = $cat->fetch_assoc()) {
                            echo "<option value='{$c['category_id']}'>{$c['category_name']}</option>";
                        }
                        ?>
                    </select>

                    <input type="datetime-local" name="date_added" id="date_added" required>

                    <select name="status" id="status" required>
                        <option>Available</option>
                        <option>In-use</option>
                        <option>Under Maintenance</option>
                    </select>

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
        <h1>Asset Management</h1>

        <button class="btn-add" onclick="openModal()">
            <i class="fas fa-plus"></i> Add Asset
        </button>
        <div id="assetModal" class="modal">

            <div class="modal-content">

                <span class="close" onclick="closeModal()">&times;</span>

                <div class="input-asset">

                    <h4>Input Asset</h4>

                    <form action="process_asset.php" method="post" class="form-trans3">

                        <input type="text" name="resource_name" placeholder="Item Name" required>

                        <select name="category_id" required>
                            <option value="">Select Category Type</option>

                            <?php
                            $sql = "SELECT category_id, category_name FROM categories";
                            $result = $conn->query($sql);

                            while ($row = $result->fetch_assoc()) {
                                ?>
                                <option value="<?= $row['category_id']; ?>">
                                    <?= $row['category_name']; ?>
                                </option>
                            <?php } ?>

                        </select>

                        <input type="text" name="price" placeholder="Price" required>

                        <div class="form-group">
                            <label for="date">Date Bought/Create</label>
                            <input type="datetime-local" name="date_added" id="date" required>
                        </div>

                        <select name="status" required>
                            <option value="">Select Status</option>
                            <?php
                            $statuses = ["In-use", "Available", "Under Maintenance"];
                            foreach ($statuses as $s) {
                                echo "<option value='$s'>$s</option>";
                            }
                            ?>
                        </select>

                        <button type="submit">Submit</button>

                    </form>
                    <script>
                        function openModal() {
                            document.getElementById("assetModal").style.display = "flex";
                        }

                        function closeModal() {
                            document.getElementById("assetModal").style.display = "none";
                        }

                        // click outside to close
                        window.onclick = function (event) {
                            let modal = document.getElementById("assetModal");
                            if (event.target == modal) {
                                modal.style.display = "none";
                            }
                        }
                    </script>

                </div>

            </div>
        </div>

        <div class="search">
            <form method="GET" action="">
                <input type="text" name="q" placeholder="Search assets...">
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            <?php
            $search = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

            $sql = "SELECT 
                            b.equipment_id,
                            b.resource_name,
                            u.category_name,
                            b.price,
                            b.date_added,
                            b.status
                        FROM equipment b
                        JOIN categories u ON u.category_id = b.category_id";

            if (!empty($search)) {
                $sql .= " AND (
                                b.resource_name LIKE '%$search%' 
                                OR u.category_name LIKE '%$search%' 
                                OR b.equipment_id LIKE '%$search%'
                                OR b.price LIKE '%$search%'
                                or b.date_added LIKE '%$search%'
                                OR b.status LIKE '%$search%'
                            )";
            }

            $result = $conn->query($sql);
            ?>
        </div>





        <div class="Asset">


            <h4>Assets/Resources</h4>

            <table>
                <tr>
                    <th>Equipment ID</th>
                    <th>Asset</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Date Added</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php
                $sql = "SELECT 
            b.equipment_id,
            CONCAT('EID-', LPAD(b.equipment_id, 4, '0')) AS formatted_equipment_id,
            b.resource_name,
            b.category_id,
            u.category_name,
            b.price,
            b.date_added,
            b.status
        FROM equipment b
        JOIN categories u ON b.category_id = u.category_id";

                if (!empty($search)) {
                    $sql .= " AND (
                                b.resource_name LIKE '%$search%' 
                                OR u.category_name LIKE '%$search%' 
                                OR b.equipment_id LIKE '%$search%'
                                OR b.price LIKE '%$search%'
                                or b.date_added LIKE '%$search%'
                                OR b.status LIKE '%$search%'
                            )";
                }

                $result = $conn->query($sql);

                while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td>
                            <?= $row['formatted_equipment_id']; ?>
                        </td>
                        <td>
                            <?= $row['resource_name']; ?>
                        </td>
                        <td>
                            <?= $row['category_name']; ?>
                        </td>
                        <td>
                            ₱ <?= $row['price']; ?>
                        </td>
                        <td>
                            <?= $row['date_added']; ?>
                        </td>

                        <td class="<?php
                        switch ($row['status']) {
                            case 'Available':
                                echo 'status-active';
                                break;
                            case 'In-use':
                                echo 'status-inuse';
                                break;
                            case 'Overdue':
                                echo 'status-inuse';
                                break;
                            case 'Reservation':
                                echo 'status-inuse';
                                break;
                            case 'Pending':
                                echo 'status-pending';
                                break;
                            case 'Under Maintenance':
                                echo 'status-repair';
                                break;
                            default:
                                echo '';
                        }
                        ?>">
                            <?= $row['status']; ?>
                        </td>

                        <td>
                            <!-- UPDATE -->
                            <button class="btn-update" onclick="openUpdateForm(
                        '<?= $row['equipment_id']; ?>',
                        '<?= addslashes($row['resource_name']); ?>',
                        '<?= $row['category_id']; ?>',
                        '<?= date('Y-m-d\TH:i', strtotime($row['date_added'])); ?>',
                        '<?= $row['status']; ?>'
                    )">Update</button>

                            <!-- DELETE -->
                            <form action="process_update.php" method="post" style="display:inline;">
                                <input type="hidden" name="equipment_id" value="<?= $row['equipment_id']; ?>">
                                <button class="btn-delete" name="delete" onclick="return confirm('Delete this asset?')">
                                    Delete
                                </button>
                            </form>
                            <script>
                                function openUpdateForm(id, name, category, date, status) {
                                    document.getElementById("updateBox").style.display = "block";

                                    document.getElementById("equipment_id").value = id;
                                    document.getElementById("resource_name").value = name;
                                    document.getElementById("category_id").value = category;
                                    document.getElementById("date_added").value = date;
                                    document.getElementById("status").value = status;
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
    </div>
</body>

</html>