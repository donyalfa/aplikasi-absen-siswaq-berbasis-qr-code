<?php
// ===== Bagian Wajib di Atas =====
require_once __DIR__ . '/../../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

// ===== File Utama =====
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../auth.php';
require_login();

$pdo = get_pdo();

$total_users  = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_siswa  = $pdo->query("SELECT COUNT(*) FROM siswa")->fetchColumn();

// --- Filter ---
$kelas = $_GET['kelas'] ?? '';
$bulan = $_GET['bulan'] ?? date('Y-m');
list($y, $m) = explode('-', $bulan);
$start = "{$y}-{$m}-01";
$end = date('Y-m-t', strtotime($start));

$params = [$start, $end];
$where = "1=1";
if ($kelas !== '') {
  $where .= " AND s.kelas=?";
  $params[] = $kelas;
}

$kelasList = $pdo->query("SELECT DISTINCT kelas FROM siswa WHERE aktif=1 ORDER BY kelas")->fetchAll(PDO::FETCH_COLUMN);

$sql = "SELECT s.id_siswa, s.kelas, s.nis, s.nama, a.status, a.keterangan
        FROM siswa s
        LEFT JOIN absensi a
        ON a.id_siswa=s.id_siswa AND a.tanggal BETWEEN ? AND ?
        WHERE $where
        ORDER BY s.kelas, s.nama";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- Rekap ---
$summary = [];
foreach ($rows as $r) {
  $id = $r['id_siswa'];
  if (!isset($summary[$id])) {
    $summary[$id] = [
      'kelas' => $r['kelas'],
      'nis' => $r['nis'],
      'nama' => $r['nama'],
      'Masuk' => 0, 'Izin' => 0, 'Sakit' => 0, 'Alpha' => 0
    ];
  }
  if (isset($r['keterangan']) && trim(strtolower($r['keterangan'])) === 'sakit') {
    $summary[$id]['Sakit']++;
  } else {
    if ($r['status'] == 'Masuk') $summary[$id]['Masuk']++;
    elseif ($r['status'] == 'Izin') $summary[$id]['Izin']++;
    elseif ($r['status'] == 'Alpha') $summary[$id]['Alpha']++;
  }
}

