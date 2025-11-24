<?php

class m_koneksi
{

private $host = "localhost",
$username = "root",
$pass = "",
$db = "absensi_kelompok4";  //menyesuaikan dengan nama data base

public $koneksi;

// membuat konstrak yang dimana fungsi ini akan dijalankan otomatis ketika kita membuat objek dari kelas koneksi
function __construct()
{
    // untuk menghubungkan file php dengan database yang kita gunakan
    $this->koneksi = mysqli_connect($this->host, $this->username,
    $this->pass, $this->db, 3306);

        if ($this->koneksi) {
            //echo "koneksi kedatabase " .$this->db . "berhasil";
            // mengecek properti koneksi berhasil atau gagal
            return $this->koneksi;
        } else {
            // memunculkan pesan error jika koneksi kedatabase gagal
            die("koneksi kedatabase gagal" . mysqli_connect_error());
        }
    }
}


$koneksi = new m_koneksi();

?>