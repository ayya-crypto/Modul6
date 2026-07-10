<?php
include "koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h2 class="text-center">DATA PRODUK TOKO ONLINE</h2>

<a href="tambah.php" class="btn btn-primary mb-3">
Tambah Produk Baru
</a>

<table class="table table-bordered table-striped">

<tr class="table-dark">
<th>No</th>
<th>Nama Produk</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

<?php

$no=1;

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_produk']; ?></td>

<td>Rp <?= number_format($d['harga']); ?></td>

<td><?= $d['stok']; ?></td>

<td>

<a href="edit.php?id=<?= $d['id_produk']; ?>" class="btn btn-warning btn-sm">Edit</a>

<a href="hapus.php?id=<?= $d['id_produk']; ?>"
onclick="return confirm('Yakin ingin menghapus?')"
class="btn btn-danger btn-sm">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>