<?php
// public_html/auth/login_process.php
declare(strict_types=1);

session_start();

// kalau file db kamu ada di public_html/app/config/database.php:
require __DIR__ . "/../app/config/database.php";

function back_with_error(string $msg): void {
  $_SESSION['flash_error'] = $msg;
  header("Location: /");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: /");
  exit;
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($username === '' || $password === '') {
  back_with_error("Username dan password wajib diisi.");
}

try {
  $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
  $stmt->execute([":u" => $username]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$row) back_with_error("User tidak ditemukan.");

  $name =
    (!empty($row['name']) ? (string)$row['name'] :
    (!empty($row['nama_lengkap']) ? (string)$row['nama_lengkap'] :
    (!empty($row['nama']) ? (string)$row['nama'] : $username)));

  $kelas = isset($row['kelas']) ? (string)$row['kelas'] : null;

  $role = isset($row['role']) ? trim((string)$row['role']) : '';
  if ($role === '' || $role === '-' || $role === 'null') {
    $role = ($kelas !== null && trim($kelas) !== '' && trim($kelas) !== '-') ? 'siswa' : '';
  }

  $ok = false;

  $hash = (string)($row['password_hash'] ?? '');
  if ($hash !== '') {
    $ok = password_verify($password, $hash);
  } else {
    $plain = (string)($row['password'] ?? '');
    if ($plain !== '' && hash_equals($plain, $password)) {
      $ok = true;

      // cek kolom password_hash aman
      $desc = $pdo->query("DESCRIBE users")->fetchAll(PDO::FETCH_ASSOC);
      $cols = array_column($desc, 'Field');

      if (in_array('password_hash', $cols, true)) {
        $newHash = password_hash($password, PASSWORD_BCRYPT);
        $up = $pdo->prepare("UPDATE users SET password_hash=:h WHERE username=:u");
        $up->execute([":h" => $newHash, ":u" => $username]);
      }
    }
  }

  if (!$ok) back_with_error("Password salah.");

  $_SESSION['login'] = true;
  $_SESSION['role']  = $role ?: 'siswa';
  $_SESSION['user']  = [
    "id"       => $row['id'] ?? null,
    "username" => $row['username'] ?? $username,
    "name"     => $name,
    "role"     => $role ?: 'siswa',
    "kelas"    => $kelas,
  ];

  header("Location: /");
  exit;

} catch (Throwable $e) {
  back_with_error("Server error: " . $e->getMessage());
}
