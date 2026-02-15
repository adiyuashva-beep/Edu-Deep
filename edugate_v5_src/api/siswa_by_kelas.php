<?php
require_once __DIR__ . '/../auth/guard.php';
require_login(['admin','super','bk','kesiswaan','kurikulum','guru','staff']);
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

try {
  $kelas = trim((string)($_GET['kelas'] ?? ''));
  if ($kelas === '') {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'kelas wajib']);
    exit;
  }

  $stmt = $pdo->prepare("SELECT username, name AS nama, kelas FROM users WHERE role='siswa' AND kelas=? ORDER BY name");
  $stmt->execute([$kelas]);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode(['ok'=>true,'data'=>$rows]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
}
