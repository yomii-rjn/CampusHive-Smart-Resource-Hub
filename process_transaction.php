<?php
include "db.php";

if (isset($_POST['create_transaction'])) {

    $borrowerType = $_POST['borrower_type'];
    $equipmentID = (int) $_POST['equipment_id'];
    $categoryID = (int) $_POST['category_id'];
    $dateBorrow = $_POST['date_borrow'];
    $dateReturn = $_POST['date_return'];

    $userID = null;
    $borrowerName = null;

    /* GET EQUIPMENT */
    $stmt = $conn->prepare("SELECT status, resource_name FROM equipment WHERE equipment_id = ?");
    $stmt->bind_param("i", $equipmentID);
    $stmt->execute();
    $equip = $stmt->get_result()->fetch_assoc();

    if (!$equip) {
        die("❌ Equipment not found!");
    }

    if (strtolower(trim($equip['status'])) != "available") {
        echo "<script>
        alert('❌ Equipment is not available!');
        window.location.href = 'transactions.php';
        </script>";
        exit();
    }

    $assetName = $equip['resource_name'];

    /* BORROWER TYPE */
    if ($borrowerType == "registered") {

        if (!isset($_POST['user_id']) || $_POST['user_id'] == "") {
            die("❌ Please select a registered user.");
        }

        $userID = (int) $_POST['user_id'];

    } else {

        $borrowerName = trim($_POST['borrower']);

        if ($borrowerName == "") {
            die("❌ Walk-in borrower name required.");
        }
    }

    /* =========================
       RESERVATION LOGIC
    ========================= */
    /* =========================
   STATUS ALWAYS PENDING
========================= */
    $status = "Pending";

    /* INSERT */
    $stmt = $conn->prepare("
    INSERT INTO borrowing 
    (UserID, borrower_name, equipment_id, asset_name, category_id, date_borrowed, date_return, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

    $stmt->bind_param(
        "isisssss",
        $userID,
        $borrowerName,
        $equipmentID,
        $assetName,
        $categoryID,
        $dateBorrow,
        $dateReturn,
        $status
    );

    $stmt->execute();

    /* =========================
       UPDATE EQUIPMENT STATUS
    ========================= */
    $stmt2 = $conn->prepare("
    UPDATE equipment 
    SET status = ?
    WHERE equipment_id = ?
");

    $stmt2->bind_param("si", $status, $equipmentID);
    $stmt2->execute();

    header("Location: requests.php");
    exit();
}
?>