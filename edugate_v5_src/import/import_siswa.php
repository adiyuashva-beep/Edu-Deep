<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (!isset($_FILES['file'])) {
    die("File tidak ditemukan.");
}

$filePath = $_FILES['file']['tmp_name'];

try {
    $spreadsheet = IOFactory::load($filePath);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    $inserted = 0;
    $updated = 0;

    foreach ($rows as $index => $row) {
        if ($index == 0) continue; // skip header

        $nama  = trim($row[0] ?? '');
        $nisn  = trim($row[1] ?? '');
        $kelas = trim($row[2] ?? '');
        $password = trim($row[3] ?? '');

        if (!$nama || !$nisn) continue;

        if (!$password) $password = $nisn;

        $hash = password_hash($password, PASSWORD_BCRYPT);

        // cek apakah sudah ada
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$nisn]);
        $exists = $stmt->fetch();

        if ($exists) {
            $update = $pdo->prepare("UPDATE users SET name=?, kelas=?, role='siswa' WHERE username=?");
            $update->execute([$nama, $kelas, $nisn]);
            $updated++;
        } else {
            $insert = $pdo->prepare("INSERT INTO users (name, username, password_hash, role, kelas) VALUES (?,?,?,?,?)");
            $insert->execute([$nama, $nisn, $hash, 'siswa', $kelas]);
            $inserted++;
        }
    }

    echo "Import selesai. Insert: $inserted | Update: $updated";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
