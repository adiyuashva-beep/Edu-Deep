<?php
require __DIR__ . '/_bootstrap.php';

require_login(['admin','super','kurikulum','kesiswaan','bk','staff']);
ensure_schema();

$kelas = trim($_GET['kelas'] ?? '');

if ($kelas !== '') {
  $stmt = $pdo->prepare("SELECT username, nama, kelas FROM users WHERE role='siswa' AND kelas=:k ORDER BY nama ASC, username ASC");
  $stmt->execute([':k'=>$kelas]);
} else {
  // Default: ambil 300 pertama saja untuk keamanan.
  $stmt = $pdo->query("SELECT username, nama, kelas FROM users WHERE role='siswa' ORDER BY kelas ASC, nama ASC LIMIT 300");
}

$rows = $stmt->fetchAll();
json_out(['ok'=>true,'data'=>$rows]);
