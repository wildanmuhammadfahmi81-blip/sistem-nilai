<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'guru') {
    header("Location: ../../login.php");
    exit;
}
include '../../koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM nilai WHERE id='$id'");
header("Location: index.php");