// --- Fitur Ekspor Excel ---
if (isset($_GET['export']) && $_GET['export'] === 'excel') {
  $spreadsheet = new Spreadsheet();
  $sheet = $spreadsheet->getActiveSheet();

  // Header Judul
  $sheet->setCellValue('A1', 'REKAP KEHADIRAN SISWA');
  $sheet->mergeCells('A1:H1');
  $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
  $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

  $sheet->setCellValue('A2', 'Bulan: ' . date('F Y', strtotime($start)));
  $sheet->mergeCells('A2:H2');
  $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

  // Header Tabel
  $headers = ['Kelas', 'NIS', 'Nama', 'Masuk', 'Izin', 'Sakit', 'Alpha', 'Hadir (%)'];
  $col = 'A';
  foreach ($headers as $h) {
    $sheet->setCellValue($col . '4', $h);
    $sheet->getStyle($col . '4')->getFont()->setBold(true);
    $sheet->getStyle($col . '4')->getAlignment()->setHorizontal('center');
    $col++;
  }

  // Data
  $rowNum = 5;
  foreach ($summary as $s) {
    $total = $s['Masuk'] + $s['Izin'] + $s['Sakit'] + $s['Alpha'];
    $persen = $total ? round($s['Masuk'] / $total * 100, 1) : 0;

    $sheet->setCellValue('A' . $rowNum, $s['kelas']);
    $sheet->setCellValue('B' . $rowNum, $s['nis']);
    $sheet->setCellValue('C' . $rowNum, $s['nama']);
    $sheet->setCellValue('D' . $rowNum, $s['Masuk']);
    $sheet->setCellValue('E' . $rowNum, $s['Izin']);
    $sheet->setCellValue('F' . $rowNum, $s['Sakit']);
    $sheet->setCellValue('G' . $rowNum, $s['Alpha']);
    $sheet->setCellValue('H' . $rowNum, $persen . '%');
    $rowNum++;
  }

  // Auto width
  foreach (range('A', 'H') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
  }

  // Border styling
  $styleArray = [
    'borders' => [
      'allBorders' => [
        'borderStyle' => Border::BORDER_THIN,
        'color' => ['argb' => '00000000'],
      ],
    ],
  ];
  $sheet->getStyle('A4:H' . ($rowNum - 1))->applyFromArray($styleArray);

  // Output file
  $filename = 'Rekap_Kehadiran_' . $bulan . '.xlsx';
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header("Content-Disposition: attachment; filename=\"$filename\"");
  $writer = new Xlsx($spreadsheet);
  $writer->save('php://output');
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rekap Kehadiran Siswa</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    body {
      background: #f6f9fc;
      font-family: 'Poppins', sans-serif;
      font-size: 14px;
    }

    .rekap-container {
      max-width: 1200px;
      margin: 60px auto;
    }

    .card {
      border-radius: 16px;
      border: none;
      box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    }

    .table th {
      background-color: #0056b3;
      color: #fff;
      text-align: center;
    }

    .table-striped tbody tr:hover {
      background-color: #f1f5ff;
    }

    .filter-section {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      padding: 1.2rem;
      margin-bottom: 1.5rem;
    }

    .filter-section h5 {
      color: #0056b3;
      font-weight: 600;
      margin-bottom: 1rem;
    }

    .btn-primary {
      background: linear-gradient(135deg, #0056b3, #007bff);
      border: none;
      transition: all 0.2s ease;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,86,179,0.3);
    }

    .btn-success {
      background: linear-gradient(135deg, #22c55e, #16a34a);
      border: none;
    }

    .badge {
      font-size: 13px;
      border-radius: 8px;
    }

    footer {
      color: #6b7280;
    }

    @media (max-width: 768px) {
      .rekap-container { margin: 30px 1rem; }
    }
  </style>
</head>

<body>
  <?php include __DIR__ . '/partials_nav.php'; ?>

  <div class="rekap-container">
    <div class="filter-section">
      <h5><i class="bi bi-filter-circle me-2"></i>Filter Rekap Kehadiran</h5>
      <form method="get" class="row g-3 align-items-end">
        <div class="col-md-4">
          <label class="form-label">Kelas</label>
          <select name="kelas" class="form-select">
            <option value="">Semua</option>
            <?php foreach ($kelasList as $k): ?>
              <option value="<?= htmlspecialchars($k) ?>" <?= $k==$kelas?'selected':'' ?>>
                <?= htmlspecialchars($k) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Bulan</label>
          <input type="month" name="bulan" value="<?= htmlspecialchars($bulan) ?>" class="form-control">
        </div>
        <div class="col-md-4 text-end">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-search me-1"></i> Tampilkan
          </button>
          <a href="?kelas=<?=urlencode($kelas)?>&bulan=<?=urlencode($bulan)?>&export=excel" class="btn btn-success ms-2">
            <i class="bi bi-file-earmark-excel-fill me-1"></i> Ekspor Excel
          </a>
        </div>
      </form>
    </div>

    <div class="card p-3">
      <h5 class="mb-3 text-primary fw-bold">
        <i class="bi bi-clipboard-data me-2"></i> Data Kehadiran Bulan <?= date('F Y', strtotime($start)) ?>
      </h5>

      <div class="table-responsive">
        <table id="rekapTable" class="table table-striped table-hover align-middle text-center">
          <thead>
            <tr>
              <th>Kelas</th>
              <th>NIS</th>
              <th>Nama</th>
              <th>Masuk</th>
              <th>Izin</th>
              <th>Sakit</th>
              <th>Alpha</th>
              <th>Hadir (%)</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($summary as $s):
              $total = $s['Masuk'] + $s['Izin'] + $s['Sakit'] + $s['Alpha'];
              $persen = $total ? round($s['Masuk'] / $total * 100, 1) : 0;
            ?>
              <tr>
                <td><?= htmlspecialchars($s['kelas']) ?></td>
                <td><?= htmlspecialchars($s['nis']) ?></td>
                <td class="text-start"><?= htmlspecialchars($s['nama']) ?></td>
                <td><?= $s['Masuk'] ?></td>
                <td><?= $s['Izin'] ?></td>
                <td><?= $s['Sakit'] ?></td>
                <td><?= $s['Alpha'] ?></td>
                <td>
                  <span class="badge <?= $persen >= 90 ? 'bg-success' : ($persen >= 70 ? 'bg-warning text-dark' : 'bg-danger') ?>">
                    <?= $persen ?>%
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <footer class="text-center mt-4 small">
      © <?= date('Y') ?> <b>QR Absensi</b> — All rights reserved.
    </footer>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#rekapTable').DataTable({
        pageLength: 10,
        lengthChange: false,
        ordering: true,
        order: [[0, 'asc']],
        language: {
          search: "Cari:",
          info: "Menampilkan _START_–_END_ dari _TOTAL_ data",
          paginate: { previous: "←", next: "→" },
          zeroRecords: "Tidak ada data untuk filter ini"
        }
      });
    });
  </script>
</body>
</html>
