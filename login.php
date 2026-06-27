<?php
session_start();
include "config/database.php";

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$data = mysqli_query($conn,"SELECT * FROM users WHERE username='$username' AND password='$password'");

$user = mysqli_fetch_assoc($data);

if($user){
$_SESSION['user']=$user;
header("Location: dashboard.php");
}else{
echo "Login gagal";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login Tadika Bacok</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="login-container">

<h1>Tadika Bacok</h1>
<p>Sistem Informasi Sekolah</p>

<form method="POST">

<input type="text" name="username" placeholder="Username">

<input type="password" name="password" placeholder="Password">

<button name="login">Login</button>

</form>

</div>

</body>
</html>