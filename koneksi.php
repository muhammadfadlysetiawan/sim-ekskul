<?php
$koneksi = new mysqli("localhost", "root", "", "ekskul_smp");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>

