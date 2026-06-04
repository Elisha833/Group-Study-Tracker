<?php
session_start();
require 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = strtolower($_POST['role']);

    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 5) {
        $error = "Password must be at least 5 characters long.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "Email is already registered. Please log in.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            if ($insert->execute([$name, $email, $hashed_password, $role])) {
                $success = "Account created successfully! You can now log in.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Sign Up - Study Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F3F4F6; }
        .auth-card { background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); max-width: 550px; width: 100%; border: 1px solid #f9fafb; }
        .form-control, .form-select { border-radius: 10px; padding: 12px 15px; background-color: #f9fafb; border: 1px solid #e5e7eb; transition: all 0.2s; }
        .form-control:focus, .form-select:focus { background-color: #fff; border-color: #10b981; box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); }
        .btn-success { background-color: #10b981; border: none; border-radius: 10px; padding: 12px; font-weight: 600; transition: all 0.3s ease; }
        .btn-success:hover { background-color: #059669; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3); }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 px-3 py-5">
    
    <div class="auth-card p-4 p-md-5">
        <h3 class="fw-bold text-center mb-1">Create Account</h3>
        <p class="text-muted text-center mb-4 small">Join the Group Study Tracker platform</p>
        
        <?php if($error): ?><div class="alert alert-danger py-2 small fw-semibold rounded-3"><?php echo $error; ?></div><?php endif; ?>
        <?php if($success): ?><div class="alert alert-success py-2 small fw-semibold rounded-3"><?php echo $success; ?></div><?php endif; ?>

        <form method="POST">
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label class="form-label text-muted small fw-bold mb-1">Full Name</label>
                    <input type="text" class="form-control form-control-lg fs-6" name="name" placeholder="John Doe" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label text-muted small fw-bold mb-1">Role</label>
                    <select class="form-select form-select-lg fs-6" name="role" required>
                        <option value="" disabled selected>Select role</option>
                        <option value="student">Student</option>
                        <option value="instructor">Instructor</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label text-muted small fw-bold mb-1">Email Address</label>
                <input type="email" class="form-control form-control-lg fs-6" name="email" placeholder="name@domain.com" required>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <label class="form-label text-muted small fw-bold mb-1">Password</label>
                    <input type="password" class="form-control form-control-lg fs-6" name="password" placeholder="••••••••" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label text-muted small fw-bold mb-1">Confirm Password</label>
                    <input type="password" class="form-control form-control-lg fs-6" name="confirm_password" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100 fs-6">Register Now</button>
        </form>
        <div class="text-center mt-4">
            <a href="login.php" class="text-decoration-none text-success fw-semibold small">Already have an account? Log in</a>
        </div>
    </div>

</body>
</html>