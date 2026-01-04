<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'murid') {
    header("Location: ../login.php");
    exit;
}

include '../../koneksi.php';

$murid_id = $_SESSION['murid_id'];

$data = mysqli_query($koneksi, "
  SELECT nilai.mapel, nilai.nilai, nilai.semester
  FROM nilai
  WHERE nilai.murid_id = '$murid_id'
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Nilai Saya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h3 class="mb-3">📘 Nilai Saya</h3>
  <p class="text-muted">Nama: <b><?= $_SESSION['nama'] ?></b></p>

  <table class="table table-bordered table-striped">
    <tr class="table-primary">
      <th>No</th>
      <th>Mata Pelajaran</th>
      <th>Nilai</th>
      <th>Semester</th>
    </tr>

    <?php if(mysqli_num_rows($data) > 0) { ?>
      <?php $no=1; while($n = mysqli_fetch_assoc($data)) { ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $n['mapel'] ?></td>
        <td>
          <span class="badge bg-success fs-6">
            <?= $n['nilai'] ?>
          </span>
        </td>
        <td><?= $n['semester'] ?></td>
      </tr>
      <?php } ?>
    <?php } else { ?>
      <tr>
        <td colspan="4" class="text-center text-muted">
          Belum ada nilai
        </td>
      </tr>
    <?php } ?>
  </table>

  <a href="/sekolah/murid/dashboard.php" class="btn btn-secondary">
  ⬅ Kembali ke Dashboard
</a>
</div>

</body>
</html>
