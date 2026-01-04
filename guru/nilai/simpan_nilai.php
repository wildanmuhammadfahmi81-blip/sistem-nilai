<?php
session_start();
include '../../koneksi.php';

$murid_id = $_POST['murid_id'];
$mapel    = $_POST['mapel'];
$nilai    = $_POST['nilai'];
$semester = $_POST['semester'];

for ($i = 0; $i < count($murid_id); $i++) {
  mysqli_query($koneksi, "
    INSERT INTO nilai (murid_id, mapel, nilai, semester)
    VALUES (
      '{$murid_id[$i]}',
      '{$mapel[$i]}',
      '{$nilai[$i]}',
      '{$semester[$i]}'
    )
  ");
}

header("Location: murid/nilai/pilih_kelas.php?success=1");
