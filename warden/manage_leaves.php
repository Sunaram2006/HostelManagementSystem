<?php
require_once '../core/warden_auth.php'; // Security Lock!
$page_title = "Manage Leave Applications";
require_once '../config/db.php';
require_once '../includes/header.php';

$message = '';
$message_type = '';

// Handle Status Updates (Approve or Disapprove)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['leave_id'], $_POST['action'])) {
    $leave_id = $_POST['leave_id'];
    $action = $_POST['action']; // Expected: 'Approved' or 'Disapproved'

    // Security check
    if (in_array($action, ['Approved', 'Disapproved'])) {
        try {
            $stmt = $pdo->prepare("UPDATE leaves SET status = ? WHERE id = ?");
            $stmt->execute([$action, $leave_id]);
            $message = "Leave application #$leave_id has been successfully $action.";
            $message_type = $action == 'Approved' ? "success" : "warning";
        } catch (PDOException $e) {
            $message = "System Error: Could not update the leave application.";
            $message_type = "danger";
        }
    }
}

// Fetch all leaves and join with student, registration (for guardian phone), and room data
$sql = "
    SELECT l.id, l.start_date, l.end_date, l.description, l.status, l.applied_at,
           cs.name, cs.roll_number, 
           hr.guardian_phone, hr.local_guardian_name, 
           r.room_number, h.hostel_name
    FROM leaves l
    JOIN college_students cs ON l.student_roll_number = cs.roll_number
    JOIN hostel_registrations hr ON hr.student_roll_number = cs.roll_number
    LEFT JOIN rooms r ON hr.room_id = r.id
    LEFT JOIN hostels h ON r.hostel_id = h.id
    ORDER BY 
        CASE l.status 
            WHEN 'Pending' THEN 1 
            WHEN 'Approved' THEN 2 
            WHEN 'Disapproved' THEN 3 
        END, 
        l.applied_at ASC
";
$stmt = $pdo->query($sql);
$leave_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h2><i class="bi bi-calendar-check-fill me-2"></i> Leave Applications</h2>
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <?php if (count($leave_requests) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Applied On</th>
                            <th>Student & Location</th>
                            <th>Guardian Details</th>
                            <th>Leave Duration & Reason</th>
                            <th>Status & Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leave_requests as $row): ?>
                            <tr class="<?php echo ($row['status'] != 'Pending') ? 'table-light text-muted' : ''; ?>">
                                
                                <td class="text-nowrap">
                                    <small><?php echo date('d M Y', strtotime($row['applied_at'])); ?></small>
                                </td>
                                
                                <td>
                                    <strong><?php echo htmlspecialchars($row['name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['roll_number']); ?></small><br>
                                    <span class="badge bg-secondary mt-1"><?php echo htmlspecialchars($row['hostel_name']); ?> - Room <?php echo htmlspecialchars($row['room_number']); ?></span>
                                </td>
                                
                                <td>
                                    <strong><?php echo htmlspecialchars($row['local_guardian_name'] ?? 'N/A'); ?></strong><br>
                                    <small><i class="bi bi-telephone-fill"></i> <?php echo htmlspecialchars($row['guardian_phone'] ?? 'N/A'); ?></small>
                                </td>
                                
                                <td style="max-width: 250px;">
                                    <span class="text-danger fw-bold"><?php echo date('d M', strtotime($row['start_date'])); ?></span>
                                    <small class="text-muted mx-1">to</small>
                                    <span class="text-success fw-bold"><?php echo date('d M Y', strtotime($row['end_date'])); ?></span><br>
                                    <small class="d-block mt-1"><?php echo nl2br(htmlspecialchars($row['description'])); ?></small>
                                </td>
                                
                                <td style="min-width: 210px;">
                                    <?php if ($row['status'] == 'Pending'): ?>
                                        <form action="manage_leaves.php" method="POST" class="d-flex gap-2">
                                            <input type="hidden" name="leave_id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="action" value="Approved" class="btn btn-success btn-sm fw-bold w-100">Approve</button>
                                            <button type="submit" name="action" value="Disapproved" class="btn btn-danger btn-sm fw-bold w-100">Reject</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="badge <?php echo $row['status'] == 'Approved' ? 'bg-success' : 'bg-danger'; ?> fs-6">
                                            <?php echo $row['status']; ?>
                                        </span>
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
                <h5 class="mt-3">No Leave Applications</h5>
                <p class="mb-0">There are no pending leave requests from students at this time.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>