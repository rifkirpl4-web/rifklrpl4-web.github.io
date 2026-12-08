<?php include 'koneksi.php'; session_start();
if(isset($_POST['simpan'])){ mysqli_query($conn, "INSERT INTO tb_barang VALUES(NULL,'$_POST[kategori]','$_POST[nama]')"); }
if(isset($_GET['hapus'])){ mysqli_query($conn, "DELETE FROM tb_barang WHERE id_barang='$_GET[hapus]'"); }
$data = mysqli_query($conn, "SELECT tb_barang.*, tb_kategori.nama_kategori FROM tb_barang JOIN tb_kategori ON tb_barang.id_kategori=tb_kategori.id_kategori");
$kat = mysqli_query($conn, "SELECT * FROM tb_kategori"); ?>
<h2>Barang</h2><a href="index.php">Kembali</a>
<form method="POST"><input name="nama" placeholder="Nama Barang" required>
<select name="kategori"><?php while($k=mysqli_fetch_assoc($kat)){ echo "<option value='$k[id_kategori]'>$k[nama_kategori]</option>"; } ?></select>
<button name="simpan">Simpan</button></form><hr>
<table border="1"><tr><th>ID</th><th>Barang</th><th>Kategori</th><th>Aksi</th></tr>
<?php while($r=mysqli_fetch_assoc($data)){ echo "<tr><td>$r[id_barang]</td><td>$r[nama_barang]</td><td>$r[nama_kategori]</td><td><a href='?hapus=$r[id_barang]'>Hapus</a></td></tr>"; } ?>
</table>