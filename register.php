<?php
include 'koneksi.php';
if(isset($_POST['daftar'])){
  $u=$_POST['username']; $n=$_POST['nama']; $p=password_hash($_POST['pass'], PASSWORD_DEFAULT);
  mysqli_query($conn, "INSERT INTO tb_user (username, pass, role, nama) VALUES ('$u','$p','customer','$n')");
  header("Location: login.php");
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
<h2>Register</h2>
<form method="POST">
<input name="username" placeholder="Username" required>
<input name="nama" placeholder="Nama Lengkap" required>
<input type="password" name="pass" placeholder="Password" required>
<button class="btn" name="daftar">Daftar</button>
</form>
</div>