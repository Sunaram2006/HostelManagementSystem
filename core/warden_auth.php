<?php
// core/warden_auth.php
session_start();

// If the warden_id session variable does not exist, they are not logged in.
if (!isset($_SESSION['warden_id'])) {
    // Kick them back to the login page
    header("Location: ../auth/login.php");
    exit(); // Stop any further code from loading
}
?>