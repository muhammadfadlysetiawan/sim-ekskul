<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Data Ekskul</title>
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
    <h4>Laporan Data Ekstrakurikuler</h4>
    <button onclick="window.print()" class="btn btn-primary no-print">🖨 Cetak</button>
  </div>

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Ekskul</th>
        <th>Pembina</th>
        <th>Hari</th>
        <th>Jam Mulai</th>
        <th>Jam Selesai</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $data = mysqli_query($koneksi, "SELECT * FROM ekskul ORDER BY nama_ekskul ASC");
      while ($row = mysqli_fetch_assoc($data)) {
        echo "<tr>
          <td>{$no}</td>
          <td>{$row['nama_ekskul']}</td>
          <td>{$row['pembina']}</td>
          <td>{$row['jadwal_hari']}</td>
          <td>{$row['jam_mulai']}</td>
          <td>{$row['jam_selesai']}</td>
        </tr>";
        $no++;
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>
