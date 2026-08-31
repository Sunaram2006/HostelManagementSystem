<?php
// require_once '../core/mess_auth.php'; // Security lock for later
session_start();
$page_title = "Mess Manager Dashboard";
require_once '../config/db.php';
require_once '../includes/header.php';

$message = '';
$message_type = '';

// PRG PATTERN STEP 1
if (isset($_SESSION['menu_msg'])) {
    $message = $_SESSION['menu_msg'];
    $message_type = $_SESSION['menu_type'];
    unset($_SESSION['menu_msg']);
    unset($_SESSION['menu_type']);
}

// Handle Global Price Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_prices'])) {
    $b_price = $_POST['breakfast_price'];
    $l_price = $_POST['lunch_price'];
    $d_price = $_POST['dinner_price'];

    try {
        $pdo->prepare("UPDATE meal_prices SET price = ? WHERE meal_type = 'Breakfast'")->execute([$b_price]);
        $pdo->prepare("UPDATE meal_prices SET price = ? WHERE meal_type = 'Lunch'")->execute([$l_price]);
        $pdo->prepare("UPDATE meal_prices SET price = ? WHERE meal_type = 'Dinner'")->execute([$d_price]);

        $_SESSION['menu_msg'] = "Global meal prices updated successfully!";
        $_SESSION['menu_type'] = "success";
    } catch (PDOException $e) {
        $_SESSION['menu_msg'] = "System Error: Could not update prices.";
        $_SESSION['menu_type'] = "danger";
    }
    header("Location: dashboard.php");
    exit();
}

// Handle Menu Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['publish_menu'])) {
    $serve_date = $_POST['serve_date'];
    $meal_type = $_POST['meal_type'];
    $veg_items = trim(htmlspecialchars($_POST['veg_items']));
    $non_veg_items = trim(htmlspecialchars($_POST['non_veg_items']));

    if (strtotime($serve_date) < strtotime(date('Y-m-d'))) {
        $_SESSION['menu_msg'] = "Error: Cannot update menus for past dates.";
        $_SESSION['menu_type'] = "danger";
    } else {
        try {
            // Automatically fetch the current global price for this meal
            $stmt_price = $pdo->prepare("SELECT price FROM meal_prices WHERE meal_type = ?");
            $stmt_price->execute([$meal_type]);
            $current_price = $stmt_price->fetchColumn();

            // Insert menu with the automatically fetched price
            $sql = "INSERT INTO mess_menus (serve_date, meal_type, veg_items, non_veg_items, price) 
                    VALUES (?, ?, ?, ?, ?) 
                    ON DUPLICATE KEY UPDATE 
                    veg_items = VALUES(veg_items), 
                    non_veg_items = VALUES(non_veg_items),
                    price = VALUES(price)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$serve_date, $meal_type, $veg_items, $non_veg_items, $current_price]);
            
            $_SESSION['menu_msg'] = "$meal_type menu saved successfully!";
            $_SESSION['menu_type'] = "success";
        } catch (PDOException $e) {
            $_SESSION['menu_msg'] = "System Error: Could not save the menu.";
            $_SESSION['menu_type'] = "danger";
        }
    }
    header("Location: dashboard.php");
    exit();
}

/* =========================================
   DATA FETCHING & RESTRUCTURING 
   ========================================= */

// Fetch Current Prices
$stmt_prices = $pdo->query("SELECT * FROM meal_prices");
$prices_raw = $stmt_prices->fetchAll(PDO::FETCH_ASSOC);
$meal_rates = [];
foreach($prices_raw as $pr) {
    $meal_rates[$pr['meal_type']] = $pr['price'];
}

// Fetch and Pivot Published Menus
$stmt = $pdo->query("SELECT * FROM mess_menus WHERE serve_date >= CURDATE() ORDER BY serve_date ASC");
$upcoming_menus = $stmt->fetchAll(PDO::FETCH_ASSOC);

