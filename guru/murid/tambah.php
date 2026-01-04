<?php
session_start();
if ($_SESSION['role'] != 'guru') {
    header("Location: ../../login.php");
}
include '../../koneksi.php';

if (isset($_POST['simpan'])) {
  mysqli_query($koneksi, "
    INSERT INTO murid (nis, nama, kelas, alamat)
    VALUES ('$_POST[nis]', '$_POST[nama]', '$_POST[kelas]', '$_POST[alamat]')
  ");
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Murid</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h3>➕ Tambah Murid</h3>

  <form method="POST">
    <input name="nis" class="form-control mb-2" placeholder="NIS" required>
    <input name="nama" class="form-control mb-2" placeholder="Nama" required>
    <input name="kelas" class="form-control mb-2" placeholder="Kelas" required>
    <textarea name="alamat" class="form-control mb-2" placeholder="Alamat"></textarea>
    <button name="simpan" class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
