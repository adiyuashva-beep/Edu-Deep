<?php
require_once __DIR__ . '/../auth/guard.php';
require_login(['guru','staff','bk','kesiswaan','kurikulum','admin','super']);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/_schema.php';

header('Content-Type: application/json');

function json_in(): array {
  $raw = file_get_contents('php://input');
  $data = json_decode($raw ?: '[]', true);
  return is_array($data) ? $data : [];
}

try {
  edugate_v5_ensure_tables($pdo);

  $u = $_SESSION['user'] ?? [];
  $guru_username = (string)($u['username'] ?? '');
  $guru_nama = (string)($u['name'] ?? $guru_username);

  $in = json_in();
  $kelas = trim((string)($in['kelas'] ?? ''));
  $mapel = trim((string)($in['mapel'] ?? ''));
  $topik = trim((string)($in['topik'] ?? ''));
  $jam = trim((string)($in['jam'] ?? ''));
  $catatan = trim((string)($in['catatan'] ?? ''));

  if ($kelas==='' || $mapel==='' || $topik==='') {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'kelas, mapel, topik wajib']);
    exit;
  }

  $tanggal = date('Y-m-d');
  $jamVal = ($jam !== '') ? $jam : null;

  $stmt = $pdo->prepare('INSERT INTO jurnal_guru (tanggal, jam, guru_username, guru_nama, kelas, mapel, topik, catatan) VALUES (?,?,?,?,?,?,?,?)');
  $stmt->execute([$tanggal, $jamVal, $guru_username, $guru_nama, $kelas, $mapel, $topik, $catatan !== '' ? $catatan : null]);

  echo json_encode(['ok'=>true,'message'=>'Jurnal tersimpan']);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
}
