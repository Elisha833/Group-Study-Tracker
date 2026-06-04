<?php
session_start();
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $role = strtolower(trim($user['role'])); 
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $role;

            if ($role === 'instructor') {
                header("Location: instructor_dash.php");
            } else {
                header("Location: student_dash.php");
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login - Study Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F3F4F6; }
        .auth-card { background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); max-width: 420px; width: 100%; border: 1px solid #f9fafb; }
        .form-control { border-radius: 10px; padding: 12px 15px; background-color: #f9fafb; border: 1px solid #e5e7eb; transition: all 0.2s; }
        .form-control:focus { background-color: #fff; border-color: #4f46e5; box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }
        .btn-primary { background-color: #4f46e5; border: none; border-radius: 10px; padding: 12px; font-weight: 600; transition: all 0.3s ease; }
        .btn-primary:hover { background-color: #4338ca; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3); }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 px-3 py-5">
    
    <div class="auth-card p-4 p-md-5 text-center">
        <div class="mb-3 text-primary" style="font-size: 2.5rem; line-height: 1;">📚</div>
        <h3 class="fw-bold mb-2">Welcome Back</h3>
        <p class="text-muted mb-4 small">Log in to access your dashboard</p>

        <?php if($error): ?><div class="alert alert-danger py-2 rounded-3 text-start small fw-semibold"><i class="bi bi-exclamation-circle me-1"></i><?php echo $error; ?></div><?php endif; ?>

        <form method="POST" action="login.php" class="text-start">
            <div class="mb-3">
                <label class="form-label text-muted small fw-bold mb-1">Email Address</label>
                <input type="email" class="form-control form-control-lg fs-6" name="email" placeholder="name@university.edu" required>
            </div>
            <div class="mb-4">
                <label class="form-label text-muted small fw-bold mb-1">Password</label>
                <input type="password" class="form-control form-control-lg fs-6" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 fs-6">Sign In</button>
        </form>
        <div class="mt-4">
            <a href="signup.php" class="text-decoration-none text-primary fw-semibold small">Don't have an account? Sign up</a>
        </div>
    </div>

</body>
</html>