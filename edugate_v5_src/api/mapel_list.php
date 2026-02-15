<?php
require __DIR__ . "/../auth/guard.php";
require_login(['super','admin','bk','kesiswaan','kurikulum']);

require __DIR__ . "/../config/database.php";
header('Content-Type: application/json; charset=utf-8');

try {
  $stmt = $pdo->query("SELECT id, nama_mapel FROM mapel ORDER BY nama_mapel ASC");
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode(["ok"=>true, "data"=>$rows]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(["ok"=>false, "error"=>$e->getMessage()]);
}
