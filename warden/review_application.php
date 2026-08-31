<?php
require_once '../core/warden_auth.php';
$page_title = "Review Application";
require_once '../config/db.php';
require_once '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: approve_requests.php");
    exit();
}

$registration_id = $_GET['id'];

/* ==========================================
   1. FETCH DETAILS FIRST 
   (We need the filenames before we process POST)
   ========================================== */
$stmt = $pdo->prepare("
    SELECT hr.*, cs.gender, cs.father_name, cs.mother_name, cs.email, cs.dob, cs.course
    FROM hostel_registrations hr
    JOIN college_students cs ON hr.student_roll_number = cs.roll_number
    WHERE hr.id=?
");
$stmt->execute([$registration_id]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$app) die("Application not found.");

/* ==========================================
   2. HANDLE APPROVE / REJECT
   ========================================== */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action == 'approve') {
        $room_id = $_POST['room_id'];
        $stmt = $pdo->prepare("UPDATE hostel_registrations SET status='approved', room_id=? WHERE id=?");
        $stmt->execute([$room_id, $registration_id]);
        
    } elseif ($action == 'reject') {
        
        // SMART CLEANUP: Delete physical files from server to save space!
        $file_student  = '../uploads/registrations/students/' . $app['student_photo'];
        $file_guardian = '../uploads/registrations/guardians/' . $app['guardian_photo'];
        $file_receipt  = '../uploads/registrations/receipts/' . $app['fee_receipt'];

        if (!empty($app['student_photo']) && file_exists($file_student)) @unlink($file_student);
        if (!empty($app['guardian_photo']) && file_exists($file_guardian)) @unlink($file_guardian);
        if (!empty($app['fee_receipt']) && file_exists($file_receipt)) @unlink($file_receipt);

        // Update registration status
        $stmt = $pdo->prepare("UPDATE hostel_registrations SET status='rejected' WHERE id=?");
        $stmt->execute([$registration_id]);
        
        // Unclaim the student so they can register again with correct files
        $pdo->prepare("UPDATE college_students SET is_claimed=0 WHERE roll_number=?")
            ->execute([$app['student_roll_number']]);
    }

    header("Location: approve_requests.php");
    exit();
}

/* ==========================================
   3. FETCH AVAILABLE ROOMS
   ========================================== */
$available_rooms_sql = "
    SELECT r.id as room_id, r.room_number, h.hostel_name, r.capacity,
    (SELECT COUNT(*) FROM hostel_registrations WHERE room_id=r.id AND status='approved') as current_occupants
    FROM rooms r
    JOIN hostels h ON r.hostel_id=h.id
    WHERE h.gender=?
    HAVING current_occupants < r.capacity
    ORDER BY h.id ASC, r.room_number ASC
";

