<?php
// Must be the very first thing before any HTML is sent to the browser
session_start();

require_once '../config/db.php';
$page_title = "Student Verification";
require_once '../includes/header.php';

$message = '';
$message_type = '';

// Process the form when submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize user input to prevent basic XSS
    $roll_number = trim(htmlspecialchars($_POST['roll_number']));
    $dob = trim($_POST['dob']);

    try {
        // Prepare a secure query to find the student
        $stmt = $pdo->prepare("SELECT * FROM college_students WHERE roll_number = ? AND dob = ? LIMIT 1");
        $stmt->execute([$roll_number, $dob]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($student) {
            // Check if the student has already registered for the hostel
            if ($student['is_claimed'] == 1) {
                $message = "You have already registered for the hostel. Please check your status.";
                $message_type = "warning";
            } else {
                // Identity verified! Store the roll number in the secure server session
                $_SESSION['verified_roll_number'] = $student['roll_number'];
                $_SESSION['student_name'] = $student['name'];
                
                // Redirect securely to the registration form
                header("Location: register.php");
                exit(); // Always call exit() after a header redirect in PHP
            }
        } else {
            // Invalid credentials
            $message = "Verification failed. Invalid Roll Number or Date of Birth. Please ensure your details match the college records.";
            $message_type = "danger";
        }
    } catch (PDOException $e) {
        $message = "A system error occurred. Please try again later.";
        $message_type = "danger";
    }
}
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow border-0 rounded-lg">
            <div class="card-header bg-dark text-white text-center py-3">
                <h4 class="mb-0">Hostel Admission Verification</h4>
            </div>
            <div class="card-body p-4">
                
                <p class="text-muted text-center mb-4">Please verify your identity using your official college details to proceed with the hostel application.</p>

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="verify.php" method="POST">
                    <div class="mb-3">
                        <label for="roll_number" class="form-label fw-bold">College Roll Number</label>
                        <input type="text" class="form-control form-control-lg" id="roll_number" name="roll_number" placeholder="e.g., ITM25001" required autocomplete="off">
                    </div>
                    
                    <div class="mb-4">
                        <label for="dob" class="form-label fw-bold">Date of Birth</label>
                        <input type="date" class="form-control form-control-lg" id="dob" name="dob" required>
                        <div class="form-text">Must exactly match the college administration records.</div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 btn-lg">Verify Identity</button>
                </form>
                
            </div>
            <div class="card-footer text-center py-3 bg-light">
                <small class="text-muted">Already applied? <a href="status.php" class="text-decoration-none fw-bold">Check your status here</a></small>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>