<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../auth.php';
require_login();
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Scan QR - QR Absen</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- HTML5 QR Code -->
  <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

  <style>
    body {
      background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .scan-wrapper {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }

    .card-scan {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      padding: 2.5rem;
      max-width: 700px;
      width: 100%;
      text-align: center;
      transition: all 0.3s ease;
    }

    .card-scan:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 36px rgba(0, 0, 0, 0.12);
    }

    .scan-header i {
      font-size: 2.5rem;
      color: #0056b3;
      background: rgba(0, 86, 179, 0.08);
      padding: 14px;
      border-radius: 50%;
      margin-bottom: 12px;
    }

    .scan-header h4 {
      font-weight: 700;
      color: #0056b3;
      margin-bottom: 6px;
    }

    .scan-header p {
      color: #6b7280;
      font-size: 0.95rem;
    }

    #reader {
      width: 100%;
      max-width: 420px;
      margin: 25px auto 0;
      border-radius: 16px;
      overflow: hidden;
      border: 3px solid rgba(0, 86, 179, 0.15);
      box-shadow: 0 0 18px rgba(0, 86, 179, 0.1);
    }

    /* Toast Notification */
    #toastContainer {
      position: fixed;
      bottom: 25px;
      right: 25px;
      z-index: 9999;
    }

    .toast-custom {
      min-width: 320px;
      padding: 14px 18px;
      margin-top: 10px;
      border-radius: 12px;
      color: white;
      font-size: 0.9rem;
      font-weight: 500;
      animation: slideUp 0.4s ease-in-out;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .toast-success {
      background: linear-gradient(135deg, #22c55e, #16a34a);
    }

    .toast-error {
      background: linear-gradient(135deg, #ef4444, #b91c1c);
    }

    .toast-warning {
      background: linear-gradient(135deg, #facc15, #eab308);
      color: #222;
    }

    @keyframes slideUp {
      from {
        transform: translateY(50px);
        opacity: 0;
      }

      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    footer {
      text-align: center;
      color: #6b7280;
      font-size: 0.85rem;
      padding: 10px 0 20px;
    }

    @media (max-width: 768px) {
      .card-scan {
        padding: 1.8rem;
      }

      .scan-header i {
        font-size: 2rem;
      }
    }
  </style>
</head>

<body>
  <?php include __DIR__ . '/partials_nav.php'; ?>

  <div class="scan-wrapper">
    <div class="card-scan">
      <div class="scan-header">
        <i class="bi bi-qr-code-scan"></i>
        <h4>Scan QR Code Siswa</h4>
        <p>Arahkan kamera perangkat ke QR Code siswa untuk mencatat kehadiran secara otomatis.</p>
      </div>

      <div id="reader"></div>
    </div>
  </div>

  <footer>
    © <?= date('Y') ?> <b>QR Absensi</b> — Sistem Kehadiran Digital
  </footer>

  <div id="toastContainer"></div>

  <script>
    const toastContainer = document.getElementById('toastContainer');
    let scanningAllowed = true;

    function showToast(type, message) {
      const div = document.createElement('div');
      div.className = `toast-custom toast-${type}`;
      div.innerHTML = message;
      toastContainer.appendChild(div);

      setTimeout(() => {
        div.style.transition = 'opacity 0.5s ease';
        div.style.opacity = '0';
        setTimeout(() => div.remove(), 500);
      }, 4000);
    }

    function onScanSuccess(decodedText) {
      if (!scanningAllowed) return;
      scanningAllowed = false;

      fetch('../../api/post_absen.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ nis: decodedText })
        })
        .then(r => r.json())
        .then(d => {
          const type = d.ok ? 'success' : (d.message.includes('Belum waktunya') ? 'warning' : 'error');
          const msg = `
            <strong>${d.message}</strong><br>
            ${d.nama ? `👤 <b>${d.nama}</b><br>` : ''}
            ${d.kelas ? `🏫 ${d.kelas}<br>` : ''}
            ${d.jam ? `⏰ ${d.jam}` : ''}
          `;
          showToast(type, msg);
        })
        .catch(e => showToast('error', '⚠️ Gagal mengirim data ke server: ' + e))
        .finally(() => {
          setTimeout(() => scanningAllowed = true, 3000);
        });
    }

    function onScanFailure(error) {
      // abaikan error kecil
    }

    const scanner = new Html5QrcodeScanner("reader", {
      fps: 10,
      qrbox: { width: 250, height: 250 }
    });
    scanner.render(onScanSuccess, onScanFailure);
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
