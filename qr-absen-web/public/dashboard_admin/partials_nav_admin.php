<!-- partials_nav_admin.php -->
<nav class="main-header navbar navbar-expand navbar-dark bg-dark">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars"></i>
      </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="dashboard_admin.php" class="nav-link text-white">
        <i class="fas fa-tachometer-alt"></i> Dashboard
      </a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto align-items-center">
    <!-- User info -->
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" role="button"
         data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['user']['username']) ?>
      </a>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
        <li>
          <a class="dropdown-item" href="profil_admin.php">
            <i class="fas fa-id-badge me-2"></i> Profil
          </a>
        </li>
        <li>
          <hr class="dropdown-divider">
        </li>
        <li>
          <a class="dropdown-item text-danger" href="../logout.php" 
             onclick="return confirm('Yakin ingin keluar?')">
            <i class="fas fa-sign-out-alt me-2"></i> Keluar
          </a>
        </li>
      </ul>
    </li>
  </ul>
</nav>

<style>
 

</style>
