<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['verified_roll_number'])) {
    header("Location: verify.php");
    exit();
}

$roll_number = $_SESSION['verified_roll_number'];

$stmt = $pdo->prepare("SELECT * FROM college_students WHERE roll_number=?");
$stmt->execute([$roll_number]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}

/* Graceful Message Handling */
$message = '';
$message_type = '';

/* ==============================
   FILE UPLOAD HELPER FUNCTION
   ============================== */
function uploadImage($file_input_name, $target_directory) {
    // Bulletproof: Auto-create the directory if it doesn't exist
    if (!is_dir($target_directory)) {
        mkdir($target_directory, 0777, true); 
    }
    
    if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == 0) {
        $extension = pathinfo($_FILES[$file_input_name]['name'], PATHINFO_EXTENSION);
        // Create a unique filename (e.g., 1710768000_1234.jpg)
        $new_filename = time() . '_' . rand(1000, 9999) . '.' . $extension;
        $target_path = $target_directory . $new_filename;
        
        // Move from temporary memory to physical hard drive
        if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $target_path)) {
            return $new_filename; // Return just the string name!
        }
    }
    return null;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    /* ==============================
       PRE-VALIDATION SECTION
    ============================== */

    // Check duplicate Aadhaar
    $checkAadhar = $pdo->prepare("SELECT id FROM hostel_registrations WHERE aadhar_number=?");
    $checkAadhar->execute([$_POST['student_aadhar']]);

    if ($checkAadhar->rowCount() > 0) {
        $message = "This Aadhaar number is already registered in the hostel system. Each student can submit only one hostel application. If you have already applied, please check your application status.";
        $message_type = "danger";
    }

    // Check duplicate roll number (extra safety)
    elseif ($student['is_claimed'] == 1) {
        $message = "You have already completed hostel registration earlier. Duplicate submissions are not allowed.";
        $message_type = "danger";
    }

    // Validate file uploads are present
    elseif (
        empty($_FILES['student_photo']['tmp_name']) ||
        empty($_FILES['guardian_photo']['tmp_name']) ||
        empty($_FILES['fee_receipt']['tmp_name'])
    ) {
        $message = "All required documents must be uploaded (Student Photo, Guardian Photo, and Fee Receipt).";
        $message_type = "danger";
    }

    else {
        try {
            // Process the images using our helper function and get their new string filenames
            $student_photo_name  = uploadImage('student_photo', '../uploads/registrations/students/');
            $guardian_photo_name = uploadImage('guardian_photo', '../uploads/registrations/guardians/');
            $receipt_name        = uploadImage('fee_receipt', '../uploads/registrations/receipts/');

            // Ensure all 3 files successfully moved to the hard drive
            if ($student_photo_name && $guardian_photo_name && $receipt_name) {
                
                // Keep the MIME types just in case your old database schema still requires them
                $student_type  = $_FILES['student_photo']['type'];
                $guardian_type = $_FILES['guardian_photo']['type'];
                $receipt_type  = $_FILES['fee_receipt']['type'];

                $sql="INSERT INTO hostel_registrations 
                (student_roll_number,name,father_name,mother_name,email,dob,
                personal_phone,parent_phone,local_guardian_name,guardian_phone,local_guardian_aadhar,
                blood_group,aadhar_number,city,state,country,present_address,permanent_address,
                student_photo,guardian_photo,fee_receipt,
                student_photo_type,guardian_photo_type,receipt_type) 
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

                $stmt=$pdo->prepare($sql);
                $stmt->execute([
                    $roll_number,
                    $student['name'],
                    $student['father_name'],
                    $student['mother_name'],
                    $student['email'],
                    $student['dob'],
                    $_POST['personal_phone'],
                    $_POST['parent_phone'],
                    $_POST['guardian_name'],
                    $_POST['guardian_phone'],
                    $_POST['guardian_aadhar'],
                    $student['blood_group'],
                    $_POST['student_aadhar'],
                    $_POST['city'],
                    $_POST['state'],
                    $_POST['country'],
                    $_POST['present_address'],
                    $_POST['permanent_address'],
                    $student_photo_name,   // Now inserting string filename!
                    $guardian_photo_name,  // Now inserting string filename!
                    $receipt_name,         // Now inserting string filename!
                    $student_type,
                    $guardian_type,
                    $receipt_type
                ]);

                $pdo->prepare("UPDATE college_students SET is_claimed=1 WHERE roll_number=?")
                    ->execute([$roll_number]);

                header("Location: status.php");
                exit();
                
            } else {
                $message = "System Error: Could not save the uploaded files. Please check file permissions or try again.";
                $message_type = "danger";
            }

        } catch(PDOException $e) {
            $message = "A system error occurred while processing your application. Please verify your details and try again. If the issue persists, contact the hostel administration.";
            $message_type = "danger";
        }
    }
}

