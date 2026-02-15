<?php
require_once __DIR__ . '/../auth/guard.php';
require_login(['admin','super','kesiswaan','bk']);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/_schema.php';

header('Content-Type: application/json');

try {
  edugate_v5_ensure_tables($pdo);

  $start = preg_replace('/[^0-9\-]/', '', (string)($_GET['start'] ?? ''));
  $end = preg_replace('/[^0-9\-]/', '', (string)($_GET['end'] ?? ''));
  if (strlen($end) !== 10) $end = date('Y-m-d');
  if (strlen($start) !== 10) $start = date('Y-m-d', strtotime('-7 days'));

  $stmt = $pdo->prepare('SELECT tanggal, username, nama, jam_masuk, jam_pulang, status_terakhir FROM absensi_guru WHERE tanggal BETWEEN ? AND ? ORDER BY tanggal DESC, nama');
  $stmt->execute([$start, $end]);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode(['ok'=>true,'data'=>$rows]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
}
