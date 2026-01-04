<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'guru') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Guru</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <span class="navbar-brand">🏫 Dashboard Guru</span>
    <div class="ms-auto text-white">
      <?= $_SESSION['nama']; ?> |
      <a href="../logout.php" class="text-white text-decoration-none">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <div class="row g-4">

    <div class="col-md-4">
      <div class="card shadow text-center">
        <div class="card-body">
          <h5>📚 Data Murid</h5>
          <p>Kelola data murid</p>
          <a href="murid/index.php" class="btn btn-primary btn-sm">Buka</a>

        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow text-center">
        <div class="card-body">
          <h5>📝 Input Nilai</h5>
          <p>Kelola nilai murid</p>
          <a href="nilai/index.php" class="btn btn-success btn-sm">Buka</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow text-center">
        <div class="card-body">
          <h5>📢 Pengumuman</h5>
          <p>Buat pengumuman</p>
          <a href="#" class="btn btn-warning btn-sm">Buka</a>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>
