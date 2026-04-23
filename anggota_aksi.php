<?php
include 'koneksi.php';

// Tampilkan data anggota ekskul
if (isset($_GET['aksi']) && $_GET['aksi'] == 'tampil') {
  $query = "SELECT a.id_anggota, s.nama AS nama_siswa, e.nama_ekskul, a.tahun_ajaran, a.semester,
            a.id_siswa, a.id_ekskul
            FROM anggota_ekskul a
            JOIN siswa s ON a.id_siswa = s.id_siswa
            JOIN ekskul e ON a.id_ekskul = e.id_ekskul
            ORDER BY s.nama ASC";
  $data = mysqli_query($koneksi, $query);
  $no = 1;
  while ($row = mysqli_fetch_assoc($data)) {
    echo "<tr>
      <td>{$no}</td>
      <td>{$row['nama_siswa']}</td>
      <td>{$row['nama_ekskul']}</td>
      <td>{$row['tahun_ajaran']}</td>
      <td>{$row['semester']}</td>
      <td>
        <button class='btn btn-sm btn-warning btnEdit'
          data-id='{$row['id_anggota']}'
          data-siswa='{$row['id_siswa']}'
          data-ekskul='{$row['id_ekskul']}'
          data-tahun='{$row['tahun_ajaran']}'
          data-semester='{$row['semester']}'>Edit</button>
        <button class='btn btn-sm btn-danger btnHapus' data-id='{$row['id_anggota']}'>Hapus</button>
      </td>
    </tr>";
    $no++;
  }
  exit;
}

// Simpan (Tambah/Edit)
if ($_POST['aksi'] == 'simpan') {
  $id       = $_POST['id_anggota'];
  $id_siswa = $_POST['id_siswa'];
  $id_ekskul = $_POST['id_ekskul'];
  $tahun    = $_POST['tahun_ajaran'];
  $semester = $_POST['semester'];

  if ($id == '') {
    $sql = "INSERT INTO anggota_ekskul (id_siswa, id_ekskul, tahun_ajaran, semester)
            VALUES ('$id_siswa', '$id_ekskul', '$tahun', '$semester')";
  } else {
    $sql = "UPDATE anggota_ekskul SET 
            id_siswa='$id_siswa', 
            id_ekskul='$id_ekskul', 
            tahun_ajaran='$tahun', 
            semester='$semester' 
            WHERE id_anggota='$id'";
  }

  echo mysqli_query($koneksi, $sql) ? "Data berhasil disimpan!" : "Gagal menyimpan: " . mysqli_error($koneksi);
  exit;
}

// Hapus
if ($_POST['aksi'] == 'hapus') {
  $id = $_POST['id_anggota'];
  $hapus = mysqli_query($koneksi, "DELETE FROM anggota_ekskul WHERE id_anggota='$id'");
  echo $hapus ? "Data berhasil dihapus!" : "Gagal menghapus: " . mysqli_error($koneksi);
  exit;
}
