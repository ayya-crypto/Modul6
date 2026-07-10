<?php

include "koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM produk WHERE id_produk='$id'");

$d=mysqli_fetch_array($data);

if(isset($_POST['update'])){

$nama=$_POST['nama_produk'];
$harga=$_POST['harga'];
$stok=$_POST['stok'];

mysqli_query($conn,"UPDATE produk SET

nama_produk='$nama',
harga='$harga',
stok='$stok'

WHERE id_produk='$id'");

header("Location:index.php");

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Produk</h2>

<form method="POST">

<div class="mb-3">

<label>Nama Produk</label>

<input type="text"
name="nama_produk"
value="<?= $d['nama_produk']; ?>"
class="form-control">

</div>

<div class="mb-3">

<label>Harga</label>

<input type="number"
name="harga"
value="<?= $d['harga']; ?>"
class="form-control">

</div>

<div class="mb-3">

<label>Stok</label>

<input type="number"
name="stok"
value="<?= $d['stok']; ?>"
class="form-control">

</div>

<button class="btn btn-warning" name="update">

Update

</button>

<a href="index.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</body>

</html>