<?php
include 'koneksi.php';

// TAMPIL DATA + PENCARIAN
if (isset($_GET['aksi']) && $_GET['aksi'] == 'tampil') {
  $keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, $_GET['keyword']) : '';
  $query = "SELECT * FROM siswa 
            WHERE nama LIKE '%$keyword%' 
               OR nisn LIKE '%$keyword%' 
               OR nis LIKE '%$keyword%' 
               OR kelas LIKE '%$keyword%'
            ORDER BY nama ASC";
  $result = mysqli_query($koneksi, $query);
  $no = 1;
  while ($row = mysqli_fetch_assoc($result)) {
    $jk = $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan';
    echo "<tr>
      <td>{$no}</td>
      <td>{$row['nama']}</td>
      <td>{$row['nisn']}</td>
      <td>{$row['nis']}</td>
      <td>{$row['kelas']}</td>
      <td>{$jk}</td>
      <td>
        <button class='btn btn-sm btn-warning btnEdit' 
          data-id='{$row['id_siswa']}'
          data-nama='{$row['nama']}'
          data-nisn='{$row['nisn']}'
          data-nis='{$row['nis']}'
          data-kelas='{$row['kelas']}'
          data-jk='{$row['jenis_kelamin']}'>Edit</button>
        <button class='btn btn-sm btn-danger btnHapus' data-id='{$row['id_siswa']}'>Hapus</button>
      </td>
    </tr>";
    $no++;
  }
  exit;
}

// SIMPAN (TAMBAH / EDIT)
if ($_POST['aksi'] == 'simpan') {
  $id = $_POST['id_siswa'];
  $nama = $_POST['nama'];
  $nisn = $_POST['nisn'];
  $nis = $_POST['nis'];
  $kelas = $_POST['kelas'];
  $jk = $_POST['jenis_kelamin'];

  if ($id == '') {
    $query = "INSERT INTO siswa (nama, nisn, nis, kelas, jenis_kelamin)
              VALUES ('$nama', '$nisn', '$nis', '$kelas', '$jk')";
  } else {
    $query = "UPDATE siswa SET 
              nama='$nama', nisn='$nisn', nis='$nis', kelas='$kelas', jenis_kelamin='$jk'
              WHERE id_siswa='$id'";
  }

  echo mysqli_query($koneksi, $query) ? "Data berhasil disimpan." : "Gagal simpan: " . mysqli_error($koneksi);
  exit;
}

// HAPUS
if ($_POST['aksi'] == 'hapus') {
  $id = $_POST['id_siswa'];
  $hapus = mysqli_query($koneksi, "DELETE FROM siswa WHERE id_siswa='$id'");
  echo $hapus ? "Data berhasil dihapus." : "Gagal hapus: " . mysqli_error($koneksi);
  exit;
}


