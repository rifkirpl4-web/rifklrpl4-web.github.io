<?php include 'header.php'; $id=$_GET['id']; $d=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM tb_barang WHERE id_barang='$id'"));
if(isset($_POST['update'])){ mysqli_query($conn,"UPDATE tb_barang SET id_kategori='$_POST[id_kategori]', nama_barang='$_POST[nama]' WHERE id_barang='$id'"); header("Location: barang_index.php"); } ?>
<h2>Edit Barang</h2><form method="POST">
<input name="nama" value="<?= $d['nama_barang'] ?>">
<select name="id_kategori"><?php $q=mysqli_query($conn,"SELECT * FROM tb_kategori"); while($k=mysqli_fetch_assoc($q)) echo "<option value='$k[id_kategori]' ".($k['id_kategori']==$d['id_kategori']?'selected':'').">$k[nama_kategori]</option>"; ?></select>
<button class="btn" name="update">Update</button></form></div>