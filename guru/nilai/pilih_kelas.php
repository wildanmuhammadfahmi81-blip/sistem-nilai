<?php
session_start();
include '../../koneksi.php';

if ($_SESSION['role'] != 'guru') {
  header("Location: ../../login.php");
  exit;
}

$kelas = mysqli_query($koneksi, "SELECT * FROM kelas");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Pilih Kelas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h4>📚 Pilih Kelas</h4>

<form action="input_nilai.php" method="GET">
  <select name="kelas_id" class="form-select mb-3" required>
    <option value="">-- Pilih Kelas --</option>
    <?php while ($k = mysqli_fetch_assoc($kelas)) { ?>
      <option value="<?= $k['id'] ?>"><?= $k['nama_kelas'] ?></option>
    <?php } ?>
  </select>

  <button class="btn btn-primary">Lanjut</button>
</form>

</body>
</html>
