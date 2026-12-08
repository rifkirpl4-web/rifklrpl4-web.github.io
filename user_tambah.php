<?php include 'header.php';
if(isset($_POST['simpan'])){
  $p=password_hash($_POST['pass'], PASSWORD_DEFAULT);
  mysqli_query($conn,"INSERT INTO tb_user (username, pass, role, nama) VALUES ('$_POST[username]','$p','$_POST[role]','$_POST[nama]')");
  header("Location: user_index.php");
} ?>
<h2>Tambah User</h2><form method="POST">
<input name="username" placeholder="Username" required>
<input type="password" name="pass" placeholder="Password" required>
<input name="nama" placeholder="Nama" required>
<select name="role"><option value="admin">admin</option><option value="customer">customer</option></select>
<button class="btn" name="simpan">Simpan</button></form></div>