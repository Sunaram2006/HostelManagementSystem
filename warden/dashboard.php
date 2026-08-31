<?php
require_once '../core/warden_auth.php'; // The security lock
$page_title = "Warden Dashboard";
require_once '../config/db.php';
require_once '../includes/header.php';

/* =========================================
   LIVE ANALYTICS: FETCH PENDING COUNTS
   ========================================= */
$pending_regs = 0;
$pending_complaints = 0;
$pending_leaves = 0;

// Bulletproof checks: If a table is missing, it won't crash the page, it will just show 0.
try {
    $pending_regs = $pdo->query("SELECT COUNT(*) FROM hostel_registrations WHERE status = 'Pending'")->fetchColumn();
} catch (Exception $e) {}

try {
    $pending_complaints = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Pending'")->fetchColumn();
} catch (Exception $e) {}

try {
    // FIX: Changed 'leave_applications' to 'leaves' to match your exact database structure!
    $pending_leaves = $pdo->query("SELECT COUNT(*) FROM leaves WHERE status = 'Pending'")->fetchColumn();
} catch (Exception $e) {}
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
    <div>
        <h2 class="mb-0 fw-bold">Warden Dashboard</h2>
        <p class="text-muted mb-0">Welcome to the Administration Panel, <?php echo htmlspecialchars($_SESSION['warden_username']); ?>.</p>
    </div>
    <a href="../auth/logout.php" class="btn btn-danger fw-bold shadow-sm">Sign Out</a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-0 bg-light">
            <div class="card-body text-center p-4">
                <i class="bi bi-file-earmark-spreadsheet text-primary mb-3" style="font-size: 3rem;"></i>
                <h4 class="card-title text-primary fw-bold">Upload Student Data</h4>
                <p class="card-text text-muted mb-4">Import the official CSV file from the college administration to allow student registrations.</p>
                <a href="upload_students.php" class="btn btn-outline-primary w-100 fw-bold">Go to Upload</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-0 bg-light position-relative">
            <div class="card-body text-center p-4">
                
                <?php if ($pending_regs > 0): ?>
                    <span class="position-absolute top-0 end-0 mt-3 me-3 badge rounded-pill bg-success fs-6 shadow-sm">
                        <i class="bi bi-bell-fill me-1"></i> <?php echo $pending_regs; ?> New
                    </span>
                <?php endif; ?>

                <i class="bi bi-person-lines-fill text-success mb-3" style="font-size: 3rem;"></i>
                <h4 class="card-title text-success fw-bold">Approve Registrations</h4>
                <p class="card-text text-muted mb-4">Review pending hostel applications, verify documents, and assign rooms.</p>
                <a href="approve_requests.php" class="btn btn-outline-success w-100 fw-bold">Manage Requests</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-0 bg-light position-relative">
            <div class="card-body text-center p-4">
                
                <?php if ($pending_complaints > 0): ?>
                    <span class="position-absolute top-0 end-0 mt-3 me-3 badge rounded-pill bg-danger fs-6 shadow-sm shadow-sm">
                        <i class="bi bi-exclamation-circle-fill me-1"></i> <?php echo $pending_complaints; ?> Pending
                    </span>
                <?php endif; ?>

                <i class="bi bi-inbox-fill text-danger mb-3" style="font-size: 3rem;"></i>
                <h4 class="card-title text-danger fw-bold">Complaint Resolution</h4>
                <p class="card-text text-muted mb-4">View and update the status of student complaints regarding WiFi, Electricity, or Mess.</p>
                <a href="manage_complaints.php" class="btn btn-outline-danger w-100 fw-bold">Resolve Complaints</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-0 bg-light position-relative">
            <div class="card-body text-center p-4">
                
                <?php if ($pending_leaves > 0): ?>
                    <span class="position-absolute top-0 end-0 mt-3 me-3 badge rounded-pill bg-warning text-dark fs-6 shadow-sm">
                        <i class="bi bi-hourglass-split me-1"></i> <?php echo $pending_leaves; ?> Awaiting
                    </span>
                <?php endif; ?>

                <i class="bi bi-calendar-x-fill text-warning mb-3" style="font-size: 3rem;"></i>
                <h4 class="card-title text-warning fw-bold">Leave Applications</h4>
                <p class="card-text text-muted mb-4">Review, approve, or reject student requests to leave the hostel premises.</p>
                <a href="manage_leaves.php" class="btn btn-outline-warning text-dark w-100 fw-bold">Manage Leaves</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-0 bg-light">
            <div class="card-body text-center p-4">
                <i class="bi bi-megaphone-fill text-info mb-3" style="font-size: 3rem;"></i>
                <h4 class="card-title text-info fw-bold">Notice Board</h4>
                <p class="card-text text-muted mb-4">Broadcast important announcements, fee deadlines, and updates to all students.</p>
                <a href="manage_notices.php" class="btn btn-outline-info w-100 fw-bold text-dark">Manage Notices</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-0 bg-light">
            <div class="card-body text-center p-4">
                <i class="bi bi-receipt text-secondary mb-3" style="font-size: 3rem;"></i>
                <h4 class="card-title text-secondary fw-bold">Mess Billing</h4>
                <p class="card-text text-muted mb-4">Auto-calculate monthly mess bills based on student meal preferences and mark payments.</p>
                <a href="manage_bills.php" class="btn btn-outline-secondary w-100 fw-bold text-dark">Manage Mess Bills</a>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card shadow-sm h-100 border-0 bg-light">
            <div class="card-body text-center p-4">
                <i class="bi bi-door-open-fill text-dark mb-3" style="font-size: 3rem;"></i>
                <h4 class="card-title text-dark fw-bold">Room Management</h4>
                <p class="card-text text-muted mb-4">View a visual grid of the 250 rooms per hostel, track occupancy, and manually reallocate students.</p>
                <a href="manage_rooms.php" class="btn btn-outline-dark w-100 fw-bold">Manage Rooms</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>