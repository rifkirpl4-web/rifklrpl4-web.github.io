<?php
include 'koneksi.php';
if(!isset($_SESSION['username'])) header("Location: login.php");
$j_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_user"));
$j_barang = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_barang"));
$j_trans = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_transaksi"));
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) as t FROM tb_transaksi"))['t'];
?>
<link rel="stylesheet" href="style.css">
<nav>
  <a href="index.php">Dashboard</a>
  <a href="user/index.php">User</a>
  <a href="kategori/index.php">Kategori</a>
  <a href="barang/index.php">Barang</a>
  <a href="transaksi/index.php">Transaksi</a>
  <a href="logout.php" style="float:right">Logout (<?= $_SESSION['username'] ?>)</a>
</nav>
<div class="container">
<h1>Halo, <?= $_SESSION['username'] ?> (<?= $_SESSION['role'] ?>)</h1>
<div class="card"><h3><?= $j_user ?></h3><p>Total User</p></div>
<div class="card"><h3><?= $j_barang ?></h3><p>Total Barang</p></div>
<div class="card"><h3><?= $j_trans ?></h3><p>Total Transaksi</p></div>
<div class="card"><h3>Rp <?= number_format($total ?? 0) ?></h3><p>Total Pendapatan</p></div>
</div>