<?php
include 'koneksi.php';

$password = password_hash("123456", PASSWORD_DEFAULT);

mysqli_query($koneksi, "INSERT INTO users (nama, email, password, role)
VALUES ('Guru Demo', 'guru@sekolah.id', '$password', 'guru')");
