<?php
require_once '../core/warden_auth.php';
require_once '../config/db.php';
$page_title = "Upload Student Data";
require_once '../includes/header.php';

$message = '';
$message_type = '';
$recent_students = [];

// =========================
// HANDLE CSV UPLOAD
// =========================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['student_csv'])) {

    $file = $_FILES['student_csv'];
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if ($file_extension !== 'csv') {
        $message = "Error: Please upload a valid CSV file.";
        $message_type = "danger";
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $message = "Error: File upload failed.";
        $message_type = "danger";
    } else {

        $handle = fopen($file['tmp_name'], 'r');
        
        if ($handle !== false) {

            fgetcsv($handle); // skip header
            
            $success_count = 0;
            $error_count = 0;
            $uploaded_rolls = [];

            $sql = "INSERT INTO college_students 
                    (roll_number, name, father_name, mother_name, dob, gender, blood_group, email, course, admission_year) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE 
                    name = VALUES(name), 
                    father_name = VALUES(father_name), 
                    mother_name = VALUES(mother_name), 
                    dob = VALUES(dob), 
                    gender = VALUES(gender), 
                    blood_group = VALUES(blood_group), 
                    email = VALUES(email), 
                    course = VALUES(course), 
                    admission_year = VALUES(admission_year)";
                    
            $stmt = $pdo->prepare($sql);

            while (($data = fgetcsv($handle, 1000, ",")) !== false) {

                if (count($data) == 10) {

                    try {

                        // Strict DOB parser (fix verification issue)
                        $raw_date = trim($data[4]);
                        $formats = ['Y-m-d', 'd-m-Y', 'd/m/Y', 'm/d/Y'];
                        $mysql_dob = null;

                        foreach ($formats as $format) {
                            $dateObj = DateTime::createFromFormat($format, $raw_date);
                            if ($dateObj && $dateObj->format($format) === $raw_date) {
                                $mysql_dob = $dateObj->format('Y-m-d');
                                break;
                            }
                        }

                        if (!$mysql_dob) {
                            $error_count++;
                            continue;
                        }

                        $roll = trim($data[0]);

                        $stmt->execute([
                            $roll,
                            trim($data[1]),
                            trim($data[2]),
                            trim($data[3]),
                            $mysql_dob,
                            trim($data[5]),
                            trim($data[6]),
                            trim($data[7]),
                            trim($data[8]),
                            trim($data[9])
                        ]);

                        $uploaded_rolls[] = $roll;
                        $success_count++;

                    } catch (PDOException $e) {
                        $error_count++;
                    }
                } else {
                    $error_count++;
                }
            }

            fclose($handle);

            // Save latest uploaded roll numbers
            $_SESSION['recent_uploads'] = $uploaded_rolls;

            $message = "Upload complete! Successfully processed $success_count students. (Skipped: $error_count)";
            $message_type = $success_count > 0 ? "success" : "warning";
        }
    }
}


// =========================
// DISPLAY RECENT UPLOADS
// =========================
if (isset($_POST['display_recent']) && !empty($_SESSION['recent_uploads'])) {

    $placeholders = implode(',', array_fill(0, count($_SESSION['recent_uploads']), '?'));
    $sql_recent = "SELECT * FROM college_students 
                   WHERE roll_number IN ($placeholders)
                   ORDER BY id ASC";

    $stmt_recent = $pdo->prepare($sql_recent);
    $stmt_recent->execute($_SESSION['recent_uploads']);
    $recent_students = $stmt_recent->fetchAll(PDO::FETCH_ASSOC);
}
?>

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
    <li class="breadcrumb-item active">Upload Students</li>
  </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm mt-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Upload College Student Data (CSV)</h5>
            </div>
            <div class="card-body">
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- ORIGINAL INFO ALERT RESTORED -->
                <div class="alert alert-info">
                    <strong>Important:</strong> Your CSV file must have exactly these 10 columns in order, and the first row must be headers:<br>
                    <small><code>Roll Number | Name | Father Name | Mother Name | DOB | Gender | Blood Group | Email | Course | Admission Year</code></small>
                </div>

                <form action="upload_students.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label for="student_csv" class="form-label">Select CSV File</label>
                        <input class="form-control form-control-lg" type="file" id="student_csv" name="student_csv" accept=".csv" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 text-uppercase fw-bold">Process Upload</button>
                </form>

                <!-- DISPLAY BUTTON -->
                <form method="POST" class="mt-3">
                    <button type="submit" name="display_recent" class="btn btn-success w-100 text-uppercase fw-bold">
                        Display Recent Upload
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>


<!-- DISPLAY FULL DATABASE RECORD -->
<?php if (!empty($recent_students)): ?>
<div class="card shadow-sm mt-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Recently Uploaded Students (Full Database Record)</h5>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped table-sm">
            <thead>
                <tr>
                    <?php foreach (array_keys($recent_students[0]) as $column): ?>
                        <th><?= htmlspecialchars($column) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_students as $student): ?>
                <tr>
                    <?php foreach ($student as $value): ?>
                        <td><?= htmlspecialchars($value) ?></td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>