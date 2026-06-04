<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Study Tracker - Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #1f2937;
        }
        
        /* Navbar Styling */
        .navbar-brand {
            font-weight: 800;
            color: #4f46e5 !important;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }
        
        /* Hero Section Styling */
        .hero-section {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            padding: 100px 0 120px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: 0;
            right: 0;
            height: 100px;
            background: #f8f9fa;
            transform: skewY(-3deg);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            font-weight: 300;
            opacity: 0.9;
            margin-bottom: 40px;
        }

        /* Buttons */
        .btn-custom-light {
            background-color: white;
            color: #4f46e5;
            font-weight: 700;
            padding: 14px 35px;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-custom-light:hover {
            background-color: #f3f4f6;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .btn-custom-outline {
            border: 2px solid rgba(255,255,255,0.7);
            color: white;
            font-weight: 600;
            padding: 12px 35px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-custom-outline:hover {
            background-color: white;
            color: #4f46e5;
            border-color: white;
        }

        /* Feature Cards */
        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(79, 70, 229, 0.1);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: #eff6ff;
            color: #4f46e5;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 25px;
        }

        .feature-card h4 {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .feature-card p {
            color: #6b7280;
            line-height: 1.6;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="bi bi-layers-fill me-2"></i> StudyTracker
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-3 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-dark" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary rounded-pill px-4 fw-semibold" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary rounded-pill px-4 fw-semibold" style="background:#4f46e5; border:none;" href="signup.php">Sign Up</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section text-center text-lg-start">
        <div class="container relative-z-index">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-bold shadow-sm">
                        <i class="bi bi-star-fill text-warning me-1"></i> The Ultimate Academic Tool
                    </span>
                    <h1 class="hero-title">Manage Group Studies Like a Pro.</h1>
                    <p class="hero-subtitle">
                        A powerful platform designed for universities to seamlessly track student participation, automate grading, and generate beautiful analytics reports.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                        <a href="signup.php" class="btn btn-custom-light text-decoration-none">Get Started for Free</a>
                        <a href="login.php" class="btn btn-custom-outline text-decoration-none">Login to Dashboard</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/web-development-3454628-2918517.png" alt="Dashboard Illustration" class="img-fluid" style="filter: drop-shadow(0px 20px 30px rgba(0,0,0,0.2)); max-width: 90%;">
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="container" style="margin-top: -20px; padding-bottom: 80px; position: relative; z-index: 10;">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color:#111827;">Why Choose StudyTracker?</h2>
            <p class="text-muted">Designed specifically to bridge the gap between Instructors and Students.</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h4>Instructor Control</h4>
                    <p>Take full control of your class. Approve join requests, make students group admins, kick members, and manually adjust system-generated scores.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h4>Student Workspaces</h4>
                    <p>Join exclusive workspaces using a secure 6-digit access code. Collaborate effectively and let the system track your individual participation score.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                    </div>
                    <h4>Automated Reports</h4>
                    <p>Forget manual grading. Generate beautiful, highly detailed PDF analytics for the entire class or download individual student performance profiles with one click.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white py-4 border-top mt-auto">
        <div class="container text-center">
            <p class="mb-0 text-muted small fw-semibold">
                &copy; <?= date('Y') ?> Group Study Tracker System. Designed for Academic Excellence.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>