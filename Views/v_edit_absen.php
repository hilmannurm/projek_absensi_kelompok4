<?php
include "../Models/m_absensi.php";

$absensi = new m_absensi();

$id = $_GET['id_absensi'];

// ambil data berdasarkan id
$result = $absensi->getById($id);
$data   = mysqli_fetch_assoc($result);
?>

<?php include "../Controller/auth_admin.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Absensi Siswa</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>

<body>

  <div class="content">
    <div class="container">
      <div class="card shadow-lg mt-4">

        <div class="card-header bg-warning text-white">
          <h5 class="mb-0">
            <i class="fa-solid fa-clipboard-user me-2"></i>Edit Absensi
          </h5>
        </div>

        <div class="card-body">

          <!-- FORM EDIT -->
          <!--  FIX 1: Ubah aksi=update → aksi=edit -->
          <form action="../Controller/c_absensi.php?aksi=edit" method="POST">

            <!-- HIDDEN INPUT WAJIB -->
            <input type="hidden" name="id_absensi" value="<?= $data['id_absensi']; ?>">
            <input type="hidden" name="id_user" value="<?= $data['id_user']; ?>">
            <input type="hidden" name="id_siswa" value="<?= $data['id_siswa']; ?>">

            <!-- Nama Siswa -->
            <!-- FIX 2: name="nama" → name="nama_siswa" -->
            <div class="mb-3">
              <label class="form-label">
                <i class="fa-solid fa-user me-2"></i>Nama Siswa
              </label>
              <input type="text" name="nama_siswa" class="form-control" 
                     value="<?= $data['nama_siswa']; ?>" required>
            </div>

            <!-- Jenis Kelamin -->
            <div class="mb-3">
              <label class="form-label">
                <i class="fa-solid fa-person-half-dress me-2"></i>Jenis Kelamin
              </label>
              <div class="d-flex gap-4">
                <div class="form-check">
                  <input class="form-check-input" type="radio" 
                         name="jk" value="laki-laki"
                         <?= ($data['jk']=='laki-laki') ? 'checked' : ''; ?>>
                  <label class="form-check-label">Laki-laki</label>
                </div>

                <div class="form-check">
                  <input class="form-check-input" type="radio" 
                         name="jk" value="perempuan"
                         <?= ($data['jk']=='perempuan') ? 'checked' : ''; ?>>
                  <label class="form-check-label">Perempuan</label>
                </div>
              </div>
            </div>

            <!-- Kelas -->
            <div class="mb-3">
              <label class="form-label">
                <i class="fa-solid fa-people-roof me-2"></i>Kelas
              </label>
              <input type="text" name="kelas" class="form-control" 
                     value="<?= $data['kelas']; ?>" required>
            </div>

            <!-- Tanggal -->
            <div class="mb-3">
              <label class="form-label">
                <i class="fa-solid fa-calendar-days me-2"></i>Tanggal
              </label>
              <input type="date" name="tanggal" class="form-control" 
                     value="<?= $data['tanggal']; ?>" required>
            </div>

            <!-- Status -->
            <div class="mb-3">
              <label class="form-label">
                <i class="fa-solid fa-check-double me-2"></i>Status
              </label>
              <select name="status" class="form-select" required>
                <option value="hadir"     <?= ($data['status']=='hadir') ? 'selected' : ''; ?>>Hadir</option>
                <option value="izin"      <?= ($data['status']=='izin') ? 'selected' : ''; ?>>Izin</option>
                <option value="sakit"     <?= ($data['status']=='sakit') ? 'selected' : ''; ?>>Sakit</option>
                <option value="alpa"      <?= ($data['status']=='alpa') ? 'selected' : ''; ?>>Alpa</option>
              </select>
            </div>

            <!-- Keterangan -->
            <div class="mb-3">
              <label class="form-label">
                <i class="fa-solid fa-note-sticky me-2"></i>Keterangan
              </label>
              <input type="text" name="keterangan" class="form-control" 
                     value="<?= $data['keterangan']; ?>">
            </div>

            <!-- Tombol -->
            <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-warning me-2">
                <i class="fa-solid fa-save me-1"></i>Perbarui
              </button>
              <a href="v_daftar_absensi.php" class="btn btn-secondary">Kembali</a>
            </div>

          </form>

        </div>

      </div>
    </div>
  </div>

</body>
</html>
