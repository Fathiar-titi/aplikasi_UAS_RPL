<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h2>Tadika Bacok</h2>

<a href="dashboard.php">Dashboard</a>
<a href="absensi.php">Absensi</a>
<a href="tugas.php">Tugas</a>
<a href="pengumuman.php">Pengumuman</a>
<a href="nilai.php">Nilai</a>

<?php if($user['role']=="guru"){ ?>
<a href="beri_tugas.php">Beri Tugas</a>
<?php } ?>

<a href="logout.php">Logout</a>

</div>


<!-- CONTENT -->

<div class="content">

<h1>Dashboard</h1>

<p>Selamat datang <b><?php echo $user['nama']; ?></b></p>

<br>

<div class="card-container">

<!-- CARD ABSENSI -->

<a href="absensi.php" class="card-link">

<div class="card card-absensi">

<h3>Absensi</h3>

<p>Silahkan melakukan absensi hari ini</p>

</div>

</a>


<!-- CARD TUGAS -->

<a href="tugas.php" class="card-link">

<div class="card card-tugas">

<h3>Tugas</h3>

<p>Lihat tugas dari guru</p>

</div>

</a>


<!-- CARD PENGUMUMAN -->

<a href="pengumuman.php" class="card-link">

<div class="card card-pengumuman">

<h3>Pengumuman</h3>

<p>Lihat pengumuman sekolah</p>

</div>

</a>


<!-- CARD NILAI -->

<a href="nilai.php" class="card-link">

<div class="card card-nilai">

<h3>Nilai</h3>

<p><?php echo ($user['role']=='guru') ? 'Kelola nilai tugas siswa' : 'Lihat nilai tugas kamu'; ?></p>

</div>

</a>

</div>

</div>

</body>
</html>