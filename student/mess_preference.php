<?php
require_once '../core/student_auth.php';
$page_title = "Mess Management";
require_once '../config/db.php';
require_once '../includes/header.php';

date_default_timezone_set('Asia/Kolkata');

$roll_number = $_SESSION['student_roll'];
$message = '';
$message_type = '';

// PRG PATTERN STEP 1
if (isset($_SESSION['mess_msg'])) {
    $message = $_SESSION['mess_msg'];
    $message_type = $_SESSION['mess_type'];
    unset($_SESSION['mess_msg']);
    unset($_SESSION['mess_type']);
}

$tomorrow = date('Y-m-d', strtotime('+1 day'));
$current_hour = (int)date('H'); 
$is_past_deadline = ($current_hour >= 23); 

// Handle Preference Submission (NOW WITH PRICE SNAPSHOTTING)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $preference_date = $_POST['preference_date'];

    if (strtotime($preference_date) <= strtotime(date('Y-m-d'))) {
        $_SESSION['mess_msg'] = "Error: You can only lock in meal preferences for tomorrow or future dates.";
        $_SESSION['mess_type'] = "danger";
    } elseif ($is_past_deadline && strtotime($preference_date) == strtotime($tomorrow)) {
        $_SESSION['mess_msg'] = "Error: The 11:00 PM deadline to select tomorrow's meals has passed. Preferences are locked.";
        $_SESSION['mess_type'] = "danger";
    } else {
        try {
            // Fetch current prices to snapshot them
            $stmt_prices = $pdo->query("SELECT * FROM meal_prices");
            $current_prices = [];
            while($pr = $stmt_prices->fetch(PDO::FETCH_ASSOC)) {
                $current_prices[$pr['meal_type']] = $pr['price'];
            }

            $meals = ['Breakfast', 'Lunch', 'Dinner'];
            
            // Note the new price_charged column being inserted!
            $stmt = $pdo->prepare("
                INSERT INTO student_meal_preferences (student_roll_number, preference_date, meal_type, food_choice, price_charged) 
                VALUES (?, ?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE food_choice = VALUES(food_choice), price_charged = VALUES(price_charged)
            ");

            foreach ($meals as $meal) {
                $choice = $_POST['food_choice_' . $meal] ?? 'Skipping'; 
                
                // If they skip, price is 0. If they vote, snapshot the current price!
                $charged = ($choice === 'Skipping') ? 0 : ($current_prices[$meal] ?? 0);
                
                $stmt->execute([$roll_number, $preference_date, $meal, $choice, $charged]);
            }
            
            $_SESSION['mess_msg'] = "Your meal preferences for " . date('d M Y', strtotime($preference_date)) . " have been securely locked in!";
            $_SESSION['mess_type'] = "success";
        } catch (PDOException $e) {
            $_SESSION['mess_msg'] = "System Error: Could not save your preferences. Please try again.";
            $_SESSION['mess_type'] = "danger";
        }
    }
    
    header("Location: mess_preference.php");
    exit();
}

/* =========================================
   DATA FETCHING FOR UI
   ========================================= */

$stmt_prices = $pdo->query("SELECT * FROM meal_prices");
$prices_raw = $stmt_prices->fetchAll(PDO::FETCH_ASSOC);
$global_prices = [];
foreach($prices_raw as $pr) {
    $global_prices[$pr['meal_type']] = $pr['price'];
}

$stmt_menus = $pdo->prepare("SELECT * FROM mess_menus WHERE serve_date = ? ORDER BY FIELD(meal_type, 'Breakfast', 'Lunch', 'Dinner')");
$stmt_menus->execute([$tomorrow]);
$tomorrows_menu = $stmt_menus->fetchAll(PDO::FETCH_ASSOC);

$menu_details = [];
foreach ($tomorrows_menu as $m) {
    $menu_details[$m['meal_type']] = $m;
}

$stmt_prefs = $pdo->prepare("SELECT meal_type, food_choice FROM student_meal_preferences WHERE student_roll_number = ? AND preference_date = ?");
$stmt_prefs->execute([$roll_number, $tomorrow]);
$existing_votes = $stmt_prefs->fetchAll(PDO::FETCH_KEY_PAIR); 

$my_votes = [
    'Breakfast' => $existing_votes['Breakfast'] ?? 'Skipping',
    'Lunch' => $existing_votes['Lunch'] ?? 'Skipping',
    'Dinner' => $existing_votes['Dinner'] ?? 'Skipping'
];

$current_month = date('Y-m', strtotime($tomorrow));
$stmt_tracker = $pdo->prepare("
    SELECT meal_type, COUNT(*) as meal_count 
    FROM student_meal_preferences 
    WHERE student_roll_number = ? 
    AND DATE_FORMAT(preference_date, '%Y-%m') = ? 
    AND food_choice != 'Skipping' 
    GROUP BY meal_type
");
$stmt_tracker->execute([$roll_number, $current_month]);
$tracker_data = $stmt_tracker->fetchAll(PDO::FETCH_KEY_PAIR);

$lunch_attended = $tracker_data['Lunch'] ?? 0;
$dinner_attended = $tracker_data['Dinner'] ?? 0;
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4 rounded shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1"><i class="bi bi-egg-fried me-2"></i> Mess Management</span>
        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
            <a href="../auth/student_logout.php" class="btn btn-danger btn-sm">Sign Out</a>
        </div>
    </div>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-9 mb-4">
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show shadow-sm border-0">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($is_past_deadline): ?>
            <div class="alert alert-danger shadow-sm border-0 d-flex align-items-center mb-4 p-3">
                <i class="bi bi-lock-fill fs-2 me-3"></i>
                <div>
                    <h5 class="fw-bold mb-1">Time's Up!</h5>
                    <p class="mb-0 small">The 11:00 PM deadline has passed. Tomorrow's meal choices are now locked and sent to the kitchen.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 border-start border-primary border-4 mb-4">
            <div class="card-body">
                <h6 class="fw-bold text-primary mb-2"><i class="bi bi-bar-chart-fill me-2"></i> Monthly Compulsory Quota (<?php echo date('F Y', strtotime($tomorrow)); ?>)</h6>
                <p class="text-muted small mb-3">Hostel policy requires a minimum billing of <strong>20 days</strong> for Lunch and Dinner each month.</p>
                
                <div class="row text-center">
                    <div class="col-6 border-end">
                        <h6 class="fw-bold text-dark mb-1">Lunch Quota</h6>
                        <span class="badge <?php echo ($lunch_attended >= 20) ? 'bg-success' : 'bg-warning text-dark'; ?> fs-6">
                            <?php echo $lunch_attended; ?> / 20 Days
                        </span>
                    </div>
                    <div class="col-6">
                        <h6 class="fw-bold text-dark mb-1">Dinner Quota</h6>
                        <span class="badge <?php echo ($dinner_attended >= 20) ? 'bg-success' : 'bg-warning text-dark'; ?> fs-6">
                            <?php echo $dinner_attended; ?> / 20 Days
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-5 <?php echo $is_past_deadline ? 'opacity-75' : ''; ?>">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center p-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-calendar-event me-2"></i> Select Tomorrow's Menu</h5>
                <span class="badge bg-light text-dark fs-6"><?php echo date('d M Y', strtotime($tomorrow)); ?></span>
            </div>
            
            <div class="card-body p-4 bg-light">
                <form action="mess_preference.php" method="POST">
                    <input type="hidden" name="preference_date" value="<?php echo $tomorrow; ?>">
                    
                    <?php foreach (['Breakfast', 'Lunch', 'Dinner'] as $meal): 
                        $veg_desc = isset($menu_details[$meal]['veg_items']) ? nl2br(htmlspecialchars($menu_details[$meal]['veg_items'])) : 'Menu pending';
                        $non_veg_desc = isset($menu_details[$meal]['non_veg_items']) ? nl2br(htmlspecialchars($menu_details[$meal]['non_veg_items'])) : 'Menu pending';
                        $price = $global_prices[$meal] ?? 0;
                    ?>
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body p-3">
                                
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                    <h5 class="fw-bold text-primary text-uppercase mb-0"><?php echo $meal; ?></h5>
                                    <span class="badge bg-secondary fs-6 rounded-pill">₹<?php echo $price; ?></span>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <input type="radio" class="btn-check" name="food_choice_<?php echo $meal; ?>" id="veg_<?php echo $meal; ?>" value="Veg" <?php echo ($my_votes[$meal] == 'Veg') ? 'checked' : ''; ?> <?php echo $is_past_deadline ? 'disabled' : ''; ?>>
                                        <label class="btn btn-outline-success w-100 h-100 text-start p-3 d-flex flex-column rounded-3" for="veg_<?php echo $meal; ?>">
                                            <span class="fw-bold mb-2 fs-6"><i class="bi bi-record-circle me-1"></i> Veg Option</span>
                                            <span class="small text-dark fw-medium lh-sm" style="flex-grow: 1;"><?php echo $veg_desc; ?></span>
                                        </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="radio" class="btn-check" name="food_choice_<?php echo $meal; ?>" id="non_veg_<?php echo $meal; ?>" value="Non-Veg" <?php echo ($my_votes[$meal] == 'Non-Veg') ? 'checked' : ''; ?> <?php echo $is_past_deadline ? 'disabled' : ''; ?>>
                                        <label class="btn btn-outline-danger w-100 h-100 text-start p-3 d-flex flex-column rounded-3" for="non_veg_<?php echo $meal; ?>">
                                            <span class="fw-bold mb-2 fs-6"><i class="bi bi-record-circle me-1"></i> Non-Veg Option</span>
                                            <span class="small text-dark fw-medium lh-sm" style="flex-grow: 1;"><?php echo $non_veg_desc; ?></span>
                                        </label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="radio" class="btn-check" name="food_choice_<?php echo $meal; ?>" id="skip_<?php echo $meal; ?>" value="Skipping" <?php echo ($my_votes[$meal] == 'Skipping') ? 'checked' : ''; ?> <?php echo $is_past_deadline ? 'disabled' : ''; ?>>
                                        <label class="btn btn-outline-secondary w-100 h-100 text-center p-3 d-flex flex-column justify-content-center align-items-center rounded-3" for="skip_<?php echo $meal; ?>">
                                            <span class="fw-bold fs-6"><i class="bi bi-x-circle me-1"></i> Skip Meal</span>
                                            <span class="small text-muted mt-2">Save ₹<?php echo $price; ?></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <button type="submit" class="btn btn-dark w-100 fw-bold mt-2 btn-lg shadow-sm" <?php echo $is_past_deadline ? 'disabled' : ''; ?>>
                        <?php echo $is_past_deadline ? '<i class="bi bi-lock-fill me-2"></i> Choices Locked' : '<i class="bi bi-check2-circle me-2"></i> Save & Lock In Preferences'; ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>