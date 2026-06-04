<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') { header("Location: login.php"); exit; }
$instructor_id = $_SESSION['user_id'];
$message = '';

// --- ACTIONS START (Same logic) --- //
if (isset($_POST['create_group'])) {
    $name = htmlspecialchars($_POST['group_name']); $subject = htmlspecialchars($_POST['subject']); $capacity = (int)$_POST['max_capacity'];
    $code = strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
    $pdo->prepare("INSERT INTO study_groups (group_name, subject, max_capacity, group_code, instructor_id) VALUES (?, ?, ?, ?, ?)")->execute([$name, $subject, $capacity, $code, $instructor_id]);
    $message = "<div class='alert alert-success shadow-sm'>Group Created! Code: <strong>$code</strong></div>";
}
if (isset($_POST['edit_group'])) {
    $pdo->prepare("UPDATE study_groups SET group_name = ?, max_capacity = ? WHERE group_id = ? AND instructor_id = ?")->execute([$_POST['edit_name'], $_POST['edit_cap'], $_POST['group_id'], $instructor_id]);
    $message = "<div class='alert alert-success shadow-sm'>Group details updated!</div>";
}
if (isset($_POST['archive_group'])) {
    $pdo->prepare("UPDATE study_groups SET status = 'archived' WHERE group_id = ?")->execute([$_POST['group_id']]);
}
if (isset($_POST['unarchive_group'])) {
    $pdo->prepare("UPDATE study_groups SET status = 'active' WHERE group_id = ?")->execute([$_POST['group_id']]);
}
if (isset($_POST['approve_req'])) {
    $rid = $_POST['req_id']; $gid = $_POST['group_id']; $sid = $_POST['student_id'];
    $cap = $pdo->prepare("SELECT max_capacity, (SELECT COUNT(*) FROM group_members WHERE group_id = ?) as cur FROM study_groups WHERE group_id = ?");
    $cap->execute([$gid, $gid]); $gdata = $cap->fetch();
    if($gdata['cur'] < $gdata['max_capacity']) {
        $pdo->prepare("INSERT IGNORE INTO group_members (group_id, student_id) VALUES (?, ?)")->execute([$gid, $sid]);
        $pdo->prepare("INSERT IGNORE INTO student_metrics (student_id, group_id) VALUES (?, ?)")->execute([$sid, $gid]);
        $pdo->prepare("UPDATE join_requests SET status = 'accepted' WHERE request_id = ?")->execute([$rid]);
        $message = "<div class='alert alert-success shadow-sm'>Student Approved!</div>";
    } else {
        $message = "<div class='alert alert-danger shadow-sm'>Cannot approve. Group is full!</div>";
    }
}
if (isset($_POST['reject_req'])) {
    $pdo->prepare("UPDATE join_requests SET status = 'rejected' WHERE request_id = ?")->execute([$_POST['req_id']]);
}
if (isset($_POST['remove_student'])) {
    $pdo->prepare("DELETE FROM group_members WHERE student_id = ? AND group_id = ?")->execute([$_POST['student_id'], $_POST['group_id']]);
    $pdo->prepare("DELETE FROM student_metrics WHERE student_id = ? AND group_id = ?")->execute([$_POST['student_id'], $_POST['group_id']]);
    $message = "<div class='alert alert-warning shadow-sm'>Student removed from group.</div>";
}
if (isset($_POST['make_admin'])) {
    $gid = $_POST['group_id']; $sid = $_POST['student_id'];
    $pdo->prepare("UPDATE group_members SET group_role = 'member' WHERE group_id = ?")->execute([$gid]);
    $pdo->prepare("UPDATE group_members SET group_role = 'group_admin' WHERE group_id = ? AND student_id = ?")->execute([$gid, $sid]);
    $message = "<div class='alert alert-success shadow-sm'>Admin rights assigned to student!</div>";
}
if (isset($_POST['adjust_score'])) {
    $pdo->prepare("UPDATE student_metrics SET adjusted_score = ?, instructor_comment = ? WHERE student_id = ? AND group_id = ?")->execute([$_POST['new_score'], $_POST['comment'], $_POST['student_id'], $_POST['group_id']]);
    $message = "<div class='alert alert-success shadow-sm'>Score manually adjusted!</div>";
}
// --- ACTIONS END --- //

