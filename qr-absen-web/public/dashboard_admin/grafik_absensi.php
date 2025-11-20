<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../auth.php';
require_login();

if ($_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$pdo = get_pdo();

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

// Ambil data absensi
$sql = "SELECT s.id_siswa, s.kelas, s.nis, s.nama, a.status
        FROM siswa s
        LEFT JOIN absensi a ON a.id_siswa=s.id_siswa AND a.tanggal BETWEEN ? AND ?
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
            'nama' => $r['nama'],
            'Masuk' => 0,
            'Izin' => 0,
            'Alpha' => 0
        ];
    }
    if ($r['status'] == 'Masuk') $summary[$id]['Masuk']++;
    elseif ($r['status'] == 'Izin') $summary[$id]['Izin']++;
    elseif ($r['status'] == 'Alpha') $summary[$id]['Alpha']++;
}

require_once __DIR__ . '/../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Chart\Chart;

if (isset($_GET['export']) && $_GET['export'] === 'excel') {

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Grafik Kehadiran');

    // --- Header Laporan ---
    $sheet->setCellValue('A1', 'GRAFIK KEHADIRAN SISWA');
    $sheet->mergeCells('A1:D1');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
    $sheet->setCellValue('A2', "Periode: " . date('F Y', strtotime($start)));
    $sheet->mergeCells('A2:D2');

    // Header tabel data
    $sheet->fromArray(['Nama', 'Masuk', 'Izin', 'Alpha'], null, 'A4');

    // --- Isi data kehadiran ---
    $rowNum = 5;
    foreach ($summary as $s) {
        $sheet->fromArray([$s['nama'], $s['Masuk'], $s['Izin'], $s['Alpha']], null, "A{$rowNum}");
        $rowNum++;
    }

    // --- Gaya border & alignment tabel ---
    $styleArray = [
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['argb' => 'FF000000'],
            ],
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        ],
        'font' => [
            'size' => 11,
            'name' => 'Calibri',
        ],
    ];
    $sheet->getStyle("A4:D" . ($rowNum - 1))->applyFromArray($styleArray);

    // --- Atur lebar kolom agar proporsional ---
    $sheet->getColumnDimension('A')->setWidth(25);
    $sheet->getColumnDimension('B')->setWidth(12);
    $sheet->getColumnDimension('C')->setWidth(12);
    $sheet->getColumnDimension('D')->setWidth(12);

    // --- Buat Chart ---
    $dataSeriesLabels = [
        new DataSeriesValues('String', "'Grafik Kehadiran'!B4", null, 1),
        new DataSeriesValues('String', "'Grafik Kehadiran'!C4", null, 1),
        new DataSeriesValues('String', "'Grafik Kehadiran'!D4", null, 1),
    ];

    $xAxisTickValues = [
        new DataSeriesValues('String', "'Grafik Kehadiran'!A5:A" . ($rowNum - 1), null, ($rowNum - 5)),
    ];

    $dataSeriesValues = [
        new DataSeriesValues('Number', "'Grafik Kehadiran'!B5:B" . ($rowNum - 1), null, ($rowNum - 5)),
        new DataSeriesValues('Number', "'Grafik Kehadiran'!C5:C" . ($rowNum - 1), null, ($rowNum - 5)),
        new DataSeriesValues('Number', "'Grafik Kehadiran'!D5:D" . ($rowNum - 1), null, ($rowNum - 5)),
    ];

    $series = new DataSeries(
        DataSeries::TYPE_BARCHART,
        DataSeries::GROUPING_CLUSTERED,
        range(0, count($dataSeriesValues) - 1),
        $dataSeriesLabels,
        $xAxisTickValues,
        $dataSeriesValues
    );
    $series->setPlotDirection(DataSeries::DIRECTION_COL);

    $plotArea = new PlotArea(null, [$series]);
    $legend = new Legend(Legend::POSITION_BOTTOM, null, false);
    $title = new Title('Grafik Kehadiran Siswa');

    // --- Atur posisi grafik (compact & profesional) ---
    $chart = new Chart('chart1', $title, $legend, $plotArea);
    $chart->setTopLeftPosition('F3'); // sejajar kanan tabel
    $chart->setBottomRightPosition('L' . max(18, $rowNum)); // compact dan proporsional

    $sheet->addChart($chart);

    // --- Output file Excel ---
    $filename = "Grafik_Absensi_{$bulan}" . ($kelas ? "_{$kelas}" : "") . ".xlsx";
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"{$filename}\"");
    $writer = new Xlsx($spreadsheet);
    $writer->setIncludeCharts(true);
    $writer->save('php://output');
    exit;
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Grafik Kehadiran - QR Absen</title>

    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        .content-wrapper {
            padding: 2rem;
        }

        .card {
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">
        <!-- Navbar -->
        <?php include __DIR__ . '/partials_nav_admin.php'; ?>

        <!-- Sidebar -->
        <?php include __DIR__ . '/partials_sidebar_admin.php'; ?>

        <!-- Konten utama -->
        <div class="content-wrapper">
            <div class="container-fluid">

                <h3 class="mb-4"><i class="fas fa-chart-bar"></i> Grafik Kehadiran Bulan <?= date('M Y', strtotime($start)) ?></h3>

                <!-- Filter -->
                <form class="row g-3 align-items-end mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Kelas</label>
                        <select name="kelas" class="form-select">
                            <option value="">Semua</option>
                            <?php foreach ($kelasList as $k): ?>
                                <option value="<?= $k ?>" <?= $k == $kelas ? 'selected' : '' ?>><?= $k ?></option>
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
                            <i class="fas fa-file-excel"></i> Ekspor Grafik Excel
                        </a>
                    </div>
                </form>

                <!-- Grafik -->
                <div class="card p-3 shadow-sm">
                    <canvas id="chartKehadiran" height="100"></canvas>
                </div>

            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

    <script>
        const labels = <?= json_encode(array_column($summary, 'nama')) ?>;
        const hadirData = <?= json_encode(array_column($summary, 'Masuk')) ?>;
        const izinData = <?= json_encode(array_column($summary, 'Izin')) ?>;
        const alphaData = <?= json_encode(array_column($summary, 'Alpha')) ?>;

        new Chart(document.getElementById('chartKehadiran'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                        label: 'Masuk',
                        data: hadirData,
                        backgroundColor: '#4f46e5'
                    },
                    {
                        label: 'Izin',
                        data: izinData,
                        backgroundColor: '#fbbf24'
                    },
                    {
                        label: 'Alpha',
                        data: alphaData,
                        backgroundColor: '#dc3545'
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>