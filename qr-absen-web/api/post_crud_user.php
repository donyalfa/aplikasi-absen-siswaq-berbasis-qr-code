<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';
require_login();

// Hanya admin
if ($_SESSION['user']['role'] !== 'admin') {
    echo json_encode(['success'=>false,'message'=>'Unauthorized']);
    exit;
}

$action   = $_POST['action'] ?? '';
$id       = $_POST['id'] ?? null;
$username = trim($_POST['username'] ?? '');
$role     = $_POST['role'] ?? '';
$password = trim($_POST['password'] ?? '');

try {
    $pdo = get_pdo();

    if ($action === 'save') {

        // 🔒 Validasi input wajib
        if (empty($username) || empty($password)) {
            echo json_encode(['success'=>false,'message'=>'Username dan password wajib diisi']);
            exit;
        }

        // 🔍 Cek duplikat username
        if ($id) {
            // Saat update, pastikan tidak bentrok dengan user lain
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id != ?");
            $stmt->execute([$username, $id]);
        } else {
            // Saat tambah baru
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $stmt->execute([$username]);
        }

        if ($stmt->fetchColumn() > 0) {
            echo json_encode(['success'=>false,'message'=>'Username sudah digunakan, pilih yang lain']);
            exit;
        }

        // 💾 Simpan / update data
        if ($id) {
            // Update user (password tetap wajib diisi)
            $stmt = $pdo->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role, $id]);
            echo json_encode(['success'=>true,'message'=>'User berhasil diupdate']);
        } else {
            // Tambah user baru
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?,?,?)");
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role]);
            echo json_encode(['success'=>true,'message'=>'User berhasil ditambahkan']);
        }

    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$id]);
        echo json_encode(['success'=>true,'message'=>'User berhasil dihapus']);
    } else {
        echo json_encode(['success'=>false,'message'=>'Action tidak valid']);
    }

} catch (PDOException $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
