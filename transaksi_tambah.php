<?php include 'header.php';
if(isset($_POST['simpan'])){
  $berat=$_POST['berat_barang'];
  $cek=mysqli_fetch_assoc(mysqli_query($conn,"SELECT k.harga_per_kg FROM tb_barang b JOIN tb_kategori k ON b.id_kategori=k.id_kategori WHERE b.id_barang='$_POST[id_barang]'"));
  $total=$berat * $cek['harga_per_kg'];
  mysqli_query($conn,"INSERT INTO tb_transaksi (id_user, id_barang, berat_barang, total_harga, status) VALUES ('$_POST[id_user]','$_POST[id_barang]','$berat','$total','$_POST[status]')");
  header("Location: transaksi_index.php");
} ?>
<h2>Tambah Transaksi</h2><form method="POST">
User: <select name="id_user"><?php $q=mysqli_query($conn,"SELECT * FROM tb_user"); while($d=mysqli_fetch_assoc($q)) echo "<option value='$d[id_user]'>$d[nama]</option>"; ?></select>
Barang: <select name="id_barang"><?php $q=mysqli_query($conn,"SELECT * FROM tb_barang"); while($d=mysqli_fetch_assoc($q)) echo "<option value='$d[id_barang]'>$d[nama_barang]</option>"; ?></select>
<input name="berat_barang" type="number" step="0.01" placeholder="Berat Kg" required>
Status: <select name="status"><option>pending</option><option>selesai</option><option>batal</option></select>
<button class="btn" name="simpan">Simpan</button></form></div>