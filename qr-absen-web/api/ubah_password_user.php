<?php
// require_once __DIR__ . '/../auth.php';
// require_login();
// header('Content-Type: application/json');

// $input = json_decode(file_get_contents('php://input'), true);

// $id_user = (int)($input['id_user'] ?? 0);
// $password_baru = trim($input['password_baru'] ?? '');

// if(!$id_user || !$password_baru){
//     echo json_encode(['ok'=>false,'message'=>'Data tidak lengkap']);
//     exit;
// }

// $pdo = get_pdo();
// try{
//     $stmt = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
//     $stmt->execute([password_hash($password_baru,PASSWORD_DEFAULT), $id_user]);
//     echo json_encode(['ok'=>true,'message'=>'Password berhasil diubah']);
// }catch(Exception $e){
//     echo json_encode(['ok'=>false,'message'=>'Gagal: '.$e->getMessage()]);
// }
?>