<?php
session_start();
require 'db.php';
require('fpdf.php'); // fpdf library ka folder mein hona zaroori hai

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') { die("Unauthorized Access"); }

// PDF Design Setup
class PDF extends FPDF {
    function Header() {
        $this->SetFillColor(16, 185, 129); // Emerald Green color for student report
        $this->Rect(0, 0, 210, 30, 'F');
        $this->SetFont('Arial', 'B', 20);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(190, 15, 'My Performance Report', 0, 1, 'C');
        $this->SetFont('Arial', 'I', 11);
        $this->Cell(190, 5, 'Group Study Tracker - Student Portal', 0, 1, 'C');
        $this->Ln(15);
    }
}

$student_id = $_SESSION['user_id'];
$student_name = $_SESSION['name'];

$pdf = new PDF();
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(50, 50, 50);
$pdf->Cell(190, 10, 'Student Profile: ' . $student_name, 0, 1, 'L');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(190, 5, 'Generated on: ' . date('d M Y, h:i A'), 0, 1, 'L');
$pdf->Ln(10);

// Fetching Student Data from database
$metrics = $pdo->prepare("SELECT sg.group_name, sg.subject, gm.group_role, sm.system_score, sm.adjusted_score, sm.instructor_comment 
    FROM group_members gm 
    JOIN study_groups sg ON gm.group_id = sg.group_id 
    LEFT JOIN student_metrics sm ON sm.student_id = gm.student_id AND sm.group_id = sg.group_id 
    WHERE gm.student_id = ? AND sg.status = 'active'");
$metrics->execute([$student_id]);

if ($metrics->rowCount() == 0) {
    $pdf->SetFont('Arial', 'I', 12);
    $pdf->Cell(190, 10, 'You are not part of any active groups yet to generate metrics.', 0, 1, 'C');
} else {
    while ($row = $metrics->fetch()) {
        $final = $row['adjusted_score'] !== null ? $row['adjusted_score'] : $row['system_score'];
        
        // Group Header Box
        $pdf->SetFillColor(243, 244, 246); // Light gray
        $pdf->SetDrawColor(200, 200, 200);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(190, 10, ' Group: ' . $row['group_name'] . ' (' . $row['subject'] . ')', 1, 1, 'L', true);
        
        // Metrics Row
        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(95, 10, ' Assigned Role: ' . strtoupper($row['group_role']), 1, 0);
        $pdf->Cell(95, 10, ' System Auto Score: ' . number_format((float)$row['system_score'], 1) . '%', 1, 1);
        
        // Final Score Box (Highlighted)
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->SetFillColor(220, 252, 231); // Light Green background
        $pdf->Cell(190, 10, ' FINAL EVALUATION SCORE: ' . number_format((float)$final, 1) . '%', 1, 1, 'L', true);

        // Instructor Comment (if any)
        if ($row['instructor_comment']) {
            $pdf->SetFont('Arial', 'I', 10);
            $pdf->SetTextColor(100, 100, 100);
            $pdf->MultiCell(190, 8, ' Instructor Note: ' . $row['instructor_comment'], 1, 'L');
            $pdf->SetTextColor(50, 50, 50); // Reset text color
        }
        $pdf->Ln(8); // Space between groups
    }
}

// Automatically force download
$pdf->Output('I', 'My_Report_'.$student_name.'.pdf');
?>