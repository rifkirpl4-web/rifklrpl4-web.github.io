<?php include 'header.php'; ?>
<h2>Data Kategori</h2><a href="kategori_tambah.php" class="btn">+ Tambah</a><br><br>
<table><tr><th>ID</th><th>Nama Kategori</th><th>Harga/Kg</th><th>Aksi</th></tr>
<?php $q=mysqli_query($conn,"SELECT * FROM tb_kategori"); while($d=mysqli_fetch_assoc($q)){ ?>
<tr><td><?= $d['id_kategori'] ?></td><td><?= $d['nama_kategori'] ?></td><td>Rp <?= number_format($d['harga_per_kg']) ?></td>
<td><a href="kategori_edit.php?id=<?= $d['id_kategori'] ?>" class="btn btn-edit">Edit</a> <a href="kategori_hapus.php?id=<?= $d['id_kategori'] ?>" class="btn btn-hapus" onclick="return confirm('Hapus?')">Hapus</a></td></tr>
<?php } ?></table></div>