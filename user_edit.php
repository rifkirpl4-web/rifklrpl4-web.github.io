<?php include 'header.php'; $id=$_GET['id']; $d=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM tb_user WHERE id_user='$id'"));
if(isset($_POST['update'])){
  if($_POST['pass']!=""){ $p=password_hash($_POST['pass'], PASSWORD_DEFAULT); mysqli_query($conn,"UPDATE tb_user SET username='$_POST[username]', pass='$p', role='$_POST[role]', nama='$_POST[nama]' WHERE id_user='$id'"); }
  else { mysqli_query($conn,"UPDATE tb_user SET username='$_POST[username]', role='$_POST[role]', nama='$_POST[nama]' WHERE id_user='$id'"); }
  header("Location: user_index.php");
} ?>
<h2>Edit User</h2><form method="POST">
<input name="username" value="<?= $d['username'] ?>">
<input type="password" name="pass" placeholder="Kosongkan jika tidak ganti password">
<input name="nama" value="<?= $d['nama'] ?>">
<select name="role"><option value="admin" <?= $d['role']=='admin'?'selected':'' ?>>admin</option><option value="customer" <?= $d['role']=='customer'?'selected':'' ?>>customer</option></select>
<button class="btn" name="update">Update</button></form></div>