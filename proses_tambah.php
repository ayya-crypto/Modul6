<?php
include 'koneksi.php';

// Validasi data form
$nama = trim($_POST['nama'] ?? '');
$jabatan = trim($_POST['jabatan'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($nama === '' || $jabatan === '' || $email === '') {
    die('Semua field harus diisi.');
}

// Gunakan prepared statement untuk keamanan
$stmt = $conn->prepare('INSERT INTO karyawan (nama, jabatan, email) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $nama, $jabatan, $email);

if ($stmt->execute()) {
    header('Location: index.php');
    exit();
}

echo 'Error: ' . htmlspecialchars($conn->error);
$stmt->close();
$conn->close();