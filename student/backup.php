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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    /* Convert images to Base64 for DB storage */
    $student_photo  = base64_encode(file_get_contents($_FILES['student_photo']['tmp_name']));
    $guardian_photo = base64_encode(file_get_contents($_FILES['guardian_photo']['tmp_name']));
    $receipt        = base64_encode(file_get_contents($_FILES['fee_receipt']['tmp_name']));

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
        $student_photo,
        $guardian_photo,
        $receipt,
        $student_type,
        $guardian_type,
        $receipt_type
    ]);

    $pdo->prepare("UPDATE college_students SET is_claimed=1 WHERE roll_number=?")
        ->execute([$roll_number]);

    header("Location: status.php");
    exit();
}

require_once '../includes/header.php';
?>

<div class="container mt-4">
<div class="card shadow-lg border-0">
<div class="card-header bg-primary text-white">
<h3>Hostel Registration Form</h3>
</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<!-- STUDENT SECTION -->
<div class="row">
<div class="col-md-8">
<h5 class="text-primary">Student Details</h5>
<input class="form-control mb-2" value="Name: <?= $student['name'] ?>" readonly>
<input class="form-control mb-2" value="Roll Number: <?= $roll_number ?>" readonly>
<input class="form-control mb-2" value="Father Name: <?= $student['father_name'] ?>" readonly>
<input class="form-control mb-2" value="Mother Name: <?= $student['mother_name'] ?>" readonly>
<input class="form-control mb-2" value="Email: <?= $student['email'] ?>" readonly>
<input class="form-control mb-3" value="DOB: <?= $student['dob'] ?>" readonly>
</div>

<div class="col-md-4 text-center border rounded p-3">
<i class="bi bi-person-circle" style="font-size:80px"></i>
<p class="fw-bold">Upload Student Photo</p>
<input type="file" name="student_photo" class="form-control" required>
</div>
</div>

<hr>

<!-- CONTACT -->
<h5 class="text-primary">Contact Information</h5>
<input name="personal_phone" class="form-control mb-2" placeholder="Student Phone" required>
<input name="parent_phone" class="form-control mb-3" placeholder="Parent Phone" required>

<hr>

<!-- ADDRESS -->
<h5 class="text-primary">Address</h5>
<input name="country" class="form-control mb-2" placeholder="Country" required>
<input name="state" class="form-control mb-2" placeholder="State" required>
<input name="city" class="form-control mb-3" placeholder="City" required>
<textarea name="present_address" class="form-control mb-2" placeholder="Present Address" required></textarea>
<textarea name="permanent_address" class="form-control mb-3" placeholder="Permanent Address" required></textarea>

<hr>

<!-- GUARDIAN SECTION -->
<div class="row">
<div class="col-md-8">
<h5 class="text-primary">Local Guardian Details</h5>
<input name="guardian_name" class="form-control mb-2" placeholder="Guardian Name" required>
<input name="guardian_phone" class="form-control mb-2" placeholder="Guardian Phone" required>
<input name="guardian_aadhar" class="form-control mb-3" placeholder="Guardian Aadhaar" required>
</div>

<div class="col-md-4 text-center border rounded p-3">
<i class="bi bi-person-badge" style="font-size:80px"></i>
<p class="fw-bold">Upload Guardian Photo</p>
<input type="file" name="guardian_photo" class="form-control" required>
</div>
</div>

<hr>

<!-- STUDENT AADHAR -->
<h5 class="text-primary">Student Aadhaar</h5>
<input name="student_aadhar" class="form-control mb-3" placeholder="Student Aadhaar Number" required>

<hr>

<!-- RECEIPT -->
<h5 class="text-primary">Upload Hostel Fee Receipt</h5>
<input type="file" name="fee_receipt" class="form-control mb-4" required>

<button class="btn btn-primary w-100 btn-lg fw-bold">Submit Application</button>

</form>

</div>
</div>
</div>

<?php require_once '../includes/footer.php'; ?>