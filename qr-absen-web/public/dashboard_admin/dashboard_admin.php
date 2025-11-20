<?php
require_once __DIR__ . '../../../db.php';
require_once __DIR__ . '../../../auth.php';
require_login();

// pastikan admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$pdo = get_pdo();

// --- Statistik User & Siswa ---
$total_users  = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_admins = $pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
$total_siswa  = $pdo->query("SELECT COUNT(*) FROM siswa")->fetchColumn();

// --- Filter Ringkasan Kehadiran ---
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

// Ambil daftar kelas aktif
$kelasList = $pdo->query("SELECT DISTINCT kelas FROM siswa WHERE aktif=1 ORDER BY kelas")->fetchAll(PDO::FETCH_COLUMN);

// Ambil data absensi untuk ringkasan
$sql = "SELECT s.id_siswa, s.kelas, s.nis, s.nama, a.status, a.keterangan
        FROM siswa s
        LEFT JOIN absensi a
        ON a.id_siswa=s.id_siswa AND a.tanggal BETWEEN ? AND ?
        WHERE $where
        ORDER BY s.kelas, s.nama";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ringkasan per siswa
$summary = [];
foreach ($rows as $r) {
    $id = $r['id_siswa'];
    if (!isset($summary[$id])) {
        $summary[$id] = [
            'kelas' => $r['kelas'],
            'nis' => $r['nis'],
            'nama' => $r['nama'],
            'Masuk' => 0,
            'Izin' => 0,
            'Sakit' => 0,
            'Alpha' => 0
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

// --- EKSPOR EXCEL (hanya saat ?export=excel) ---
if (isset($_GET['export']) && $_GET['export'] === 'excel') {
    $autoload = __DIR__ . '/../../vendor/autoload.php';
    if (!file_exists($autoload)) {
        header('Content-Type: text/plain; charset=utf-8');
        echo "ERROR: Composer autoload not found at: $autoload\n";
        echo "Jalankan di root project: composer require phpoffice/phpspreadsheet\n";
        exit;
    }
    require_once $autoload;

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Ringkasan Absensi');

    // Logo opsional
    $logoPath = __DIR__ . '/../../public/assets/logo.png';
    if (file_exists($logoPath)) {
        $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
        $drawing->setName('Logo');
        $drawing->setPath($logoPath);
        $drawing->setHeight(60);
        $drawing->setCoordinates('A1');
        $drawing->setWorksheet($sheet);
    }

    // Judul
    $sheet->mergeCells('B1:H1');
    $sheet->setCellValue('B1', 'LAPORAN RINGKASAN KEHADIRAN SISWA');
    $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(14);
    $sheet->getStyle('B1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    $bulanNama = date('F Y', strtotime($start));
    $kelasTeks = $kelas ? "Kelas $kelas" : "Semua Kelas";
    $sheet->mergeCells('B2:H2');
    $sheet->setCellValue('B2', "$kelasTeks — Periode: $bulanNama");
    $sheet->getStyle('B2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('B2')->getFont()->setItalic(true);

    // Header tabel
    $headers = ['Kelas', 'NIS', 'Nama', 'Masuk', 'Izin', 'Sakit', 'Alpha', 'Hadir (%)'];
    $rowStart = 5;
    $col = 'A';
    foreach ($headers as $h) {
        $sheet->setCellValue($col . $rowStart, $h);
        $sheet->getStyle($col . $rowStart)->getFont()->setBold(true);
        $sheet->getColumnDimension($col)->setAutoSize(true);
        $col++;
    }

    // Isi data
    $rowNum = $rowStart + 1;
    foreach ($summary as $s) {
        $total = $s['Masuk'] + $s['Izin'] + $s['Sakit'] + $s['Alpha'];
        $persen = $total ? round($s['Masuk'] / $total * 100, 1) : 0;

        $sheet->fromArray([
            $s['kelas'], $s['nis'], $s['nama'],
            $s['Masuk'], $s['Izin'], $s['Sakit'], $s['Alpha'], "{$persen}%"
        ], null, "A{$rowNum}");
        $rowNum++;
    }

    // Border
    $lastRow = $rowNum - 1;
    $sheet->getStyle("A{$rowStart}:H{$lastRow}")
          ->getBorders()->getAllBorders()
          ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    // Output ke browser
    $filename = "Ringkasan_Absensi_{$bulan}" . ($kelas ? "_{$kelas}" : "") . ".xlsx";
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"{$filename}\"");
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Admin - QR Absen</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <?php include __DIR__ . '/partials_nav_admin.php'; ?>
  <?php include __DIR__ . '/partials_sidebar_admin.php'; ?>

  <div class="content-wrapper p-3">
    <section class="content-header mb-3">
      <h1><i class="fas fa-chart-line"></i> Dashboard Admin</h1>
      <p class="text-muted">Selamat datang, <?= htmlspecialchars($_SESSION['user']['username']) ?> 👋</p>
    </section>

    <section class="content container-fluid">

      <div class="row">
        <div class="col-md-4 col-sm-6">
          <div class="small-box bg-info text-white">
            <div class="inner">
              <h3><?= $total_siswa ?></h3>
              <p>Jumlah Siswa</p>
            </div>
            <div class="icon"><i class="fas fa-user-graduate"></i></div>
          </div>
        </div>
        <div class="col-md-4 col-sm-6">
          <div class="small-box bg-success text-white">
            <div class="inner">
              <h3><?= $total_users ?></h3>
              <p>Total User</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
          </div>
        </div>
        <div class="col-md-4 col-sm-6">
          <div class="small-box bg-warning text-white">
            <div class="inner">
              <h3><?= $total_admins ?></h3>
              <p>Jumlah Admin</p>
            </div>
            <div class="icon"><i class="fas fa-user-shield"></i></div>
          </div>
        </div>
      </div>

      <!-- Filter Ringkasan -->
      <div class="card p-3 my-3 shadow-sm">
        <h5 class="mb-3"><i class="fas fa-filter"></i> Filter Ringkasan Kehadiran</h5>
        <form class="row g-3 align-items-end" method="get">
          <div class="col-md-3">
            <label class="form-label">Kelas</label>
            <select name="kelas" class="form-select">
              <option value="">Semua</option>
              <?php foreach ($kelasList as $k): ?>
                <option value="<?= htmlspecialchars($k) ?>" <?= $k == $kelas ? 'selected' : '' ?>><?= htmlspecialchars($k) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Bulan</label>
            <input type="month" name="bulan" class="form-control" value="<?= htmlspecialchars($bulan) ?>">
          </div>
          <div class="col-md-6 text-end">
            <button type="submit" class="btn btn-primary me-2">
              <i class="fas fa-search"></i> Tampilkan
            </button>
            <a href="?kelas=<?= urlencode($kelas) ?>&bulan=<?= urlencode($bulan) ?>&export=excel" class="btn btn-success">
              <i class="fas fa-file-excel"></i> Ekspor Excel
            </a>
          </div>
        </form>
      </div>

      <!-- Ringkasan Kehadiran -->
      <div class="card p-3 mb-3 shadow-sm">
        <h5><i class="fas fa-table"></i> Ringkasan Kehadiran Bulan <?= date('M Y', strtotime($start)) ?></h5>
        <div class="table-responsive mt-3">
          <table id="ringkasanTable" class="table table-sm table-striped align-middle">
            <thead class="table-dark">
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
                  <td><?= htmlspecialchars($s['nama']) ?></td>
                  <td><?= $s['Masuk'] ?></td>
                  <td><?= $s['Izin'] ?></td>
                  <td><?= $s['Sakit'] ?></td>
                  <td><?= $s['Alpha'] ?></td>
                  <td><?= $persen ?>%</td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    </section>
  </div>

  <footer class="main-footer text-center py-2 small">
    © 2025 <b>QR Absensi </b> — All rights reserved.
  </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#ringkasanTable').DataTable({
        "pageLength": 25,
        "lengthMenu": [25,50,100],
        "order": [[0, "asc"]],
        "columnDefs": [
            { "orderable": false, "targets": [3,4,5,6,7] }
        ]
    });
});
</script>

</body>
</html>
