<?php
session_start();
include '../../koneksi.php';

$kelas_id = $_GET['kelas_id'];

$murid = mysqli_query($koneksi, "
  SELECT * FROM murid WHERE kelas_id='$kelas_id'
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Input Nilai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h4>✏️ Input Nilai Murid</h4>

<form action="simpan_nilai.php" method="POST">
  <input type="hidden" name="kelas_id" value="<?= $kelas_id ?>">

  <table class="table table-bordered">
    <tr>
      <th>Nama</th>
      <th>Mata Pelajaran</th>
      <th>Nilai</th>
      <th>Semester</th>
    </tr>

    <?php while ($m = mysqli_fetch_assoc($murid)) { ?>
    <tr>
      <td>
        <?= $m['nama'] ?>
        <input type="hidden" name="murid_id[]" value="<?= $m['id'] ?>">
      </td>
      <td><input type="text" name="mapel[]" class="form-control" required></td>
      <td><input type="number" name="nilai[]" class="form-control" required></td>
      <td>
        <select name="semester[]" class="form-select">
          <option value="Ganjil">Ganjil</option>
          <option value="Genap">Genap</option>
        </select>
      </td>
    </tr>
    <?php } ?>
  </table>

  <button class="btn btn-success">💾 Simpan Nilai</button>
</form>

</body>
</html>
