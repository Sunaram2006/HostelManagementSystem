<?php
require_once '../core/student_auth.php';
$page_title = "Student Dashboard";
require_once '../config/db.php';
require_once '../includes/header.php';

$roll_number = $_SESSION['student_roll'];

// Fetch student details to personalize the dashboard
$stmt = $pdo->prepare("SELECT name FROM college_students WHERE roll_number = ?");
$stmt->execute([$roll_number]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
    <div>
        <h2 class="mb-0 fw-bold">Student Dashboard</h2>
        <p class="text-muted mb-0">Welcome back, <?php echo htmlspecialchars($student['name']); ?>.</p>
    </div>
    <a href="../auth/student_logout.php" class="btn btn-danger fw-bold shadow-sm">Sign Out</a>
</div>

<div class="row g-4">
    <div class="col-lg-4 col-md-6">
        <div class="card shadow-sm h-100 border-0 border-top border-primary border-4">
            <div class="card-body p-4 text-center">
                <i class="bi bi-person-badge-fill text-primary mb-3 d-block" style="font-size: 3rem;"></i>
                <h5 class="fw-bold">My Profile & Status</h5>
                <p class="text-muted small mb-4">View your current room allocation and registration status.</p>
                <a href="profile.php" class="btn btn-primary w-100 fw-bold">Check Status</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="card shadow-sm h-100 border-0 border-top border-info border-4">
            <div class="card-body p-4 text-center">
                <i class="bi bi-megaphone-fill text-info mb-3 d-block" style="font-size: 3rem;"></i>
                <h5 class="fw-bold">Notice Board</h5>
                <p class="text-muted small mb-4">Check the latest announcements and updates from the Warden.</p>
                <a href="notice_board.php" class="btn btn-info w-100 fw-bold text-white">View Notices</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="card shadow-sm h-100 border-0 border-top border-success border-4">
            <div class="card-body p-4 text-center">
                <i class="bi bi-egg-fried text-success mb-3 d-block" style="font-size: 3rem;"></i>
                <h5 class="fw-bold">Mess Preferences</h5>
                <p class="text-muted small mb-4">Lock in your daily meal choices for Breakfast, Lunch, and Dinner.</p>
                <a href="mess_preference.php" class="btn btn-success w-100 fw-bold">Manage Meals</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="card shadow-sm h-100 border-0 border-top border-secondary border-4">
            <div class="card-body p-4 text-center">
                <i class="bi bi-receipt-cutoff text-secondary mb-3 d-block" style="font-size: 3rem;"></i>
                <h5 class="fw-bold">Mess Bills & Dues</h5>
                <p class="text-muted small mb-4">View your monthly mess expenses and track pending payments.</p>
                <a href="mess_bill.php" class="btn btn-secondary w-100 fw-bold">View Mess Bill</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="card shadow-sm h-100 border-0 border-top border-danger border-4">
            <div class="card-body p-4 text-center">
                <i class="bi bi-tools text-danger mb-3 d-block" style="font-size: 3rem;"></i>
                <h5 class="fw-bold">Complain Box</h5>
                <p class="text-muted small mb-4">Report issues regarding electricity, WiFi, cleanliness, or room maintenance.</p>
                <a href="complaints.php" class="btn btn-danger w-100 fw-bold">File Complaint</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="card shadow-sm h-100 border-0 border-top border-warning border-4">
            <div class="card-body p-4 text-center">
                <i class="bi bi-calendar-x-fill text-warning mb-3 d-block" style="font-size: 3rem;"></i>
                <h5 class="fw-bold">Leave Application</h5>
                <p class="text-muted small mb-4">Apply for upcoming leaves and track approval status from the Warden.</p>
                <a href="leave_application.php" class="btn btn-warning text-dark w-100 fw-bold">Apply for Leave</a>
            </div>
        </div>
    </div>

</div>

<?php require_once '../includes/footer.php'; ?>