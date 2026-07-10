<?php
include 'koneksi.php';

$id = intval($_POST['id'] ?? 0);
$nama = trim($_POST['nama'] ?? '');
$jabatan = trim($_POST['jabatan'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($id <= 0 || $nama === '' || $jabatan === '' || $email === '') {
    die('Data tidak lengkap atau ID tidak valid.');
}

$stmt = $conn->prepare('UPDATE karyawan SET nama = ?, jabatan = ?, email = ? WHERE id = ?');
$stmt->bind_param('sssi', $nama, $jabatan, $email, $id);

if ($stmt->execute()) {
    header('Location: index.php');
    exit();
}

echo 'Error updating record: ' . htmlspecialchars($conn->error);
$stmt->close();
$conn->close();