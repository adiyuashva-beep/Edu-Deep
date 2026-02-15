<?php
require __DIR__ . '/_bootstrap.php';

require_login(['admin','super','kurikulum','kesiswaan','bk','staff']);
ensure_schema();

// Ambil semua user non-siswa (guru/staff/admin) supaya fleksibel.
$stmt = $pdo->query("SELECT username, nama, role, kelas FROM users WHERE role <> 'siswa' ORDER BY nama ASC, username ASC");
$rows = $stmt->fetchAll();

json_out(['ok'=>true,'data'=>$rows]);