$room_stmt = $pdo->prepare($available_rooms_sql);
$room_stmt->execute([$app['gender']]);
$available_rooms = $room_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row justify-content-center mb-5">
    <div class="col-lg-10">

        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Review Application: <?= htmlspecialchars($app['name']); ?></h4>
                <a href="approve_requests.php" class="btn btn-light btn-sm">← Back to Requests</a>
            </div>

            <div class="card-body">
                <h5 class="border-bottom pb-3">Complete Application Details</h5>

                <div class="row">
                    <div class="col-md-8">
                        <h5 class="text-primary">Basic Information</h5>
                        <p><strong>Roll Number:</strong> <?= htmlspecialchars($app['student_roll_number']); ?></p>
                        <p><strong>Course:</strong> <?= htmlspecialchars($app['course']); ?></p>
                        <p><strong>Gender:</strong> <?= htmlspecialchars($app['gender']); ?></p>
                        <p><strong>DOB:</strong> <?= htmlspecialchars($app['dob']); ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($app['email']); ?></p>
                        <p><strong>Father Name:</strong> <?= htmlspecialchars($app['father_name']); ?></p>
                        <p><strong>Mother Name:</strong> <?= htmlspecialchars($app['mother_name']); ?></p>

                        <hr>
                        <h5 class="text-primary">Contact</h5>
                        <p><strong>Student Phone:</strong> <?= htmlspecialchars($app['personal_phone']); ?></p>
                        <p><strong>Parent Phone:</strong> <?= htmlspecialchars($app['parent_phone']); ?></p>

                        <hr>
                        <h5 class="text-primary">Guardian Details</h5>
                        <p><strong>Name:</strong> <?= htmlspecialchars($app['local_guardian_name']); ?></p>
                        <p><strong>Phone:</strong> <?= htmlspecialchars($app['guardian_phone']); ?></p>
                        <p><strong>Aadhar:</strong> <?= htmlspecialchars($app['local_guardian_aadhar']); ?></p>

                        <hr>
                        <h5 class="text-primary">Address</h5>
                        <p><strong>City:</strong> <?= htmlspecialchars($app['city']); ?></p>
                        <p><strong>State:</strong> <?= htmlspecialchars($app['state']); ?></p>
                        <p><strong>Country:</strong> <?= htmlspecialchars($app['country']); ?></p>
                        <p><strong>Present Address:</strong><br><?= nl2br(htmlspecialchars($app['present_address'])); ?></p>
                        <p><strong>Permanent Address:</strong><br><?= nl2br(htmlspecialchars($app['permanent_address'])); ?></p>

                        <hr>
                        <p><strong>Student Aadhaar:</strong> <?= htmlspecialchars($app['aadhar_number']); ?></p>
                    </div>

                    <div class="col-md-4">
                        <div class="card mb-3 shadow-sm border-0 bg-light">
                            <div class="card-header text-center fw-bold bg-white">Student Photo</div>
                            <div class="card-body text-center p-2">
                                <img src="../uploads/registrations/students/<?= htmlspecialchars($app['student_photo']); ?>" class="img-fluid rounded border" alt="Student Photo">
                            </div>
                        </div>

                        <div class="card mb-3 shadow-sm border-0 bg-light">
                            <div class="card-header text-center fw-bold bg-white">Guardian Photo</div>
                            <div class="card-body text-center p-2">
                                <img src="../uploads/registrations/guardians/<?= htmlspecialchars($app['guardian_photo']); ?>" class="img-fluid rounded border" alt="Guardian Photo">
                            </div>
                        </div>

                        <div class="card mb-3 shadow-sm border-0 bg-light">
                            <div class="card-header text-center fw-bold bg-white">Fee Receipt</div>
                            <div class="card-body text-center p-2">
                                <?php 
                                    $receipt_ext = strtolower(pathinfo($app['fee_receipt'], PATHINFO_EXTENSION));
                                    if ($receipt_ext === 'pdf'): 
                                ?>
                                    <div class="py-4">
                                        <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size: 3rem;"></i><br>
                                        <a href="../uploads/registrations/receipts/<?= htmlspecialchars($app['fee_receipt']); ?>" target="_blank" class="btn btn-outline-danger mt-3 fw-bold">View PDF Receipt</a>
                                    </div>
                                <?php else: ?>
                                    <img src="../uploads/registrations/receipts/<?= htmlspecialchars($app['fee_receipt']); ?>" class="img-fluid rounded border" alt="Fee Receipt">
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <form method="POST" class="bg-light p-4 border rounded shadow-sm">
                    <h5 class="text-primary mb-3 fw-bold"><i class="bi bi-house-add-fill me-2"></i> Room Assignment</h5>

                    <?php if (count($available_rooms) > 0): ?>
                        <select name="room_id" class="form-select form-select-lg mb-4 border-primary" required>
                            <option value="" disabled selected>-- Select a Room to Assign --</option>
                            <?php foreach ($available_rooms as $room): ?>
                                <option value="<?= $room['room_id']; ?>">
                                    <?= htmlspecialchars($room['hostel_name']) . " - Room " . htmlspecialchars($room['room_number']); ?> 
                                    (Occupancy: <?= $room['current_occupants']; ?>/<?= $room['capacity']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div class="d-flex gap-3">
                            <button name="action" value="approve" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">Approve & Assign Room</button>
                            <button name="action" value="reject" class="btn btn-danger btn-lg w-100 fw-bold shadow-sm" onclick="return confirm('Are you sure? This will delete the application documents.');">Reject Application</button>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger shadow-sm border-0"><i class="bi bi-exclamation-triangle-fill me-2"></i> There are currently no rooms available in the assigned hostel type.</div>
                        <button name="action" value="reject" class="btn btn-danger w-100 fw-bold" onclick="return confirm('Are you sure?');">Reject Application</button>
                    <?php endif; ?>
                </form>

            </div>
        </div>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>