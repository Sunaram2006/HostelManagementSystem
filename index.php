<?php
$page_title = "Welcome | Hostel Management System";
// We don't need database connections here, just pure UI
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero-section {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 80px 0;
            border-bottom: 5px solid #ffc107;
        }
        .portal-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px;
        }
        .portal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="hero-section text-center shadow-sm">
        <div class="container">
            <i class="bi bi-building-check text-warning mb-3" style="font-size: 5rem;"></i>
            <h1 class="display-4 fw-bold mb-3">Hostel Management System</h1>
            <p class="lead mb-0">A unified platform for students, wardens, and mess managers.</p>
        </div>
    </div>

    <div class="container mt-5 pt-3">
        <div class="row justify-content-center g-4">
            
            <div class="col-md-4">
                <div class="card portal-card h-100 shadow-sm border-top border-primary border-5">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-mortarboard-fill text-primary mb-3" style="font-size: 4rem;"></i>
                        <h3 class="fw-bold">Student Portal</h3>
                        <p class="text-muted mb-4">Access your dashboard, submit complaints, apply for leaves, and lock in your daily mess preferences.</p>
                        <a href="auth/student_login.php" class="btn btn-primary btn-lg w-100 fw-bold rounded-pill">Student Login</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card portal-card h-100 shadow-sm border-top border-success border-5">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-person-plus-fill text-success mb-3" style="font-size: 4rem;"></i>
                        <h3 class="fw-bold">New Admission</h3>
                        <p class="text-muted mb-4">First time here? Register your details, upload your documents, and apply for hostel allocation.</p>
                        <a href="student/register.php" class="btn btn-success btn-lg w-100 fw-bold rounded-pill">Apply Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card portal-card h-100 shadow-sm border-top border-dark border-5">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-shield-lock-fill text-dark mb-3" style="font-size: 4rem;"></i>
                        <h3 class="fw-bold">Staff Portal</h3>
                        <p class="text-muted mb-4">Secure login for Wardens and Mess Managers to oversee operations, approvals, and menus.</p>
                        <a href="auth/login.php" class="btn btn-dark btn-lg w-100 fw-bold rounded-pill">Staff Login</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <footer class="text-center mt-5 py-4 text-muted">
        <div class="container border-top pt-3">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> Hostel Management System. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>