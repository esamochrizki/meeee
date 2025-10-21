<?php include '../user/boot.php'; ?>


<div class="content p-4">
  <h2 class="mb-4">Kelola Transaksi</h2>

  <form class="mb-3">
    <div class="input-group" style="max-width:400px;">
      <input type="text" class="form-control" placeholder="Cari transaksi...">
      <button class="btn btn-primary" type="submit">Cari</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>Kode Booking</th>
          <th>Nama User</th>
          <th>Kapal</th>
          <th>Tanggal</th>
          <th>Total</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        // Tampilkan transaksi booking tiket
        include '../user/koneksi.php';

        $result = $konek->query("SELECT t.*, u.nama, tk.nama_kapal FROM transaksi t LEFT JOIN user u ON t.user_id = u.id LEFT JOIN tiket tk ON t.tiket_id = tk.id ORDER BY t.tanggal DESC");

        if($result && $result->num_rows > 0):
          while($row = $result->fetch_assoc()):
        ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['kode_booking']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['nama_kapal']) ?></td>
            <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
            <td>Rp <?= number_format($row['total'],0,',','.') ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td>
              <a href="edittransaksi.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="hapustransaksi.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
          </tr>
        <?php
          endwhile;
        else:
        ?>
          <tr><td colspan="8" class="text-center">Belum ada transaksi.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
