<?php
session_start(); // Selalu mulai session

// Include model yang diperlukan
include_once '../Models/m_user.php'; 
// Asumsikan m_koneksi.php sudah di-include di dalam m_user.php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $user_model = new m_user();
    
    // Panggil fungsi cek_login
    $user_data = $user_model->cek_login($username, $password);

    if ($user_data) {
        // Login BERHASIL: Simpan data ke SESSION
        $_SESSION['id_user'] = $user_data->id_user;
        $_SESSION['username'] = $user_data->username;
        $_SESSION['role'] = $user_data->role; // Kunci pembeda

        // Lakukan PENGALIHAN berdasarkan ROLE
        if ($user_data->role === 'admin') {
            // ADMIN: Diarahkan ke halaman melihat daftar user
            // File ini (v_tampil_user.php) akan menjalankan logika untuk menampilkan semua user
            header('Location: ../Views/v_daftar_user.php'); 
            exit(); 
            
        } else if ($user_data->role === 'user') {
            // USER: Diarahkan ke halaman melihat daftar resep
            // File ini (v_tampil_resep.php) akan menjalankan logika JOIN resep
            header('Location: ../Views/v_dashboard_siswa.php');
            exit();
            
        } 
        
    } else {
        // Login GAGAL
        header('Location: ../Views/v_login.php?error=invalid');
        exit();
    }
} else {
    // Jika diakses tanpa POST
    header('Location: ../Views/v_login.php');
    exit();
}

?>