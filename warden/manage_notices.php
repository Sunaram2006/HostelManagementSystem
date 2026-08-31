<?php
require_once '../core/warden_auth.php'; // Security Lock
$page_title = "Manage Notices";
require_once '../config/db.php';
require_once '../includes/header.php';

$message = '';
$message_type = '';

// PRG PATTERN STEP 1
if (isset($_SESSION['notice_msg'])) {
    $message = $_SESSION['notice_msg'];
    $message_type = $_SESSION['notice_type'];
    unset($_SESSION['notice_msg']);
    unset($_SESSION['notice_type']);
}

$warden_name = $_SESSION['warden_username']; // The person posting it

// Handle Form Submissions (Add or Delete)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Action: Add Notice
    if (isset($_POST['add_notice'])) {
        $title = trim(htmlspecialchars($_POST['title']));
        $content = trim(htmlspecialchars($_POST['content']));

        try {
            $stmt = $pdo->prepare("INSERT INTO notices (title, content, posted_by) VALUES (?, ?, ?)");
            $stmt->execute([$title, $content, $warden_name]);
            
            $_SESSION['notice_msg'] = "Notice published successfully to all students!";
            $_SESSION['notice_type'] = "success";
        } catch (PDOException $e) {
            $_SESSION['notice_msg'] = "System Error: Could not publish the notice.";
            $_SESSION['notice_type'] = "danger";
        }
    }
    
    // Action: Delete Notice
    if (isset($_POST['delete_notice'])) {
        $notice_id = $_POST['notice_id'];
        try {
            $stmt = $pdo->prepare("DELETE FROM notices WHERE id = ?");
            $stmt->execute([$notice_id]);
            
            $_SESSION['notice_msg'] = "Notice deleted permanently.";
            $_SESSION['notice_type'] = "warning";
        } catch (PDOException $e) {
            $_SESSION['notice_msg'] = "System Error: Could not delete the notice.";
            $_SESSION['notice_type'] = "danger";
        }
    }

    // PRG PATTERN STEP 2: Redirect
    header("Location: manage_notices.php");
    exit();
}

// Fetch all notices
$stmt = $pdo->query("SELECT * FROM notices ORDER BY created_at DESC");
$notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h2><i class="bi bi-megaphone-fill me-2 text-primary"></i> Notice Board Management</h2>
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm border-0 border-top border-primary border-4">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">Publish New Notice</h5>
            </div>
            <div class="card-body">
                <form action="manage_notices.php" method="POST">
                    <input type="hidden" name="add_notice" value="1">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Announcement Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="E.g., Hostel Fee Deadline">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Message Content</label>
                        <textarea name="content" class="form-control" rows="6" required placeholder="Type your detailed message here..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="bi bi-send-fill me-2"></i> Broadcast to Students</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0 fw-bold">Active Announcements</h5>
            </div>
            <div class="card-body p-0">
                <?php if (count($notices) > 0): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($notices as $row): ?>
                            <li class="list-group-item p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="fw-bold text-primary mb-0"><?php echo htmlspecialchars($row['title']); ?></h5>
                                    
                                    <form action="manage_notices.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this notice?');">
                                        <input type="hidden" name="delete_notice" value="1">
                                        <input type="hidden" name="notice_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                                    </form>
                                </div>
                                
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-person-circle me-1"></i> Posted by <strong><?php echo htmlspecialchars($row['posted_by']); ?></strong> on <i class="bi bi-clock ms-2 me-1"></i> <?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?>
                                </p>
                                
                                <p class="mb-0" style="white-space: pre-wrap;"><?php echo htmlspecialchars($row['content']); ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-bell-slash fs-1"></i>
                        <p class="mt-3 mb-0">No active notices. The board is clear!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>