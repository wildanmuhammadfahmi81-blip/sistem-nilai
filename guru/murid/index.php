<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'guru') {
    header("Location: ../../login.php");
    exit;
}
include '../../koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM murid");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Data Murid</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h3>📚 Data Murid</h3>
  <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Murid</a>

  <table class="table table-bordered table-striped">
    <tr class="table-primary">
      <th>No</th>
      <th>NIS</th>
      <th>Nama</th>
      <th>Kelas</th>
      <th>Alamat</th>
      <th>Aksi</th>
    </tr>
    <?php $no=1; while($m = mysqli_fetch_assoc($data)) { ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $m['nis'] ?></td>
      <td><?= $m['nama'] ?></td>
      <td><?= $m['kelas'] ?></td>
      <td><?= $m['alamat'] ?></td>
      <td>
        <a href="edit.php?id=<?= $m['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus.php?id=<?= $m['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>

  <a href="../dashboard.php">⬅ Kembali</a>
</div>

</body>
</html>
