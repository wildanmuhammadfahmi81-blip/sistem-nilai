session_start();
include '../koneksi.php';

$nis = $_POST['nis'];
$password = md5($_POST['password']);

$login = mysqli_query($koneksi,
  "SELECT * FROM murid 
   WHERE nis='$nis' AND password='$password'"
);

$data = mysqli_fetch_assoc($login);

if ($data) {
  $_SESSION['login'] = true;
  $_SESSION['role'] = 'murid';
  $_SESSION['murid_id'] = $data['id'];   // 🔥 INI KUNCI
  $_SESSION['nama'] = $data['nama'];

  header("Location: dashboard.php");
} else {
  echo "Login gagal";
}
