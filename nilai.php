<?php
session_start();
include "config/database.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Query nilai berdasarkan role
if($user['role'] == "siswa"){
    // Siswa hanya melihat nilai miliknya sendiri
    $data = mysqli_query($conn,"
        SELECT pengumpulan.*, tugas.judul AS judul_tugas, tugas.deadline, users.nama
        FROM pengumpulan
        JOIN tugas ON pengumpulan.tugas_id = tugas.id
        JOIN users ON pengumpulan.user_id = users.id
        WHERE pengumpulan.user_id = '$user[id]'
        ORDER BY pengumpulan.tanggal DESC
    ");
} else {
    // Guru melihat semua nilai siswa
    $data = mysqli_query($conn,"
        SELECT pengumpulan.*, tugas.judul AS judul_tugas, tugas.deadline, users.nama
        FROM pengumpulan
        JOIN tugas ON pengumpulan.tugas_id = tugas.id
        JOIN users ON pengumpulan.user_id = users.id
        ORDER BY tugas.judul ASC, users.nama ASC
    ");
}

// Hitung statistik nilai siswa
if($user['role'] == "siswa"){
    $stats = mysqli_query($conn,"
        SELECT 
            COUNT(*) as total_tugas,
            COUNT(nilai) as sudah_dinilai,
            AVG(nilai) as rata_rata,
            MAX(nilai) as nilai_tertinggi,
            MIN(nilai) as nilai_terendah
        FROM pengumpulan
        WHERE user_id = '$user[id]' AND nilai IS NOT NULL
    ");
    $stat = mysqli_fetch_assoc($stats);
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Nilai - Tadika Bacok</title>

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

<h1>📊 Daftar Nilai</h1>

<?php if($user['role']=="siswa" && $stat['sudah_dinilai'] > 0){ ?>

<!-- STATISTIK NILAI SISWA -->

<div class="nilai-stats">

<div class="stat-card stat-rata">
<div class="stat-number"><?php echo number_format($stat['rata_rata'],1); ?></div>
<div class="stat-label">Rata-rata</div>
</div>

<div class="stat-card stat-tertinggi">
<div class="stat-number"><?php echo $stat['nilai_tertinggi']; ?></div>
<div class="stat-label">Tertinggi</div>
</div>

<div class="stat-card stat-terendah">
<div class="stat-number"><?php echo $stat['nilai_terendah']; ?></div>
<div class="stat-label">Terendah</div>
</div>

<div class="stat-card stat-dinilai">
<div class="stat-number"><?php echo $stat['sudah_dinilai']; ?>/<?php echo $stat['total_tugas']; ?></div>
<div class="stat-label">Dinilai</div>
</div>

</div>

<?php } ?>


<!-- TABEL NILAI -->

<table class="table-nilai">

<thead>
<tr>
<th>No</th>
<th>Judul Tugas</th>
<?php if($user['role']=="guru"){ ?>
<th>Nama Siswa</th>
<?php } ?>
<th>Tanggal Kumpul</th>
<th>File</th>
<th>Nilai</th>
<th>Catatan Guru</th>
</tr>
</thead>

<tbody>

<?php 
$no = 1;
while($n = mysqli_fetch_assoc($data)){ 
?>

<tr>
<td><?php echo $no++; ?></td>

<td><?php echo $n['judul_tugas']; ?></td>

<?php if($user['role']=="guru"){ ?>
<td><?php echo $n['nama']; ?></td>
<?php } ?>

<td><?php echo date('d M Y H:i', strtotime($n['tanggal'])); ?></td>

<td>
<a href="uploads/<?php echo $n['file']; ?>" target="_blank" class="btn-file">
📎 Lihat File
</a>
</td>

<td>
<?php if($n['nilai'] !== null){ ?>
    <span class="badge-nilai <?php 
        if($n['nilai'] >= 85) echo 'nilai-a';
        elseif($n['nilai'] >= 70) echo 'nilai-b';
        elseif($n['nilai'] >= 55) echo 'nilai-c';
        else echo 'nilai-d';
    ?>">
        <?php echo $n['nilai']; ?>
    </span>
<?php } else { ?>
    <span class="badge-nilai nilai-pending">Belum dinilai</span>
<?php } ?>
</td>

<td>
<?php if($n['catatan']){ ?>
    <?php echo $n['catatan']; ?>
<?php } else { ?>
    <span style="color:#999;font-style:italic;">-</span>
<?php } ?>
</td>

</tr>

<?php } ?>

</tbody>

</table>


<br>

<a href="dashboard.php" class="btn-back">Kembali ke Beranda</a>

</div>

</body>
</html>
