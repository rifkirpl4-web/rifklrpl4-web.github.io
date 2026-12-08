<?php include 'header.php'; $id=$_GET['id']; $d=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM tb_transaksi WHERE id_transaksi='$id'"));
if(isset($_POST['update'])){
  $berat=$_POST['berat_barang'];
  $cek=mysqli_fetch_assoc(mysqli_query($conn,"SELECT k.harga_per_kg FROM tb_barang b JOIN tb_kategori k ON b.id_kategori=k.id_kategori WHERE b.id_barang='$_POST[id_barang]'"));
  $total=$berat * $cek['harga_per_kg'];
  mysqli_query($conn,"UPDATE tb_transaksi SET id_user='$_POST[id_user]', id_barang='$_POST[id_barang]', berat_barang='$berat', total_harga='$total', status='$_POST[status]' WHERE id_transaksi='$id'");
  header("Location: transaksi_index.php");
} ?>
<h2>Edit Transaksi</h2><form method="POST">
User: <select name="id_user"><?php $q=mysqli_query($conn,"SELECT * FROM tb_user"); while($u=mysqli_fetch_assoc($q)) echo "<option value='$u[id_user]' ".($u['id_user']==$d['id_user']?'selected':'').">$u[nama]</option>"; ?></select>
Barang: <select name="id_barang"><?php $q=mysqli_query($conn,"SELECT * FROM tb_barang"); while($b=mysqli_fetch_assoc($q)) echo "<option value='$b[id_barang]' ".($b['id_barang']==$d['id_barang']?'selected':'').">$b[nama_barang]</option>"; ?></select>
<input name="berat_barang" type="number" step="0.01" value="<?= $d['berat_barang'] ?>">
Status: <select name="status"><option <?= $d['status']=='pending'?'selected':'' ?>>pending</option><option <?= $d['status']=='selesai'?'selected':'' ?>>selesai</option><option <?= $d['status']=='batal'?'selected':'' ?>>batal</option></select>
<button class="btn" name="update">Update</button></form></div>