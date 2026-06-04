<?php
session_start();
require 'db.php';
require('fpdf.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') { die("Unauthorized Access"); }

class PDF extends FPDF {
    function Header() {
        $this->SetFillColor(79, 70, 229); // Indigo color
        $this->Rect(0, 0, 210, 30, 'F');
        $this->SetFont('Arial', 'B', 20);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(190, 15, 'Study Tracker - Master Class Report', 0, 1, 'C');
        $this->SetFont('Arial', 'I', 11);
        $this->Cell(190, 5, 'Instructor Dashboard Exports', 0, 1, 'C');
        $this->Ln(15);
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(50, 50, 50);

$metrics = $pdo->prepare("SELECT u.name, sg.group_name, sm.system_score, sm.adjusted_score FROM group_members gm JOIN users u ON gm.student_id = u.id JOIN study_groups sg ON gm.group_id = sg.group_id JOIN student_metrics sm ON u.id = sm.student_id AND sg.group_id = sm.group_id WHERE sg.instructor_id = ? ORDER BY sg.group_name");
$metrics->execute([$_SESSION['user_id']]);

$pdf->SetFillColor(230, 230, 250);
$pdf->SetDrawColor(200, 200, 200);
$pdf->Cell(60, 12, ' Student Name', 1, 0, 'L', true);
$pdf->Cell(60, 12, ' Group Assigned', 1, 0, 'L', true);
$pdf->Cell(35, 12, ' Auto Score', 1, 0, 'C', true);
$pdf->Cell(35, 12, ' Final Score', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 11);
$fill = false;
while ($row = $metrics->fetch()) {
    $pdf->SetFillColor(249, 250, 251);
    $final = $row['adjusted_score'] !== null ? $row['adjusted_score'] : $row['system_score'];
    $pdf->Cell(60, 10, ' ' . $row['name'], 1, 0, 'L', $fill);
    $pdf->Cell(60, 10, ' ' . $row['group_name'], 1, 0, 'L', $fill);
    $pdf->Cell(35, 10, number_format((float)$row['system_score'], 1) . '%', 1, 0, 'C', $fill);
    
    // Highlight if manually adjusted
    if($row['adjusted_score'] !== null) { $pdf->SetTextColor(220, 53, 69); $pdf->SetFont('Arial','B',11); }
    $pdf->Cell(35, 10, number_format((float)$final, 1) . '%', 1, 1, 'C', $fill);
    $pdf->SetTextColor(50, 50, 50); $pdf->SetFont('Arial','',11);
    $fill = !$fill; // Alternate row color
}
$pdf->Output('I', 'Beautiful_Class_Report.pdf');
?>