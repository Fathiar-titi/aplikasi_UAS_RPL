<?php

session_start();
include "config/database.php";

$user = $_SESSION['user'];

$status = $_POST['status'];

$tanggal = date("Y-m-d");

mysqli_query($conn,"INSERT INTO absensi(user_id,tanggal,status)
VALUES('$user[id]','$tanggal','$status')");

header("Location: absensi.php");

?>