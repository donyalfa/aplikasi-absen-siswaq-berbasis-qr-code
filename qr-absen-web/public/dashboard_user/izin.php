<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../auth.php';
require_login();

$pdo = get_pdo();
$siswa = $pdo->query("SELECT * FROM siswa WHERE aktif=1 ORDER BY kelas, nama")->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Input Izin - QR Absen</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <style>
    body {
      background-color: #f6f9fc;
      font-family: 'Poppins', sans-serif;
    }

    .izin-container {
      max-width: 900px;
      margin: 60px auto;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.06);
      padding: 2.5rem;
      animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(10px);}
      to {opacity: 1; transform: translateY(0);}
    }

    .page-header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 1.5rem;
    }

    .page-header i {
      font-size: 1.7rem;
      color: #0056b3;
    }

    .page-header h4 {
      font-weight: 700;
      color: #0056b3;
    }

    label {
      font-weight: 500;
      color: #334155;
    }

    .form-control, .form-select, .select2-selection {
      border-radius: 10px !important;
      box-shadow: none !important;
      transition: all 0.2s ease;
    }

    .form-control:focus, .form-select:focus, .select2-selection:focus {
      border-color: #0056b3 !important;
    }

    .btn-primary {
      background: linear-gradient(135deg, #0056b3, #007bff);
      border: none;
      border-radius: 10px;
      padding: 10px 18px;
      transition: all 0.2s ease;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,86,179,0.3);
    }

    .alert {
      border-radius: 10px;
      margin-top: 1rem;
    }

    .select2-container--default .select2-selection--single {
      height: 44px !important;
      display: flex !important;
      align-items: center !important;
      border-radius: 10px !important;
      border: 1px solid #ced4da !important;
    }

    .select2-selection__arrow {
      top: 9px !important;
    }

    @media (max-width: 768px) {
      .izin-container {
        padding: 1.5rem;
        margin: 30px 1rem;
      }
    }
  </style>
</head>

<body>
  <?php include __DIR__ . '/partials_nav.php'; ?>

  <div class="izin-container">
    <div class="page-header">
      <i class="bi bi-journal-check"></i>
      <h4 class="mb-0">Form Izin Siswa</h4>
    </div>
    <p class="text-secondary mb-4">Isi formulir ini untuk mencatat izin siswa karena sakit, keperluan, atau alasan lain.</p>

    <form id="izinForm" class="row g-3">
      <div class="col-md-5">
        <label class="form-label">Nama Siswa</label>
        <select name="id_siswa" class="form-select select2" required>
          <option value="">— Pilih Siswa —</option>
          <?php foreach ($siswa as $s): ?>
            <option value="<?= $s['id_siswa'] ?>">
              <?= htmlspecialchars($s['kelas']) ?> — <?= htmlspecialchars($s['nama']) ?> (<?= htmlspecialchars($s['nis']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" class="form-control" placeholder="Sakit / Acara keluarga / DLL" required>
      </div>

      <div class="col-12 text-end">
        <button type="submit" class="btn btn-primary px-4">
          <i class="bi bi-send-fill me-2"></i> Simpan Izin
        </button>
      </div>
    </form>

    <div id="msg"></div>
  </div>

  <!-- jQuery & Select2 -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script>
    $(document).ready(function() {
      $('.select2').select2({
        placeholder: "— Pilih Siswa —",
        allowClear: true,
        width: '100%'
      });
    });

    document.getElementById('izinForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(e.target);
      const data = Object.fromEntries(fd.entries());

      const r = await fetch('../../api/set_izin.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      });
      const j = await r.json();
      document.getElementById('msg').innerHTML = `
        <div class="alert alert-${j.ok ? 'success' : 'danger'} d-flex align-items-center">
          <i class="bi ${j.ok ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-danger'} me-2"></i>
          ${j.message}
        </div>`;
      if (j.ok) e.target.reset();
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
