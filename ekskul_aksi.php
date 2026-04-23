<?php
include 'koneksi.php';

// Tampilkan data ekskul
if (isset($_GET['aksi']) && $_GET['aksi'] == 'tampil') {
  $data = mysqli_query($koneksi, "SELECT * FROM ekskul ORDER BY nama_ekskul ASC");
  $no = 1;
  while ($d = mysqli_fetch_assoc($data)) {
    echo "<tr>
      <td>{$no}</td>
      <td>{$d['nama_ekskul']}</td>
      <td>{$d['pembina']}</td>
      <td>{$d['jadwal_hari']}</td>
      <td>{$d['jam_mulai']}</td>
      <td>{$d['jam_selesai']}</td>
      <td>
        <button class='btn btn-sm btn-warning btnEdit'
          data-id='{$d['id_ekskul']}'
          data-nama='{$d['nama_ekskul']}'
          data-pembina='{$d['pembina']}'
          data-hari='{$d['jadwal_hari']}'
          data-mulai='{$d['jam_mulai']}'
          data-selesai='{$d['jam_selesai']}'>Edit</button>
        <button class='btn btn-sm btn-danger btnHapus' data-id='{$d['id_ekskul']}'>Hapus</button>
      </td>
    </tr>";
    $no++;
  }
  exit;
}

// Simpan (Tambah/Edit)
if ($_POST['aksi'] == 'simpan') {
  $id     = $_POST['id_ekskul'];
  $nama   = $_POST['nama_ekskul'];
  $pembina = $_POST['pembina'];
  $hari   = $_POST['jadwal_hari'];
  $mulai  = $_POST['jam_mulai'];
  $selesai = $_POST['jam_selesai'];

  if ($id == '') {
    $query = "INSERT INTO ekskul (nama_ekskul, pembina, jadwal_hari, jam_mulai, jam_selesai)
              VALUES ('$nama', '$pembina', '$hari', '$mulai', '$selesai')";
  } else {
    $query = "UPDATE ekskul SET 
              nama_ekskul='$nama', 
              pembina='$pembina', 
              jadwal_hari='$hari', 
              jam_mulai='$mulai', 
              jam_selesai='$selesai' 
              WHERE id_ekskul='$id'";
  }

  echo mysqli_query($koneksi, $query) ? "Data berhasil disimpan!" : "Gagal menyimpan data: " . mysqli_error($koneksi);
  exit;
}

// Hapus
if ($_POST['aksi'] == 'hapus') {
  $id = $_POST['id_ekskul'];
  $hapus = mysqli_query($koneksi, "DELETE FROM ekskul WHERE id_ekskul='$id'");
  echo $hapus ? "Data berhasil dihapus!" : "Gagal menghapus data: " . mysqli_error($koneksi);
  exit;
}
