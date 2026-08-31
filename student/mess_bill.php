<?php
require_once '../core/student_auth.php';
require_once '../config/db.php';

$roll_number = $_SESSION['student_roll'];

/* =========================================
   SECRET INTERCEPTOR: EXPORT TO EXCEL (CSV)
   ========================================= */
if (isset($_GET['export_month'])) {
    $export_month = $_GET['export_month']; // Format: YYYY-MM
    
    // Fetch all meals for this specific month
    $stmt_export = $pdo->prepare("
        SELECT preference_date, meal_type, food_choice 
        FROM student_meal_preferences 
        WHERE student_roll_number = ? AND DATE_FORMAT(preference_date, '%Y-%m') = ? 
        ORDER BY preference_date ASC
    ");
    $stmt_export->execute([$roll_number, $export_month]);
    $export_data = $stmt_export->fetchAll(PDO::FETCH_ASSOC);

    // Group the flat data into a Day-by-Day structure
    $csv_data = [];
    foreach($export_data as $row) {
        $date = $row['preference_date'];
        if(!isset($csv_data[$date])) {
            $csv_data[$date] = ['Breakfast'=>'Skipping', 'Lunch'=>'Skipping', 'Dinner'=>'Skipping'];
        }
        $csv_data[$date][$row['meal_type']] = $row['food_choice'];
    }

    // Force the browser to download a CSV file
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=My_Mess_History_' . $export_month . '.csv');
    
    $output = fopen('php://output', 'w');
    
    // Write Headers
    fputcsv($output, ['Date', 'Breakfast', 'Lunch', 'Dinner']);
    
    // Write Data Rows
    foreach($csv_data as $date => $meals) {
        fputcsv($output, [date('d M Y', strtotime($date)), $meals['Breakfast'], $meals['Lunch'], $meals['Dinner']]);
    }
    
    // Add a footer note about the 20-day policy
    fputcsv($output, []);
    fputcsv($output, ['*Note: Hostel policy dictates a minimum 20-day billing charge for Lunch and Dinner.']);
    
    fclose($output);
    exit(); // Stop the rest of the page from loading!
}

/* =========================================
   NORMAL PAGE LOAD STARTS HERE
   ========================================= */
$page_title = "My Mess Bills & History";
require_once '../includes/header.php';

// Fetch Bills
$stmt = $pdo->prepare("SELECT * FROM mess_bills WHERE student_roll_number = ? ORDER BY billing_month DESC");
$stmt->execute([$roll_number]);
$my_bills = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_due = 0;
foreach ($my_bills as $b) {
    if ($b['status'] == 'Pending') {
        $total_due += $b['total_amount'];
    }
}

// Fetch Meal Counts for Badges
$stmt_prefs = $pdo->prepare("
    SELECT preference_date, DATE_FORMAT(preference_date, '%Y-%m') as billing_month, meal_type, food_choice 
    FROM student_meal_preferences 
    WHERE student_roll_number = ? 
    ORDER BY preference_date ASC
");
$stmt_prefs->execute([$roll_number]);
$all_prefs = $stmt_prefs->fetchAll(PDO::FETCH_ASSOC);

$monthly_details = [];
$monthly_counts = [];
foreach ($all_prefs as $pref) {
    $month = $pref['billing_month'];
    $date = $pref['preference_date'];
    $type = $pref['meal_type'];
    $choice = $pref['food_choice'];

    $monthly_details[$month][$date][$type] = $choice;
    if (!isset($monthly_counts[$month])) {
        $monthly_counts[$month] = ['Breakfast' => 0, 'Lunch' => 0, 'Dinner' => 0];
    }
    if ($choice != 'Skipping') {
        $monthly_counts[$month][$type]++;
    }
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4 rounded shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1"><i class="bi bi-receipt-cutoff me-2"></i> My Mess Bills & History</span>
        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
            <a href="../auth/student_logout.php" class="btn btn-light text-danger btn-sm fw-bold">Sign Out</a>
        </div>
    </div>
</nav>

<div class="row justify-content-center mb-5">
    <div class="col-lg-12">
        
        <?php if ($total_due > 0): ?>
            <div class="alert alert-danger shadow-sm border-0 d-flex justify-content-between align-items-center p-4 mb-4">
                <div>
                    <h4 class="alert-heading fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i> Outstanding Balance</h4>
                    <p class="mb-0">Please clear your pending dues with the Hostel Warden to avoid late fees.</p>
                </div>
                <h2 class="fw-bold mb-0 text-danger">₹<?php echo number_format($total_due); ?></h2>
            </div>
        <?php else: ?>
            <div class="alert alert-success shadow-sm border-0 d-flex justify-content-between align-items-center p-4 mb-4">
                <div>
                    <h4 class="alert-heading fw-bold mb-1"><i class="bi bi-check-circle-fill me-2"></i> All Clear!</h4>
                    <p class="mb-0">You have no pending mess dues at this time.</p>
                </div>
                <h2 class="fw-bold mb-0 text-success">₹0</h2>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i> Billing History & Monthly Breakdown</h5>
            </div>
            <div class="card-body p-0">
                <?php if (count($my_bills) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Billing Month</th>
                                    <th>Meals Consumed</th>
                                    <th class="text-end">Total Amount</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-end">Detailed View</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($my_bills as $bill): 
                                    $b_month = $bill['billing_month'];
                                    $counts = $monthly_counts[$b_month] ?? ['Breakfast' => 0, 'Lunch' => 0, 'Dinner' => 0];
                                ?>
                                    <tr class="<?php echo $bill['status'] == 'Paid' ? 'table-light' : ''; ?>">
                                        <td class="fw-bold fs-5 text-primary">
                                            <?php echo date('F Y', strtotime($b_month . '-01')); ?>
                                            <div class="text-muted small fw-normal">Generated: <?php echo date('d M Y', strtotime($bill['generated_at'])); ?></div>
                                        </td>
                                        
                                        <td>
                                            <span class="badge bg-info text-dark me-1" title="Breakfasts">B: <?php echo $counts['Breakfast']; ?></span>
                                            <span class="badge <?php echo $counts['Lunch'] < 20 ? 'bg-warning text-dark border border-danger' : 'bg-success'; ?> me-1" title="Lunches">L: <?php echo $counts['Lunch']; ?></span>
                                            <span class="badge <?php echo $counts['Dinner'] < 20 ? 'bg-warning text-dark border border-danger' : 'bg-success'; ?>" title="Dinners">D: <?php echo $counts['Dinner']; ?></span>
                                            
                                            <?php if($counts['Lunch'] < 20 || $counts['Dinner'] < 20): ?>
                                                <div class="small text-danger mt-1 fw-bold" style="font-size: 0.7rem;">*Billed at 20-day minimum</div>
                                            <?php endif; ?>
                                        </td>
                                        
                                        <td class="text-end fw-bold <?php echo $bill['status'] == 'Pending' ? 'text-danger' : 'text-muted'; ?> fs-5">
                                            ₹<?php echo number_format($bill['total_amount']); ?>
                                        </td>
                                        
                                        <td class="text-center">
                                            <?php if ($bill['status'] == 'Pending'): ?>
                                                <span class="badge bg-warning text-dark fs-6"><i class="bi bi-clock-history me-1"></i> Pending</span>
                                            <?php else: ?>
                                                <span class="badge bg-success fs-6"><i class="bi bi-check-circle-fill me-1"></i> Paid</span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-end text-nowrap">
                                            <a href="mess_bill.php?export_month=<?php echo $b_month; ?>" class="btn btn-sm btn-success fw-bold me-1" title="Download Excel">
                                                <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-dark fw-bold" data-bs-toggle="modal" data-bs-target="#modal_<?php echo $b_month; ?>">
                                                <i class="bi bi-calendar3 me-1"></i> View Month
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php foreach ($my_bills as $bill): $b_month = $bill['billing_month']; ?>
                        <div class="modal fade" id="modal_<?php echo $b_month; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                                <div class="modal-content border-0 shadow-lg">
                                    <div class="modal-header bg-dark text-white">
                                        <h5 class="modal-title fw-bold">Meal History: <?php echo date('F Y', strtotime($b_month . '-01')); ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-0">
                                        <div class="alert alert-warning m-3 border-0 shadow-sm small">
                                            <strong><i class="bi bi-info-circle-fill me-1"></i> Note on Billing:</strong> Hostel policy dictates a compulsory minimum billing of 20 days for Lunch and Dinner.
                                        </div>
                                        <?php if (isset($monthly_details[$b_month])): ?>
                                            <table class="table table-striped table-hover align-middle mb-0 text-center">
                                                <thead class="table-light sticky-top">
                                                    <tr>
                                                        <th class="text-start ps-4">Date</th><th>Breakfast</th><th>Lunch</th><th>Dinner</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($monthly_details[$b_month] as $date => $meals): ?>
                                                        <tr>
                                                            <td class="text-start ps-4 fw-bold text-muted"><?php echo date('d M (D)', strtotime($date)); ?></td>
                                                            <?php foreach (['Breakfast', 'Lunch', 'Dinner'] as $m_type): 
                                                                $choice = $meals[$m_type] ?? 'Skipping';
                                                                $badge_class = 'bg-secondary text-light'; 
                                                                if ($choice == 'Veg') $badge_class = 'bg-success text-white';
                                                                if ($choice == 'Non-Veg') $badge_class = 'bg-danger text-white';
                                                            ?>
                                                                <td><span class="badge <?php echo $badge_class; ?> w-75 py-2"><?php echo $choice == 'Skipping' ? 'Skipped' : $choice; ?></span></td>
                                                            <?php endforeach; ?>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        <?php endif; ?>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Close Window</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-receipt fs-1"></i>
                        <h5 class="mt-3">No Bills Generated</h5>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>