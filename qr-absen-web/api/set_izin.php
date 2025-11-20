<?php
require_once __DIR__ . '/../db.php';
header('Content-Type: application/json');

// Ambil data JSON
$input = json_decode(file_get_contents('php://input'), true);
$id_siswa  = (int)($input['id_siswa'] ?? 0);
$tanggal   = trim($input['tanggal'] ?? '');
$keterangan = trim($input['keterangan'] ?? '');

// Validasi input
if (!$id_siswa || !$tanggal) {
    echo json_encode(['ok'=>false, 'message'=>'Data tidak lengkap']);
    exit;
}

// Cek format tanggal valid
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    echo json_encode(['ok'=>false, 'message'=>'Format tanggal tidak valid']);
    exit;
}

$pdo = get_pdo();

try {
    // Masukkan atau update jika sudah ada
    $sql = "INSERT INTO absensi (id_siswa, tanggal, status, keterangan)
            VALUES (?, ?, 'Izin', ?)
            ON DUPLICATE KEY UPDATE status='Izin', keterangan=VALUES(keterangan)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_siswa, $tanggal, $keterangan]);

    echo json_encode(['ok'=>true, 'message'=>'Izin tersimpan']);
} catch (Exception $e) {
    echo json_encode(['ok'=>false, 'message'=>'Gagal: '.$e->getMessage()]);
}
