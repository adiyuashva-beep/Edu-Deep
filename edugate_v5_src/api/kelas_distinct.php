<?php
require_once __DIR__ . '/../auth/guard.php';
require_login(['admin','super','bk','kesiswaan','kurikulum','guru','staff']);
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

try {
  $stmt = $pdo->query("SELECT DISTINCT kelas FROM users WHERE role='siswa' AND kelas IS NOT NULL AND kelas<>'' ORDER BY kelas");
  $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);
  echo json_encode(['ok'=>true,'data'=>$rows]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
}
