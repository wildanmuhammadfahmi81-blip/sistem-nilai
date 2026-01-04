<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'guru') {
    header("Location: ../../login.php");
    exit;
}
include '../../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "
  SELECT nilai.*, murid.nama, murid.kelas
  FROM nilai
  JOIN murid ON nilai.murid_id = murid.id
  WHERE nilai.id = '$id'
");
$n = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
  mysqli_query($koneksi, "
    UPDATE nilai SET
      mapel='$_POST[mapel]',
      nilai='$_POST[nilai]',
      semester='$_POST[semester]'
    WHERE id='$id'
  ");
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Nilai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h3>✏️ Edit Nilai</h3>

  <form method="POST">
    <div class="mb-2">
      <label>Nama Murid</label>
      <input class="form-control" value="<?= $n['nama'].' ('.$n['kelas'].')' ?>" disabled>
    </div>

    <input name="mapel" class="form-control mb-2" value="<?= $n['mapel'] ?>" required>
    <input name="nilai" type="number" class="form-control mb-2" value="<?= $n['nilai'] ?>" required>
    <input name="semester" class="form-control mb-2" value="<?= $n['semester'] ?>" required>

    <button name="update" class="btn btn-warning">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
