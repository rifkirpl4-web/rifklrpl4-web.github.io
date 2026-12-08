<?php include 'koneksi.php'; session_start();
if(isset($_POST['simpan'])){ mysqli_query($conn, "INSERT INTO tb_kategori VALUES(NULL,'$_POST[nama]','$_POST[harga]')"); }
if(isset($_GET['hapus'])){ mysqli_query($conn, "DELETE FROM tb_kategori WHERE id_kategori='$_GET[hapus]'"); }
$data = mysqli_query($conn, "SELECT * FROM tb_kategori"); ?>
<h2>Kategori</h2><a href="index.php">Kembali</a>
<form method="POST"><input name="nama" placeholder="Nama Kategori" required> <input name="harga" type="number" placeholder="Harga per Kg" required> <button name="simpan">Simpan</button></form><hr>
<table border="1"><tr><th>ID</th><th>Nama</th><th>Harga</th><th>Aksi</th></tr>
<?php while($r=mysqli_fetch_assoc($data)){ echo "<tr><td>$r[id_kategori]</td><td>$r[nama_kategori]</td><td>$r[harga_per_kg]</td><td><a href='?hapus=$r[id_kategori]'>Hapus</a></td></tr>"; } ?>
</table>