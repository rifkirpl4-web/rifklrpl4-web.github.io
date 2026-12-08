<?php include 'header.php'; ?>
<h2>Data Transaksi</h2><a href="transaksi_tambah.php" class="btn">+ Tambah Transaksi</a><br><br>
<table><tr><th>ID</th><th>User</th><th>Barang</th><th>Berat</th><th>Total</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
<?php $q=mysqli_query($conn,"SELECT t.*, u.nama, b.nama_barang FROM tb_transaksi t JOIN tb_user u ON t.id_user=u.id_user JOIN tb_barang b ON t.id_barang=b.id_barang ORDER BY t.id_transaksi DESC"); while($d=mysqli_fetch_assoc($q)){ ?>
<tr><td><?= $d['id_transaksi'] ?></td><td><?= $d['nama'] ?></td><td><?= $d['nama_barang'] ?></td><td><?= $d['berat_barang'] ?> Kg</td><td>Rp <?= number_format($d['total_harga']) ?></td><td><?= $d['tanggal_transaksi'] ?></td><td><?= $d['status'] ?></td>
<td><a href="transaksi_edit.php?id=<?= $d['id_transaksi'] ?>" class="btn btn-edit">Edit</a> <a href="transaksi_hapus.php?id=<?= $d['id_transaksi'] ?>" class="btn btn-hapus" onclick="return confirm('Hapus?')">Hapus</a></td></tr>
<?php } ?></table></div>