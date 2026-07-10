<?php

include "koneksi.php";

if(isset($_POST['simpan'])){

    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($conn,"INSERT INTO produk
    (nama_produk,harga,stok)
    VALUES
    ('$nama','$harga','$stok')");

    header("Location:index.php");
    exit;
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Tambah Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Tambah Produk</h2>

<form method="POST">

<div class="mb-3">

<div class="mb-3">
    <label>ID Produk</label>
    <input type="text"
           class="form-control"
           value="Otomatis"
           readonly>
</div>

<label>Nama Produk</label>

<input type="text"
name="nama_produk"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Harga</label>

<input type="number"
name="harga"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Stok</label>

<input type="number"
name="stok"
class="form-control"
required>

</div>

<button class="btn btn-success" name="simpan">

Simpan

</button>

<a href="index.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</body>

</html>