$active_groups = $pdo->prepare("SELECT sg.*, (SELECT COUNT(*) FROM group_members WHERE group_id = sg.group_id) as members FROM study_groups sg WHERE instructor_id = ? AND status = 'active'"); $active_groups->execute([$instructor_id]);
$archived_groups = $pdo->prepare("SELECT sg.*, (SELECT COUNT(*) FROM group_members WHERE group_id = sg.group_id) as members FROM study_groups sg WHERE instructor_id = ? AND status = 'archived'"); $archived_groups->execute([$instructor_id]);
$requests = $pdo->prepare("SELECT jr.*, u.name, sg.group_name FROM join_requests jr JOIN users u ON jr.student_id = u.id JOIN study_groups sg ON jr.group_id = sg.group_id WHERE sg.instructor_id = ? AND jr.status = 'pending'"); $requests->execute([$instructor_id]);
$metrics = $pdo->prepare("SELECT u.name, u.id as sid, sg.group_name, sg.group_id as gid, gm.group_role, sm.system_score, sm.adjusted_score FROM group_members gm JOIN users u ON gm.student_id = u.id JOIN study_groups sg ON gm.group_id = sg.group_id LEFT JOIN student_metrics sm ON u.id = sm.student_id AND sg.group_id = sm.group_id WHERE sg.instructor_id = ? AND sg.status = 'active'"); $metrics->execute([$instructor_id]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Instructor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { background-color: #f3f4f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; } </style>
</head>
<body class="p-3 p-md-4">
    <div class="container-fluid p-0">
        <div class="d-flex flex-column flex-md-row justify-content-between mb-4 align-items-center gap-3">
            <h2 class="fw-bold text-primary mb-0 text-center text-md-start">Instructor Dashboard</h2>
            <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-md-auto">
                <a href="export_pdf.php" target="_blank" class="btn btn-primary shadow-sm w-100 w-sm-auto">Full Class Report</a>
                <a href="logout.php" class="btn btn-dark shadow-sm w-100 w-sm-auto">Logout</a>
            </div>
        </div>
        <?= $message ?>

        <div class="nav-wrapper" style="overflow-x: auto;">
            <ul class="nav nav-pills mb-4 p-2 bg-white rounded-3 shadow-sm flex-nowrap" role="tablist" style="min-width: max-content;">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold" data-bs-toggle="pill" data-bs-target="#activeG" type="button" role="tab">Active Groups</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#reqs" type="button" role="tab">Join Requests <span class="badge bg-danger rounded-pill"><?= $requests->rowCount() ?></span></button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#students" type="button" role="tab">Students & Reports</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold text-secondary" data-bs-toggle="pill" data-bs-target="#archiveG" type="button" role="tab">Archived</button>
                </li>
            </ul>
        </div>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="activeG" role="tabpanel">
                <div class="row g-4">
                    <div class="col-12 col-lg-4">
                        <div class="card p-3 p-md-4 shadow-sm border-0 rounded-4">
                            <h5 class="fw-bold text-primary mb-3">Create Group</h5>
                            <form method="POST">
                                <input type="text" name="group_name" class="form-control mb-3 bg-light" placeholder="Group Name" required>
                                <input type="text" name="subject" class="form-control mb-3 bg-light" placeholder="Subject" required>
                                <input type="number" name="max_capacity" class="form-control mb-3 bg-light" placeholder="Max Capacity" required>
                                <button type="submit" name="create_group" class="btn btn-primary w-100 fw-bold">Create New Group</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-12 col-lg-8">
                        <div class="card p-3 p-md-4 shadow-sm border-0 rounded-4">
                            <h5 class="fw-bold mb-3">Manage Groups</h5>
                            <div class="table-responsive">
                                <table class="table align-middle table-hover text-nowrap">
                                    <thead class="table-light"><tr><th>Name</th><th>Code</th><th>Capacity</th><th>Actions</th></tr></thead>
                                    <tbody>
                                        <?php while($g = $active_groups->fetch()): ?>
                                        <tr>
                                            <td class="fw-semibold"><?= $g['group_name'] ?></td>
                                            <td><span class="badge bg-light text-dark border p-2"><?= $g['group_code'] ?></span></td>
                                            <td><?= $g['members'] ?> / <?= $g['max_capacity'] ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-info text-white fw-semibold mb-1 mb-md-0" onclick="editGroup(<?= $g['group_id'] ?>, '<?= $g['group_name'] ?>', <?= $g['max_capacity'] ?>)">Edit</button>
                                                <form method="POST" class="d-inline"><input type="hidden" name="group_id" value="<?= $g['group_id'] ?>"><button type="submit" name="archive_group" class="btn btn-sm btn-warning fw-semibold mb-1 mb-md-0">Archive</button></form>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="reqs" role="tabpanel">
                <div class="card p-3 p-md-4 shadow-sm border-0 rounded-4">
                    <h5 class="fw-bold mb-3">Pending Approvals</h5>
                    <div class="table-responsive">
                        <table class="table table-hover text-nowrap">
                            <thead class="table-light"><tr><th>Student Name</th><th>Wants to Join</th><th>Request Date</th><th>Action</th></tr></thead>
                            <tbody>
                                <?php while($r = $requests->fetch()): ?>
                                <tr>
                                    <td class="fw-semibold"><?= $r['name'] ?></td><td><?= $r['group_name'] ?></td><td><?= date('d M Y', strtotime($r['request_date'])) ?></td>
                                    <td>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="req_id" value="<?= $r['request_id'] ?>"><input type="hidden" name="group_id" value="<?= $r['group_id'] ?>"><input type="hidden" name="student_id" value="<?= $r['student_id'] ?>">
                                            <button type="submit" name="approve_req" class="btn btn-sm btn-success fw-semibold me-1 mb-1">Approve</button>
                                            <button type="submit" name="reject_req" class="btn btn-sm btn-danger fw-semibold mb-1">Reject</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if($requests->rowCount() == 0): ?><tr><td colspan="4" class="text-center text-muted py-4">No pending requests right now.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="students" role="tabpanel">
                <div class="card p-3 p-md-4 shadow-sm border-0 rounded-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between mb-3 align-items-md-center gap-2">
                        <h5 class="fw-bold mb-0">Student Management</h5>
                        <input type="text" id="searchInput" class="form-control bg-light w-100 w-md-25" placeholder="Filter by Name..." onkeyup="filterTable()">
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle table-hover text-nowrap" id="studentTable">
                            <thead class="table-light"><tr><th>Student</th><th>Group</th><th>Role</th><th>Score</th><th>Management</th><th>Report</th></tr></thead>
                            <tbody>
                                <?php while($m = $metrics->fetch()): $fin = $m['adjusted_score'] !== null ? $m['adjusted_score'] : $m['system_score']; ?>
                                <tr>
                                    <td class="fw-semibold"><?= $m['name'] ?></td><td><?= $m['group_name'] ?></td>
                                    <td><span class="badge <?= $m['group_role']=='group_admin' ? 'bg-primary' : 'bg-secondary' ?>"><?= strtoupper($m['group_role']) ?></span></td>
                                    <td class="fw-bold text-<?= $m['adjusted_score'] !== null ? 'danger' : 'success' ?>"><?= number_format((float)$fin, 1) ?>%</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="student_id" value="<?= $m['sid'] ?>"><input type="hidden" name="group_id" value="<?= $m['gid'] ?>">
                                                <button type="submit" name="make_admin" class="btn btn-sm btn-outline-primary fw-semibold" <?= $m['group_role']=='group_admin'?'disabled':'' ?>>Make Admin</button>
                                                <button type="submit" name="remove_student" class="btn btn-sm btn-outline-danger fw-semibold" onclick="return confirm('Remove student?')">Kick</button>
                                            </form>
                                            <button class="btn btn-sm btn-warning fw-semibold" onclick="openReview(<?= $m['sid'] ?>, <?= $m['gid'] ?>)">Adjust Score</button>
                                        </div>
                                    </td>
                                    <td><a href="individual_report.php?sid=<?= $m['sid'] ?>&gid=<?= $m['gid'] ?>" target="_blank" class="btn btn-sm btn-success fw-semibold">Report</a></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="archiveG" role="tabpanel">
                <div class="card p-3 p-md-4 shadow-sm border-0 rounded-4 bg-light">
                    <h5 class="fw-bold text-muted mb-3">Archived Groups (View Only)</h5>
                    <div class="table-responsive">
                        <table class="table text-muted text-nowrap">
                            <thead><tr><th>Name</th><th>Capacity</th><th>Action</th></tr></thead>
                            <tbody>
                                <?php while($a = $archived_groups->fetch()): ?>
                                <tr>
                                    <td><?= $a['group_name'] ?></td><td><?= $a['members'] ?>/<?= $a['max_capacity'] ?></td>
                                    <td><form method="POST"><input type="hidden" name="group_id" value="<?= $a['group_id'] ?>"><button type="submit" name="unarchive_group" class="btn btn-sm btn-outline-success fw-semibold">Restore</button></form></td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if($archived_groups->rowCount() == 0): ?><tr><td colspan="3" class="text-center py-3">No archived groups.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal"><div class="modal-dialog modal-dialog-centered"><form class="modal-content border-0 shadow" method="POST">
        <div class="modal-header bg-light border-0"><h5 class="modal-title fw-bold">Edit Group Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body p-4">
            <input type="hidden" name="group_id" id="egid">
            <label class="form-label small fw-bold">Group Name</label>
            <input type="text" name="edit_name" id="ename" class="form-control bg-light mb-3" required>
            <label class="form-label small fw-bold">Max Capacity</label>
            <input type="number" name="edit_cap" id="ecap" class="form-control bg-light" required>
        </div>
        <div class="modal-footer border-0"><button type="submit" name="edit_group" class="btn btn-primary w-100 fw-bold">Save Updates</button></div>
    </form></div></div>

    <div class="modal fade" id="reviewModal"><div class="modal-dialog modal-dialog-centered"><form class="modal-content border-0 shadow" method="POST">
        <div class="modal-header bg-light border-0"><h5 class="modal-title fw-bold">Manual Score Adjustment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body p-4">
            <input type="hidden" name="student_id" id="revSid">
            <input type="hidden" name="group_id" id="revGid">
            <label class="form-label small fw-bold">New Score (%)</label>
            <input type="number" step="0.1" name="new_score" class="form-control bg-light mb-3" required>
            <label class="form-label small fw-bold">Instructor Justification</label>
            <textarea name="comment" class="form-control bg-light" rows="3" placeholder="Reason for changing score..." required></textarea>
        </div>
        <div class="modal-footer border-0"><button type="submit" name="adjust_score" class="btn btn-success w-100 fw-bold">Save Adjustment</button></div>
    </form></div></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editGroup(id, name, cap) { document.getElementById('egid').value=id; document.getElementById('ename').value=name; document.getElementById('ecap').value=cap; new bootstrap.Modal(document.getElementById('editModal')).show(); }
        function openReview(sid, gid) { document.getElementById('revSid').value=sid; document.getElementById('revGid').value=gid; new bootstrap.Modal(document.getElementById('reviewModal')).show(); }
        function filterTable() {
            let input = document.getElementById("searchInput").value.toUpperCase();
            let tr = document.getElementById("studentTable").getElementsByTagName("tr");
            for (let i = 1; i < tr.length; i++) {
                let txt = tr[i].textContent || tr[i].innerText;
                tr[i].style.display = txt.toUpperCase().indexOf(input) > -1 ? "" : "none";
            }
        }
    </script>
</body>
</html>