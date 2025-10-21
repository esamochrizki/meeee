<?php include '../user/boot.php'; ?>


<div class="content p-4">
  <h2 class="mb-4">Kelola Jadwal Kapal</h2>

  <form class="mb-3">
    <div class="input-group" style="max-width:400px;">
      <input type="text" class="form-control" placeholder="Cari jadwal...">
      <button class="btn btn-primary" type="submit">Cari</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>Nama Kapal</th>
          <th>Rute</th>
          <th>Jadwal</th>
          <th>Harga</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        // Tampilkan jadwal kapal, tombol edit/hapus
        include '../user/koneksi.php';

        $result = $konek->query("SELECT * FROM tiket ORDER BY jadwal DESC");
        ?>
        <?php if($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['nama_kapal']) ?></td>
              <td><?= htmlspecialchars($row['asal']) ?> - <?= htmlspecialchars($row['tujuan']) ?></td>
              <td><?= date('d/m/Y H:i', strtotime($row['jadwal'])) ?></td>
              <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
              <td>
                <a href="editjadwal.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapusjadwal.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-center">Belum ada jadwal kapal.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

