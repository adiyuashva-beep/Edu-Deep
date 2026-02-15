<?php
// /api/users_list.php
require __DIR__ . "/../auth/guard.php";
require_login(['admin','super','bk','kesiswaan','kurikulum']);

require __DIR__ . "/../config/database.php"; // PDO: $pdo

header('Content-Type: application/json; charset=utf-8');

try {
  // Auto-normalize: jika role kosong/NULL/'-' tapi punya kelas -> anggap siswa
  // Ini juga sekalian memperbaiki data lama di DB.
  $pdo->exec("UPDATE users SET role='siswa'
             WHERE (role IS NULL OR TRIM(role)='' OR role='-' OR LOWER(TRIM(role))='null')
               AND kelas IS NOT NULL AND TRIM(kelas)<>'' AND kelas<>'-'");

  $sql = "SELECT id, name AS nama, username, role, kelas
          FROM users
          ORDER BY role ASC, nama ASC
          LIMIT 50000";
  $stmt = $pdo->query($sql);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Safety: normalize output (kalau masih ada role kosong, tampilkan '-')
  foreach ($rows as &$r) {
    $role = trim((string)($r['role'] ?? ''));
    if ($role === '' || $role === '-' || strtolower($role) === 'null') {
      $kelas = trim((string)($r['kelas'] ?? ''));
      $r['role'] = ($kelas !== '' && $kelas !== '-') ? 'siswa' : '-';
    }
    if (!isset($r['nama']) || trim((string)$r['nama']) === '') {
      $r['nama'] = (string)($r['username'] ?? '-');
    }
  }
  unset($r);

  echo json_encode([
    'ok' => true,
    'data' => $rows,
  ]);

} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode([
    'ok' => false,
    'error' => $e->getMessage(),
  ]);
}
