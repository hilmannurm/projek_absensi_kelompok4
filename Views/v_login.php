<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>

  <link rel="stylesheet" href="../Assets/style_login.css">
</head>

<body>
  <div class="bg-shape one"></div>
  <div class="bg-shape two"></div>

  <div class="login-box">
    <div class="login-header">
      <h2>Login</h2>
      <p>Silakan masuk untuk melanjutkan</p>
    </div>

    <!-- FORM LOGIN -->
    <form method="post" action="../Controller/c_login.php ">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" placeholder="Masukkan username..." required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Masukkan password..." required>

      <button type="submit" name="login">Masuk</button>
    </form>

  </div>
</body>
</html>
