<?php
session_start();

// If already logged in, send them straight to the dashboard
if (isset($_SESSION['student_roll'])) {
    header("Location: ../student/dashboard.php");
    exit();
}

require_once '../config/db.php'; // Uses your port 3307 connection
$page_title = "Boarder Login";
require_once '../includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $roll_number = trim(htmlspecialchars($_POST['roll_number']));
    $dob = trim($_POST['dob']);

    try {
        // Query to check if they are an officially approved boarder
        $stmt = $pdo->prepare("
            SELECT hr.student_roll_number, hr.status, cs.name 
            FROM hostel_registrations hr
            JOIN college_students cs ON hr.student_roll_number = cs.roll_number
            WHERE cs.roll_number = ? AND cs.dob = ? LIMIT 1
        ");
        $stmt->execute([$roll_number, $dob]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if ($user['status'] == 'approved') {
                // Secure Session Creation
                $_SESSION['student_roll'] = $user['student_roll_number'];
                $_SESSION['student_name'] = $user['name'];
                
                header("Location: ../student/dashboard.php");
                exit();
            } else {
                $error = "Your application is currently " . strtoupper($user['status']) . ". You can only log in once a room is assigned.";
            }
        } else {
            $error = "Invalid Roll Number or Date of Birth. Please try again.";
        }
    } catch (PDOException $e) {
        $error = "System error. Please try again later.";
    }
}
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-lg">
            <div class="card-header bg-primary text-white text-center py-4">
                <h4 class="mb-0 fw-bold">Student Boarder Login</h4>
            </div>
            <div class="card-body p-4">
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="alert alert-info border-0 bg-light text-center mb-4">
                    <small>Log in using your official College Roll Number and your Date of Birth.</small>
                </div>

                <form action="student_login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">College Roll Number</label>
                        <input type="text" class="form-control form-control-lg" name="roll_number" required placeholder="e.g. ITM001" autocomplete="off">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Date of Birth (Password)</label>
                        <input type="date" class="form-control form-control-lg" name="dob" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold">Access Dashboard</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>