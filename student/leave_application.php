<?php
require_once '../core/student_auth.php';
$page_title = "Leave Application";
require_once '../config/db.php';
require_once '../includes/header.php';

$roll_number = $_SESSION['student_roll'];
$message = '';
$message_type = '';

// PRG PATTERN STEP 1: Catch session messages
if (isset($_SESSION['leave_message'])) {
    $message = $_SESSION['leave_message'];
    $message_type = $_SESSION['leave_type'];
    unset($_SESSION['leave_message']);
    unset($_SESSION['leave_type']);
}

// Handle New Leave Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $description = trim(htmlspecialchars($_POST['description']));

    // Validation
    if (strtotime($end_date) < strtotime($start_date)) {
        $_SESSION['leave_message'] = "Error: Your return date cannot be before your departure date.";
        $_SESSION['leave_type'] = "danger";
    } elseif (strtotime($start_date) < strtotime(date('Y-m-d'))) {
        $_SESSION['leave_message'] = "Error: You cannot apply for leave in the past.";
        $_SESSION['leave_type'] = "danger";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO leaves (student_roll_number, start_date, end_date, description) VALUES (?, ?, ?, ?)");
            $stmt->execute([$roll_number, $start_date, $end_date, $description]);
            
            $_SESSION['leave_message'] = "Leave application submitted successfully. It is pending Warden approval.";
            $_SESSION['leave_type'] = "success";
        } catch (PDOException $e) {
            $_SESSION['leave_message'] = "System Error: Could not submit the application. Please try again later.";
            $_SESSION['leave_type'] = "danger";
        }
    }
    
    // PRG PATTERN STEP 2: Redirect to kill the POST data
    header("Location: leave_application.php");
    exit();
}

// Fetch Leave History
$stmt = $pdo->prepare("SELECT * FROM leaves WHERE student_roll_number = ? ORDER BY applied_at DESC");
$stmt->execute([$roll_number]);
$leave_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 rounded shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">HMS Portal</span>
        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
            <a href="../auth/student_logout.php" class="btn btn-danger btn-sm">Sign Out</a>
        </div>
    </div>
</nav>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0 fw-bold"><i class="bi bi-calendar-event me-2"></i> Apply for Leave</h5>
            </div>
            <div class="card-body">
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="leave_application.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Departure Date</label>
                        <input type="date" class="form-control" name="start_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Return Date</label>
                        <input type="date" class="form-control" name="end_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Reason for Leave</label>
                        <textarea name="description" class="form-control" rows="4" required placeholder="E.g., Going home for family function..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 fw-bold text-dark">Submit Application</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0 fw-bold">My Leave History</h5>
            </div>
            <div class="card-body p-0">
                <?php if (count($leave_history) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Applied On</th>
                                    <th>Duration</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($leave_history as $row): ?>
                                    <tr>
                                        <td><small class="text-muted"><?php echo date('d M Y', strtotime($row['applied_at'])); ?></small></td>
                                        <td>
                                            <span class="fw-bold"><?php echo date('d M Y', strtotime($row['start_date'])); ?></span><br>
                                            <small class="text-muted">to</small><br>
                                            <span class="fw-bold"><?php echo date('d M Y', strtotime($row['end_date'])); ?></span>
                                        </td>
                                        <td>
                                            <?php 
                                                $desc = htmlspecialchars($row['description']);
                                                echo (strlen($desc) > 40) ? substr($desc, 0, 40) . '...' : $desc; 
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 'Pending'): ?>
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            <?php elseif ($row['status'] == 'Approved'): ?>
                                                <span class="badge bg-success">Approved</span>
                                            <?php elseif ($row['status'] == 'Disapproved'): ?>
                                                <span class="badge bg-danger">Disapproved</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-calendar-x fs-1"></i>
                        <p class="mt-3 mb-0">You have no leave applications on record.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>