<?php 
// Login logic
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $pdo = get_pdo();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if (password_verify($password, $user['password'])) {
            // simpan user ke session
            $_SESSION['user'] = [
                'id'       => $user['id'],
                'username' => $user['username'],
                'role'     => $user['role']
            ];

            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                header('Location: ./dashboard_admin/dashboard_admin.php'); // dashboard admin
            } else {
                header('Location: ./dashboard_user/dashboard.php');       // dashboard user
            }
            exit;
        } else {
            $error = "Password salah";
        }
    } else {
        $error = "Username tidak ditemukan";
    }
}
?>
  
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - QR Absen</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{--card-radius:16px;--card-padding:1.6rem;}
    body {
      background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #b91cdb 100%);
      min-height: 100vh;
      display:flex; align-items:center; justify-content:center;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    .login-wrap{width:100%;max-width:480px;margin:1rem;}
    .login-card{
      background:#fff; border-radius:var(--card-radius);
      padding:var(--card-padding);
      box-shadow:0 10px 30px rgba(2,6,23,0.35);
      animation: popIn .36s ease;
      overflow:hidden;
    }
    @keyframes popIn{from{opacity:0;transform:translateY(-12px) scale(.995);} to{opacity:1;transform:translateY(0) scale(1);}}
    .logo{display:block;margin:0 auto 0.75rem auto;width:84px;height:84px;border-radius:12px;object-fit:cover;background:linear-gradient(180deg, rgba(0,0,0,0.03), rgba(0,0,0,0.02));padding:8px;}
    .brand-title{font-weight:700;letter-spacing:.2px;}
    .form-control:focus{box-shadow:0 0 0 0.12rem rgba(99,102,241,0.18);border-color:#6366f1;}
    .btn-primary{background:linear-gradient(90deg,#4f46e5,#7c3aed);border:none;}
    .input-group .btn{border-top-left-radius:0;border-bottom-left-radius:0;}
    .small-muted{font-size:0.85rem;color:#9ca3af;}
    .footer-note{font-size:0.85rem;color:#9ca3af;text-align:center;margin-top:12px;}
    @media(max-width:480px){.login-card{padding:1.2rem;}.logo{width:72px;height:72px;}}
  </style>
</head>
<body>
  <div class="login-wrap">
    <div class="login-card">
      <!-- Logo -->
      <img src="/qr-absen-web/public/assets/logo.png" alt="Logo" class="logo" onerror="this.style.display='none'">

      <!-- Title -->
      <h3 class="text-center brand-title mb-1">QR Absen</h3>
      <p class="text-center small-muted mb-3">Masuk ke dashboard administrasi absen</p>

      <!-- Error -->
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><?=htmlspecialchars($error)?></div>
      <?php endif; ?>

      <!-- Form -->
      <form method="post" autocomplete="off" novalidate>
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input autocomplete="username" type="text" name="username" class="form-control form-control-lg" placeholder="Masukkan username" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <div class="input-group">
            <input autocomplete="current-password" id="passwordInput" type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
            <button type="button" id="togglePwd" class="btn btn-outline-secondary" title="Tampilkan password">
              <i id="toggleIcon" class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <div class="d-grid mb-2">
          <button class="btn btn-primary btn-lg" type="submit">Masuk</button>
        </div>

        <div class="d-flex justify-content-between align-items-center">
          <div class="small-muted">Lupa kata sandi? <a href="mailto:admin@example.com">Hubungi admin</a></div>
          <div class="small-muted">&nbsp;</div>
        </div>
      </form>

      <div class="footer-note">&copy; <?=date('Y')?> QR Absen</div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Toggle password visibility -->
  <script>
    (function(){
      const pwdInput = document.getElementById('passwordInput');
      const toggleBtn = document.getElementById('togglePwd');
      const toggleIcon = document.getElementById('toggleIcon');

      toggleBtn.addEventListener('click', function(){
        const isPwd = pwdInput.type === 'password';
        pwdInput.type = isPwd ? 'text' : 'password';
        toggleIcon.classList.toggle('bi-eye');
        toggleIcon.classList.toggle('bi-eye-slash');
        toggleBtn.title = isPwd ? 'Sembunyikan password' : 'Tampilkan password';
        pwdInput.focus();
      });
    })();
  </script>
</body>
</html>
