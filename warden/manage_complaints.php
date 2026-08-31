<?php
require_once '../core/warden_auth.php';
$page_title = "Manage Requests";
require_once '../config/db.php';
require_once '../includes/header.php';

$message = '';
$message_type = '';

// PRG PATTERN STEP 1
if (isset($_SESSION['comp_msg'])) {
    $message = $_SESSION['comp_msg'];
    $message_type = $_SESSION['comp_type'];
    unset($_SESSION['comp_msg']);
    unset($_SESSION['comp_type']);
}

// Handle Single Complaint Update & Reply
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_single'])) {
    $complaint_id = $_POST['complaint_id'];
    $new_status = $_POST['new_status'];
    $warden_reply = trim($_POST['warden_reply']);
    
    // If reply is empty, set it to NULL for the database
    if ($warden_reply === '') $warden_reply = null;

    try {
        $stmt = $pdo->prepare("UPDATE complaints SET status = ?, warden_reply = ? WHERE id = ?");
        $stmt->execute([$new_status, $warden_reply, $complaint_id]);
        $_SESSION['comp_msg'] = "Request #$complaint_id has been successfully updated.";
        $_SESSION['comp_type'] = "success";
    } catch (PDOException $e) {
        $_SESSION['comp_msg'] = "System Error: Could not update the request.";
        $_SESSION['comp_type'] = "danger";
    }
    header("Location: manage_complaints.php");
    exit();
}

// Handle Bulk "Reply to All" for a specific Category
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reply_all_category'])) {
    $target_category = $_POST['target_category'];
    $bulk_reply = trim($_POST['bulk_reply']);

    try {
        // Appends the bulk reply to existing replies, or sets it if empty. 
        // We also automatically shift 'Pending' issues to 'In Progress' since the warden has acknowledged them.
        $stmt = $pdo->prepare("
            UPDATE complaints 
            SET warden_reply = ?, 
                status = CASE WHEN status = 'Pending' THEN 'In Progress' ELSE status END
            WHERE category = ? AND status != 'Resolved'
        ");
        $stmt->execute([$bulk_reply, $target_category]);
        
        $_SESSION['comp_msg'] = "Bulk reply sent to all active requests in the '$target_category' category.";
        $_SESSION['comp_type'] = "success";
    } catch (PDOException $e) {
        $_SESSION['comp_msg'] = "System Error: Could not send bulk reply.";
        $_SESSION['comp_type'] = "danger";
    }
    header("Location: manage_complaints.php");
    exit();
}

// Fetch all complaints
$sql = "
    SELECT c.id, c.category, c.description, c.complaint_photo, c.status, c.created_at, c.warden_reply,
           cs.name, cs.roll_number, hr.personal_phone, 
           r.room_number, h.hostel_name
    FROM complaints c
    JOIN college_students cs ON c.student_roll_number = cs.roll_number
    JOIN hostel_registrations hr ON hr.student_roll_number = cs.roll_number
    LEFT JOIN rooms r ON hr.room_id = r.id
    LEFT JOIN hostels h ON r.hostel_id = h.id
    ORDER BY 
        CASE c.status WHEN 'Pending' THEN 1 WHEN 'In Progress' THEN 2 WHEN 'Resolved' THEN 3 END, 
        c.created_at DESC
