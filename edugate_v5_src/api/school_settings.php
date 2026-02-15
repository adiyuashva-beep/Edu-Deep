<?php
require __DIR__ . "/../auth/guard.php";
require_login(['siswa','guru','admin','super','bk','kesiswaan','kurikulum','staff']);

require __DIR__ . "/../config/database.php";
header('Content-Type: application/json; charset=utf-8');

function getVal($pdo,$k,$default=null){
  $st=$pdo->prepare("SELECT v FROM pengaturan WHERE k=:k LIMIT 1");
  $st->execute([":k"=>$k]);
  $v=$st->fetchColumn();
  return ($v===false || $v===null || $v==='') ? $default : $v;
}

$lat = (float)getVal($pdo,'sekolah_lat','-7.6739830');
$lng = (float)getVal($pdo,'sekolah_lng','109.6319560');
$radius = (int)getVal($pdo,'sekolah_radius','50');
$open = (string)getVal($pdo,'presensi_open_time','05:55');

echo json_encode([
  "ok"=>true,
  "data"=>[
    "sekolah_lat"=>$lat,
    "sekolah_lng"=>$lng,
    "sekolah_radius"=>$radius,
    "presensi_open_time"=>$open
  ]
]);
