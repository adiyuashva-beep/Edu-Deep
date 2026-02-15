<?php
require __DIR__ . "/../auth/guard.php";
require_login(['super','admin']);

require __DIR__ . "/../config/database.php";

header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents("php://input");
$body = json_decode($raw, true);

$username = trim((string)($body["username"] ?? ""));
if ($username === "") {
  http_response_code(400);
  echo json_encode(["ok"=>false,"error"=>"username wajib"]);
  exit;
}

try{
  $stmt = $pdo->prepare("DELETE FROM users WHERE username=:u LIMIT 1");
  $stmt->execute([":u"=>$username]);
  echo json_encode(["ok"=>true]);
} catch(Throwable $e){
  http_response_code(500);
  echo json_encode(["ok"=>false,"error"=>$e->getMessage()]);
}
