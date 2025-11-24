

<?php
// ambil model
include "../Models/m_absensi.php";
$absensi = new m_absensi();

// ambil data hasil JOIN 3 tabel
$users = $absensi->tampil_data();
?>

<?php include "../Controller/auth_admin.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aplikasi Absensi Siswa</title>
  <link rel="stylesheet" href="../Assets/style_daftar_absen.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4><i class="fa-solid fa-fingerprint me-2"></i>ABSENSI SISWA</h4>
    <a href="v_daftar_absensi.php" class="active"><i class="fa-solid fa-address-book me-2"></i>Daftar Absensi</a>
    <a href="v_tambah_absen.php"><i class="fa-solid fa-calendar-check me-2"></i>Tambah Absensi</a>
    <a href="v_daftar_user.php"><i class="fa-solid fa-list me-2"></i>Data Siswa</a>
    <a href="../Controller/c_logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Log-Out</a>
  </div>

  <!-- Konten utama -->
  <div class="content">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Absensi</h5>
      </div>

      <!-- Tabel CRUD Absensi -->
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-secondary">
          <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Jenis Kelamin</th>
            <th>Kelas</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Keterangan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
$no = 1;
foreach ($users as $data): 
?>
<tr>
    <td><?= $no++; ?></td>

    <td><?= $data['nama_siswa'] ?></td>
    <td><?= $data['jk'] ?></td>
    <td><?= $data['kelas'] ?></td>

    <td><?= $data['tanggal'] ?></td>
    <td><?= $data['status'] ?></td>
    <td><?= $data['keterangan'] ?></td>

    <td>
    <a href="v_edit_absen.php?id_absensi=<?= $data['id_absensi']; ?>" 
    class="btn btn-warning btn-sm">Edit</a>



        <a href="../Controller/c_absensi.php?aksi=hapus&id_absensi=<?= $data['id_absensi']; ?>" 
           onclick="return confirm('Anda yakin mau menghapus data ini?')" 
           class="btn btn-danger btn-sm">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
