<?php
require_once __DIR__ . '/../auth/guard.php';
require_login(['admin','super','kurikulum','kesiswaan','bk']);
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

try {
  $stmt = $pdo->query("SELECT username, name AS nama, role, kelas FROM users WHERE role IN ('guru','staff') ORDER BY name");
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode(['ok'=>true,'data'=>$rows]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
}
