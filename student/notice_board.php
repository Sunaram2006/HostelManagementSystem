<?php
require_once '../core/student_auth.php';
$page_title = "Notice Board";
require_once '../config/db.php';
require_once '../includes/header.php';

// Fetch all notices
$stmt = $pdo->query("SELECT * FROM notices ORDER BY created_at DESC");
$notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 rounded shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1"><i class="bi bi-megaphone-fill me-2"></i> Digital Notice Board</span>
        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
            <a href="../auth/student_logout.php" class="btn btn-danger btn-sm">Sign Out</a>
        </div>
    </div>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-10">
        
        <div class="alert alert-light border shadow-sm mb-4">
            <strong><i class="bi bi-info-circle-fill text-primary me-2"></i> Stay Updated:</strong> Check this board regularly for important announcements regarding fees, holidays, and hostel maintenance.
        </div>

        <?php if (count($notices) > 0): ?>
            <div class="row g-4">
                <?php foreach ($notices as $row): ?>
                    <div class="col-12">
                        <div class="card shadow-sm border-0 border-start border-primary border-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                                    <h4 class="card-title fw-bold text-dark mb-0"><?php echo htmlspecialchars($row['title']); ?></h4>
                                    <span class="badge bg-light text-muted border">
                                        <i class="bi bi-calendar-event me-1"></i> <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                                    </span>
                                </div>
                                
                                <p class="card-text fs-6 text-secondary" style="white-space: pre-wrap;"><?php echo htmlspecialchars($row['content']); ?></p>
                                
                                <div class="mt-4 pt-3 border-top text-muted small">
                                    <i class="bi bi-person-badge-fill me-1"></i> Issued by: <strong>Administration (<?php echo htmlspecialchars($row['posted_by']); ?>)</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card shadow-sm border-0 py-5 text-center bg-light">
                <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                <h4 class="mt-3 fw-bold text-secondary">You're all caught up!</h4>
                <p class="text-muted mb-0">There are no new announcements from the administration right now.</p>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>