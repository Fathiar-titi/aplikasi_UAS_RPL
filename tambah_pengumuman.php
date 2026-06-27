<?php

include "config/database.php";

$judul = $_POST['judul'];
$isi = $_POST['isi'];

$tanggal = date("Y-m-d");

mysqli_query($conn,"INSERT INTO pengumuman(judul,isi,tanggal)
VALUES('$judul','$isi','$tanggal')");

header("Location: pengumuman.php");


?>