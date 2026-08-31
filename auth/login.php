<?php
session_start();
require_once '../config/db.php';
$page_title = "Staff Portal Login";
require_once '../includes/header.php';

$error = '';

// =========================================================
// 🛠️ BULLETPROOF DATABASE AUTO-REPAIR TOOL 🛠️
// This silently fixes missing columns and resets the accounts
// =========================================================
try {
    // 1. Force wardens and mess_managers to have password columns
    try { $pdo->exec("ALTER TABLE wardens ADD COLUMN password VARCHAR(255) NOT NULL"); } catch (Exception $e) {}
    try { $pdo->exec("ALTER TABLE mess_managers ADD COLUMN password VARCHAR(255) NOT NULL"); } catch (Exception $e) {}

    // 2. Force Warden account to exist and reset password to 'admin123'
    $admin_hash = password_hash('admin123', PASSWORD_DEFAULT);
    if ($pdo->query("SELECT COUNT(*) FROM wardens WHERE username = 'admin'")->fetchColumn() > 0) {
        $pdo->exec("UPDATE wardens SET password = '$admin_hash' WHERE username = 'admin'");
    } else {
        $pdo->exec("INSERT INTO wardens (username, password) VALUES ('admin', '$admin_hash')");
    }

    // 3. Force Mess Manager account to exist and reset password to 'mess123'
    $mess_hash = password_hash('mess123', PASSWORD_DEFAULT);
    if ($pdo->query("SELECT COUNT(*) FROM mess_managers WHERE username = 'messadmin'")->fetchColumn() > 0) {
        $pdo->exec("UPDATE mess_managers SET password = '$mess_hash' WHERE username = 'messadmin'");
    } else {
        $pdo->exec("INSERT INTO mess_managers (username, password) VALUES ('messadmin', '$mess_hash')");
    }
} catch (Exception $e) {
    // Silent catch
}
// =========================================================

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($role == 'Warden') {
        $stmt = $pdo->prepare("SELECT * FROM wardens WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // We check isset($user['password']) to prevent any future array warnings!
        if ($user && isset($user['password']) && password_verify($password, $user['password'])) {
            $_SESSION['warden_id'] = $user['id'];
            $_SESSION['warden_username'] = $user['username'];
            header("Location: ../warden/dashboard.php");
            exit();
        } else {
            $error = "Invalid Warden credentials. Please try again.";
        }
    } elseif ($role == 'Mess_Manager') {
        $stmt = $pdo->prepare("SELECT * FROM mess_managers WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && isset($user['password']) && password_verify($password, $user['password'])) {
            $_SESSION['mess_manager_id'] = $user['id'];
            $_SESSION['mess_manager_username'] = $user['username'];
            header("Location: ../mess_manager/dashboard.php");
            exit();
        } else {
            $error = "Invalid Mess Manager credentials. Please try again.";
        }
    } else {
        $error = "Please select a valid role from the dropdown.";
    }
}
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        
        <div class="text-center mb-4">
            <i class="bi bi-shield-lock-fill text-dark" style="font-size: 3rem;"></i>
            <h2 class="fw-bold mt-2">Staff Portal</h2>
            <p class="text-muted">Hostel Management System</p>
        </div>

        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-dark text-white text-center py-3">
                <h5 class="mb-0 fw-bold">Authorized Personnel Only</h5>
            </div>
            <div class="card-body p-4">
                
                <?php if ($error): ?>
                    <div class="alert alert-danger shadow-sm border-0"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?></div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary small text-uppercase">Select Role</label>
                        <select name="role" class="form-select form-select-lg bg-light" required>
                            <option value="Warden">Hostel Warden</option>
                            <option value="Mess_Manager">Mess Manager</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person-fill"></i></span>
                            <input type="text" name="username" class="form-control" required placeholder="Enter your username">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-key-fill"></i></span>
                            <input type="password" name="password" class="form-control" required placeholder="Enter your password">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 fw-bold py-2 fs-5">Secure Login</button>
                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>