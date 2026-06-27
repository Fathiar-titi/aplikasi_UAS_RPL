<?php
session_start();
include "config/database.php";

// Hanya guru yang bisa memberi nilai
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != "guru"){
    header("Location: login.php");
    exit;
}

if(isset($_POST['submit_nilai'])){

    $pengumpulan_id = $_POST['pengumpulan_id'];
    $nilai = $_POST['nilai'];
    $catatan = $_POST['catatan'];
    $tugas_id = $_POST['tugas_id'];

    mysqli_query($conn,"UPDATE pengumpulan SET nilai='$nilai', catatan='$catatan' WHERE id='$pengumpulan_id'");

    header("Location: lihat_pengumpulan.php?tugas_id=$tugas_id&status=sukses");
    exit;
}

header("Location: dashboard.php");
?>
