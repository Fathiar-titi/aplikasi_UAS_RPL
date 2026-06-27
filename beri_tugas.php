<?php
include "config/database.php";

if(isset($_POST['submit'])){

$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];
$deadline = $_POST['deadline'];

mysqli_query($conn,"INSERT INTO tugas(judul,deskripsi,deadline)
VALUES('$judul','$deskripsi','$deadline')");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Beri Tugas</title>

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
<a href="beri_tugas.php">Beri Tugas</a>

<a href="logout.php">Logout</a>

</div>

<div class="content">

<a href="dashboard.php">
<button class="btn-back">Kembali ke Beranda</button>
</a>

<h1>Beri Tugas</h1>

<form method="POST">

<label>Judul Tugas</label>
<input type="text" name="judul">

<label>Deskripsi</label>
<textarea name="deskripsi"></textarea>

<label>Deadline</label>
<input type="date" name="deadline">

<button name="submit">Simpan</button>

</form>

</div>

</body>

</html>