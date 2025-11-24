<?php
session_start();

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: Views/v_daftar_user.php");
        exit();
    } elseif ($_SESSION['role'] === 'user') {
        header("Location: Views/v_dashboard_siswa.php");
        exit();
    }
}

header("Location: Views/v_login.php");
exit();
?>
