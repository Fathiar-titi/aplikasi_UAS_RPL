<?php
session_start();
include "config/database.php";

if(!isset($_SESSION['user'])){
header("Location: login.php");
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>

<head>

<title>Absensi</title>
<link rel="stylesheet" href="css/style.css">

</head>

<body>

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


<div class="content">

<h1>Absensi</h1>

<?php if($user['role']=="siswa"){ ?>

<!-- FORM ABSENSI SISWA -->

<form action="submit_absen.php" method="POST">

<label>Status Kehadiran</label>

<select name="status">

<option value="Hadir">Hadir</option>
<option value="Izin">Izin</option>
<option value="Sakit">Sakit</option>

</select>

<br><br>

<button type="submit" class="btn-primary">Kirim Absensi</button>

</form>

<?php } ?>


<?php if($user['role']=="guru"){ ?>

<!-- FILTER TANGGAL -->

<form method="GET">

<label>Pilih Tanggal</label>

<input type="date" name="tanggal">

<br><br>

<button type="submit" class="btn-primary">Lihat Absensi</button>

</form>

<br>

<?php

if(isset($_GET['tanggal'])){

$tanggal = $_GET['tanggal'];

$data = mysqli_query($conn,"
SELECT absensi.*, users.nama 
FROM absensi
JOIN users ON absensi.user_id = users.id
WHERE tanggal='$tanggal'
");

?>

<table border="1" cellpadding="10">

<tr>
<th>Nama Siswa</th>
<th>Status</th>
<th>Tanggal</th>
</tr>

<?php while($a=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?php echo $a['nama']; ?></td>
<td><?php echo $a['status']; ?></td>
<td><?php echo $a['tanggal']; ?></td>

</tr>

<?php } ?>

</table>

<?php } ?>

<?php } ?>


<!-- TOMBOL KEMBALI (BERLAKU UNTUK SEMUA ROLE) -->

<br>

<a href="dashboard.php" class="btn-back">Kembali ke Beranda</a>

</div>

</body>

</html>