<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register | Sistem Sekolah</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #198754, #0d6efd);
      min-height: 100vh;
    }
    .card {
      border-radius: 15px;
    }
  </style>
</head>
<body class="d-flex justify-content-center align-items-center">

<div class="card shadow p-4" style="width: 420px;">
  <h3 class="text-center mb-3">📝 Register Akun</h3>

  <?php if (isset($_GET['error'])) { ?>
    <div class="alert alert-danger text-center">
      Email sudah terdaftar!
    </div>
  <?php } ?>

  <form method="POST" action="proses_register.php">
    <div class="mb-3">
      <label class="form-label">Nama Lengkap</label>
      <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Daftar Sebagai</label>
      <select name="role" class="form-select" required>
        <option value="">-- Pilih --</option>
        <option value="guru">Guru</option>
        <option value="murid">Murid</option>
      </select>
    </div>

    <div class="mb-3 d-none" id="kelasField">
  <label class="form-label">Kelas</label>
  <select name="kelas_id" class="form-select">
    <option value="">-- Pilih Kelas --</option>
    <?php
      include 'koneksi.php';
      $kelas = mysqli_query($koneksi, "SELECT * FROM kelas");
      while ($k = mysqli_fetch_assoc($kelas)) {
        echo "<option value='{$k['id']}'>{$k['nama_kelas']}</option>";
      }
    ?>
  </select>
</div>

    <div class="mb-3 d-none" id="nisField">
  <label class="form-label">NIS / NISN</label>
  <input type="text" name="nis" class="form-control">
</div>

    <button type="submit" class="btn btn-success w-100">
      Register
    </button>
  </form>

  <p class="text-center mt-3">
    Sudah punya akun?
    <a href="login.php">Login</a>
  </p>
</div>

</body>
</html>

<script>
  const role = document.querySelector('select[name="role"]');
  const kelasField = document.getElementById('kelasField');

  role.addEventListener('change', function () {
    if (this.value === 'murid') {
      kelasField.classList.remove('d-none');
    } else {
      kelasField.classList.add('d-none');
    }
  });
</script>
