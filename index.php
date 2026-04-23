<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Sistem Ekstrakurikuler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Selamat Datang di Sistem Informasi Ekstrakurikuler</h2>
    
    <ul class="list-group">
        <li class="list-group-item"><a href="siswa_index.php">Data Siswa</a></li>
        <li class="list-group-item"><a href="ekskul_index.php">Data Ekskul</a></li>
        <li class="list-group-item"><a href="anggota_index.php">Data Anggota Ekskul</a></li>
        <li class="list-group-item"><a href="laporan_ekskul.php" class="btn btn-success">Lihat Laporan Ekskul</a></li>
        <li class="list-group-item"><a href="logout.php" class="btn btn-danger">Logout</a></li>
    </ul>
</div>

</body>
</html>

