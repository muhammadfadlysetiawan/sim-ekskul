<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Ekstrakurikuler</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light p-4">

<div class="container">
  <h3 class="mb-4">Manajemen Data Ekstrakurikuler</h3>

  <div class="d-flex justify-content-between mb-3">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEkskul" onclick="resetForm()">+ Tambah Ekskul</button>
    <a href="ekskul_cetak.php" target="_blank" class="btn btn-danger">Cetak PDF</a>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Ekskul</th>
        <th>Pembina</th>
        <th>Hari</th>
        <th>Jam Mulai</th>
        <th>Jam Selesai</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody id="tabelEkskul"></tbody>
  </table>
</div>

<!-- Modal -->
<div class="modal fade" id="modalEkskul" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" id="formEkskul">
      <div class="modal-header">
        <h5 class="modal-title">Form Ekskul</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_ekskul" id="id_ekskul">
        <div class="mb-3">
          <label>Nama Ekskul</label>
          <input type="text" name="nama_ekskul" id="nama_ekskul" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Pembina</label>
          <input type="text" name="pembina" id="pembina" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Hari</label>
          <input type="text" name="jadwal_hari" id="jadwal_hari" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Jam Mulai</label>
          <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Jam Selesai</label>
          <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit">Simpan</button>
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<!-- Toast -->
<div class="toast-container position-fixed top-0 end-0 p-3 z-3">
  <div id="liveToast" class="toast text-white bg-success border-0" role="alert" data-bs-delay="2000" data-bs-autohide="true">
    <div class="d-flex">
      <div class="toast-body" id="toastMessage">Berhasil!</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<script>
  function showToast(pesan, warna = 'success') {
    $('#liveToast').removeClass('bg-success bg-danger').addClass('bg-' + warna);
    $('#toastMessage').text(pesan);
    bootstrap.Toast.getOrCreateInstance(document.getElementById('liveToast')).show();
  }

  function resetForm() {
    $('#formEkskul')[0].reset();
    $('#id_ekskul').val('');
  }

  function loadData() {
    $.get('ekskul_aksi.php', { aksi: 'tampil' }, function(res) {
      $('#tabelEkskul').html(res);
    });
  }

  $(document).ready(function() {
    loadData();

    $('#formEkskul').on('submit', function(e) {
      e.preventDefault();
      $.post('ekskul_aksi.php', $(this).serialize() + '&aksi=simpan', function(res) {
        showToast(res);
        $('#modalEkskul').modal('hide');
        loadData();
      });
    });

    $(document).on('click', '.btnEdit', function() {
      let d = $(this).data();
      $('#id_ekskul').val(d.id);
      $('#nama_ekskul').val(d.nama);
      $('#pembina').val(d.pembina);
      $('#jadwal_hari').val(d.hari);
      $('#jam_mulai').val(d.mulai);
      $('#jam_selesai').val(d.selesai);
      new bootstrap.Modal(document.getElementById('modalEkskul')).show();
    });

    $(document).on('click', '.btnHapus', function() {
      if (confirm('Yakin ingin menghapus?')) {
        $.post('ekskul_aksi.php', { aksi: 'hapus', id_ekskul: $(this).data('id') }, function(res) {
          showToast(res, 'danger');
          loadData();
        });
      }
    });
  });
</script>
</body>
</html>
