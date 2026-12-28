<?php
include "db.php";
require(__DIR__ . '/fpdf/fpdf.php');

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(190, 10, 'CampusHive: Campus Equipment & Borrowing Report', 0, 1, 'C');
        $this->Ln(5);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

/// =========================
// 1. SUMMARY CARDS
// =========================
$totalassets = $conn->query("SELECT equipment_id FROM equipment")->num_rows;
$available = $conn->query("SELECT equipment_id FROM equipment WHERE status='Available'")->num_rows;
$pending = $conn->query("SELECT loan_id FROM borrowing WHERE status='Pending'")->num_rows;
$maintenance = $conn->query("SELECT equipment_id FROM equipment WHERE status='Under Maintenance'")->num_rows;

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 10, 'SUMMARY', 0, 1);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(190, 8, "Total Assets: $totalassets", 0, 1);
$pdf->Cell(190, 8, "Available Assets: $available", 0, 1);
$pdf->Cell(190, 8, "Pending Requests: $pending", 0, 1);
$pdf->Cell(190, 8, "Under Maintenance: $maintenance", 0, 1);

$pdf->Ln(5);

/// =========================
// 2. MOST USED EQUIPMENT
// =========================
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 10, 'MOST USED EQUIPMENT', 0, 1);

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(120, 8, 'Equipment', 1);
$pdf->Cell(40, 8, 'Usage', 1);
$pdf->Ln();

$sql = "SELECT e.resource_name, COUNT(b.equipment_id) AS usage_count
        FROM equipment e
        LEFT JOIN borrowing b ON e.equipment_id = b.equipment_id
        GROUP BY e.equipment_id, e.resource_name
        ORDER BY usage_count DESC";

$result = $conn->query($sql);

$pdf->SetFont('Arial', '', 10);

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(120, 8, $row['resource_name'], 1);
    $pdf->Cell(40, 8, $row['usage_count'], 1);
    $pdf->Ln();
}

$pdf->Ln(5);

/// =========================
// 3. TOP BORROWERS
// =========================
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 10, 'TOP BORROWERS', 0, 1);

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(120, 8, 'User', 1);
$pdf->Cell(40, 8, 'Borrow Count', 1);
$pdf->Ln();

$sql = "SELECT u.Lastname, COUNT(b.loan_id) AS borrow_count
        FROM users u
        LEFT JOIN borrowing b ON u.UserID = b.UserID
        GROUP BY u.UserID, u.Lastname
        ORDER BY borrow_count DESC
        LIMIT 10";

$result = $conn->query($sql);

$pdf->SetFont('Arial', '', 10);

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(120, 8, $row['Lastname'], 1);
    $pdf->Cell(40, 8, $row['borrow_count'], 1);
    $pdf->Ln();
}

$pdf->Ln(5);

/// =========================
// 4. BORROWING TRENDS (GRAPH REPLACEMENT)
// =========================
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 10, 'BORROWING TRENDS (Last 10 Days)', 0, 1);

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(120, 8, 'Date', 1);
$pdf->Cell(40, 8, 'Total Borrowed', 1);
$pdf->Ln();

$sql = "SELECT 
            DATE(date_borrowed) AS label,
            COUNT(*) AS total
        FROM borrowing
        GROUP BY DATE(date_borrowed)
        ORDER BY DATE(date_borrowed) DESC
        LIMIT 10";

$result = $conn->query($sql);

$pdf->SetFont('Arial', '', 10);

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(120, 8, $row['label'], 1);
    $pdf->Cell(40, 8, $row['total'], 1);
    $pdf->Ln();
}

/// =========================
// OUTPUT PDF
/// =========================
$pdf->Output('D', 'CampusHive_Report.pdf');
?>