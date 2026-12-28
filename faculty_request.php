<?php
include "db.php";
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();


}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="faculty_request.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>


    <div class="sidebar">
        <div class="logo">
            <div class="icon"><i class="fa-solid fa-cube"></i></div>
        </div>

        <ul class="menu">
            <li><a href="faculty_dashboard.php"><i class="fa-solid fa-house"></i></a></li>
            <li><a href="faculty_transactions.php"><i class="fa-solid fa-arrow-right-arrow-left"></i></a></li>
            <li><a href="faculty_request.php"><i class="fa-solid fa-envelope"></i></a></li>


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
        <h1>Request Asset</h1>




        <div class="request_item">
            <h2>ITEMS</h2>

            <table>
                <thead>
                    <tr>
                        <th>Available Items</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $sql = "SELECT e.resource_name 
                                FROM equipment e
                                JOIN categories c ON e.category_id = c.category_id
                                WHERE e.status = 'Available'
                                AND c.category_name = 'IT equipment'";

                    $result = $conn->query($sql);

                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($row['resource_name']) ?></td>
                                <td>
                                    <!-- IMPORTANT: type="button" -->
                                    <button type="button"
                                        onclick="openRequestModal('<?= htmlspecialchars($row['resource_name']) ?>')">
                                        Request
                                    </button>

                                    <button type="button"
                                        onclick="openReserveModal('<?= htmlspecialchars($row['resource_name']) ?>')">
                                        Reserve
                                    </button>
                                </td>
                            </tr>
                            <?php
                        endwhile;
                    else:
                        ?>
                        <tr>
                            <td colspan="2">No available IT equipment</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div id="requestModal" style="display:none;">
            <form method="POST" action="save_transaction.php">
                <input type="hidden" name="resource_name" id="req_item">

                <label>Return Date:</label>
                <input type="datetime-local" name="return_date" required>

                <input type="hidden" name="type" value="request">

                <button type="submit">Submit</button>
                <button type="button" onclick="closeRequestModal()" class="cancel-btn">Cancel</button>
            </form>
        </div>

        <div id="reserveModal" style="display:none;">
            <form method="POST" action="save_transaction.php">
                <input type="hidden" name="resource_name" id="res_item">

                <label>Borrow Date:</label>
                <input type="datetime-local" name="borrow_date" required>

                <label>Return Date:</label>
                <input type="datetime-local" name="return_date" required>

                <input type="hidden" name="type" value="reserve">

                <button type="submit">Submit</button>
                <button type="button" onclick="closeReserveModal()" class="cancel-btn">Cancel</button>

            </form>
        </div>

        <script>
            function closeRequestModal() {
                document.getElementById("requestModal").style.display = "none";
            }
            function closeReserveModal() {
                document.getElementById("reserveModal").style.display = "none";
            }
            function openRequestModal(name) {
                document.getElementById("requestModal").style.display = "block";
                document.getElementById("req_item").value = name;
            }

            function openReserveModal(name) {
                document.getElementById("reserveModal").style.display = "block";
                document.getElementById("res_item").value = name;
            }
        </script>




        <div class="request_room">
            <h2>Classroom</h2>

            <table>
                <thead>
                    <tr>
                        <th>Available Room</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $sql = "SELECT e.resource_name 
                                FROM equipment e
                                JOIN categories c ON e.category_id = c.category_id
                                WHERE e.status = 'Available'
                                AND c.category_name = 'Classroom'";

                    $result = $conn->query($sql);

                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($row['resource_name']) ?></td>
                                <td>
                                    <!-- IMPORTANT: type="button" -->
                                    <button type="button"
                                        onclick="openRequestModal('<?= htmlspecialchars($row['resource_name']) ?>')">
                                        Request
                                    </button>

                                    <button type="button"
                                        onclick="openReserveModal('<?= htmlspecialchars($row['resource_name']) ?>')">
                                        Reserve
                                    </button>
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
                </tbody>
            </table>
        </div>


        <div class="Lab">
            <h2>Laboratory</h2>

            <table>
                <thead>
                    <tr>
                        <th>Available Lab</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $sql = "SELECT e.resource_name 
                                FROM equipment e
                                JOIN categories c ON e.category_id = c.category_id
                                WHERE e.status = 'Available'
                                AND c.category_name = 'Laboratory'";

                    $result = $conn->query($sql);

                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($row['resource_name']) ?></td>
                                <td>
                                    <!-- IMPORTANT: type="button" -->
                                    <button type="button"
                                        onclick="openRequestModal('<?= htmlspecialchars($row['resource_name']) ?>')">
                                        Request
                                    </button>

                                    <button type="button"
                                        onclick="openReserveModal('<?= htmlspecialchars($row['resource_name']) ?>')">
                                        Reserve
                                    </button>
                                </td>
                            </tr>
                            <?php
                        endwhile;
                    else:
                        ?>
                        <tr>
                            <td colspan="2">No available Laboratory items</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>













    </div>
</body>

</html>