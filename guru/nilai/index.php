<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'guru') {
  header("Location: ../../login.php");
  exit;
}

include '../../koneksi.php';

$data = mysqli_query($koneksi, "
  SELECT nilai.*, murid.nama, kelas.nama_kelas
  FROM nilai
  JOIN murid ON nilai.murid_id = murid.id
  JOIN kelas ON murid.kelas_id = kelas.id
  ORDER BY murid.nama
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Data Nilai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h3>📊 Data Nilai Murid</h3>
  <a href="tambah.php" class="btn btn-success mb-3">+ Input Nilai</a>

 <table class="table table-bordered">
  <tr class="table-success">
    <th>No</th>
    <th>Nama Murid</th>
    <th>Kelas</th>
    <th>Mapel</th>
    <th>Nilai</th>
    <th>Semester</th>
    <th>Aksi</th>
  </tr>

  <?php $no=1; while ($n = mysqli_fetch_assoc($data)) { ?>
  <tr>
    <td><?= $no++ ?></td>
    <td><?= $n['nama'] ?></td>
    <td><?= $n['nama_kelas'] ?></td>
    <td><?= $n['mapel'] ?></td>
    <td><?= $n['nilai'] ?></td>
    <td><?= $n['semester'] ?></td>
    <td>
      <a href="edit.php?id=<?= $n['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
      <a href="hapus.php?id=<?= $n['id'] ?>" 
         class="btn btn-danger btn-sm"
         onclick="return confirm('Hapus nilai ini?')">
         Hapus
      </a>
    </td>
  </tr>
  <?php } ?>
</table>

  <a href="../dashboard.php">⬅ Kembali</a>
</div>

</body>
</html>
