<?php include 'header.php'; ?>
<h2>Data User</h2>
<a href="user_tambah.php" class="btn">+ Tambah User</a><br><br>
<table><tr><th>ID</th><th>Username</th><th>Nama</th><th>Role</th><th>Aksi</th></tr>
<?php $q=mysqli_query($conn,"SELECT * FROM tb_user"); while($d=mysqli_fetch_assoc($q)){ ?>
<tr><td><?= $d['id_user'] ?></td><td><?= $d['username'] ?></td><td><?= $d['nama'] ?></td><td><?= $d['role'] ?></td>
<td><a href="user_edit.php?id=<?= $d['id_user'] ?>" class="btn btn-edit">Edit</a> <a href="user_hapus.php?id=<?= $d['id_user'] ?>" class="btn btn-hapus" onclick="return confirm('Hapus?')">Hapus</a></td></tr>
<?php } ?></table></div>