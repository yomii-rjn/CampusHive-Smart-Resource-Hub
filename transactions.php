<?php
date_default_timezone_set('Asia/Manila');
session_start();
include 'db.php';
include 'Overdue.php';
include 'Reservation.php';
if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="transaction.css?v=1">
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
        <div class="update-transaction" id="updateBox" style="display:none;">

            <form action="update-transaction.php" method="post">

                <input type="hidden" id="loan_id" name="loan_id">

                <label>Borrower</label>
                <input type="text" id="borrower" name="borrower" readonly>

                <label>Asset</label>
                <input type="text" id="asset" name="asset" readonly>

                <label>Date Borrow</label>
                <input type="datetime-local" id="date_borrow" name="date_borrow">

                <label>Date Return</label>
                <input type="datetime-local" id="date_return" name="date_return">

                <label>Status</label>
                <select id="status" name="status">
                    <option value="In-use">In-use</option>
                    <option value="Returned">Returned</option>
                    <option value="Reservation">Reservation</option>
                </select>

                <button type="submit" name="update_transaction">Update</button>
                <button class="btn-canc" type="button" onclick="closeForm()">Cancel</button>
                <script>
                    function closeForm() {
                        document.getElementById("updateBox").style.display = "none";
                    }
                </script>


            </form>

        </div>
    </div>
    <div class="main-content">
        <h1>Transaction</h1>
        <p class="text">Manage Borrow/Returned activities, Approvals and Transaction history</p>

        <button class="btn-add" onclick="openModal()">
            <i class="fas fa-plus"></i> Add Transaction
        </button>

        <div id="assetModal" class="modal">

            <div class="modal-content">

                <span class="close" onclick="closeModal()">&times;</span>

                <div class="input-transaction">

                    <h4>Input Transaction</h4>

                    <form action="process_transaction.php" method="post" class="form-trans">

                        <!-- Borrower Type -->
                        <select name="borrower_type" id="borrower_type" required>
                            <option value="">Select Borrower Type</option>
                            <option value="registered">Registered User</option>
                            <option value="walkin">Walk-in / No Account</option>
                        </select>

                        <!-- REGISTERED USER -->
                        <div id="registered_box" style="display:none;">
                            <select name="user_id">
                                <option value="">Select User</option>

                                <?php
                                $users = $conn->query("SELECT UserID, firstname, lastname FROM users");
                                while ($u = $users->fetch_assoc()) {
                                    ?>
                                    <option value="<?= $u['UserID']; ?>">
                                        <?= $u['firstname'] . ' ' . $u['lastname']; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>

                        <!-- WALK-IN USER -->
                        <div id="walkin_box">
                            <input type="text" name="borrower" placeholder="Borrower Name">
                        </div>

                        <!-- EQUIPMENT -->
                        <select name="equipment_id" required>
                            <option value="">Select Asset</option>

                            <?php
                            $sql = "SELECT equipment_id, resource_name FROM equipment WHERE status = 'Available'";
                            $result = $conn->query($sql);

                            while ($row = $result->fetch_assoc()) {
                                ?>
                                <option value="<?= $row['equipment_id']; ?>">
                                    <?= $row['resource_name']; ?>
                                </option>
                            <?php } ?>

                        </select>

                        <!-- CATEGORY -->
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

                        <!-- DATE BORROW -->
                        <div class="form-group">
                            <label>Date & Time to Borrow</label>
                            <input type="datetime-local" name="date_borrow" required>
                        </div>

                        <!-- DATE RETURN -->
                        <div class="form-group">
                            <label>Date & Time to Return</label>
                            <input type="datetime-local" name="date_return" required>
                        </div>

                        <!-- STATUS -->
                        <!-- STATUS -->


                        <button type="submit" name="create_transaction">Submit</button>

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



        <div class="cards">
            <div class="borrow-item">
                <h3>Assets In-use</h3>
                <p> <?php
                $Inuseassets = $conn->query("SELECT equipment_id FROM equipment WHERE status = 'In-use'")->num_rows;
                echo "$Inuseassets Assets";
                ?></p>
            </div>

            <div class="return-item">
                <h4>Under Maintenance</h4>
                <p>
                    <?php
                    $Inmaintenance = $conn->query("SELECT equipment_id FROM equipment WHERE status = 'Under Maintenance'")->num_rows;
                    echo "$Inmaintenance Assets";
                    ?>
                </p>
            </div>

            <div class="Pending-item">
                <h3>Reservations</h3>
                <p>
                    <?php
                    $available = $conn->query("SELECT equipment_id FROM borrowing WHERE status = 'Reservation'")->num_rows;
                    echo "$available Assets";
                    ?>
                </p>
            </div>
        </div>




        <div class="active-transaction">
            <h4>Active/Reservation/Overdue Transaction</h4>

            <table>
                <tr>
                    <th>Loan ID</th>
                    <th>Borrower</th>
                    <th>Asset</th>
                    <th>Date Borrow</th>
                    <th>Date Return</th>
                    <th>Status</th>
                    <th>Action</th>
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
        WHERE b.status IN ('In-use','Reservation', 'Overdue')";

                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) { ?>

                        <tr onclick="fillForm(
                '<?= $row['loan_id']; ?>',
                '<?= addslashes($row['borrower_name']); ?>',
                '<?= addslashes($row['asset_name']); ?>',
                '<?= date('Y-m-d\TH:i', strtotime($row['date_borrowed'])); ?>',
                '<?= date('Y-m-d\TH:i', strtotime($row['date_return'])); ?>',
                '<?= $row['status']; ?>'
            )">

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
                                <?php
                                $statusParts = explode("|", $row['status']);
                                echo $statusParts[0]; // Pending lang lalabas
                                ?>
                            </td>

                            <td>

                                <!-- UPDATE BUTTON -->
                                <button class="btn-update" type="button" onclick="openUpdateForm(
                            '<?= $row['loan_id']; ?>',
                            '<?= addslashes($row['borrower_name']); ?>',
                            '<?= addslashes($row['asset_name']); ?>',
                             '<?= $row['date_borrowed']; ?>',
                            '<?= $row['date_return']; ?>',
                             '<?= $row['status']; ?>'
                                )">Update</button>

                                <!-- DELETE BUTTON -->
                                <form action="update-transaction.php" method="post" style="display:inline;">
                                    <input type="hidden" name="loan_id" value="<?= $row['loan_id']; ?>">
                                    <button class="btn-delete" type="submit" name="delete_transaction"
                                        onclick="return confirm('Are you sure you want to delete this transaction?')">
                                        Delete
                                    </button>

                                    <script>
                                        function openUpdateForm(id, borrower, asset, borrow, ret, status) {


                                            document.getElementById("updateBox").style.display = "block";


                                            document.getElementById("loan_id").value = id;
                                            document.getElementById("borrower").value = borrower;
                                            document.getElementById("asset").value = asset;
                                            document.getElementById("date_borrow").value = borrow;
                                            document.getElementById("date_return").value = ret;
                                            document.getElementById("status").value = status;
                                        }
                                    </script>
                                </form>

                            </td>

                        </tr>

                        <?php
                    }
                } else {
                    echo "<tr>
                             <td colspan='7' style='text-align:center; padding:20px;'>
                                    No data found
                                </td>
                            </tr>";
                }
                ?>
            </table>
        </div>



        <!-- 🔥 TOGGLE SCRIPT -->
        <script>
            document.getElementById("borrower_type").addEventListener("change", function () {

                let registeredBox = document.getElementById("registered_box");
                let walkinBox = document.getElementById("walkin_box");

                if (this.value === "registered") {
                    registeredBox.style.display = "block";
                    walkinBox.style.display = "none";
                }
                else if (this.value === "walkin") {
                    registeredBox.style.display = "none";
                    walkinBox.style.display = "block";
                }
                else {
                    registeredBox.style.display = "none";
                    walkinBox.style.display = "none";
                }

            });


            function confirmLogout(event) {
                event.preventDefault(); // stop default link behavior

                let ok = confirm("Are you sure you want to logout?");

                if (ok) {
                    window.location.href = "logout.php";
                }
            }
        </script>






        <div class="search">
            <form method="GET" action="">
                <input type="text" name="q" placeholder="Search...">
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
                        JOIN equipment e ON e.equipment_id = b.equipment_id";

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

        <div class="history-transaction">
            <h4>History Transaction</h4>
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
                    WHERE b.status IN ('In-use','Reservation','Returned','Pending', 'Under Maintenance', 'Overdue')
                            ORDER BY b.date_return ASC";

                // SEARCH FIX (dapat naka-AND sa WHERE, hindi bagong SQL string)
                if (!empty($search)) {
                    $sql .= " AND (
                            u.firstname LIKE '%$search%' 
                            OR u.lastname LIKE '%$search%' 
                            OR CONCAT(u.firstname, ' ', u.lastname) LIKE '%$search%'
                            OR e.resource_name LIKE '%$search%'
                            OR b.loan_id LIKE '%$search%'
                        )";
                }

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>

                        <tr onclick="fillForm(
                        '<?= $row['loan_id']; ?>',
                        '<?= addslashes($row['borrower_name']); ?>',
                        '<?= addslashes($row['asset_name']); ?>',
                        '<?= date('Y-m-d\TH:i', strtotime($row['date_borrowed'])); ?>',
                        '<?= date('Y-m-d\TH:i', strtotime($row['date_return'])); ?>',
                        '<?= $row['status']; ?>'
                    )">
                            <td><?= $row['formatted_loan_id']; ?></td>
                            <td><?= $row['borrower_name']; ?></td>
                            <td><?= $row['asset_name']; ?></td>
                            <td><?= $row['date_borrowed']; ?></td>
                            <td><?= $row['date_return']; ?></td>

                            <td class="<?php
                            switch ($row['status']) {
                                case 'In-use':
                                    echo 'status-inuse';
                                    break;
                                case 'Pending':
                                    echo 'status-pending';
                                    break;
                                case 'Returned':
                                    echo 'status-returned';
                                    break;
                                case 'Under Maintenance':
                                    echo 'status-repair';
                                    break;
                                case 'Reservation':
                                    echo 'status-inuse';
                                    break;
                                case 'Overdue':
                                    echo 'status-inuse';
                                    break;

                                default:
                                    echo '';
                            }
                            ?>">
                                <?= $row['status']; ?>
                            </td>
                        </tr>

                        <?php
                    }
                } else {
                    echo "<tr>
                                <td colspan='6' style='text-align:center; padding:20px;'>
                                    No data found
                                </td>
                            </tr>";
                }
                ?>

            </table>



        </div>


        <div class="Available-asset">
            <h4>Available Asset</h4>

            <table>
                <tr>
                    <th>Equipment ID</th>
                    <th>Asset</th>
                    <th>Category</th>
                    <th>Date Added</th>
                    <th>Status</th>

                </tr>

                <?php
                $sql = "SELECT 
            b.equipment_id,
            CONCAT('EID-', LPAD(b.equipment_id, 4, '0')) AS formatted_equipment_id,
            b.resource_name,
            u.category_name,
            b.date_added,
            b.status
        FROM equipment b
        JOIN categories u ON b.category_id = u.category_id
        WHERE b.status = 'Available'";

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
                            <?= $row['date_added']; ?>
                        </td>

                        <td class="status-active">
                            <?= $row['status']; ?>
                        </td>



                    </tr>

                <?php } ?>
            </table>
        </div>


    </div>


</body>

</html>