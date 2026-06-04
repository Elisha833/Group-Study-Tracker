<?php
session_start();
require 'db.php';
require('fpdf.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor' || !isset($_GET['sid']) || !isset($_GET['gid'])) { die("Invalid Request"); }

$sid = $_GET['sid']; $gid = $_GET['gid'];

$data = $pdo->prepare("SELECT u.name, u.email, sg.group_name, sg.subject, sm.* FROM users u JOIN student_metrics sm ON u.id = sm.student_id JOIN study_groups sg ON sm.group_id = sg.group_id WHERE u.id = ? AND sg.group_id = ?");
$data->execute([$sid, $gid]);
$info = $data->fetch();

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 22);
$pdf->SetTextColor(30, 64, 175);
$pdf->Cell(190, 15, 'Individual Student Profile', 0, 1, 'C');
$pdf->SetFont('Arial', 'I', 11);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(190, 5, 'Detailed Academic Analytics Report', 0, 1, 'C');
$pdf->Ln(15);

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(50, 10, 'Student Name:', 0, 0); $pdf->SetFont('Arial', '', 12); $pdf->Cell(100, 10, $info['name'], 0, 1);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(50, 10, 'Group Name:', 0, 0); $pdf->SetFont('Arial', '', 12); $pdf->Cell(100, 10, $info['group_name'] . ' (' . $info['subject'] . ')', 0, 1);
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 14);
$pdf->SetFillColor(200, 200, 200);
$pdf->Cell(190, 10, ' Performance Metrics', 1, 1, 'L', true);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(95, 10, ' System Auto Score:', 1, 0); $pdf->Cell(95, 10, number_format((float)$info['system_score'], 1) . '%', 1, 1, 'C');
$pdf->Cell(95, 10, ' Edits Made:', 1, 0); $pdf->Cell(95, 10, $info['edits_made'], 1, 1, 'C');
$pdf->Cell(95, 10, ' Peer Review Score:', 1, 0); $pdf->Cell(95, 10, $info['peer_score'] . ' / 5.0', 1, 1, 'C');

$final = $info['adjusted_score'] !== null ? $info['adjusted_score'] : $info['system_score'];
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(255, 243, 205); // Yellow warning color
$pdf->Cell(95, 10, ' FINAL ADJUSTED SCORE:', 1, 0, 'L', true); $pdf->Cell(95, 10, number_format((float)$final, 1) . '%', 1, 1, 'C', true);

if($info['instructor_comment']) {
    $pdf->Ln(10);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(190, 10, 'Instructor Notes / Justification:', 0, 1);
    $pdf->SetFont('Arial', 'I', 11);
    $pdf->MultiCell(190, 8, $info['instructor_comment'], 1, 'L');
}

$pdf->Output('I', 'Student_Profile_'.$info['name'].'.pdf');
?>