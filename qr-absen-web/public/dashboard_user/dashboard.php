<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../auth.php';
require_login();

$pdo = get_pdo();
$tanggal = date('Y-m-d');

// Inisialisasi Alpha otomatis
$sqlAlpha = "INSERT INTO absensi (id_siswa, tanggal, status)
             SELECT s.id_siswa, :tgl, 'Alpha'
             FROM siswa s
             WHERE s.aktif=1
             AND NOT EXISTS (
               SELECT 1 FROM absensi a 
               WHERE a.id_siswa = s.id_siswa AND a.tanggal = :tgl
             )";
$stmtAlpha = $pdo->prepare($sqlAlpha);
$stmtAlpha->execute([':tgl' => $tanggal]);

// Ringkasan absensi
$ringkasan = ['Masuk' => 0, 'Izin' => 0, 'Alpha' => 0];
$stmt = $pdo->prepare("SELECT status, COUNT(*) jml FROM absensi WHERE tanggal = ? GROUP BY status");
$stmt->execute([$tanggal]);
foreach ($stmt as $row) {
  $ringkasan[$row['status']] = $row['jml'] ?? 0;
}

// Daftar kelas & filter
$kelasList = $pdo->query("SELECT DISTINCT kelas FROM siswa ORDER BY kelas")->fetchAll(PDO::FETCH_COLUMN);
$filterKelas = $_GET['kelas'] ?? '';
$sortNama   = $_GET['sort'] ?? 'ASC';

// Ambil detail absensi
$sql = "SELECT a.*, s.nama, s.kelas 
        FROM absensi a 
        JOIN siswa s ON a.id_siswa = s.id_siswa 
        WHERE a.tanggal = :tgl";
$params = [':tgl' => $tanggal];
if ($filterKelas) {
  $sql .= " AND s.kelas = :kelas";
  $params[':kelas'] = $filterKelas;
}
$sql .= " ORDER BY s.nama $sortNama";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$absensi = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - QR Absen</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f6f9fc;
      font-family: "Poppins", sans-serif;
    }

    h5.text-primary { color: #0056b3 !important; }

    .summary-card {
      border: none;
      border-radius: 14px;
      padding: 22px 20px;
      color: white;
      text-align: center;
      transition: all 0.25s ease;
      box-shadow: 0 6px 18px rgba(0,0,0,0.05);
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }

    .summary-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 24px rgba(0,0,0,0.1);
    }

    .summary-icon {
      font-size: 2.2rem;
      opacity: 0.9;
    }

    .summary-card h2 {
      font-size: 2.4rem;
      font-weight: 700;
      margin-top: 8px;
      margin-bottom: 4px;
    }

    .summary-card small {
      font-size: 0.95rem;
      opacity: 0.9;
      font-weight: 500;
    }

    .card-primary   { background: linear-gradient(135deg, #0056b3, #007bff); }
    .card-warning   { background: linear-gradient(135deg, #fbbf24, #f59e0b); }
    .card-danger    { background: linear-gradient(135deg, #ef4444, #dc2626); }

    .table-container {
      border-radius: 16px;
      background: #fff;
      box-shadow: 0 6px 18px rgba(0,0,0,0.06);
      padding: 24px;
    }

    table th {
      background-color: #f1f5f9;
      color: #334155;
    }

    table tbody tr:hover {
      background-color: #f0f8ff;
    }

    .badge {
      font-size: 0.9rem;
      padding: 0.45em 0.8em;
      border-radius: 0.65rem;
      font-weight: 600;
    }

    .form-select {
      border-radius: 10px;
      box-shadow: none !important;
    }

    /* Filter section */
    .filter-card {
      background: #fff;
      border-radius: 14px;
      padding: 16px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.05);
      margin-bottom: 24px;
    }
  </style>
</head>

<body>
  <?php include __DIR__ . '/partials_nav.php'; ?>

  <div class="container my-4">

    <!-- Ringkasan -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="summary-card card-primary">
          <i class="bi bi-person-check summary-icon"></i>
          <h2><?= $ringkasan['Masuk'] ?></h2>
          <small>Hadir / Masuk</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class="summary-card card-warning">
          <i class="bi bi-envelope-paper summary-icon"></i>
          <h2><?= $ringkasan['Izin'] ?></h2>
          <small>Izin Diterima</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class="summary-card card-danger">
          <i class="bi bi-person-x summary-icon"></i>
          <h2><?= $ringkasan['Alpha'] ?></h2>
          <small>Tidak Hadir</small>
        </div>
      </div>
    </div>

    <!-- Filter -->
    <div class="filter-card">
      <form method="get" class="row g-2 align-items-end">
        <div class="col-md-4">
          <label class="form-label text-secondary fw-semibold">Filter Kelas</label>
          <select name="kelas" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Kelas</option>
            <?php foreach ($kelasList as $kelas): ?>
              <option value="<?= htmlspecialchars($kelas) ?>" <?= $filterKelas == $kelas ? 'selected' : '' ?>>
                <?= htmlspecialchars($kelas) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label text-secondary fw-semibold">Urutkan Nama</label>
          <select name="sort" class="form-select" onchange="this.form.submit()">
            <option value="ASC" <?= $sortNama == 'ASC' ? 'selected' : '' ?>>A → Z</option>
            <option value="DESC" <?= $sortNama == 'DESC' ? 'selected' : '' ?>>Z → A</option>
          </select>
        </div>
      </form>
    </div>

    <!-- Detail Absensi -->
    <div class="table-container">
      <h5 class="mb-3 text-primary fw-bold"><i class="bi bi-clipboard2-check-fill me-2"></i>Detail Absensi Hari Ini</h5>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Kelas</th>
              <th>Status</th>
              <th>Jam Masuk</th>
              <th>Jam Pulang</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($absensi)): ?>
              <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada data</td></tr>
            <?php else: ?>
              <?php foreach ($absensi as $row): ?>
                <tr>
                  <td><?= htmlspecialchars($row['nama']) ?></td>
                  <td><?= htmlspecialchars($row['kelas']) ?></td>
                  <td>
                    <span class="badge 
                      <?= $row['status'] == 'Masuk' ? 'bg-success' :
                        ($row['status'] == 'Izin' ? 'bg-warning text-dark' : 'bg-danger') ?>">
                      <?= htmlspecialchars($row['status']) ?>
                    </span>
                  </td>
                  <td><?= $row['jam_masuk'] ?: '-' ?></td>
                  <td><?= $row['jam_pulang'] ?: '-' ?></td>
                  <td><?= $row['keterangan'] ?: '-' ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
