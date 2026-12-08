<?php include 'header.php';
if(isset($_POST['simpan'])){ mysqli_query($conn,"INSERT INTO tb_barang (id_kategori, nama_barang) VALUES ('$_POST[id_kategori]','$_POST[nama]')"); header("Location: barang_index.php"); } ?>
<h2>Tambah Barang</h2><form method="POST">
<input name="nama" placeholder="Nama Barang" required>
<select name="id_kategori"><?php $q=mysqli_query($conn,"SELECT * FROM tb_kategori"); while($d=mysqli_fetch_assoc($q)) echo "<option value='$d[id_kategori]'>$d[nama_kategori] - Rp ".number_format($d['harga_per_kg'])."</option>"; ?></select>
<button class="btn" name="simpan">Simpan</button></form></div>