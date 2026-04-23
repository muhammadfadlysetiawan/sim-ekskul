<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Data Siswa</title>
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
    <h3>Laporan Data Siswa</h3>
    <button onclick="window.print()" class="btn btn-primary no-print">🖨 Cetak</button>
  </div>

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NISN</th>
        <th>NIS</th>
        <th>Kelas</th>
        <th>Jenis Kelamin</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $data = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY nama ASC");
      while ($row = mysqli_fetch_assoc($data)) {
        $jk = $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan';
        echo "<tr>
          <td>{$no}</td>
          <td>{$row['nama']}</td>
          <td>{$row['nisn']}</td>
          <td>{$row['nis']}</td>
          <td>{$row['kelas']}</td>
          <td>{$jk}</td>
        </tr>";
        $no++;
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>
