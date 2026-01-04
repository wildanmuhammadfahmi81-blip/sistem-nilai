<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'guru') {
  header("Location: ../../login.php");
  exit;
}

include '../../koneksi.php';

/* ambil murid + nama kelas */
$murid = mysqli_query($koneksi, "
  SELECT murid.id, murid.nama, kelas.nama_kelas
  FROM murid
  JOIN kelas ON murid.kelas_id = kelas.id
  ORDER BY kelas.nama_kelas, murid.nama
");

/* simpan nilai */
if (isset($_POST['simpan'])) {
  $murid_id = $_POST['murid_id'];
  $mapel    = $_POST['mapel'];
  $nilai    = $_POST['nilai'];
  $semester = $_POST['semester'];

  mysqli_query($koneksi, "
    INSERT INTO nilai (murid_id, mapel, nilai, semester)
    VALUES ('$murid_id', '$mapel', '$nilai', '$semester')
  ");

  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Input Nilai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h3>📝 Input Nilai Murid</h3>

  <form method="POST">

    <div class="mb-3">
      <label class="form-label">Nama Murid</label>
      <select name="murid_id" class="form-select" required>
        <option value="">-- Pilih Murid --</option>
        <?php while ($m = mysqli_fetch_assoc($murid)) { ?>
          <option value="<?= $m['id'] ?>">
            <?= $m['nama'] ?> - <?= $m['nama_kelas'] ?>
          </option>
        <?php } ?>
      </select>
    </div>

    <div class="mb-2">
      <input name="mapel" class="form-control" placeholder="Mata Pelajaran" required>
    </div>

    <div class="mb-2">
      <input name="nilai" type="number" class="form-control" placeholder="Nilai" required>
    </div>

    <div class="mb-3">
      <select name="semester" class="form-select" required>
        <option value="">-- Pilih Semester --</option>
        <option value="Ganjil">Ganjil</option>
        <option value="Genap">Genap</option>
      </select>
    </div>

    <button name="simpan" class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>

  </form>
</div>

</body>
</html>
