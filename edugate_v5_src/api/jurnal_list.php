<?php
require __DIR__ . "/../auth/guard.php";
require_login(['siswa']);

require __DIR__ . "/../config/database.php";
header('Content-Type: application/json; charset=utf-8');

$user = $_SESSION['user'] ?? null;
if(!$user){ echo json_encode(["ok"=>false,"error"=>"Belum login"]); exit; }

$kelas = (string)($user["kelas"] ?? "");
$today = date('Y-m-d');

$st = $pdo->prepare("SELECT id, mapel, nama_guru, materi, waktu FROM jurnal_guru WHERE kelas=:k AND tanggal=:t ORDER BY waktu DESC");
$st->execute([":k"=>$kelas, ":t"=>$today]);

echo json_encode(["ok"=>true,"data"=>$st->fetchAll(PDO::FETCH_ASSOC)]);
