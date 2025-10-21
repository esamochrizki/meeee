<?php include '../user/boot.php'; ?>
<?php
// Tampilkan data user
include '../user/koneksi.php';

$result = $konek->query("SELECT * FROM user ORDER BY id DESC");
?>
<div class="container my-4">
  <h3>Kelola Data User</h3>
  <table class="table table-bordered table-striped">
    <thead class="table-primary">
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Nama</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Bergabung</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['no_hp']) ?></td>
            <td><?= date('d/m/Y', strtotime($row['bergabung'])) ?></td>
            <td>
              <a href="edituser.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="hapususer.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center">Belum ada user.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
