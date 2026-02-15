<?php
require_once __DIR__ . '/../auth/guard.php';
require_login(['admin','super','kurikulum']);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/_schema.php';

header('Content-Type: application/json');

try {
  edugate_v5_ensure_tables($pdo);

  $guru = trim((string)($_GET['guru'] ?? ''));
  if ($guru !== '') {
    $stmt = $pdo->prepare("SELECT t.*, (SELECT COUNT(*) FROM guru_tugas_anggota a WHERE a.tugas_id=t.id) AS jumlah_anggota
      FROM guru_tugas t WHERE t.guru_username=? ORDER BY t.id DESC");
    $stmt->execute([$guru]);
  } else {
    $stmt = $pdo->query("SELECT t.*, (SELECT COUNT(*) FROM guru_tugas_anggota a WHERE a.tugas_id=t.id) AS jumlah_anggota
      FROM guru_tugas t ORDER BY t.id DESC");
  }
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode(['ok'=>true,'data'=>$rows]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
}
