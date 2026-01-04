<?php
include '../../koneksi.php';
$id = $_GET['id'];

if (isset($_POST['update'])) {
  mysqli_query($koneksi, "
    UPDATE murid SET
    nis='$_POST[nis]',
    nama='$_POST[nama]',
    kelas='$_POST[kelas]',
    alamat='$_POST[alamat]'
    WHERE id='$id'
  ");
  header("Location: index.php");
}

$data = mysqli_query($koneksi, "SELECT * FROM murid WHERE id='$id'");
$m = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Murid</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h3>✏️ Edit Murid</h3>

  <form method="POST">
    <input name="nis" class="form-control mb-2" value="<?= $m['nis'] ?>" required>
    <input name="nama" class="form-control mb-2" value="<?= $m['nama'] ?>" required>
    <input name="kelas" class="form-control mb-2" value="<?= $m['kelas'] ?>" required>
    <textarea name="alamat" class="form-control mb-2"><?= $m['alamat'] ?></textarea>
    <button name="update" class="btn btn-warning">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
