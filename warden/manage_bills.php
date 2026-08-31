<?php
require_once '../core/warden_auth.php';
require_once '../config/db.php';

/* =========================================
   SECRET INTERCEPTOR: WARDEN EXCEL EXPORT
   ========================================= */
if (isset($_GET['export_master_month'])) {
    $e_month = $_GET['export_master_month'];

    $sql_export = "
        SELECT h.hostel_name, r.room_number, cs.name, cs.roll_number, b.total_amount, b.status 
        FROM mess_bills b 
        JOIN college_students cs ON b.student_roll_number = cs.roll_number 
        JOIN hostel_registrations hr ON hr.student_roll_number = cs.roll_number 
        JOIN rooms r ON hr.room_id = r.id 
        JOIN hostels h ON r.hostel_id = h.id 
        WHERE b.billing_month = ? 
        ORDER BY h.hostel_name ASC, r.room_number ASC
    ";
    $stmt_e = $pdo->prepare($sql_export);
    $stmt_e->execute([$e_month]);
    $export_records = $stmt_e->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=Master_Mess_Bills_' . $e_month . '.csv');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Hostel Name', 'Room No.', 'Student Name', 'Roll Number', 'Total Bill (INR)', 'Payment Status']);
    
    foreach($export_records as $rec) {
        fputcsv($output, [$rec['hostel_name'], $rec['room_number'], $rec['name'], $rec['roll_number'], $rec['total_amount'], $rec['status']]);
    }
    fclose($output);
    exit();
}

/* =========================================
   NORMAL PAGE LOAD
   ========================================= */
$page_title = "Manage Mess Bills";
require_once '../includes/header.php';

$message = '';
$message_type = '';

if (isset($_SESSION['bill_msg'])) {
    $message = $_SESSION['bill_msg'];
    $message_type = $_SESSION['bill_type'];
    unset($_SESSION['bill_msg']);
    unset($_SESSION['bill_type']);
}

// ======================================================================
// THE FLAWLESS BILLING MATH ENGINE (LOOPHOLE CLOSED)
// ======================================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_bills'])) {
    $billing_month = $_POST['billing_month']; 

    try {
        $price_b = 0; $price_l = 0; $price_d = 0;

        // 1. Fetch locked historical prices, or grab current prices if it's a new month
        $stmt_check = $pdo->prepare("SELECT b_price, l_price, d_price FROM mess_bills WHERE billing_month = ? AND b_price > 0 LIMIT 1");
        $stmt_check->execute([$billing_month]);
        $locked_prices = $stmt_check->fetch(PDO::FETCH_ASSOC);

        if ($locked_prices) {
            $price_b = $locked_prices['b_price'];
            $price_l = $locked_prices['l_price'];
            $price_d = $locked_prices['d_price'];
        } else {
            $stmt_prices = $pdo->query("SELECT meal_type, price FROM meal_prices");
            $current_prices = [];
            while ($row = $stmt_prices->fetch(PDO::FETCH_ASSOC)) {
                $current_prices[$row['meal_type']] = $row['price'];
            }
            $price_b = $current_prices['Breakfast'] ?? 0;
            $price_l = $current_prices['Lunch'] ?? 0;
            $price_d = $current_prices['Dinner'] ?? 0;
        }

        // 2. CLOSING THE LOOPHOLE: Pull ALL Approved students, even if they never voted
        $calc_sql = "
            SELECT hr.student_roll_number,
                COALESCE(SUM(CASE WHEN p.meal_type = 'Breakfast' AND p.food_choice != 'Skipping' THEN 1 ELSE 0 END), 0) as b_count,
                COALESCE(SUM(CASE WHEN p.meal_type = 'Lunch' AND p.food_choice != 'Skipping' THEN 1 ELSE 0 END), 0) as l_count,
                COALESCE(SUM(CASE WHEN p.meal_type = 'Dinner' AND p.food_choice != 'Skipping' THEN 1 ELSE 0 END), 0) as d_count
            FROM hostel_registrations hr
            LEFT JOIN student_meal_preferences p 
                ON hr.student_roll_number = p.student_roll_number 
                AND DATE_FORMAT(p.preference_date, '%Y-%m') = ?
            WHERE hr.status = 'Approved'
            GROUP BY hr.student_roll_number
        ";
        $stmt_calc = $pdo->prepare($calc_sql);
        $stmt_calc->execute([$billing_month]);
        $student_meal_counts = $stmt_calc->fetchAll(PDO::FETCH_ASSOC);

        $insert_stmt = $pdo->prepare("
            INSERT INTO mess_bills (student_roll_number, billing_month, total_amount, b_price, l_price, d_price) 
            VALUES (?, ?, ?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE total_amount = VALUES(total_amount), b_price = VALUES(b_price), l_price = VALUES(l_price), d_price = VALUES(d_price)
        ");

        $count = 0;
        foreach ($student_meal_counts as $row) {
            
            // EXACT MATH LOGIC:
            $b_billed_days = $row['b_count'];
            $l_billed_days = max(20, $row['l_count']); // Force 20 day minimum
            $d_billed_days = max(20, $row['d_count']); // Force 20 day minimum
            
            $final_amount = ($b_billed_days * $price_b) + ($l_billed_days * $price_l) + ($d_billed_days * $price_d);

            if ($final_amount > 0) {
                $insert_stmt->execute([
                    $row['student_roll_number'], 
                    $billing_month, 
                    $final_amount, 
                    $price_b, 
                    $price_l, 
                    $price_d
                ]);
                $count++;
            }
        }

        $_SESSION['bill_msg'] = "Successfully calculated mess bills for $count students. Prices used: (B: ₹$price_b, L: ₹$price_l, D: ₹$price_d).";
        $_SESSION['bill_type'] = "success";
    } catch (PDOException $e) {
        $_SESSION['bill_msg'] = "System Error: Could not generate bills.";
        $_SESSION['bill_type'] = "danger";
    }
    header("Location: manage_bills.php");
    exit();
}

// Handle Marking a Bill as Paid
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mark_paid'])) {
    $bill_id = $_POST['bill_id'];
    try {
        $stmt = $pdo->prepare("UPDATE mess_bills SET status = 'Paid' WHERE id = ?");
        $stmt->execute([$bill_id]);
        $_SESSION['bill_msg'] = "Bill #$bill_id marked as Paid.";
        $_SESSION['bill_type'] = "success";
    } catch (PDOException $e) {
        $_SESSION['bill_msg'] = "System Error: Could not update payment status.";
        $_SESSION['bill_type'] = "danger";
    }
    header("Location: manage_bills.php");
    exit();
}