$menu_pivot = [];
foreach ($upcoming_menus as $m) {
    $date = $m['serve_date'];
    $meal = $m['meal_type'];
    if (!isset($menu_pivot[$date])) {
        $menu_pivot[$date] = [
            'Breakfast' => ['veg' => '-', 'non_veg' => '-'],
            'Lunch' =>     ['veg' => '-', 'non_veg' => '-'],
            'Dinner' =>    ['veg' => '-', 'non_veg' => '-']
        ];
    }
    $menu_pivot[$date][$meal]['veg'] = $m['veg_items'];
    $menu_pivot[$date][$meal]['non_veg'] = $m['non_veg_items'];
}

// Fetch and Pivot Live Meal Counts (Grouped by Hostel)
$count_stmt = $pdo->query("
    SELECT 
        p.preference_date, p.meal_type, p.food_choice,
        h.hostel_name, COUNT(p.id) as total_students 
    FROM student_meal_preferences p
    JOIN hostel_registrations hr ON p.student_roll_number = hr.student_roll_number
    JOIN rooms r ON hr.room_id = r.id
    JOIN hostels h ON r.hostel_id = h.id
    WHERE p.preference_date >= CURDATE()
    GROUP BY p.preference_date, h.hostel_name, p.meal_type, p.food_choice
");
$counts_raw = $count_stmt->fetchAll(PDO::FETCH_ASSOC);

$count_pivot = [];
foreach ($counts_raw as $c) {
    $hostel = $c['hostel_name'];
    $date = $c['preference_date'];
    $meal = $c['meal_type'];
    $choice = $c['food_choice'];
    
    if (!isset($count_pivot[$hostel])) $count_pivot[$hostel] = [];
    if (!isset($count_pivot[$hostel][$date])) {
        $count_pivot[$hostel][$date] = [
            'Breakfast' => ['Veg' => 0, 'Non-Veg' => 0],
            'Lunch' =>     ['Veg' => 0, 'Non-Veg' => 0],
            'Dinner' =>    ['Veg' => 0, 'Non-Veg' => 0]
        ];
    }
    $count_pivot[$hostel][$date][$meal][$choice] = $c['total_students'];
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4 rounded shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1"><i class="bi bi-egg-fried me-2"></i> Mess Management</span>
        <div class="d-flex gap-2">
            <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">Sign Out</a>
        </div>
    </div>
</nav>

<div class="row">
    <div class="col-lg-3 mb-4">
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 mb-4 border-start border-warning border-4">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-tag-fill text-warning me-2"></i>Price Details</h6>
            </div>
            <div class="card-body p-3">
                <form action="dashboard.php" method="POST">
                    <input type="hidden" name="update_prices" value="1">
                    
                    <div class="input-group input-group-sm mb-2">
                        <span class="input-group-text bg-light fw-bold" style="width: 85px;">Breakfast</span>
                        <span class="input-group-text">₹</span>
                        <input type="number" class="form-control" name="breakfast_price" value="<?php echo $meal_rates['Breakfast'] ?? 20; ?>" required min="0">
                    </div>
                    
                    <div class="input-group input-group-sm mb-2">
                        <span class="input-group-text bg-light fw-bold" style="width: 85px;">Lunch</span>
                        <span class="input-group-text">₹</span>
                        <input type="number" class="form-control" name="lunch_price" value="<?php echo $meal_rates['Lunch'] ?? 40; ?>" required min="0">
                    </div>
                    
                    <div class="input-group input-group-sm mb-3">
                        <span class="input-group-text bg-light fw-bold" style="width: 85px;">Dinner</span>
                        <span class="input-group-text">₹</span>
                        <input type="number" class="form-control" name="dinner_price" value="<?php echo $meal_rates['Dinner'] ?? 40; ?>" required min="0">
                    </div>
                    
                    <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold">Update Prices</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 border-start border-success border-4">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-calendar-plus text-success me-2"></i>Publish Daily Menu</h6>
            </div>
            <div class="card-body p-3">
                <form action="dashboard.php" method="POST">
                    <input type="hidden" name="publish_menu" value="1">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Select Date</label>
                        <input type="date" class="form-control form-control-sm" name="serve_date" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Meal Type</label>
                        <select name="meal_type" class="form-select form-select-sm" required>
                            <option value="Breakfast">Breakfast</option>
                            <option value="Lunch">Lunch</option>
                            <option value="Dinner">Dinner</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-success">Veg Items</label>
                        <textarea name="veg_items" class="form-control border-success form-control-sm" rows="2" required placeholder="E.g., Paneer Butter..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-danger">Non-Veg Items</label>
                        <textarea name="non_veg_items" class="form-control border-danger form-control-sm" rows="2" required placeholder="E.g., Chicken... (Type N/A if none)"></textarea>
                    </div>

                    <button type="submit" class="btn btn-dark btn-sm w-100 fw-bold">Save Menu</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        
        <div class="card shadow-sm border-0 mb-4 bg-light">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0 fw-bold"><i class="bi bi-people-fill me-2"></i> Live Meal Counts</h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($count_pivot)): ?>
                    <div class="p-4 text-center text-muted">No student preferences recorded yet.</div>
                <?php else: ?>
                    <?php foreach ($count_pivot as $hostel_name => $dates): ?>
                        <h6 class="bg-secondary text-white p-2 mb-0 fw-bold text-uppercase"><?php echo htmlspecialchars($hostel_name); ?></h6>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle text-center mb-0 bg-white">
                                <thead class="table-light">
                                    <tr>
                                        <th rowspan="2" class="align-middle border-end">DATE</th>
                                        <th colspan="2" class="border-end">BREAKFAST</th>
                                        <th colspan="2" class="border-end">LUNCH</th>
                                        <th colspan="2">DINNER</th>
                                    </tr>
                                    <tr>
                                        <th class="text-success small">VEG</th>
                                        <th class="text-danger small border-end">NON VEG</th>
                                        <th class="text-success small">VEG</th>
                                        <th class="text-danger small border-end">NON VEG</th>
                                        <th class="text-success small">VEG</th>
                                        <th class="text-danger small">NON VEG</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dates as $date => $meals): ?>
                                        <tr>
                                            <td class="fw-bold border-end"><?php echo date('d M Y', strtotime($date)); ?></td>
                                            <td class="fw-bold text-success"><?php echo $meals['Breakfast']['Veg']; ?></td>
                                            <td class="fw-bold text-danger border-end"><?php echo $meals['Breakfast']['Non-Veg']; ?></td>
                                            <td class="fw-bold text-success"><?php echo $meals['Lunch']['Veg']; ?></td>
                                            <td class="fw-bold text-danger border-end"><?php echo $meals['Lunch']['Non-Veg']; ?></td>
                                            <td class="fw-bold text-success"><?php echo $meals['Dinner']['Veg']; ?></td>
                                            <td class="fw-bold text-danger"><?php echo $meals['Dinner']['Non-Veg']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0 fw-bold">Published Upcoming Menu</h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($menu_pivot)): ?>
                    <div class="p-4 text-center text-muted">No menus published yet.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th rowspan="2" class="align-middle border-end">DATE</th>
                                    <th colspan="2" class="border-end">BREAKFAST</th>
                                    <th colspan="2" class="border-end">LUNCH</th>
                                    <th colspan="2">DINNER</th>
                                </tr>
                                <tr>
                                    <th class="text-success small">Veg</th>
                                    <th class="text-danger small border-end">Non-Veg</th>
                                    <th class="text-success small">Veg</th>
                                    <th class="text-danger small border-end">Non-Veg</th>
                                    <th class="text-success small">Veg</th>
                                    <th class="text-danger small">Non-Veg</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($menu_pivot as $date => $meals): ?>
                                    <tr>
                                        <td class="fw-bold border-end text-nowrap"><?php echo date('d M Y', strtotime($date)); ?></td>
                                        <td class="small text-success"><?php echo nl2br(htmlspecialchars($meals['Breakfast']['veg'])); ?></td>
                                        <td class="small text-danger border-end"><?php echo nl2br(htmlspecialchars($meals['Breakfast']['non_veg'])); ?></td>
                                        <td class="small text-success"><?php echo nl2br(htmlspecialchars($meals['Lunch']['veg'])); ?></td>
                                        <td class="small text-danger border-end"><?php echo nl2br(htmlspecialchars($meals['Lunch']['non_veg'])); ?></td>
                                        <td class="small text-success"><?php echo nl2br(htmlspecialchars($meals['Dinner']['veg'])); ?></td>
                                        <td class="small text-danger"><?php echo nl2br(htmlspecialchars($meals['Dinner']['non_veg'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>