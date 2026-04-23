<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Anggota Ekskul</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print {
      .no-print {
        display: none;
      }
    }
  </style>
</head>
<body>
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Laporan Anggota Ekstrakurikuler</h4>
    <button onclick="window.print()" class="btn btn-primary no-print">🖨 Cetak</button>
  </div>

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Siswa</th>
        <th>Ekskul</th>
        <th>Tahun Ajaran</th>
        <th>Semester</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $query = "SELECT s.nama AS nama_siswa, s.nis, e.nama_ekskul, a.tahun_ajaran, a.semester
                FROM anggota_ekskul a
                JOIN siswa s ON a.id_siswa = s.id_siswa
                JOIN ekskul e ON a.id_ekskul = e.id_ekskul
                ORDER BY s.nama ASC";
      $data = mysqli_query($koneksi, $query);
      while ($row = mysqli_fetch_assoc($data)) {
        echo "<tr>
          <td>{$no}</td>
          <td>{$row['nama_siswa']}</td>
          <td>{$row['nama_ekskul']}</td>
          <td>{$row['tahun_ajaran']}</td>
          <td>{$row['semester']}</td>
        </tr>";
        $no++;
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>
