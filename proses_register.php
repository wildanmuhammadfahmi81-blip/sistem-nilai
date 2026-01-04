include 'koneksi.php';

$nama     = $_POST['nama'];
$email    = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role     = $_POST['role'];
$kelas_id = $_POST['kelas_id'] ?? null;

// Cek email
$cek = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($cek) > 0) {
  header("Location: register.php?error=1");
  exit;
}

$murid_id = null;

if ($role == 'murid') {
  if (!$kelas_id) die("Kelas wajib dipilih!");

  // Insert murid dulu (nis sementara)
  mysqli_query($koneksi, "
    INSERT INTO murid (nama, kelas_id)
    VALUES ('$nama', '$kelas_id')
  ");

  $murid_id = mysqli_insert_id($koneksi);

  // Auto-generate NIS
  $nis = date('Y') . str_pad($murid_id, 5, '0', STR_PAD_LEFT);

  mysqli_query($koneksi, "
    UPDATE murid SET nis='$nis' WHERE id='$murid_id'
  ");
}

// Insert user
mysqli_query($koneksi, "
  INSERT INTO users (nama, email, password, role, murid_id)
  VALUES ('$nama', '$email', '$password', '$role', ".($murid_id ?? 'NULL').")
");

header("Location: login.php?success=1");
