<?php
session_start();
include "config/database.php";

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != "guru"){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$tugas_id = $_GET['tugas_id'];

// Ambil info tugas
$tugas_info = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM tugas WHERE id='$tugas_id'"));

// Ambil data pengumpulan
$data = mysqli_query($conn,"
SELECT pengumpulan.*, users.nama 
FROM pengumpulan
JOIN users ON pengumpulan.user_id = users.id
WHERE tugas_id='$tugas_id'
ORDER BY users.nama ASC
");

// Hitung statistik
$stat_query = mysqli_query($conn,"
    SELECT 
        COUNT(*) as total,
        COUNT(nilai) as sudah_dinilai,
        AVG(nilai) as rata_rata
    FROM pengumpulan 
    WHERE tugas_id='$tugas_id' AND nilai IS NOT NULL
");
$stat = mysqli_fetch_assoc($stat_query);

$sukses = isset($_GET['status']) && $_GET['status'] == 'sukses';
?>

<!DOCTYPE html>
<html>

<head>
<title>Pengumpulan Tugas - Tadika Bacok</title>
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

<a href="tugas.php">
<button class="btn-back">← Kembali ke Tugas</button>
</a>

<h1>📋 Pengumpulan Tugas</h1>

<?php if($tugas_info){ ?>
<div class="tugas-info-card">
<h3><?php echo $tugas_info['judul']; ?></h3>
<p><?php echo $tugas_info['deskripsi']; ?></p>
<p><strong>Deadline:</strong> <?php echo date('d M Y', strtotime($tugas_info['deadline'])); ?></p>
</div>
<?php } ?>


<?php if($sukses){ ?>
<div class="alert-sukses">
✅ Nilai berhasil disimpan!
</div>
<?php } ?>


<!-- STATISTIK -->
<div class="nilai-stats" style="margin-bottom:20px;">

<div class="stat-card stat-dinilai">
<div class="stat-number"><?php echo mysqli_num_rows($data); ?></div>
<div class="stat-label">Total Pengumpulan</div>
</div>

<div class="stat-card stat-rata">
<div class="stat-number"><?php echo $stat['sudah_dinilai']; ?>/<?php echo $stat['total']; ?></div>
<div class="stat-label">Sudah Dinilai</div>
</div>

<?php if($stat['rata_rata']){ ?>
<div class="stat-card stat-tertinggi">
<div class="stat-number"><?php echo number_format($stat['rata_rata'],1); ?></div>
<div class="stat-label">Rata-rata Nilai</div>
</div>
<?php } ?>

</div>


<!-- Reset pointer data -->
<?php 
mysqli_data_seek($data, 0);
?>

<!-- TABEL PENGUMPULAN + PENILAIAN -->

<table class="table-nilai">

<thead>
<tr>
<th>No</th>
<th>Nama Siswa</th>
<th>File</th>
<th>Tanggal Upload</th>
<th>Nilai</th>
<th>Catatan</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php 
$no = 1;
while($p = mysqli_fetch_assoc($data)){ 
?>

<tr>
<td><?php echo $no++; ?></td>

<td><strong><?php echo $p['nama']; ?></strong></td>

<td>
<a href="uploads/<?php echo $p['file']; ?>" target="_blank" class="btn-file">
📎 Lihat File
</a>
</td>

<td><?php echo date('d M Y H:i', strtotime($p['tanggal'])); ?></td>

<td>
<?php if($p['nilai'] !== null){ ?>
    <span class="badge-nilai <?php 
        if($p['nilai'] >= 85) echo 'nilai-a';
        elseif($p['nilai'] >= 70) echo 'nilai-b';
        elseif($p['nilai'] >= 55) echo 'nilai-c';
        else echo 'nilai-d';
    ?>">
        <?php echo $p['nilai']; ?>
    </span>
<?php } else { ?>
    <span class="badge-nilai nilai-pending">Belum</span>
<?php } ?>
</td>

<td>
<?php if($p['catatan']){ ?>
    <span style="font-size:13px;"><?php echo $p['catatan']; ?></span>
<?php } else { ?>
    <span style="color:#999;font-style:italic;">-</span>
<?php } ?>
</td>

<td>
<!-- FORM BERI NILAI -->
<button class="btn-beri-nilai" onclick="toggleForm('form-<?php echo $p['id']; ?>')">
    <?php echo ($p['nilai'] !== null) ? '✏️ Edit Nilai' : '📝 Beri Nilai'; ?>
</button>
</td>

</tr>

<!-- BARIS FORM TERSEMBUNYI -->
<tr class="form-row" id="form-<?php echo $p['id']; ?>" style="display:none;">
<td colspan="7">

<form action="simpan_nilai.php" method="POST" class="form-nilai-inline">

<input type="hidden" name="pengumpulan_id" value="<?php echo $p['id']; ?>">
<input type="hidden" name="tugas_id" value="<?php echo $tugas_id; ?>">

<div class="form-nilai-group">

<div class="form-nilai-field">
<label>Nilai (0-100)</label>
<input type="number" name="nilai" min="0" max="100" 
    value="<?php echo $p['nilai']; ?>" required
    placeholder="Masukkan nilai...">
</div>

<div class="form-nilai-field" style="flex:2;">
<label>Catatan / Feedback</label>
<input type="text" name="catatan" 
    value="<?php echo $p['catatan']; ?>"
    placeholder="Berikan catatan untuk siswa...">
</div>

<div class="form-nilai-field" style="flex:0;">
<label>&nbsp;</label>
<button type="submit" name="submit_nilai" class="btn-simpan-nilai">
💾 Simpan
</button>
</div>

</div>

</form>

</td>
</tr>

<?php } ?>

</tbody>

</table>


<br>

<a href="dashboard.php" class="btn-back">Kembali ke Beranda</a>

</div>


<script>
function toggleForm(id) {
    var form = document.getElementById(id);
    if(form.style.display === "none" || form.style.display === ""){
        // Tutup semua form dulu
        var allForms = document.querySelectorAll('.form-row');
        allForms.forEach(function(f){ f.style.display = 'none'; });
        // Buka form yang dipilih
        form.style.display = "table-row";
        // Focus ke input nilai
        form.querySelector('input[name="nilai"]').focus();
    } else {
        form.style.display = "none";
    }
}
</script>

</body>
</html>