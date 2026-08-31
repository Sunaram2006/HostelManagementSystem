<?php
session_start();

// If they are not logged in as a Mess Manager, kick them back to the login page
if (!isset($_SESSION['mess_manager_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>