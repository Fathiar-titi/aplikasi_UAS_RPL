<?php
session_start();
include "config/database.php";

if(!isset($_SESSION['user'])){
header("Location: login.php");
}

$user = $_SESSION['user'];

$data = mysqli_query($conn,"SELECT * FROM pengumuman ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>
<title>Pengumuman</title>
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

<h1>Pengumuman Sekolah</h1>

<?php if($user['role']=="guru"){ ?>

<form action="tambah_pengumuman.php" method="POST">

<label>Judul Pengumuman</label>
<input type="text" name="judul" required>

<label>Isi Pengumuman</label>
<textarea name="isi" required></textarea>

<button name="submit">Tambah Pengumuman</button>

</form>

<br>

<?php } ?>

<h2>Daftar Pengumuman</h2>

<?php while($p=mysqli_fetch_assoc($data)){ ?>

<div class="task">

<h3><?php echo $p['judul']; ?></h3>

<p><?php echo $p['isi']; ?></p>

<small><?php echo $p['tanggal']; ?></small>

<?php if($user['role']=="guru"){ ?>

<br><br>

<a href="hapus_pengumuman.php?id=<?php echo $p['id']; ?>" 
onclick="return confirm('Yakin ingin menghapus pengumuman ini?')">

<button style="background:#e74c3c;color:white;border:none;padding:8px 12px;border-radius:5px;cursor:pointer;">
Hapus
</button>

</a>

<?php } ?>

</div>

<?php } ?>

<br>

<a href="dashboard.php" class="btn-back">Kembali ke Beranda</a>

</div>

</body>
</html>