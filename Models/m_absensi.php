<?php
include 'm_koneksi.php';

class m_absensi {

    // TAMPIL DATA ABSENSI + USER + SISWA
    public function tampil_data() {
        $koneksi = new m_koneksi();

        $query = "SELECT 
                    a.id_absensi,
                    a.tanggal,
                    a.status,
                    a.keterangan,
                    u.id_user,
                    s.id_siswa,
                    s.nama_siswa,
                    s.jk,
                    s.kelas
                  FROM tb_absensi a
                  JOIN tb_user u ON a.id_user = u.id_user
                  JOIN tb_siswa s ON u.id_siswa = s.id_siswa
                  ORDER BY a.id_absensi ASC";

        return mysqli_query($koneksi->koneksi, $query);
    }

    // GET BY ID (ABSENSI + USER + SISWA)
    public function getById($id_absensi) {
        $koneksi = new m_koneksi();

        $query = "SELECT 
                    a.id_absensi,
                    a.tanggal,
                    a.status,
                    a.keterangan,
                    u.id_user,
                    s.id_siswa,
                    s.nama_siswa,
                    s.jk,
                    s.kelas
                  FROM tb_absensi a
                  JOIN tb_user u ON a.id_user = u.id_user
                  JOIN tb_siswa s ON u.id_siswa = s.id_siswa
                  WHERE a.id_absensi = '$id_absensi'";

        return mysqli_query($koneksi->koneksi, $query);
    }

    // UNTUK DROPDOWN USER
    public function data_user() {
        $koneksi = new m_koneksi();

        $query = "SELECT 
                    u.id_user, 
                    s.nama_siswa
                  FROM tb_user u
                  JOIN tb_siswa s ON u.id_siswa = s.id_siswa
                  WHERE u.role = 'user'
                  ORDER BY s.nama_siswa ASC";

        return mysqli_query($koneksi->koneksi, $query);
    }

    // SIMPAN ABSENSI
    public function simpan($id_user, $tanggal, $status, $keterangan) {
        $koneksi = new m_koneksi();
        $query = "INSERT INTO tb_absensi VALUES(
                    '',
                    '$id_user',
                    '$tanggal',
                    '$status',
                    '$keterangan'
                )";
        return mysqli_query($koneksi->koneksi, $query);
    }

    // UPDATE ABSENSI + SISWA
    public function update($id_absensi, $id_user, $id_siswa, 
                           $nama, $jk, $kelas, 
                           $tanggal, $status, $keterangan)
    {
        $koneksi = new m_koneksi();

        // update siswa
        $query_siswa = "UPDATE tb_siswa SET
                            nama_siswa = '$nama',
                            jk = '$jk',
                            kelas = '$kelas'
                        WHERE id_siswa = '$id_siswa'";
        mysqli_query($koneksi->koneksi, $query_siswa);

        // update absensi
        $query_absensi = "UPDATE tb_absensi SET
                            id_user = '$id_user',
                            tanggal = '$tanggal',
                            status = '$status',
                            keterangan = '$keterangan'
                        WHERE id_absensi = '$id_absensi'";

        return mysqli_query($koneksi->koneksi, $query_absensi);
    }

    // HAPUS
    public function hapus($id_absensi) {
        $koneksi = new m_koneksi();
        $query = "DELETE FROM tb_absensi WHERE id_absensi = '$id_absensi'";
        return mysqli_query($koneksi->koneksi, $query);
    }
}
?>
