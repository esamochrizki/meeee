<?php
include '../user/boot.php'; 
$tiket = [];
if (isset($_POST['tambah'])) {
  $tiket[] = [
    'nama_kapal' => $_POST['nama_kapal'],
    'asal' => $_POST['asal'],
    'tujuan' => $_POST['tujuan'],
    'jadwal' => $_POST['jadwal'],
    'harga' => $_POST['harga']
  ];
}
?>

<div class="container my-5">
  <h3 class="mb-4">Input Tiket Kapal</h3>
  <?php if(isset($_POST['tambah'])): ?>
    <div class="alert alert-success">Tiket berhasil ditambahkan (manual, tidak tersimpan di database)!</div>
  <?php endif; ?>
  <form method="POST" action="">
    <div class="mb-3">
      <label class="form-label">Nama Kapal</label>
      <input type="text" name="nama_kapal" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Pelabuhan Asal</label>
      <input type="text" name="asal" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Pelabuhan Tujuan</label>
      <input type="text" name="tujuan" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Jadwal Keberangkatan</label>
      <input type="datetime-local" name="jadwal" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Harga Tiket</label>
      <input type="number" name="harga" class="form-control" required>
    </div>
    <button type="submit" name="tambah" class="btn btn-primary">Tambah Tiket</button>
  </form>

  <?php if(isset($_POST['tambah'])): ?>
    <div class="mt-4">
      <h5>Data Tiket yang Baru Ditambahkan:</h5>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Nama Kapal</th>
            <th>Asal</th>
            <th>Tujuan</th>
            <th>Jadwal</th>
            <th>Harga</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><?= htmlspecialchars($_POST['nama_kapal']) ?></td>
            <td><?= htmlspecialchars($_POST['asal']) ?></td>
            <td><?= htmlspecialchars($_POST['tujuan']) ?></td>
            <td><?= htmlspecialchars($_POST['jadwal']) ?></td>
            <td>Rp <?= number_format($_POST['harga'],0,',','.') ?></td>
          </tr>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

