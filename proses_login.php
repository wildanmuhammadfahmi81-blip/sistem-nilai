<?php
session_start();
include 'koneksi.php';

$email    = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
$user  = mysqli_fetch_assoc($query);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['login'] = true;
    $_SESSION['id']    = $user['id'];
    $_SESSION['nama']  = $user['nama'];
    $_SESSION['role']  = $user['role'];

    if ($user['role'] == 'murid') {
        $_SESSION['murid_id'] = $user['murid_id'];
        header("Location: murid/dashboard.php");
    } elseif ($user['role'] == 'guru') {
        header("Location: guru/dashboard.php");
    }

} else {
    header("Location: login.php?error=1");
}
