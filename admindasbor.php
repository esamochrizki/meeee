<?php
include '../user/boot.php '?>
<div class="container">

  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary" href="index.php">
        <img src="assets/kapall.png" alt="" width="40" class="me-2">e-tiket
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../user/beranda.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="jadwal.php">Jadwal</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link btn btn-outline-primary btn-sm" href="">Login</a></li>
      </ul>
    </div>
  </div>
</nav>


   <div class="row mt-3">
      
      <div class="col-2">
        <ul class="list-group">
          <li class="list-group-item active" aria-current="true"> <i class="bi bi-person"></i>LIST</li>
          <a href="laporan.php" class="list-group-item" target="YG">laporan</a>
          <a href="adminjadwal.php" class="list-group-item" target="YG">update</a>
          <a href="admintransaksi.php" class="list-group-item" target="YG">kelola pembelian</a>
          <a href="laporan.php" class="list-group-item" target="YG">kelola pembelian</a>
          <a href="" class="list-group-item warning" target="YG">Log out</a>
      </ul>
    </div>
    <div class="col-10">
      <iframe name="YG" src="adminjadwal.php" frameborder="0" width="100%" height="700px"></iframe>
    </div>
  </div>
</div>
