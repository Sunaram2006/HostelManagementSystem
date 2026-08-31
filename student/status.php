<?php
session_start();
require_once '../config/db.php'; // Using your port 3307 connection
$page_title = "Application Status";
require_once '../includes/header.php';

$status_data = null;
$message = '';
$message_type = '';

// Check if they were just redirected here after a successful registration
if (isset($_SESSION['success_message'])) {
    $message = $_SESSION['success_message'];
    $message_type = "success";
    unset($_SESSION['success_message']); // Clear it so it doesn't show again on refresh
}

// Process the form to check status
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $roll_number = trim(htmlspecialchars($_POST['roll_number']));
    $dob = trim($_POST['dob']);

    try {
        // 1. Verify identity first against the college records
        $stmt = $pdo->prepare("SELECT * FROM college_students WHERE roll_number = ? AND dob = ? LIMIT 1");
        $stmt->execute([$roll_number, $dob]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($student) {
            // 2. Identity verified! Now fetch their hostel application status and join the assigned room data
            $status_stmt = $pdo->prepare("
                SELECT hr.status, hr.applied_at, r.room_number, h.hostel_name 
                FROM hostel_registrations hr
                LEFT JOIN rooms r ON hr.room_id = r.id
                LEFT JOIN hostels h ON r.hostel_id = h.id
                WHERE hr.student_roll_number = ? LIMIT 1
            ");
            $status_stmt->execute([$roll_number]);
            $status_data = $status_stmt->fetch(PDO::FETCH_ASSOC);

            if (!$status_data) {
                $message = "Identity verified, but we couldn't find a hostel application for this Roll Number. Please apply first.";
                $message_type = "warning";
            }
        } else {
            $message = "Invalid Roll Number or Date of Birth. Please check your credentials.";
            $message_type = "danger";
        }
    } catch (PDOException $e) {
        $message = "A system error occurred. Please try again later.";
        $message_type = "danger";
    }
}
?>

<div class="row justify-content-center mt-4 mb-5">
    <div class="col-md-8 col-lg-6">
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!$status_data): ?>
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h5 class="mb-0">Check Hostel Allocation Status</h5>
                </div>
                <div class="card-body p-4">
                    <form action="status.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">College Roll Number</label>
                            <input type="text" class="form-control" name="roll_number" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Date of Birth</label>
                            <input type="date" class="form-control" name="dob" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Check Status</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            
            <div class="card shadow border-0">
                <div class="card-header text-center py-3 
                    <?php 
                        if($status_data['status'] == 'approved') echo 'bg-success text-white';
                        elseif($status_data['status'] == 'rejected') echo 'bg-danger text-white';
                        else echo 'bg-warning text-dark'; 
                    ?>">
                    <h4 class="mb-0 text-uppercase fw-bold">Application <?php echo htmlspecialchars($status_data['status']); ?></h4>
                </div>
                <div class="card-body p-4 text-center">
                    
                    <p class="text-muted mb-4">Application submitted on: <?php echo date('d M Y', strtotime($status_data['applied_at'])); ?></p>

                    <?php if ($status_data['status'] == 'pending'): ?>
                        <div class="alert alert-warning">
                            Your application is currently being reviewed by the Warden. Please check back later for your room assignment.
                        </div>
                        
                    <?php elseif ($status_data['status'] == 'rejected'): ?>
                        <div class="alert alert-danger">
                            Unfortunately, your application for a hostel room has been rejected. Please contact the college administration for further details.
                        </div>
                        
                    <?php elseif ($status_data['status'] == 'approved'): ?>
                        <div class="alert alert-success">
                            Congratulations! Your hostel room has been officially assigned. Here are your details:
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-6 border-end">
                                <h6 class="text-muted text-uppercase mb-1">Hostel Name</h6>
                                <h4><?php echo htmlspecialchars($status_data['hostel_name']); ?></h4>
                            </div>
                            <div class="col-6">
                                <h6 class="text-muted text-uppercase mb-1">Room Number</h6>
                                <h4><?php echo htmlspecialchars($status_data['room_number']); ?></h4>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mt-4">
                        <a href="status.php" class="btn btn-outline-secondary">Back</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>