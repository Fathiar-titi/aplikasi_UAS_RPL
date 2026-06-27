<?php
session_start();
include "config/database.php";

$user = $_SESSION['user'];

$data = mysqli_query($conn,"SELECT * FROM tugas");

$today = date("Y-m-d");
?>

<!DOCTYPE html>
<html>

<head>
<title>Tugas</title>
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

<h1>Daftar Tugas</h1>

<?php while($t=mysqli_fetch_assoc($data)){ ?>

<div class="task">

<h3><?php echo $t['judul']; ?></h3>

<p><?php echo $t['deskripsi']; ?></p>

<p>Deadline : <b><?php echo $t['deadline']; ?></b></p>


<?php if($user['role']=="siswa"){ ?>

<?php
// Cek apakah siswa sudah mengumpulkan tugas ini
$cek_kumpul = mysqli_query($conn,"SELECT id FROM pengumpulan WHERE tugas_id='".$t['id']."' AND user_id='".$user['id']."'");
$sudah_kumpul = mysqli_num_rows($cek_kumpul) > 0;
?>

<?php if($sudah_kumpul){ ?>

<p style="color:#27ae60;font-weight:bold;">
✅ Tugas sudah dikumpulkan.
</p>

<?php } elseif($today <= $t['deadline']){ ?>

<form action="upload_tugas.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="tugas_id" value="<?php echo $t['id']; ?>">

<input type="file" name="file" required>

<button class="btn-primary">Upload Tugas</button>

</form>

<?php } else { ?>

<p style="color:red;font-weight:bold;">
Deadline sudah lewat, tidak bisa mengupload tugas.
</p>

<?php } ?>

<?php } ?>


<?php if($user['role']=="guru"){ ?>

<br>

<a href="lihat_pengumpulan.php?tugas_id=<?php echo $t['id']; ?>" class="btn-primary">
Lihat Pengumpulan
</a>

<?php } ?>

</div>

<?php } ?>

<br>

<a href="dashboard.php" class="btn-back">Kembali ke Beranda</a>

</div>

</body>
</html>