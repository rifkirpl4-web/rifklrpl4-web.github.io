<?php
include 'koneksi.php';
if(isset($_POST['login'])){
  $u = $_POST['username']; $p = $_POST['pass'];
  $q = mysqli_query($conn, "SELECT * FROM tb_user WHERE username='$u'");
  $d = mysqli_fetch_assoc($q);
  if($d && password_verify($p, $d['pass'])){
    $_SESSION['username']=$d['username']; $_SESSION['role']=$d['role']; $_SESSION['id_user']=$d['id_user'];
    header("Location: index.php");
  } else $error="Login gagal!";
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
<h2>Login</h2>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST">
<input name="username" placeholder="Username" required>
<input type="password" name="pass" placeholder="Password" required>
<button class="btn" name="login">Login</button>
</form>
<p>Belum punya akun? <a href="register.php">Daftar</a></p>
</div>