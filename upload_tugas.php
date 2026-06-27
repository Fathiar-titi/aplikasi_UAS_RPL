<?php

session_start();
include "config/database.php";

$user = $_SESSION['user'];

$tugas_id = $_POST['tugas_id'];

// Cek apakah siswa sudah pernah mengumpulkan tugas ini
$cek = mysqli_query($conn,"SELECT id FROM pengumpulan WHERE tugas_id='$tugas_id' AND user_id='$user[id]'");
if(mysqli_num_rows($cek) > 0){
    // Sudah pernah kumpul, tolak
    header("Location: tugas.php");
    exit;
}

$file = $_FILES['file']['name'];
$tmp = $_FILES['file']['tmp_name'];

move_uploaded_file($tmp,"uploads/".$file);

mysqli_query($conn,"INSERT INTO pengumpulan(tugas_id,user_id,file,tanggal)
VALUES('$tugas_id','$user[id]','$file',NOW())");

header("Location: tugas.php");

?>