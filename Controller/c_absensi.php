<?php

include_once "../Models/m_absensi.php";
include_once "../Models/m_koneksi.php";

$absensi = new m_absensi();
$koneksi = new m_koneksi();

// cek apakah ada aksi
if (!empty($_GET['aksi'])) {

    // ==========================
    // AKSI HAPUS
    // ==========================
    if ($_GET['aksi'] == "hapus") {
        
        $id = $_GET['id_absensi'];

        // jalankan query hapus
        $absensi->hapus($id);

        // kembali ke daftar absensi
        header("Location: ../Views/v_daftar_absensi.php");
        exit;
    }


    // ==========================
    // AKSI EDIT
    // ==========================
    if ($_GET['aksi'] == "edit") {

        // Ambil data dari form
        $id_absensi = $_POST['id_absensi'];
        $id_user    = $_POST['id_user'];
        $id_siswa   = $_POST['id_siswa']; // HARUS ADA DI FORM EDIT
        $nama       = $_POST['nama_siswa'];
        $jk         = $_POST['jk'];
        $kelas      = $_POST['kelas'];
        $tanggal    = $_POST['tanggal'];
        $status     = $_POST['status'];
        $ket        = $_POST['keterangan'];

        // jalankan query update
        $absensi->update(
            $id_absensi,
            $id_user,
            $id_siswa,
            $nama,
            $jk,
            $kelas,
            $tanggal,
            $status,
            $ket
        );

        header("Location: ../Views/v_daftar_absensi.php");
        exit;
    }


    // ==========================
    // AKSI TAMBAH
    // ==========================
    if ($_GET['aksi'] == "tambah")  {

        $nama       = $_POST['nama'];
        $jk         = $_POST['jk'];
        $kelas      = $_POST['kelas'];
        $tanggal    = $_POST['tanggal'];
        $status     = $_POST['status'];
        $keterangan = $_POST['keterangan'];

        // Tambah siswa
        $query_siswa = "INSERT INTO tb_siswa VALUES (
                            NULL,
                            '$nama',
                            '$jk',
                            '$kelas'
                        )";

        $insert_siswa = mysqli_query($koneksi->koneksi, $query_siswa);

        if ($insert_siswa) {

            $id_siswa = mysqli_insert_id($koneksi->koneksi);

            // username otomatis = nama tanpa spasi dan huruf kecil
            $username = strtolower(str_replace(' ', '', $nama));
            $password = "123";
            $role     = "user";

            $query_user = "INSERT INTO tb_user VALUES (
                                NULL,
                                '$username',
                                '$password',
                                '$role',
                                '$id_siswa'
                            )";

            $insert_user = mysqli_query($koneksi->koneksi, $query_user);

            if ($insert_user) {

                $id_user = mysqli_insert_id($koneksi->koneksi);

                // Insert absensi
                $query_absen = "INSERT INTO tb_absensi VALUES (
                                    NULL,
                                    '$id_user',
                                    '$tanggal',
                                    '$status',
                                    '$keterangan'
                                )";

                $insert_absen = mysqli_query($koneksi->koneksi, $query_absen);

                if ($insert_absen) {
                    echo "<script>alert('Data absensi berhasil ditambahkan');window.location='../Views/v_daftar_absensi.php'</script>";
                } else {
                    echo "<script>alert('Gagal menambah data absensi');window.location='../Views/v_tambah_absen.php'</script>";
                }

            } else {
                echo "<script>alert('Gagal membuat user siswa');window.location='../Views/v_tambah_absen.php'</script>";
            }

        } else {
            echo "<script>alert('Gagal menambah data siswa');window.location='../Views/v_tambah_absen.php'</script>";
        }
        exit;
    }
}
?>
