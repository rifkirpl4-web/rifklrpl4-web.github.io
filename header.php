<?php
include '../koneksi.php';
if(!isset($_SESSION['username'])){ header("Location: ../login.php"); exit; }
?>
<link rel="stylesheet" href="../style.css">
<nav>
  <a href="../index.php">Dashboard</a>
  <a href="../user/index.php">User</a>
  <a href="../kategori/index.php">Kategori</a>
  <a href="../barang/index.php">Barang</a>
  <a href="../transaksi/index.php">Transaksi</a>
  <a href="../logout.php" style="float:right">Logout (<?= $_SESSION['username'] ?>)</a>
</nav>
<div class="container">