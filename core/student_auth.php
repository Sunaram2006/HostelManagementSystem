<?php
// core/student_auth.php
session_start();

if (!isset($_SESSION['student_roll'])) {
    header("Location: ../auth/student_login.php");
    exit();
}
?>