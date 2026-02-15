<?php
require __DIR__ . '/_bootstrap.php';

require_login(['admin','super','kurikulum','kesiswaan','bk','staff']);
ensure_schema();

$tanggal = trim($_GET['tanggal'] ?? '');
$kelas = trim($_GET['kelas'] ?? '');
$guru = trim($_GET['guru'] ?? '');

$where = [];
$params = [];
if ($tanggal !== '') { $where[] = 'j.tanggal = :t'; $params[':t'] = $tanggal; }
if ($kelas !== '') { $where[] = 'j.kelas = :k'; $params[':k'] = $kelas; }
if ($guru !== '') { $where[] = 'j.guru_username = :g'; $params[':g'] = $guru; }

$sql = "
  SELECT j.id, j.tanggal, j.kelas, j.mapel, j.materi, j.catatan, j.guru_username,
         u.nama AS guru_nama
  FROM jurnal_guru j
  LEFT JOIN users u ON u.username = j.guru_username
";
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY j.tanggal DESC, j.id DESC LIMIT 500';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

json_out(['ok'=>true,'data'=>$rows]);
