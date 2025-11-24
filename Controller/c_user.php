<?php
include "../Models/m_user.php";

// membuat objek dari kelas m_user
$user = new m_user();

try {
    // untuk mengecek apakah ada aksi dari tombol
    if (!empty($_GET['aksi'])) {

        // aksi tambah/edit (bukan hapus)
        if ($_GET['aksi'] != "hapus") {

            if ($_GET['aksi'] == 'edit') {
                
                $id = $_GET['id']; //$id user disini bebas tidak diambil dari mana aja

                $users = $user->tampil_by_id($id); //$user berasal dari baris 40

                include_once '../Views/v_update_data_user.php';


            }else {
                 // didapat dari inputan user pada halaman v_tambah_data_user
            $id = $_POST['id_user'];
            $username = $_POST['username'];
            $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = $_POST['role'];

            if ($_GET['aksi'] == "tambah") {
                $query = $user->tambah_data($username, $pass, $role);
                if ($query) {
                    echo "<script>alert('Data berhasil ditambahkan');window.location='../Views/v_daftar_user.php'</script>";
                } else {
                    echo "<script>alert('Data gagal ditambahkan');window.location='../Views/v_tambah_data_user.php'</script>";
                }
            }elseif ($_GET['aksi'] == "update") {
                $hasil = $user->ubah_data($id, $username, $pass);//variabel bebas
                // var_dump($hasil);
                // exit;
                if ($hasil) {
                    echo "<script>alert('Data berhasil diubah');window.location='../Views/v_daftar_user.php'</script>";
                } else {
                    echo "<script>alert('Data gagal diubah');window.location='../Views/v_update_data_user.php'</script>";
                }
            }
        }

           

        } else {

            // $id_user = $_GET['hapus'];
            $result = $user->hapus_data($_GET['id']);
            

            // $result = $user->hapus_data($_GET['id_user']);

            if ($result) {
                echo "<script>alert('Data berhasil dihapus');window.location='../Views/v_daftar_user.php'</script>";
            } else {
                echo "<script>alert('Data gagal dihapus');window.location='../Views/v_daftar_user.php'</script>";
            }
        }

    } else {
        // memanggil fungsi tampil_data yang ada di kelas m_user
        $users = $user->tampil_data();
    }

} catch (Exception $e) {
    echo $e->getMessage();
}