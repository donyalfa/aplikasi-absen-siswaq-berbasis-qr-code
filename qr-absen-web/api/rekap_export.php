<?php
require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';
require_login();

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$pdo = get_pdo();

$kelas = $_GET['kelas'] ?? '';
$bulan = $_GET['bulan'] ?? date('Y-m');
list($y,$m) = explode('-', $bulan);
$start = "{$y}-{$m}-01";
$end = date('Y-m-t', strtotime($start));

$params = [$start, $end];
$where = "1=1";
if ($kelas !== '') { 
    $where .= " AND s.kelas=?"; 
    $params[] = $kelas; 
}

// Ambil data absensi
$sql = "SELECT s.kelas, s.nis, s.nama, a.tanggal, a.status, a.jam_masuk, a.jam_pulang
        FROM siswa s
        LEFT JOIN absensi a 
        ON a.id_siswa=s.id_siswa AND a.tanggal BETWEEN ? AND ?
        WHERE $where
        ORDER BY s.kelas, s.nama, a.tanggal";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header
$headers = ['Kelas','NIS','Nama','Tanggal','Status','Jam Masuk','Jam Pulang'];
$sheet->fromArray($headers, NULL, 'A1');

// Data
$rowNum = 2;
while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    if (!$r['tanggal']) continue; // skip siswa tanpa absensi
    $sheet->fromArray([
        $r['kelas'],
        $r['nis'],
        $r['nama'],
        $r['tanggal'],
        $r['status'],
        $r['jam_masuk'] ?: '-',
        $r['jam_pulang'] ?: '-'
    ], NULL, "A$rowNum");
    $rowNum++;
}

$lastRow = $rowNum - 1;
$lastCol = 'G';

// Styling header
$sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
    'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => '4F81BD']],
    'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
    ]
]);

// Border
$sheet->getStyle("A1:{$lastCol}{$lastRow}")->applyFromArray([
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => '000000']
        ]
    ]
]);

// Auto size kolom
foreach (range('A','G') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// AutoFilter & freeze header
$sheet->setAutoFilter("A1:{$lastCol}{$lastRow}");
$sheet->freezePane('A2');

// Output file
$filename = "rekap_{$bulan}".($kelas ? "_".preg_replace('/\W+/','_', $kelas) : "").".xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");

$writer = new Xlsx($spreadsheet);
$writer->save("php://output");
exit;
?>