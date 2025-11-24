<?php
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: ../Views/v_login.php?error=forbidden");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../Views/v_dashboard_siswa.php?error=forbidden");
    exit();
}
?>
