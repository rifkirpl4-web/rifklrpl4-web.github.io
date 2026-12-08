<?php include 'koneksi.php'; session_start();
if(isset($_GET['hapus'])){ mysqli_query($conn, "DELETE FROM tb_user WHERE id_user='$_GET[hapus]'"); }
$data = mysqli_query($conn, "SELECT * FROM tb_user"); ?>
<h2>User</h2><a href="index.php">Kembali</a> | <a href="register.php">Tambah User</a><hr>
<table border="1"><tr><th>ID</th><th>Username</th><th>Nama</th><th>Role</th><th>Aksi</th></tr>
<?php while($r=mysqli_fetch_assoc($data)){ echo "<tr><td>$r[id_user]</td><td>$r[username]</td><td>$r[nama]</td><td>$r[role]</td><td><a href='?hapus=$r[id_user]'>Hapus</a></td></tr>"; } ?>
</table>