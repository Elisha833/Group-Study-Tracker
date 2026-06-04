<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') { header("Location: login.php"); exit; }
$student_id = $_SESSION['user_id'];
$message = '';

if (isset($_POST['join_group'])) {
    $code = strtoupper(trim($_POST['group_code']));
    $group = $pdo->prepare("SELECT group_id FROM study_groups WHERE group_code = ? AND status = 'active'"); $group->execute([$code]); $g = $group->fetch();
    
    if ($g) {
        $check_member = $pdo->prepare("SELECT * FROM group_members WHERE group_id = ? AND student_id = ?"); $check_member->execute([$g['group_id'], $student_id]);
        $check_req = $pdo->prepare("SELECT status FROM join_requests WHERE group_id = ? AND student_id = ?"); $check_req->execute([$g['group_id'], $student_id]);
        
        if ($check_member->rowCount() > 0) { $message = "<div class='alert alert-info shadow-sm'>You are already in this group.</div>"; }
        elseif ($check_req->rowCount() > 0) { $message = "<div class='alert alert-warning shadow-sm'>Your request is already pending instructor approval!</div>"; }
        else {
            $pdo->prepare("INSERT INTO join_requests (group_id, student_id) VALUES (?, ?)")->execute([$g['group_id'], $student_id]);
            $message = "<div class='alert alert-success shadow-sm'>Join Request Sent! Please wait for instructor approval.</div>";
        }
    } else { $message = "<div class='alert alert-danger shadow-sm'>Invalid or Archived Code.</div>"; }
}

if (isset($_POST['student_edit_group'])) {
    $pdo->prepare("UPDATE study_groups SET group_name = ?, max_capacity = ? WHERE group_id = ?")->execute([$_POST['edit_name'], $_POST['edit_cap'], $_POST['group_id']]);
    $message = "<div class='alert alert-success shadow-sm'>Group Details Updated by Admin Student!</div>";
}

$my_groups = $pdo->prepare("SELECT sg.*, gm.group_role FROM study_groups sg JOIN group_members gm ON sg.group_id = gm.group_id WHERE gm.student_id = ? AND sg.status = 'active'"); $my_groups->execute([$student_id]);
$pending_reqs = $pdo->prepare("SELECT sg.group_name FROM join_requests jr JOIN study_groups sg ON jr.group_id = sg.group_id WHERE jr.student_id = ? AND jr.status = 'pending'"); $pending_reqs->execute([$student_id]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Student Workspace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { background-color: #f3f4f6; font-family: 'Segoe UI', sans-serif; } </style>
</head>
<body class="p-3 p-md-4">
    <div class="container" style="max-width: 900px;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 bg-white p-3 p-md-4 rounded-4 shadow-sm gap-3">
            <h4 class="fw-bold text-primary mb-0 text-center text-md-start">Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h4>
            <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-md-auto">
                <a href="student_report.php" target="_blank" class="btn btn-success fw-bold shadow-sm w-100 w-sm-auto text-nowrap">My Report</a>
                <a href="logout.php" class="btn btn-dark shadow-sm fw-bold w-100 w-sm-auto">Logout</a>
            </div>
        </div>
        
        <?= $message ?>

        <div class="card p-4 shadow-sm border-0 rounded-4 mb-4 bg-primary text-white">
            <h5 class="fw-bold text-center text-md-start">Join via Code (Requires Approval)</h5>
            <form method="POST" class="d-flex flex-column flex-md-row gap-2 mt-3">
                <input type="text" name="group_code" class="form-control w-100" placeholder="Enter 6-Digit Code" required>
                <button type="submit" name="join_group" class="btn btn-light text-primary fw-bold w-100 w-md-auto text-nowrap">Send Request</button>
            </form>
        </div>

        <?php if($pending_reqs->rowCount() > 0): ?>
            <div class="alert alert-warning shadow-sm fw-semibold text-center text-md-start">⏳ You have <b><?= $pending_reqs->rowCount() ?></b> join request(s) pending instructor approval.</div>
        <?php endif; ?>

        <h5 class="fw-bold mb-3 text-center text-md-start">My Workspaces</h5>
        <div class="row g-4">
            <?php while ($row = $my_groups->fetch()): ?>
            <div class="col-12 col-md-6">
                <div class="card p-4 shadow-sm rounded-4 h-100 <?= $row['group_role']=='group_admin' ? 'border border-primary border-2' : 'border-0' ?>">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="fw-bold mb-0 text-break"><?= htmlspecialchars($row['group_name']) ?></h5>
                        <span class="badge bg-<?= $row['group_role']=='group_admin'?'primary':'secondary' ?> ms-2"><?= strtoupper($row['group_role']) ?></span>
                    </div>
                    <p class="text-muted small fw-semibold mb-3">Code: <?= $row['group_code'] ?> <br> Subject: <?= htmlspecialchars($row['subject']) ?></p>
                    
                    <?php if($row['group_role'] == 'group_admin'): ?>
                        <div class="mt-auto">
                            <hr>
                            <form method="POST">
                                <label class="small fw-bold text-primary mb-1">Admin Controls:</label>
                                <input type="hidden" name="group_id" value="<?= $row['group_id'] ?>">
                                <input type="text" name="edit_name" class="form-control bg-light form-control-sm mb-2" value="<?= htmlspecialchars($row['group_name']) ?>" required>
                                <input type="number" name="edit_cap" class="form-control bg-light form-control-sm mb-2" value="<?= $row['max_capacity'] ?>" required>
                                <button type="submit" name="student_edit_group" class="btn btn-sm btn-primary w-100 fw-bold">Save Changes</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
            <?php if($my_groups->rowCount() == 0): ?>
                <div class="col-12"><div class="alert alert-info border-0 shadow-sm text-center">You haven't joined any active workspaces yet. Enter a code above to request access!</div></div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>