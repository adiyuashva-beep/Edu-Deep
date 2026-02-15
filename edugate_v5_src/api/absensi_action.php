<?php
require __DIR__ . "/../auth/guard.php";
require_login(['siswa']);

require __DIR__ . "/../config/database.php";
header('Content-Type: application/json; charset=utf-8');

function bad($msg,$code=400){
  http_response_code($code);
  echo json_encode(["ok"=>false,"error"=>$msg]);
  exit;
}

function getVal($pdo,$k,$default=null){
  $st=$pdo->prepare("SELECT v FROM pengaturan WHERE k=:k LIMIT 1");
  $st->execute([":k"=>$k]);
  $v=$st->fetchColumn();
  return ($v===false || $v===null || $v==='') ? $default : $v;
}

function haversineMeters($lat1,$lon1,$lat2,$lon2){
  $R = 6371000;
  $phi1 = deg2rad($lat1); $phi2 = deg2rad($lat2);
  $dphi = deg2rad($lat2-$lat1);
  $dl = deg2rad($lon2-$lon1);
  $a = sin($dphi/2)**2 + cos($phi1)*cos($phi2)*sin($dl/2)**2;
  $c = 2*atan2(sqrt($a), sqrt(1-$a));
  return $R*$c;
}

function saveDataUrlJpg($dataUrl, $dir, $filenameBase){
  if(!$dataUrl || $dataUrl === "-") return null;
  if(!preg_match('#^data:image/(png|jpeg|jpg);base64,#', $dataUrl)) return null;

  $parts = explode(',', $dataUrl, 2);
  if(count($parts) !== 2) return null;

  $bin = base64_decode($parts[1], true);
  if($bin === false) return null;

  if(!is_dir($dir)) mkdir($dir, 0775, true);

  $path = $dir . "/" . $filenameBase . ".jpg";
  file_put_contents($path, $bin);

  return $path;
}

$user = $_SESSION['user'] ?? null;
if(!$user) bad("Belum login", 401);

$raw = file_get_contents("php://input");
$body = json_decode($raw, true);
if(!is_array($body)) bad("Body JSON tidak valid");

$action = trim((string)($body["action"] ?? ""));
$ket = trim((string)($body["ket"] ?? ""));
$foto = (string)($body["foto"] ?? "-");
$lat = isset($body["lat"]) ? (float)$body["lat"] : null;
$lng = isset($body["lng"]) ? (float)$body["lng"] : null;

$allowed = ["Masuk","Pulang","Izin Keluar","Kembali","Sakit","Izin"];
if(!in_array($action, $allowed, true)) bad("action tidak valid");

$username = (string)($user["username"] ?? "");
$nama = (string)($user["name"] ?? $user["nama"] ?? "Siswa");
$kelas = (string)($user["kelas"] ?? null);

$today = date('Y-m-d');
$nowDT = date('Y-m-d H:i:s');

$SEK_LAT = (float)getVal($pdo,'sekolah_lat','-7.6739830');
$SEK_LNG = (float)getVal($pdo,'sekolah_lng','109.6319560');
$RADIUS = (int)getVal($pdo,'sekolah_radius','50');
$OPEN = (string)getVal($pdo,'presensi_open_time','05:55');

if($action === "Masuk"){
  $cur = (int)date('H')*60 + (int)date('i');
  [$oh,$om] = array_map('intval', explode(':', $OPEN));
  $openMin = $oh*60 + $om;
  if($cur < $openMin) bad("Presensi masuk baru dibuka pukul $OPEN");
}

$needGps = in_array($action, ["Masuk","Pulang","Kembali"], true);
if($needGps){
  if($lat===null || $lng===null) bad("GPS belum tersedia");
  $dist = haversineMeters($lat,$lng,$SEK_LAT,$SEK_LNG);
  if($dist > $RADIUS) bad("Di luar radius sekolah (".round($dist)."m > {$RADIUS}m)");
}

$st = $pdo->prepare("SELECT * FROM absensi WHERE tanggal=:t AND username=:u LIMIT 1");
$st->execute([":t"=>$today, ":u"=>$username]);
$absen = $st->fetch(PDO::FETCH_ASSOC);

