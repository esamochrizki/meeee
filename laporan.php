<?php
include '../user/koneksi.php';
include '../user/boot.php'; 

// Ambil data transaksi
$sql = "SELECT t.id, t.tanggal, t.status, u.nama, u.email, t.total
        FROM transaksi t
        LEFT JOIN user u ON t.user_id = u.id
        ORDER BY t.tanggal DESC";
$result = $konek->query($sql);
?>

<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Rekap Laporan Transaksi</h3>
    <button class="btn btn-success" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
  </div>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Tanggal</th>
          <th>Nama User</th>
          <th>Email</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td>Rp <?= number_format($row['total'],0,',','.') ?></td>
              <td><?= htmlspecialchars($row['status']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-center">Tidak ada data transaksi.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<style>
@media print {
  button, nav, .navbar, .sidebar { display: none !important; }
  .container { width: 100%; }
}
</style>
