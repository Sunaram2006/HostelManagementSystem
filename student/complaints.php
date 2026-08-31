<?php
require_once '../core/student_auth.php';
$page_title = "Raise a Request";
require_once '../config/db.php';
require_once '../includes/header.php';

$roll_number = $_SESSION['student_roll'];
$message = '';
$message_type = '';

// PRG PATTERN STEP 1
if (isset($_SESSION['action_message'])) {
    $message = $_SESSION['action_message'];
    $message_type = $_SESSION['action_type'];
    unset($_SESSION['action_message']);
    unset($_SESSION['action_type']);
}

// File Upload Helper Function
function uploadComplaintPhoto($file_input_name, $target_directory) {
    if (!is_dir($target_directory)) {
        mkdir($target_directory, 0777, true); 
    }
    if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == 0) {
        $extension = pathinfo($_FILES[$file_input_name]['name'], PATHINFO_EXTENSION);
        $new_filename = 'req_' . time() . '_' . rand(100, 999) . '.' . $extension;
        $target_path = $target_directory . $new_filename;
        if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $target_path)) {
            return $new_filename; 
        }
    }
    return null;
}

// Handle New Request Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category = $_POST['category'];
    if ($category === 'Others') {
        $category = trim(htmlspecialchars($_POST['custom_category']));
    }
    $description = trim(htmlspecialchars($_POST['description']));
    $photo_name = null;

    if (strlen($description) < 10) {
        $_SESSION['action_message'] = "Please provide a more detailed description of the problem.";
        $_SESSION['action_type'] = "warning";
    } else {
        try {
            if (!empty($_FILES['complaint_photo']['name'])) {
                $photo_name = uploadComplaintPhoto('complaint_photo', '../uploads/complaints/');
            }
            $stmt = $pdo->prepare("INSERT INTO complaints (student_roll_number, category, description, complaint_photo) VALUES (?, ?, ?, ?)");
            $stmt->execute([$roll_number, $category, $description, $photo_name]);
            
            $_SESSION['action_message'] = "Your request has been successfully submitted and will be reviewed shortly.";
            $_SESSION['action_type'] = "success";
        } catch (PDOException $e) {
            $_SESSION['action_message'] = "System Error: Could not submit the request. Please try again later.";
            $_SESSION['action_type'] = "danger";
        }
    }
    
    header("Location: complaints.php");
    exit();
}

// Fetch History WITH Warden Reply
$stmt = $pdo->prepare("SELECT * FROM complaints WHERE student_roll_number = ? ORDER BY created_at DESC");
$stmt->execute([$roll_number]);
$complaints_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        <div class="card shadow-sm border-0 position-sticky" style="top: 20px;">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0 fw-bold"><i class="bi bi-tools me-2"></i> Raise a Request</h5>
            </div>
            <div class="card-body">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="complaints.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Issue Category</label>
                        <select name="category" id="categorySelect" class="form-select border-dark" onchange="toggleCustomCategory()" required>
                            <option value="" disabled selected>Select a category...</option>
                            <option value="WiFi">WiFi / Internet</option>
                            <option value="Electricity">Electricity / Room Maintenance</option>
                            <option value="Mess">Mess / Food Quality</option>
                            <option value="Others">Others (Specify)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="customCategoryWrapper" style="display: none;">
                        <label class="form-label fw-bold text-muted small">Specify Issue Category</label>
                        <input type="text" name="custom_category" id="custom_category" class="form-control border-danger" placeholder="E.g., Pest Control, Water Supply">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Problem Description</label>
                        <textarea name="description" class="form-control border-dark" rows="4" required placeholder="Please describe your issue in detail..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Upload Photo <span class="text-muted fw-normal">(Optional)</span></label>
                        <input type="file" name="complaint_photo" class="form-control form-control-sm border-dark" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-danger w-100 fw-bold shadow-sm">Submit Request</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i> My Request History</h5>
            </div>
            <div class="card-body p-0">
                <?php if (count($complaints_history) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date & Category</th>
                                    <th>Issue Details & Updates</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($complaints_history as $row): ?>
                                    <tr>
                                        <td class="text-nowrap">
                                            <span class="d-block fw-bold mb-1"><?php echo date('d M Y', strtotime($row['created_at'])); ?></span>
                                            <span class="badge bg-secondary text-uppercase tracking-wide px-2 py-1"><?php echo htmlspecialchars($row['category']); ?></span>
                                        </td>
                                        
                                        <td style="max-width: 400px; padding-top: 15px; padding-bottom: 15px;">
                                            <div class="mb-2">
                                                <i class="bi bi-person-fill text-muted me-1"></i> 
                                                <span class="text-dark"><?php echo nl2br(htmlspecialchars($row['description'])); ?></span>
                                            </div>
                                            
                                            <?php if (!empty($row['warden_reply'])): ?>
                                                <div class="mt-3 p-3 bg-light border border-start border-4 border-primary rounded">
                                                    <strong class="d-block text-primary mb-1"><i class="bi bi-shield-check me-1"></i> Warden's Reply:</strong>
                                                    <span class="fst-italic text-dark"><?php echo nl2br(htmlspecialchars($row['warden_reply'])); ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        
                                        <td class="text-center">
                                            <?php if ($row['status'] == 'Pending'): ?>
                                                <span class="badge bg-warning text-dark px-3 py-2"><i class="bi bi-clock-history me-1"></i> Pending</span>
                                            <?php elseif ($row['status'] == 'In Progress'): ?>
                                                <span class="badge bg-info text-dark px-3 py-2"><i class="bi bi-tools me-1"></i> In Progress</span>
                                            <?php elseif ($row['status'] == 'Resolved'): ?>
                                                <span class="badge bg-success px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i> Resolved</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-inbox fs-1"></i>
                        <p class="mt-3 mb-0">You haven't submitted any requests yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function toggleCustomCategory() {
    var select = document.getElementById("categorySelect");
    var customWrapper = document.getElementById("customCategoryWrapper");
    var customInput = document.getElementById("custom_category");
    
    if (select.value === "Others") {
        customWrapper.style.display = "block";
        customInput.required = true;
    } else {
        customWrapper.style.display = "none";
        customInput.required = false;
        customInput.value = ""; 
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>