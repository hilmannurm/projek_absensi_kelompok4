<?php include "../Controller/auth_admin.php"; ?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Data Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="card shadow-sm">
      <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fa-solid fa-plus me-2"></i>Update Data</h5>
      </div>
      <div class="card-body">
        <form action="../Controller/c_user.php?aksi=update" method="POST">

        <div class="mb-3">
            <input type="number" name="id_user"  class="form-control" value="<?= $users->id_user ?>" hidden>
          </div>

          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control" value="<?= $users->username ?>" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Biarkan kosong bila tidak ingin mengubahnya">
          </div>

          <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <input type="text" name="role" id="role" value="user"  class="form-control" readonly>
          </div>

          <div class="d-flex justify-content-between">
            <a href="../Views/v_daftar_user.php" class="btn btn-secondary">
              <i class="fa-solid fa-arrow-left me-1"></i>Kembali
            </a>
            <button type="submit" name="edit" class="btn btn-success">
              <i class="fa-solid fa-check me-1"></i>Update
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>

</body>
</html>
