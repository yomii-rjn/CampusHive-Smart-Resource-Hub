<?php
include "db.php";
include 'Overdue.php';
include 'Reservation.php';
session_start();


$user_id = $_SESSION['user_id'];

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
    <link rel="stylesheet" href="faculty.css?v=1">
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
        <h1>Faculty Transaction</h1>

        <div class="active-trans">
            <h4>My Active Loans</h4>
            <table>
                <tr>
                    <th>Loan ID</th>
                    <th>Asset Name</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Action</th>

                    <?php
                    $sql = "SELECT 
                                    b.loan_id,
                                    CONCAT('LID-', LPAD(b.loan_id, 4, '0')) AS formatted_loan_id,
                                    e.resource_name,
                                    c.category_name,
                                    b.status
                                FROM borrowing b
                                JOIN equipment e ON b.equipment_id = e.equipment_id
                                JOIN categories c ON e.category_id = c.category_id
                                WHERE b.UserID = ?
                                AND b.status IN ('In-use', 'Overdue')";

                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $user_id);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    // 🔴 CHECK FIRST
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['formatted_loan_id']; ?></td>
                            <td><?= $row['resource_name']; ?></td>
                            <td><?= $row['category_name']; ?></td>
                            <td>
                                <span class="status-In-use">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td>
                                <form action="return_loan.php" method="POST">
                                    <input type="hidden" name="loan_id" value="<?= $row['loan_id']; ?>">
                                    <button type="submit" class="return-btn">Return</button>
                                </form>
                            </td>
                        </tr>
                    <?php }
                    } else { ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding:15px; color:#888;">
                            No Data Found
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>





        <div class="history-trans">
            <h4>My History</h4>
            <table>
                <tr>
                    <th>Loan ID</th>
                    <th>Asset Name</th>
                    <th>Category</th>
                    <th>Status</th>
                </tr>

                <?php
                $sql = "SELECT 
                            CONCAT('LID-', LPAD(b.loan_id, 4, '0')) AS formatted_loan_id,
                            e.resource_name,
                            c.category_name,
                            b.status
                        FROM borrowing b
                        JOIN equipment e ON b.equipment_id = e.equipment_id
                        JOIN categories c ON e.category_id = c.category_id
                        WHERE b.UserID = ?
                        AND b.status IN ('Returned')
                        ORDER BY b.date_return ASC";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['formatted_loan_id']; ?></td>
                            <td><?= $row['resource_name']; ?></td>
                            <td><?= $row['category_name']; ?></td>
                            <td>
                                <span class="status-returned">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding:15px; color:#888;">
                            No Data Found
                        </td>
                    </tr>
                                <?php } ?>
            </table>

        </div>
    </div>

</body>

</html>