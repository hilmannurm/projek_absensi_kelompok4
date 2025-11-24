<?php
include_once 'm_koneksi.php';
class m_user{

    function cek_login($username, $password_input) // password_input adalah teks biasa
    {
        $koneksi = new m_koneksi();
        $conn = $koneksi->koneksi;
        
        // *KEAMANAN:* Melindungi dari SQL Injection dasar
        $username_clean = $conn->real_escape_string($username);
        
        $sql = "SELECT id_user, username, password, role FROM tb_user WHERE username = '$username_clean'";
        
        $query = mysqli_query($conn, $sql);
        $user_data = mysqli_fetch_object($query);
        
        if ($user_data) {
            // *PERBAIKAN KRITIS:* Menggunakan password_verify() untuk hash
            if (password_verify($password_input, $user_data->password)) { 
                return $user_data; // Login berhasil
            }
        }
        
        return false; // Login gagal
    }

    function tampil_data() 
    {
        $koneksi = new m_koneksi();
        $sql = "SELECT * FROM tb_user";
        $query = mysqli_query($koneksi->koneksi , $sql);
        if ($query->num_rows> 0) {
          while ($data = mysqli_fetch_object($query)) {
             $result[] = $data;
          }
          return $result;   
        } 
        
    }

function tampil_by_id($id) {
    $koneksi = new m_koneksi();

    $sql = "SELECT * FROM tb_user WHERE id_user = '$id'";
    $query = mysqli_query($koneksi->koneksi, $sql);

    return mysqli_fetch_object($query);

}


    function tambah_data($username, $password, $role) 
    {

        $koneksi = new m_koneksi();
        $sql = "INSERT INTO tb_user (username, password, role) VALUES ( '$username', '$password', '$role')";
        return mysqli_query($koneksi->koneksi, $sql);

    }


    function ubah_data($id_user , $username , $password) 
    {
        $koneksi = new m_koneksi();

        $sql = "UPDATE tb_user SET username = '$username' , password = '$password' WHERE id_user = '$id_user'";

        return mysqli_query($koneksi->koneksi, $sql);
        

    }

    function hapus_data($id_user) 
    {
        $koneksi = new m_koneksi();

        $sql = "DELETE FROM tb_user WHERE id_user = '$id_user'";

        return mysqli_query($koneksi->koneksi, $sql);

 
    }

    
    

}