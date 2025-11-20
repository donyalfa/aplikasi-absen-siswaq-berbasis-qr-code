<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';
require_login();

use PhpOffice\PhpSpreadsheet\IOFactory;

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['excel_file'])){
    $fileTmp = $_FILES['excel_file']['tmp_name'];
    $pdo = get_pdo();
    $inserted = 0;
    $skipped = 0;

    try {
        $spreadsheet = IOFactory::load($fileTmp);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        foreach($rows as $i => $row){
            if($i===0) continue;
            $nis = trim($row[0] ?? '');
            $nama = trim($row[1] ?? '');
            $kelas = trim($row[2] ?? '');
            if($nis && $nama && $kelas){
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM siswa WHERE nis=?");
                $stmt->execute([$nis]);
                if($stmt->fetchColumn() == 0){
                    $stmt = $pdo->prepare("INSERT INTO siswa (nis,nama,kelas,aktif) VALUES (?,?,?,1)");
                    $stmt->execute([$nis,$nama,$kelas]);
                    $inserted++;
                } else {
                    $skipped++;
                }
            }
        }
        echo json_encode(['status'=>'success','message'=>"$inserted siswa baru, $skipped duplikat dilewati"]);
    } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e){
        echo json_encode(['status'=>'error','message'=>"Gagal membaca file Excel: ".$e->getMessage()]);
    }
} else {
    echo json_encode(['status'=>'error','message'=>"Tidak ada file diupload"]);
}
