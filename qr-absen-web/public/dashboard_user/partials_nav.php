<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$currentPage = basename($_SERVER['PHP_SELF']); 
$username = $_SESSION['user']['username'] ?? 'User';
?>

<nav class="navbar navbar-expand-lg shadow-sm sticky-top" style="background-color: #ffffff;">
  <div class="container py-2">
    <!-- Logo & Title -->
    <a class="navbar-brand d-flex align-items-center fw-bold" href="dashboard.php" style="color:#0056b3; font-size:1.25rem;">
      <img src="/qr-absen-web/public/assets/logo.png" alt="Logo" onerror="this.style.display='none'" class="me-2" style="height:36px;">
      QR Absen
    </a>

    <!-- Burger -->
    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarUser">
      <ul class="navbar-nav align-items-center fw-medium mb-2 mb-lg-0">
        <li class="nav-item mx-1">
          <a class="nav-link <?= $currentPage == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
            <i class="bi bi-house-door me-1"></i> Dashboard
          </a>
        </li>
        <li class="nav-item mx-1">
          <a class="nav-link <?= $currentPage == 'scan.php' ? 'active' : ''; ?>" href="scan.php">
            <i class="bi bi-qr-code-scan me-1"></i> Scan
          </a>
        </li>
        <li class="nav-item mx-1">
          <a class="nav-link <?= $currentPage == 'izin.php' ? 'active' : ''; ?>" href="izin.php">
            <i class="bi bi-envelope-check me-1"></i> Izin
          </a>
        </li>
        <li class="nav-item mx-1">
          <a class="nav-link <?= $currentPage == 'rekap.php' ? 'active' : ''; ?>" href="rekap.php">
            <i class="bi bi-clock-history me-1"></i> Rekap
          </a>
        </li>

        <!-- User Menu -->
        <li class="nav-item dropdown ms-lg-3">
          <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="rounded-circle d-flex justify-content-center align-items-center me-2"
                 style="width:34px;height:34px;background-color:#e0ebff;color:#0056b3;font-weight:600;">
              <?= strtoupper(substr($username, 0, 1)); ?>
            </div>
            <span class="d-none d-md-inline text-dark"><?= htmlspecialchars($username) ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3" aria-labelledby="userDropdown">
            <li>
              <h6 class="dropdown-header text-secondary">
                <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($username) ?>
              </h6>
            </li>
            <li><a class="dropdown-item" href="profil.php"><i class="bi bi-gear me-2"></i> Pengaturan Akun</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger fw-semibold" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<style>
  .navbar {
    transition: all 0.3s ease-in-out;
    border-bottom: 1px solid #e9eef5;
  }

  .nav-link {
    color: #475569 !important;
    padding: 8px 14px;
    border-radius: 8px;
    transition: all 0.25s ease;
  }

  .nav-link:hover {
    background-color: rgba(0, 86, 179, 0.08);
    color: #0056b3 !important;
  }

  .nav-link.active {
    background-color: rgba(0, 86, 179, 0.12);
    color: #0056b3 !important;
    font-weight: 600;
  }

  .dropdown-menu {
    animation: fadeIn 0.25s ease-in-out;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 991px) {
    .navbar-collapse {
      background: #fff;
      border-radius: 10px;
      padding: 12px;
      margin-top: 10px;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    }
  }
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