if($absen && strpos((string)$absen["status_terakhir"], "Pulang") !== false){
  bad("Hari ini sudah Pulang. Tidak bisa input lagi.");
}

if(($action === "Izin Keluar" || $action === "Kembali" || $action === "Pulang") && (!$absen || !$absen["jam_masuk"])){
  bad("Belum absen masuk hari ini.");
}

if($action === "Kembali" && $absen && $absen["status_terakhir"] !== "Izin Keluar"){
  bad("Status tidak valid untuk Kembali.");
}

$fotoPath = null;
if($foto !== "-" && $foto !== ""){
  $dir = __DIR__ . "/../uploads/absen/{$today}";
  $base = $username . "_" . preg_replace('/\s+/', '_', strtolower($action)) . "_" . time();
  $saved = saveDataUrlJpg($foto, $dir, $base);
  if($saved) {
    $fotoPath = $saved;
  }
}

$publicFotoUrl = null;
if($fotoPath){
  $publicFotoUrl = (strpos($_SERVER['REQUEST_URI'], '/app/') !== false)
    ? "/app/uploads/absen/{$today}/" . basename($fotoPath)
    : "/uploads/absen/{$today}/" . basename($fotoPath);
}

try{
  $pdo->beginTransaction();

  if(!$absen){
    $ins = $pdo->prepare("INSERT INTO absensi (tanggal, username, nama, kelas, status_terakhir) VALUES (:t,:u,:n,:k,'BELUM ABSEN')");
    $ins->execute([":t"=>$today, ":u"=>$username, ":n"=>$nama, ":k"=>$kelas]);
  }

  $statusTerakhir = $action;
  $jam_masuk = null; $jam_pulang = null; $foto_masuk = null; $foto_pulang = null; $lokasi_masuk = null;

  if($action === "Masuk"){
    $jam_masuk = $nowDT;
    $foto_masuk = $publicFotoUrl;
    $lokasi_masuk = $lat . "," . $lng;
    $upd = $pdo->prepare("UPDATE absensi SET status_terakhir=:s, jam_masuk=:jm, foto_masuk=:fm, lokasi_masuk=:lm WHERE tanggal=:t AND username=:u");
    $upd->execute([":s"=>$statusTerakhir,":jm"=>$jam_masuk,":fm"=>$foto_masuk,":lm"=>$lokasi_masuk,":t"=>$today,":u"=>$username]);
  }
  else if($action === "Pulang"){
    $jam_pulang = $nowDT;
    $foto_pulang = $publicFotoUrl;
    $upd = $pdo->prepare("UPDATE absensi SET status_terakhir=:s, jam_pulang=:jp, foto_pulang=:fp WHERE tanggal=:t AND username=:u");
    $upd->execute([":s"=>"Pulang",":jp"=>$jam_pulang,":fp"=>$foto_pulang,":t"=>$today,":u"=>$username]);
  }
  else{
    $upd = $pdo->prepare("UPDATE absensi SET status_terakhir=:s WHERE tanggal=:t AND username=:u");
    $upd->execute([":s"=>$statusTerakhir,":t"=>$today,":u"=>$username]);
  }

  $log = $pdo->prepare("INSERT INTO absensi_log (tanggal, username, waktu, status, ket, foto) VALUES (:t,:u,:w,:s,:k,:f)");
  $log->execute([
    ":t"=>$today,
    ":u"=>$username,
    ":w"=>$nowDT,
    ":s"=>$statusTerakhir,
    ":k"=>($ket==="" ? "-" : $ket),
    ":f"=>$publicFotoUrl
  ]);

  $pdo->commit();

  $st2 = $pdo->prepare("SELECT status_terakhir, jam_masuk, jam_pulang FROM absensi WHERE tanggal=:t AND username=:u LIMIT 1");
  $st2->execute([":t"=>$today, ":u"=>$username]);
  $row = $st2->fetch(PDO::FETCH_ASSOC);

  echo json_encode(["ok"=>true,"data"=>$row]);
  exit;

} catch(PDOException $e){
  if($pdo->inTransaction()) $pdo->rollBack();
  bad($e->getMessage(), 500);
}
