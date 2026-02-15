<?php
require_once __DIR__ . '/../auth/guard.php';
require_login(['guru','staff','bk','kesiswaan','kurikulum','admin','super']);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/_schema.php';

header('Content-Type: application/json');

try {
  edugate_v5_ensure_tables($pdo);
  $u = $_SESSION['user'] ?? [];
  $guru_username = (string)($u['username'] ?? '');

  $stmt = $pdo->prepare('SELECT id, tanggal, jam, kelas, mapel, topik, catatan FROM jurnal_guru WHERE guru_username=? AND tanggal >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) ORDER BY tanggal DESC, jam DESC, id DESC');
  $stmt->execute([$guru_username]);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode(['ok'=>true,'data'=>$rows]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
}
