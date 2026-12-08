<?php include 'header.php'; ?>
<h2>Data Barang</h2><a href="barang_tambah.php" class="btn">+ Tambah</a><br><br>
<table><tr><th>ID</th><th>Nama Barang</th><th>Kategori</th><th>Harga/Kg</th><th>Aksi</th></tr>
<?php $q=mysqli_query($conn,"SELECT b.*, k.nama_kategori, k.harga_per_kg FROM tb_barang b JOIN tb_kategori k ON b.id_kategori=k.id_kategori"); while($d=mysqli_fetch_assoc($q)){ ?>
<tr><td><?= $d['id_barang'] ?></td><td><?= $d['nama_barang'] ?></td><td><?= $d['nama_kategori'] ?></td><td>Rp <?= number_format($d['harga_per_kg']) ?></td>
<td><a href="barang_edit.php?id=<?= $d['id_barang'] ?>" class="btn btn-edit">Edit</a> <a href="barang_hapus.php?id=<?= $d['id_barang'] ?>" class="btn btn-hapus" onclick="return confirm('Hapus?')">Hapus</a></td></tr>
<?php } ?></table></div>