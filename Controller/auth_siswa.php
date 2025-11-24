<?php
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: ../Views/v_login.php?error=forbidden");
    exit();
}

if ($_SESSION['role'] !== 'user') {
    header("Location: ../Views/v_daftar_user.php?error=forbidden");
    exit();
}
?>
