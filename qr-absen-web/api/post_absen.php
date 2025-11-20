<?php
require_once __DIR__ . ' ../../db.php';
require_once __DIR__ . '../../auth.php';
require_login();

date_default_timezone_set("Asia/Jakarta");

$pdo     = get_pdo();
$tanggal = date('Y-m-d');
$jam     = date('H:i:s');
$now     = new DateTime();

$jamMinimalPulang = "12:25";  // waktu minimal bisa absen pulang
$jamMasukBatas   = "07:00:00"; // batas jam masuk normal
$minDelay        = 5;           // delay minimal antar scan (detik)

// ====== 1️⃣ INISIALISASI ABSENSI HARIAN (ALPHA OTOMATIS) ======
$sql = "INSERT INTO absensi (id_siswa, tanggal, status)
        SELECT s.id_siswa, :tgl, 'Alpha'
        FROM siswa s
        WHERE s.aktif = 1
        AND NOT EXISTS (
            SELECT 1 FROM absensi a
            WHERE a.id_siswa = s.id_siswa AND a.tanggal = :tgl
        )";
$stmt = $pdo->prepare($sql);
$stmt->execute([':tgl' => $tanggal]);

// ====== 2️⃣ PROSES SCAN QR ======
$data = json_decode(file_get_contents("php://input"), true);
$nis  = $data['nis'] ?? null;

header('Content-Type: application/json');

if (!$nis) {
    echo json_encode(['ok' => false, 'message' => '⚠️ QR Code tidak valid atau kosong']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM siswa WHERE nis=? AND aktif=1");
$stmt->execute([$nis]);
$siswa = $stmt->fetch();

if (!$siswa) {
    echo json_encode(['ok' => false, 'message' => '❌ Siswa tidak ditemukan atau tidak aktif']);
    exit;
}

$id_siswa = $siswa['id_siswa'];

$stmt = $pdo->prepare("SELECT * FROM absensi WHERE id_siswa=? AND tanggal=?");
$stmt->execute([$id_siswa, $tanggal]);
$absensi = $stmt->fetch();

if ($absensi && $absensi['last_scan']) {
    $lastScan = new DateTime($absensi['last_scan']);
    $diff = $now->getTimestamp() - $lastScan->getTimestamp();

    if ($diff < $minDelay) {
        echo json_encode([
            'ok' => false,
            'message' => "⚠️ Terlalu cepat! Tunggu minimal {$minDelay} detik sebelum scan lagi.",
            'nama' => $siswa['nama'],
            'kelas' => $siswa['kelas']
        ]);
        exit;
    }
}

// ====== 3️⃣ LOGIKA ABSENSI TERLAMBAT ======
$terlambat = false;
$statusKeterangan = null;

if (!$absensi) {
    // Harusnya tidak terjadi karena sudah diinisialisasi Alpha
    if ($jam > $jamMasukBatas) {
        $statusKeterangan = "Terlambat";
        $terlambat = true;
    }

    $sql = "INSERT INTO absensi (id_siswa, tanggal, status, jam_masuk, last_scan, keterangan)
            VALUES (?,?,?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_siswa, $tanggal, 'Masuk', $jam, $now->format('Y-m-d H:i:s'), $statusKeterangan]);

    echo json_encode([
        'ok' => true,
        'message' => "✅ Absen MASUK berhasil dicatat pada $jam" . ($terlambat ? " (Terlambat)" : ""),
        'nama' => $siswa['nama'],
        'kelas' => $siswa['kelas'],
        'jam' => $jam
    ]);

} else {
    if (is_null($absensi['jam_masuk'])) {
        // Ubah Alpha/Izin jadi Masuk
        if ($jam > $jamMasukBatas) {
            $statusKeterangan = "Terlambat  ";
            $terlambat = true;
        }

        $sql = "UPDATE absensi 
                SET status='Masuk', jam_masuk=?, last_scan=?, keterangan=? 
                WHERE id_absensi=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$jam, $now->format('Y-m-d H:i:s'), $statusKeterangan, $absensi['id_absensi']]);

        echo json_encode([
            'ok' => true,
            'message' => "✅ Absen MASUK dicatat pada $jam" . ($terlambat ? " (Terlambat)" : ""),
            'nama' => $siswa['nama'],
            'kelas' => $siswa['kelas'],
            'jam' => $jam
        ]);

    } elseif (is_null($absensi['jam_pulang'])) {
        $jamMin = new DateTime(date('Y-m-d') . " " . $jamMinimalPulang);
        if ($now < $jamMin) {
            echo json_encode([
                'ok' => false,
                'message' => "⏳ Belum waktunya pulang! Minimal setelah $jamMinimalPulang",
                'nama' => $siswa['nama'],
                'kelas' => $siswa['kelas']
            ]);
            exit;
        }

        $sql = "UPDATE absensi 
                SET jam_pulang=?, last_scan=? 
                WHERE id_absensi=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$jam, $now->format('Y-m-d H:i:s'), $absensi['id_absensi']]);

        echo json_encode([
            'ok' => true,
            'message' => "✅ Absen PULANG dicatat pada $jam",
            'nama' => $siswa['nama'],
            'kelas' => $siswa['kelas'],
            'jam' => $jam
        ]);

    } else {
        echo json_encode([
            'ok' => false,
            'message' => "❌ Siswa {$siswa['nama']} sudah melakukan absen pulang hari ini.",
            'nama' => $siswa['nama'],
            'kelas' => $siswa['kelas']
        ]);
    }
}