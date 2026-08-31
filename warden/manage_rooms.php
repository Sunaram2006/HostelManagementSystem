<?php
require_once '../core/warden_auth.php';
$page_title = "Room Management";
require_once '../config/db.php';
require_once '../includes/header.php';

$message = '';
$message_type = '';

// PRG PATTERN STEP 1
if (isset($_SESSION['room_msg'])) {
    $message = $_SESSION['room_msg'];
    $message_type = $_SESSION['room_type'];
    unset($_SESSION['room_msg']);
    unset($_SESSION['room_type']);
}

// ACTION: Manual Reallocation (Special Cases)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reallocate_student'])) {
    $reg_id = $_POST['registration_id'];
    $new_room_id = $_POST['new_room_id'];

    try {
        $stmt = $pdo->prepare("UPDATE hostel_registrations SET room_id = ? WHERE id = ?");
        $stmt->execute([$new_room_id, $reg_id]);
        
        $_SESSION['room_msg'] = "Student has been successfully moved to the new room.";
        $_SESSION['room_type'] = "success";
    } catch (PDOException $e) {
        $_SESSION['room_msg'] = "System Error: Could not reallocate student.";
        $_SESSION['room_type'] = "danger";
    }
    header("Location: manage_rooms.php");
    exit();
}

// Fetch Hostels for the Filter/View
$hostels = $pdo->query("SELECT * FROM hostels")->fetchAll(PDO::FETCH_ASSOC);
$selected_hostel = $_GET['hostel_id'] ?? ($hostels[0]['id'] ?? 0);

// Fetch Room Statistics for the Selected Hostel
$rooms_sql = "
    SELECT r.id as room_id, r.room_number, r.capacity,
           COUNT(hr.id) as current_occupancy
    FROM rooms r
    LEFT JOIN hostel_registrations hr ON r.id = hr.room_id AND hr.status = 'Approved'
    WHERE r.hostel_id = ?
    GROUP BY r.id
    ORDER BY r.room_number ASC
";
$stmt = $pdo->prepare($rooms_sql);
$stmt->execute([$selected_hostel]);
$all_rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch students currently residing in the selected hostel for the reallocation table
$students_sql = "
    SELECT hr.id as reg_id, cs.name, cs.roll_number, r.room_number, r.id as current_room_id
    FROM hostel_registrations hr
    JOIN college_students cs ON hr.student_roll_number = cs.roll_number
    JOIN rooms r ON hr.room_id = r.id
    WHERE r.hostel_id = ? AND hr.status = 'Approved'
    ORDER BY r.room_number ASC
";
$stmt = $pdo->prepare($students_sql);
$stmt->execute([$selected_hostel]);
$occupants = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate Stats
$total_rooms = count($all_rooms);
$filled_rooms = 0;
$empty_rooms = 0;
$available_rooms_for_dropdown = [];

foreach ($all_rooms as $rm) {
    if ($rm['current_occupancy'] > 0) {
        $filled_rooms++;
    } else {
        $empty_rooms++;
    }
    // If the room isn't completely full, add it to the reallocation dropdown
    if ($rm['current_occupancy'] < $rm['capacity']) {
        $available_rooms_for_dropdown[] = $rm;
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h2><i class="bi bi-door-open-fill me-2 text-primary"></i> Room Management & Allocation</h2>
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0 mb-4 bg-light">
    <div class="card-body d-flex justify-content-between align-items-center">
        
        <form action="manage_rooms.php" method="GET" class="d-flex gap-3 align-items-center m-0">
            <label class="fw-bold text-nowrap">Select Hostel:</label>
            <select name="hostel_id" class="form-select fw-bold border-primary" onchange="this.form.submit()">
                <?php foreach ($hostels as $h): ?>
                    <option value="<?php echo $h['id']; ?>" <?php echo ($selected_hostel == $h['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($h['hostel_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <div class="d-flex gap-4 text-center">
            <div>
                <h5 class="mb-0 fw-bold text-primary"><?php echo $total_rooms; ?></h5>
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Total Rooms</small>
            </div>
            <div>
                <h5 class="mb-0 fw-bold text-danger"><?php echo $filled_rooms; ?></h5>
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Occupied</small>
            </div>
            <div>
                <h5 class="mb-0 fw-bold text-success"><?php echo $empty_rooms; ?></h5>
                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Available</small>
            </div>
        </div>

    </div>
</div>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0 fw-bold"><i class="bi bi-grid-3x3-gap-fill me-2"></i> Room Overview Grid</h6>
            </div>
            <div class="card-body bg-light" style="max-height: 600px; overflow-y: auto;">
                <?php if ($total_rooms > 0): ?>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <?php foreach ($all_rooms as $rm): ?>
                            <?php 
                                // Color coding: Green = Empty, Warning = Partially Filled, Danger = Full
                                $btn_class = 'btn-outline-success';
                                if ($rm['current_occupancy'] == $rm['capacity']) $btn_class = 'btn-danger text-white';
                                elseif ($rm['current_occupancy'] > 0) $btn_class = 'btn-warning text-dark border-warning';
                            ?>
                            <div class="btn btn-sm <?php echo $btn_class; ?> fw-bold" style="width: 55px; cursor: default;" title="Occupancy: <?php echo $rm['current_occupancy'] . '/' . $rm['capacity']; ?>">
                                <?php echo htmlspecialchars($rm['room_number']); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center text-muted p-5">
                        <i class="bi bi-building fs-1"></i>
                        <p class="mt-2">No rooms found for this hostel.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-white text-center small text-muted">
                <span class="badge bg-success me-1">&nbsp;</span> Empty 
                <span class="badge bg-warning ms-3 me-1">&nbsp;</span> Partial 
                <span class="badge bg-danger ms-3 me-1">&nbsp;</span> Full
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm border-0 border-start border-primary border-4 h-100">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-people-fill text-primary me-2"></i> Current Occupants & Reallocation</h6>
            </div>
            <div class="card-body p-0">
                <?php if (count($occupants) > 0): ?>
                    <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Room</th>
                                    <th>Student Name</th>
                                    <th>Roll No.</th>
                                    <th class="text-end">Manual Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($occupants as $student): ?>
                                    <tr>
                                        <td class="fw-bold text-primary">Room <?php echo htmlspecialchars($student['room_number']); ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($student['name']); ?></td>
                                        <td class="text-muted small"><?php echo htmlspecialchars($student['roll_number']); ?></td>
                                        <td class="text-end">
                                            <form action="manage_rooms.php" method="POST" class="d-flex gap-1 justify-content-end" onsubmit="return confirm('Move this student to the selected room?');">
                                                <input type="hidden" name="reallocate_student" value="1">
                                                <input type="hidden" name="registration_id" value="<?php echo $student['reg_id']; ?>">
                                                
                                                <select name="new_room_id" class="form-select form-select-sm" style="width: 120px;" required>
                                                    <option value="" disabled selected>Move to...</option>
                                                    <?php foreach ($available_rooms_for_dropdown as $avail): ?>
                                                        <?php if ($avail['room_id'] != $student['current_room_id']): ?>
                                                            <option value="<?php echo $avail['room_id']; ?>"><?php echo htmlspecialchars($avail['room_number']); ?></option>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-dark fw-bold">Move</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-person-x fs-1"></i>
                        <p class="mt-3 mb-0">No students are currently allocated to this hostel.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>