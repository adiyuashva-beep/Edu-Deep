<?php
require __DIR__ . "/../auth/guard.php";
require_login(['siswa']);

require __DIR__ . "/../config/database.php";
header('Content-Type: application/json; charset=utf-8');

$user = $_SESSION['user'] ?? null;
if(!$user){ echo json_encode(["ok"=>false,"error"=>"Belum login"]); exit; }

$username = (string)($user["username"] ?? "");
$jurnal_id = (int)($_GET["jurnal_id"] ?? 0);
if($jurnal_id<=0){ echo json_encode(["ok"=>false,"error"=>"jurnal_id invalid"]); exit; }

$st = $pdo->prepare("SELECT id FROM feedback_kbm WHERE jurnal_id=:j AND username=:u LIMIT 1");
$st->execute([":j"=>$jurnal_id, ":u"=>$username]);

echo json_encode(["ok"=>true,"exists"=>($st->fetchColumn() ? true : false)]);
