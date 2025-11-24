<?php include "../Controller/auth_admin.php"; ?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Absensi Siswa</title>
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  <!-- CSS -->
  <link rel="stylesheet" href="../Assets/style_tambah_absen.css">
</head>

<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4><i class="fa-solid fa-fingerprint me-2"></i>ABSENSI SISWA</h4>
    <a href="v_daftar_absensi.php"><i class="fa-solid fa-address-book me-2"></i>Daftar Absensi</a>
    <a href="v_tambah_absen.php" class="active"><i class="fa-solid fa-calendar-check me-2"></i>Tambah Absensi</a>
    <a href="v_daftar_user.php"><i class="fa-solid fa-list me-2"></i>Data Siswa</a>
    <a href="../Controller/c_logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Log-Out</a>
  </div>

  <!-- Konten Utama -->
  <div class="content">
    <div class="container">
      <div class="card shadow-lg mt-4">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0"><i class="fa-solid fa-clipboard-user me-2"></i>Form Tambah Absensi</h5>
        </div>

        <div class="card-body">
          <form action="../Controller/c_absensi.php?aksi=tambah" method="POST">
            

            <div class="mb-3">
              <label for="nama" class="form-label"><i class="fa-solid fa-user me-2"></i>Nama Siswa</label>
              <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan Nama Siswa" required>
            </div>

        
            <div class="mb-3">
              <label class="form-label">
              <i class="fa-solid fa-person-half-dress me-2"></i>Jenis Kelamin
            </label>

            <div class="d-flex gap-4">

            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="jk" id="jk_laki" value="laki-laki" required>
              <label class="form-check-label" for="jk_laki">Laki-laki</label>
            </div>

            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="jk" id="jk_perempuan" value="perempuan">
              <label class="form-check-label" for="jk_perempuan">Perempuan</label>
           </div>
        </div>
  </div>      

            <!-- Kelas -->
            <div class="mb-3">
              <label for="kelas" class="form-label"><i class="fa-solid fa-people-roof me-2"></i>Kelas</label>
              <input type="text" name="kelas" id="kelas" class="form-control" placeholder="Kelas">
            </div>

            <!-- Tanggal -->
            <div class="mb-3">
              <label for="tanggal" class="form-label"><i class="fa-solid fa-calendar-days me-2"></i>Tanggal</label>
              <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <!-- Status -->
            <div class="mb-3">
              <label for="status" class="form-label"><i class="fa-solid fa-check-double me-2"></i>Status Kehadiran</label>
              <select name="status" id="status" class="form-select" required>
                <option value="">-- Pilih Status --</option>
                <option value="hadir">Hadir</option>
                <option value="izin">Izin</option>
                <option value="sakit">Sakit</option>
                <option value="alpa">Alpa</option>
              </select>
            </div>

            <!-- Keterangan -->
            <div class="mb-3">
              <label for="keterangan" class="form-label"><i class="fa-solid fa-note-sticky me-2"></i>Keterangan</label>
              <input type="text" name="keterangan" id="keterangan" class="form-control" placeholder="Opsional">
            </div>

            <!-- Tombol -->
            <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-success me-2">
                <i class="fa-solid fa-save me-1"></i>Tambah Absen
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
