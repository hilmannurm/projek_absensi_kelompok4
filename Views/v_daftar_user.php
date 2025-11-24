<?php include_once "../Controller/c_user.php"?>
<?php include "../Controller/auth_admin.php"; ?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aplikasi Absensi Siswa</title>
  <link rel="stylesheet" href="../Assets/style_daftar_user.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4><i class="fa-solid fa-fingerprint me-2"></i>ABSENSI SISWA</h4>
    <a href="v_daftar_absensi.php"><i class="fa-solid fa-address-book me-2"></i>Daftar Absensi</a>
    <a href="v_tambah_absen.php"><i class="fa-solid fa-calendar-check me-2"></i>Tambah Absensi</a>
    <a href="v_daftar_user.php" class="active"><i class="fa-solid fa-list me-2"></i>Data Siswa</a>
    <a href="../Controller/c_logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Log-Out</a>
  </div>

  <!-- Konten utama -->
  <div class="content">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data User</h5>
        <a href="v_tambah_data_user.php" class="btn btn-success btn-sm">
          <i class="fa-solid fa-plus me-1"></i>Tambah Data
        </a>
      </div>

      <!-- Tabel CRUD Absensi -->
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-secondary">
          <tr>
            <th>No</th>
            <th>Nama User</th>
            <th>Password</th>
            <th>Role</th>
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
            <td><?= $data->username ?></td>
            <td><?= $data->password ?></td>
            <td><?= $data->role ?></td>
            <td>
              <a href="../Controller/c_user.php?aksi=edit&id=<?= $data->id_user; ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="../Controller/c_user.php?id=<?= $data->id_user; ?>&aksi=hapus" onclick="return confirm('Anda yakin mau menghapus data ini?')" class="btn btn-danger btn-sm">Hapus</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
