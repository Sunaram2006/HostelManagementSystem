<?php
require_once '../core/student_auth.php';
$page_title = "My Profile";
require_once '../config/db.php';
require_once '../includes/header.php';

$roll_number = $_SESSION['student_roll'];

// Fetch student details, along with their registration and room info if they have applied
$sql = "
    SELECT cs.*, 
           hr.student_photo, hr.status as reg_status, hr.personal_phone, hr.present_address,
           r.room_number, h.hostel_name
    FROM college_students cs
    LEFT JOIN hostel_registrations hr ON cs.roll_number = hr.student_roll_number
    LEFT JOIN rooms r ON hr.room_id = r.id
    LEFT JOIN hostels h ON r.hostel_id = h.id
    WHERE cs.roll_number = ?
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$roll_number]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$profile) {
    die("Profile not found.");
}

// BULLETPROOF FIX: Convert the database status to lowercase to avoid strict capitalization mismatches!
$current_status = strtolower(trim($profile['reg_status'] ?? 'none'));
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 rounded shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1"><i class="bi bi-person-badge me-2"></i> My Profile & Status</span>
        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
            <a href="../auth/student_logout.php" class="btn btn-danger btn-sm">Sign Out</a>
        </div>
    </div>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-10">
        
        <?php if ($current_status === 'approved'): ?>
            <div class="alert alert-success shadow-sm border-0 d-flex align-items-center mb-4 p-4">
                <i class="bi bi-check-circle-fill fs-1 me-4"></i>
                <div>
                    <h4 class="alert-heading fw-bold mb-1">Hostel Allocated!</h4>
                    <p class="mb-0 fs-5">You have been assigned to <strong><?php echo htmlspecialchars($profile['hostel_name']); ?></strong>, <strong>Room <?php echo htmlspecialchars($profile['room_number']); ?></strong>.</p>
                </div>
            </div>
        <?php elseif ($current_status === 'pending'): ?>
            <div class="alert alert-warning text-dark shadow-sm border-0 d-flex align-items-center mb-4 p-4">
                <i class="bi bi-hourglass-split fs-1 me-4"></i>
                <div>
                    <h4 class="alert-heading fw-bold mb-1">Application Pending</h4>
                    <p class="mb-0 fs-5">Your hostel registration is currently under review by the Warden.</p>
                </div>
            </div>
        <?php elseif ($current_status === 'rejected'): ?>
            <div class="alert alert-danger shadow-sm border-0 d-flex align-items-center mb-4 p-4">
                <i class="bi bi-x-circle-fill fs-1 me-4"></i>
                <div>
                    <h4 class="alert-heading fw-bold mb-1">Application Rejected</h4>
                    <p class="mb-0 fs-5">Your hostel registration was declined. Please contact the administration.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-secondary shadow-sm border-0 d-flex align-items-center mb-4 p-4">
                <i class="bi bi-info-circle-fill fs-1 me-4 text-muted"></i>
                <div>
                    <h4 class="alert-heading fw-bold mb-1 text-dark">Not Applied</h4>
                    <p class="mb-0 fs-5 text-muted">You have not submitted a hostel registration form yet.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-4 bg-light border-end text-center p-5">
                    
                    <?php if (!empty($profile['student_photo'])): ?>
                        <img src="../uploads/registrations/students/<?php echo htmlspecialchars($profile['student_photo']); ?>" 
                             class="img-fluid rounded-circle border border-4 border-primary shadow-sm mb-3" 
                             style="width: 180px; height: 180px; object-fit: cover;" alt="Profile Photo">
                    <?php else: ?>
                        <i class="bi bi-person-circle text-secondary mb-3 d-block" style="font-size: 8rem;"></i>
                    <?php endif; ?>
                    
                    <h4 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($profile['name']); ?></h4>
                    <p class="text-muted mb-4"><?php echo htmlspecialchars($profile['course']); ?></p>
                    
                    <a href="status.php" class="btn btn-outline-primary w-100 fw-bold rounded-pill">
                        <i class="bi bi-search me-1"></i> Verify Status Page
                    </a>
                </div>
                
                <div class="col-md-8 p-5">
                    <h5 class="text-primary fw-bold border-bottom pb-2 mb-4">Personal Details</h5>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted fw-bold">College Roll No:</div>
                        <div class="col-sm-8 fw-bold text-dark"><?php echo htmlspecialchars($profile['roll_number']); ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted fw-bold">Email Address:</div>
                        <div class="col-sm-8"><?php echo htmlspecialchars($profile['email']); ?></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted fw-bold">Date of Birth:</div>
                        <div class="col-sm-8"><?php echo date('d M Y', strtotime($profile['dob'])); ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted fw-bold">Blood Group:</div>
                        <div class="col-sm-8">
                            <span class="badge bg-danger"><?php echo htmlspecialchars($profile['blood_group']); ?></span>
                        </div>
                    </div>

                    <?php if (!empty($profile['personal_phone'])): ?>
                        <div class="row mb-3 mt-4 pt-3 border-top">
                            <div class="col-sm-4 text-muted fw-bold">Registered Phone:</div>
                            <div class="col-sm-8"><?php echo htmlspecialchars($profile['personal_phone']); ?></div>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>