";
$stmt = $pdo->query($sql);
$complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group complaints by Category
$grouped_complaints = [];
foreach ($complaints as $c) {
    // Treat blank categories as 'Others' just in case of old data
    $cat = !empty($c['category']) ? $c['category'] : 'Others';
    $grouped_complaints[$cat][] = $c;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h2><i class="bi bi-inbox-fill me-2 text-danger"></i> Request Management</h2>
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show shadow-sm border-0">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (empty($grouped_complaints)): ?>
    <div class="p-5 text-center text-muted card shadow-sm border-0">
        <i class="bi bi-emoji-smile fs-1 d-block mb-3"></i>
        <h5 class="mt-3">All clear!</h5>
        <p class="mb-0">There are no requests registered at the moment.</p>
    </div>
<?php else: ?>

    <?php foreach ($grouped_complaints as $category_name => $items): ?>
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center p-3">
                <h5 class="mb-0 fw-bold text-uppercase">
                    <i class="bi bi-tags-fill me-2 text-danger"></i> Category: <?php echo htmlspecialchars($category_name); ?>
                    <span class="badge bg-light text-dark ms-2"><?php echo count($items); ?></span>
                </h5>
                
                <button type="button" class="btn btn-sm btn-danger fw-bold" data-bs-toggle="modal" data-bs-target="#bulkReplyModal_<?php echo md5($category_name); ?>">
                    <i class="bi bi-reply-all-fill me-1"></i> Reply to All Active
                </button>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID & Date</th>
                                <th>Student Details</th>
                                <th>Issue Details</th>
                                <th>Warden Reply</th>
                                <th>Status & Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $row): ?>
                                <tr class="<?php echo ($row['status'] == 'Resolved') ? 'table-light text-muted' : ''; ?>">
                                    
                                    <td class="text-nowrap">
                                        <strong>#<?php echo $row['id']; ?></strong><br>
                                        <small><?php echo date('d M Y', strtotime($row['created_at'])); ?></small>
                                    </td>
                                    
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['name']); ?></strong><br>
                                        <span class="badge bg-secondary"><?php echo htmlspecialchars($row['hostel_name']); ?> - Rm <?php echo htmlspecialchars($row['room_number']); ?></span><br>
                                        <small><i class="bi bi-telephone-fill"></i> <?php echo htmlspecialchars($row['personal_phone']); ?></small>
                                    </td>
                                    
                                    <td style="max-width: 250px;">
                                        <span class="small d-block text-dark"><?php echo nl2br(htmlspecialchars($row['description'])); ?></span>
                                        <?php if(!empty($row['complaint_photo'])): ?>
                                            <a href="../uploads/complaints/<?php echo htmlspecialchars($row['complaint_photo']); ?>" target="_blank" class="badge bg-primary text-decoration-none mt-2">
                                                <i class="bi bi-image me-1"></i> View Photo
                                            </a>
                                        <?php endif; ?>
                                    </td>

                                    <td style="max-width: 200px;">
                                        <?php if (!empty($row['warden_reply'])): ?>
                                            <div class="p-2 bg-light border rounded small fst-italic text-secondary">
                                                <i class="bi bi-chat-left-dots-fill me-1"></i> <?php echo nl2br(htmlspecialchars($row['warden_reply'])); ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">- No reply yet -</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td style="min-width: 150px;">
                                        <div class="mb-2">
                                            <?php if ($row['status'] == 'Pending'): ?>
                                                <span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Pending</span>
                                            <?php elseif ($row['status'] == 'In Progress'): ?>
                                                <span class="badge bg-info text-dark"><i class="bi bi-tools"></i> In Progress</span>
                                            <?php else: ?>
                                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Resolved</span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <button type="button" class="btn btn-sm btn-dark fw-bold w-100" data-bs-toggle="modal" data-bs-target="#updateModal_<?php echo $row['id']; ?>">
                                            <i class="bi bi-pencil-square me-1"></i> Update & Reply
                                        </button>
                                    </td>
                                </tr>

                                <div class="modal fade" id="updateModal_<?php echo $row['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow-lg">
                                            <div class="modal-header bg-dark text-white">
                                                <h5 class="modal-title fw-bold">Update Request #<?php echo $row['id']; ?></h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="manage_complaints.php" method="POST">
                                                <div class="modal-body p-4">
                                                    <input type="hidden" name="update_single" value="1">
                                                    <input type="hidden" name="complaint_id" value="<?php echo $row['id']; ?>">
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Change Status</label>
                                                        <select name="new_status" class="form-select border-dark">
                                                            <option value="Pending" <?php echo ($row['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                            <option value="In Progress" <?php echo ($row['status'] == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                                                            <option value="Resolved" <?php echo ($row['status'] == 'Resolved') ? 'selected' : ''; ?>>Resolved</option>
                                                        </select>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Send Reply to Student</label>
                                                        <textarea name="warden_reply" class="form-control" rows="4" placeholder="E.g., The electrician will visit your room at 4 PM today."><?php echo htmlspecialchars($row['warden_reply'] ?? ''); ?></textarea>
                                                        <small class="text-muted">This message will be visible on the student's dashboard.</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary fw-bold">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="modal fade" id="bulkReplyModal_<?php echo md5($category_name); ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content border-0 shadow-lg border-top border-danger border-4">
                    <div class="modal-header bg-white">
                        <h5 class="modal-title fw-bold text-danger"><i class="bi bi-broadcast me-2"></i> Broadcast Reply: <?php echo htmlspecialchars($category_name); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="manage_complaints.php" method="POST">
                        <div class="modal-body p-4">
                            <input type="hidden" name="reply_all_category" value="1">
                            <input type="hidden" name="target_category" value="<?php echo htmlspecialchars($category_name); ?>">
                            
                            <div class="alert alert-warning small border-0">
                                <i class="bi bi-info-circle-fill me-1"></i> This reply will be sent to <strong>all Pending and In Progress</strong> requests under the '<?php echo htmlspecialchars($category_name); ?>' category. Their status will automatically change to 'In Progress'.
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Broadcast Message</label>
                                <textarea name="bulk_reply" class="form-control" rows="4" required placeholder="E.g., We are aware of the campus-wide power cut. The generator will be active in 15 minutes."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger fw-bold"><i class="bi bi-send-fill me-1"></i> Send Bulk Reply</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>