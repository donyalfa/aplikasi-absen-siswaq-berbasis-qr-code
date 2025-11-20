<aside class="main-sidebar sidebar-dark-success elevation-4">
  <!-- Brand Logo -->
   <div class="logo_apl">
  <a href="dashboard_admin.php" class="brand-link text-center">
    <img src="../assets/logo.png" alt="Logo QR Absen" class="brand-image img-circle elevation-3" style="opacity:.9">
    <span class="brand-text font-weight-light"><b>QR Absen</b></span>
  </a>
</div>
  <!-- Sidebar -->
  <div class="sidebar">
    <!-- User Panel -->
    <div class="user-panel mt-2 pb-2 mb-2 d-flex align-items-center border-bottom">
      <div class="image d-flex align-items-center justify-content-center">
        <i class="fas fa-user fa-2x text-light"></i>
      </div>
      <div class="info ml-2">
        <a href="#" class="d-block"><?= htmlspecialchars($_SESSION['user']['username']) ?></a>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

        <!-- Dashboard -->
        <li class="nav-item">
          <a href="dashboard_admin.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard_admin.php' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- Data User -->
        <li class="nav-item">
          <a href="daftar_user.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'daftar_user.php' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-users"></i>
            <p>Data User</p>
          </a>
        </li>

        <!-- Grafik Absensi -->
        <li class="nav-item">
          <a href="grafik_absensi.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'grafik_absensi.php' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-chart-bar"></i>
            <p>Grafik Absensi</p>
          </a>
        </li>

        <!-- QR Siswa -->
        <li class="nav-item">
          <a href="qrcodes.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'qrcodes.php' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-qrcode"></i>
            <p>QR Siswa</p>
          </a>
        </li>

        <!-- Pengaturan -->
        <li class="nav-item">
          <a href="pengaturan.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'pengaturan.php' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-cogs"></i>
            <p>Pengaturan</p>
          </a>
        </li>

        <!-- Keluar -->
        <li class="nav-item">
          <a href="../logout.php" class="nav-link text-danger" onclick="return confirm('Yakin ingin keluar dari akun admin?')">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Keluar</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>

<!-- ===== STYLE SERAGAM ===== -->
<style>
.main-sidebar {
  background-color: #212529 !important;
  position: fixed;
  top: 0;
  height: 100vh;
  overflow-y: auto;
}

/* Ikon seragam */
.nav-sidebar .nav-link .nav-icon {
  margin-right: 10px;
  width: 25px;
  text-align: center;
  font-size: 1.1rem;
}

/* Warna aktif dan hover */
.nav-sidebar > .nav-item > .nav-link.active {
  background-color: #22c55e !important;
  color: #fff !important;
}
.nav-link:hover {
  background-color: #374151 !important;
  color: #fff !important;
}

/* Warna teks umum */
.brand-text, .info a {
  color: #fff !important;
}

/* Border bawah user panel */
.user-panel {
  border-bottom: 1px solid #3b3b3b;
}

/* Konten utama tidak tertutup sidebar */
.content-wrapper {
  margin-left: 250px;
}



@media (max-width: 767px) {
  .content-wrapper {
    margin-left: 0;
  }
}

.logo_apl{
  margin-left: 5px;
}

.logo_apl span {
  margin-right: 67px;
}

</style>