// Fetch Filtered View
$filter_month = $_GET['month_filter'] ?? date('Y-m');

$sql = "
    SELECT b.id, b.billing_month, b.total_amount, b.status,
           cs.name, cs.roll_number,
           h.hostel_name, r.room_number
    FROM mess_bills b
    JOIN college_students cs ON b.student_roll_number = cs.roll_number
    JOIN hostel_registrations hr ON hr.student_roll_number = cs.roll_number
    JOIN rooms r ON hr.room_id = r.id
    JOIN hostels h ON r.hostel_id = h.id
    WHERE b.billing_month = ?
    ORDER BY h.hostel_name ASC, r.room_number ASC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$filter_month]);
$bills_raw = $stmt->fetchAll(PDO::FETCH_ASSOC);

$grouped_bills = [];
foreach ($bills_raw as $bill) {
    $grouped_bills[$bill['hostel_name']][] = $bill;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
    <h2><i class="bi bi-receipt me-2 text-primary"></i> Mess Billing Management</h2>
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show shadow-sm border-0">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="alert alert-primary shadow-sm border-0 mb-4 d-flex align-items-center">
    <i class="bi bi-shield-lock-fill fs-3 me-3"></i>
    <div>
        <strong>Best Practice Alert:</strong> Bills should be calculated at the <strong>end of the month</strong>. Generating mid-month will instantly apply the 20-day compulsory minimum to students who haven't reached it yet.
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-5">
        <div class="card shadow-sm border-0 border-start border-warning border-4 h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-3"><i class="bi bi-gear-fill text-warning me-2"></i> Auto-Generate Bills</h5>
                <form action="manage_bills.php" method="POST" class="d-flex gap-2">
                    <input type="month" name="billing_month" class="form-control border-dark" required value="<?php echo date('Y-m'); ?>">
                    <button type="submit" name="generate_bills" class="btn btn-warning fw-bold text-nowrap shadow-sm">Generate / Update</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm border-0 bg-light h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-3"><i class="bi bi-funnel-fill text-secondary me-2"></i> Filter & Export Records</h5>
                <div class="d-flex justify-content-between align-items-center">
                    <form action="manage_bills.php" method="GET" class="d-flex gap-2 w-75">
                        <input type="month" name="month_filter" class="form-control border-dark" value="<?php echo htmlspecialchars($filter_month); ?>">
                        <button type="submit" class="btn btn-dark fw-bold text-nowrap shadow-sm">View Records</button>
                    </form>
                    <a href="manage_bills.php?export_master_month=<?php echo htmlspecialchars($filter_month); ?>" class="btn btn-success fw-bold text-nowrap shadow-sm">
                        <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Export Excel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (empty($grouped_bills)): ?>
    <div class="alert alert-info text-center py-5 shadow-sm border-0">
        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
        No bills found for <?php echo date('F Y', strtotime($filter_month)); ?>. Click 'Generate' above to calculate them!
    </div>
<?php else: ?>
    <?php foreach ($grouped_bills as $hostel_name => $hostel_bills): ?>
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0 fw-bold text-uppercase"><i class="bi bi-building me-2"></i> <?php echo htmlspecialchars($hostel_name); ?></h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Student Name</th>
                            <th>Roll Number</th>
                            <th>Room No.</th>
                            <th class="text-end">Total Amount</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hostel_bills as $bill): ?>
                            <tr>
                                <td class="fw-bold"><?php echo htmlspecialchars($bill['name']); ?></td>
                                <td class="text-muted"><?php echo htmlspecialchars($bill['roll_number']); ?></td>
                                <td><span class="badge bg-secondary px-2 py-1">Room <?php echo htmlspecialchars($bill['room_number']); ?></span></td>
                                <td class="text-end fw-bold text-danger fs-5">₹<?php echo number_format($bill['total_amount']); ?></td>
                                <td class="text-center">
                                    <?php if ($bill['status'] == 'Paid'): ?>
                                        <span class="badge bg-success px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i> Paid</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark px-3 py-2"><i class="bi bi-clock-fill me-1"></i> Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if ($bill['status'] == 'Pending'): ?>
                                        <form action="manage_bills.php" method="POST" onsubmit="return confirm('Confirm payment received for this student?');">
                                            <input type="hidden" name="bill_id" value="<?php echo $bill['id']; ?>">
                                            <button type="submit" name="mark_paid" class="btn btn-sm btn-success fw-bold shadow-sm">Mark Paid</button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-success disabled"><i class="bi bi-check2-all"></i> Cleared</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>