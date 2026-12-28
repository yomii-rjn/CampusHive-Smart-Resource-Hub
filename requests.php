<?php
session_start();
include 'db.php';

$type = $_SESSION['action_type'] ?? 'Pending';

if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="requests.css?v=1">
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
        <h1>Request</h1>

        <div class="request">
            <h4>For Approval</h4>
            <table>
                <tr>
                    <th>Loan ID</th>
                    <th>Borrower</th>
                    <th>Asset</th>
                    <th>Date Borrow</th>
                    <th>Date Return</th>
                    <th>Status</th>
                    <th>Approval</th>
                </tr>

                <?php
                $colCount = 7;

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
                    WHERE b.status = 'Pending'";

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
                                default:
                                    echo '';
                            }
                            ?>">
                                <?= $row['status']; ?>
                            </td>

                            <td>
                                <!-- APPROVE -->
                                <form action="approval.php" method="post" style="display:inline;">
                                    <input type="hidden" name="loan_id" value="<?= $row['loan_id']; ?>">
                                    <input type="hidden" name="new_status" value="<?= $type; ?>">

                                    <button class="approve" type="submit" name="update_transaction"
                                        onclick="return confirm('Approve this request?')">
                                        ✔ Approve Borrow
                                    </button>
                                </form>

                                <!-- DECLINE -->
                                <form action="decline.php" method="post" style="display:inline;">
                                    <input type="hidden" name="loan_id" value="<?= $row['loan_id']; ?>">
                                    <input type="hidden" name="new_status" value="Declined">

                                    <button class="decline" type="submit" name="update_transaction"
                                        onclick="return confirm('Decline this request?')">
                                        ✖
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <?php
                    }
                } else {
                    echo "<tr>
                                    <td colspan='{$colCount}' style='text-align:center; padding:20px;'>
                                        No data found
                                    </td>
                                </tr>";
                }
                ?>

            </table>



        </div>







    </div>