require_once '../includes/header.php';
?>

<div class="container mt-4 mb-5">
<div class="card shadow-lg border-0">
<div class="card-header bg-primary text-white">
<h3 class="mb-0"><i class="bi bi-file-earmark-person-fill me-2"></i> Hostel Registration Form</h3>
</div>

<div class="card-body p-4">

<?php if ($message): ?>
<div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
    <?php echo $message; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<div class="row mb-4">
    <div class="col-md-8">
        <h5 class="text-primary fw-bold border-bottom pb-2">Student Details</h5>
        <div class="row g-2">
            <div class="col-md-6"><label class="small text-muted fw-bold">Name</label><input class="form-control bg-light" value="<?= $student['name'] ?>" readonly></div>
            <div class="col-md-6"><label class="small text-muted fw-bold">Roll Number</label><input class="form-control bg-light" value="<?= $roll_number ?>" readonly></div>
            <div class="col-md-6"><label class="small text-muted fw-bold">Father Name</label><input class="form-control bg-light" value="<?= $student['father_name'] ?>" readonly></div>
            <div class="col-md-6"><label class="small text-muted fw-bold">Mother Name</label><input class="form-control bg-light" value="<?= $student['mother_name'] ?>" readonly></div>
            <div class="col-md-6"><label class="small text-muted fw-bold">Email</label><input class="form-control bg-light" value="<?= $student['email'] ?>" readonly></div>
            <div class="col-md-6"><label class="small text-muted fw-bold">DOB</label><input class="form-control bg-light" value="<?= $student['dob'] ?>" readonly></div>
        </div>
    </div>

    <div class="col-md-4 text-center border rounded p-3 bg-light">
        <i class="bi bi-person-bounding-box text-primary" style="font-size:4rem;"></i>
        <p class="fw-bold mb-2 mt-2">Upload Student Photo</p>
        <input type="file" name="student_photo" class="form-control form-control-sm border-primary" required accept="image/*">
    </div>
</div>

<h5 class="text-primary fw-bold border-bottom pb-2">Contact Information</h5>
<div class="row g-3 mb-4">
    <div class="col-md-6"><input type="tel" name="personal_phone" class="form-control" placeholder="Student Phone Number" required></div>
    <div class="col-md-6"><input type="tel" name="parent_phone" class="form-control" placeholder="Parent Phone Number" required></div>
</div>

<h5 class="text-primary fw-bold border-bottom pb-2">Address</h5>
<div class="row g-3 mb-4">
    <div class="col-md-4"><input name="country" class="form-control" placeholder="Country" required></div>
    <div class="col-md-4"><input name="state" class="form-control" placeholder="State" required></div>
    <div class="col-md-4"><input name="city" class="form-control" placeholder="City" required></div>
    <div class="col-md-6"><textarea name="present_address" class="form-control" rows="2" placeholder="Present Address" required></textarea></div>
    <div class="col-md-6"><textarea name="permanent_address" class="form-control" rows="2" placeholder="Permanent Address" required></textarea></div>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <h5 class="text-primary fw-bold border-bottom pb-2">Local Guardian Details</h5>
        <div class="row g-3">
            <div class="col-md-12"><input name="guardian_name" class="form-control" placeholder="Full Guardian Name" required></div>
            <div class="col-md-6"><input type="tel" name="guardian_phone" class="form-control" placeholder="Guardian Phone" required></div>
            <div class="col-md-6"><input name="guardian_aadhar" class="form-control" placeholder="Guardian Aadhaar Number" required></div>
        </div>
    </div>

    <div class="col-md-4 text-center border rounded p-3 bg-light">
        <i class="bi bi-person-vcard text-primary" style="font-size:4rem;"></i>
        <p class="fw-bold mb-2 mt-2">Upload Guardian Photo</p>
        <input type="file" name="guardian_photo" class="form-control form-control-sm border-primary" required accept="image/*">
    </div>
</div>

<h5 class="text-primary fw-bold border-bottom pb-2">Student Identity</h5>
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label class="form-label fw-bold">Student Aadhaar Number</label>
        <input name="student_aadhar" class="form-control border-dark" placeholder="XXXX-XXXX-XXXX" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-bold text-success">Upload Hostel Fee Receipt</label>
        <input type="file" name="fee_receipt" class="form-control border-success" required accept=".jpg,.jpeg,.png,.pdf">
    </div>
</div>

<button class="btn btn-primary w-100 btn-lg fw-bold mt-2 shadow-sm"><i class="bi bi-cloud-arrow-up-fill me-2"></i> Submit Final Application</button>

</form>

</div>
</div>
</div>

<?php require_once '../includes/footer.php'; ?>