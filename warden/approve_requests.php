<?php
require_once '../core/warden_auth.php';
$page_title = "Pending Approvals";
require_once '../config/db.php'; // Uses your 3307 port setup
require_once '../includes/header.php';

// Fetch all pending registrations and join with college_students to get gender
$sql = "SELECT hr.*, cs.gender 
        FROM hostel_registrations hr
        JOIN college_students cs ON hr.student_roll_number = cs.roll_number
        WHERE hr.status = 'pending'
        ORDER BY hr.applied_at ASC";
$stmt = $pdo->query($sql);
$pending_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h2>Pending Hostel Applications</h2>
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (count($pending_requests) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Roll Number</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Aadhar</th>
                            <th>Applied On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_requests as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['student_roll_number']); ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($row['gender']); ?></span></td>
                                <td><?php echo htmlspecialchars($row['aadhar_number']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['applied_at'])); ?></td>
                                <td>
                                    <a href="review_application.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Review & Assign Room</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-center text-muted my-4">No pending applications at the moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>