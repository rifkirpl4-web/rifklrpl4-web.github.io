<?php include 'koneksi.php'; session_start();
if(isset($_POST['simpan'])){
  $b = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tb_barang.*, tb_kategori.harga_per_kg FROM tb_barang JOIN tb_kategori ON tb_barang.id_kategori=tb_kategori.id_kategori WHERE id_barang='$_POST[barang]'"));
  $total = $_POST['berat'] * $b['harga_per_kg'];
  mysqli_query($conn, "INSERT INTO tb_transaksi VALUES(NULL,'$_POST[user]','$_POST[barang]','$_POST[berat]','$total',NOW(),'$_POST[status]')");
}
if(isset($_GET['hapus'])){ mysqli_query($conn, "DELETE FROM tb_transaksi WHERE id_transaksi='$_GET[hapus]'"); }
$data = mysqli_query($conn, "SELECT tb_transaksi.*, tb_user.nama, tb_barang.nama_barang FROM tb_transaksi JOIN tb_user ON tb_transaksi.id_user=tb_user.id_user JOIN tb_barang ON tb_transaksi.id_barang=tb_barang.id_barang");
$u = mysqli_query($conn, "SELECT * FROM tb_user"); $br = mysqli_query($conn, "SELECT * FROM tb_barang"); ?>
<h2>Transaksi</h2><a href="index.php">Kembali</a>
<form method="POST">
<select name="user"><?php while($x=mysqli_fetch_assoc($u)){ echo "<option value='$x[id_user]'>$x[nama]</option>"; } ?></select>
<select name="barang"><?php while($x=mysqli_fetch_assoc($br)){ echo "<option value='$x[id_barang]'>$x[nama_barang]</option>"; } ?></select>
<input name="berat" type="number" step="0.1" placeholder="Berat Kg" required>
<select name="status"><option>pending</option><option>proses</option><option>selesai</option></select>
<button name="simpan">Simpan</button></form><hr>
<table border="1"><tr><th>ID</th><th>Nama</th><th>Barang</th><th>Berat</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
<?php while($r=mysqli_fetch_assoc($data)){ echo "<tr><td>$r[id_transaksi]</td><td>$r[nama]</td><td>$r[nama_barang]</td><td>$r[berat_barang]</td><td>$r[total_harga]</td><td>$r[status]</td><td><a href='?hapus=$r[id_transaksi]'>Hapus</a></td></tr>"; } ?>
</table>