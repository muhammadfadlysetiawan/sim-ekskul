<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Anggota Ekskul</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light p-4">

<div class="container">
  <h3 class="mb-4">Manajemen Anggota Ekstrakurikuler</h3>

  <div class="d-flex justify-content-between mb-3">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAnggota" onclick="resetForm()">+ Tambah Anggota</button>
    <a href="anggota_cetak.php" target="_blank" class="btn btn-danger">Cetak PDF</a>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Siswa</th>
        <th>Ekskul</th>
        <th>Tahun Ajaran</th>
        <th>Semester</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody id="tabelAnggota"></tbody>
  </table>
</div>

<!-- Modal -->
<div class="modal fade" id="modalAnggota" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" id="formAnggota">
      <div class="modal-header">
        <h5 class="modal-title">Form Anggota Ekskul</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_anggota" id="id_anggota">

        <div class="mb-3">
          <label>Nama Siswa</label>
          <select name="id_siswa" id="id_siswa" class="form-select" required>
            <option value="">-- Pilih Siswa --</option>
            <?php
            $siswa = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY nama ASC");
            while ($s = mysqli_fetch_assoc($siswa)) {
              echo "<option value='$s[id_siswa]'>$s[nama] ($s[nis])</option>";
            }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label>Ekskul</label>
          <select name="id_ekskul" id="id_ekskul" class="form-select" required>
            <option value="">-- Pilih Ekskul --</option>
            <?php
            $ekskul = mysqli_query($koneksi, "SELECT * FROM ekskul ORDER BY nama_ekskul ASC");
            while ($e = mysqli_fetch_assoc($ekskul)) {
              echo "<option value='$e[id_ekskul]'>$e[nama_ekskul]</option>";
            }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label>Tahun Ajaran</label>
          <input type="text" name="tahun_ajaran" id="tahun_ajaran" class="form-control" placeholder="Contoh: 2024/2025" required>
        </div>

        <div class="mb-3">
          <label>Semester</label>
          <select name="semester" id="semester" class="form-select" required>
            <option value="">-- Pilih Semester --</option>
            <option value="Ganjil">Ganjil</option>
            <option value="Genap">Genap</option>
          </select>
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
    $('#formAnggota')[0].reset();
    $('#id_anggota').val('');
  }

  function loadData() {
    $.get('anggota_aksi.php', { aksi: 'tampil' }, function(res) {
      $('#tabelAnggota').html(res);
    });
  }

  $(document).ready(function() {
    loadData();

    $('#formAnggota').on('submit', function(e) {
      e.preventDefault();
      $.post('anggota_aksi.php', $(this).serialize() + '&aksi=simpan', function(res) {
        showToast(res);
        $('#modalAnggota').modal('hide');
        loadData();
      });
    });

    $(document).on('click', '.btnEdit', function() {
      let d = $(this).data();
      $('#id_anggota').val(d.id);
      $('#id_siswa').val(d.siswa);
      $('#id_ekskul').val(d.ekskul);
      $('#tahun_ajaran').val(d.tahun);
      $('#semester').val(d.semester);
      new bootstrap.Modal(document.getElementById('modalAnggota')).show();
    });

    $(document).on('click', '.btnHapus', function() {
      if (confirm('Yakin ingin menghapus?')) {
        $.post('anggota_aksi.php', { aksi: 'hapus', id_anggota: $(this).data('id') }, function(res) {
          showToast(res, 'danger');
          loadData();
        });
      }
    });
  });
</script>
</body>
</html>
