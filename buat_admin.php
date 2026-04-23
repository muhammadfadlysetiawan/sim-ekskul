<?php
include 'koneksi.php';

$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);

mysqli_query($koneksi, "INSERT INTO admin (username, password) VALUES ('$username', '$password')");

echo "Admin berhasil ditambahkan.";



