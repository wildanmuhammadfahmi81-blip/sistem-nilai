<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login | Sistem Sekolah</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #0d6efd, #0b5ed7);
      min-height: 100vh;
    }
    .card {
      border-radius: 15px;
    }
  </style>
</head>
<body class="d-flex justify-content-center align-items-center">

<div class="card shadow-lg p-4" style="width: 380px;">
  <h3 class="text-center mb-3">🏫 Login Sekolah</h3>
  <p class="text-center text-muted">Guru & Murid</p>

  <?php if (isset($_GET['error'])) { ?>
    <div class="alert alert-danger text-center">
      Email atau password salah!
    </div>
  <?php } ?>

  <form method="POST" action="proses_login.php">
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">
      Login
    </button>
  </form>

  <p class="text-center mt-3">
  Belum punya akun?
  <a href="register.php" class="fw-semibold text-primary">
    Daftar di sini
  </a>
</p>

  <p class="text-center mt-3 text-muted" style="font-size: 13px;">
    © <?= date('Y') ?> Sistem Informasi Sekolah
  </p>
</div>

</body>
</html>
