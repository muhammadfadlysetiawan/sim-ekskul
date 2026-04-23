<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="p-4 bg-light">
<div class="container">
  <h2 class="mb-4">Manajemen Data Siswa</h2>

  <!-- Tombol Tambah dan Pencarian -->
  <div class="d-flex justify-content-between mb-3">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalSiswa" onclick="resetForm()">+ Tambah Siswa</button>
    <input type="text" id="cariSiswa" class="form-control w-50" placeholder="Cari nama / NIS / kelas...">
  </div>
  <a href="siswa_cetak.php" target="_blank" class="btn btn-danger">Cetak PDF</a>

  <!-- Tabel -->
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NISN</th>
        <th>NIS</th>
        <th>Kelas</th>
        <th>Jenis Kelamin</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody id="tabelSiswa"></tbody>
  </table>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalSiswa" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" id="formSiswa">
      <div class="modal-header">
        <h5 class="modal-title">Form Siswa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_siswa" id="id_siswa">
        <div class="mb-3">
          <label>Nama</label>
          <input type="text" name="nama" id="nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>NISN</label>
          <input type="text" name="nisn" id="nisn" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>NIS</label>
          <input type="text" name="nis" id="nis" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Kelas</label>
          <input type="text" name="kelas" id="kelas" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Jenis Kelamin</label>
          <select name="jenis_kelamin" id="jenis_kelamin" class="form-select" required>
            <option value="">Pilih</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Simpan</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<script>
  function loadData(keyword = '') {
    $.get('siswa_aksi.php', { aksi: 'tampil', keyword: keyword }, function(data) {
      $('#tabelSiswa').html(data);
    });
  }

  function resetForm() {
    $('#formSiswa')[0].reset();
    $('#id_siswa').val('');
  }

  $(document).ready(function() {
    loadData();

    // Pencarian Live
    $('#cariSiswa').on('keyup', function() {
      let keyword = $(this).val();
      loadData(keyword);
    });

    // Simpan Data
    $('#formSiswa').on('submit', function(e) {
      e.preventDefault();
      $.post('siswa_aksi.php', $(this).serialize() + '&aksi=simpan', function(res) {
        showToast(res);
        $('#modalSiswa').modal('hide');
        loadData();
      });
    });

    // Edit
    $(document).on('click', '.btnEdit', function() {
      let data = $(this).data();
      $('#id_siswa').val(data.id);
      $('#nama').val(data.nama);
      $('#nisn').val(data.nisn);
      $('#nis').val(data.nis);
      $('#kelas').val(data.kelas);
      $('#jenis_kelamin').val(data.jk);
      new bootstrap.Modal(document.getElementById('modalSiswa')).show();
    });

    // Hapus
    $(document).on('click', '.btnHapus', function() {
      if (confirm('Yakin ingin menghapus?')) {
        $.post('siswa_aksi.php', { aksi: 'hapus', id_siswa: $(this).data('id') }, function(res) {
          showToast(res, 'danger');
          loadData();
        });
      }
    });
  });
  function showToast(pesan, warna = 'success') {
  $('#liveToast').removeClass('bg-success bg-danger bg-warning').addClass('bg-' + warna);
  $('#toastMessage').text(pesan);
  new bootstrap.Toast(document.getElementById('liveToast')).show();
}

</script>
</body>
<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3 z-3">
  <div id="liveToast" class="toast text-white bg-success border-0" role="alert" data-bs-delay="2000" data-bs-autohide="true">
    <div class="d-flex">
      <div class="toast-body" id="toastMessage">Berhasil!</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

</html>
