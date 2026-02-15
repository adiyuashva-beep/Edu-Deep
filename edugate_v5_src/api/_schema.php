<?php
/**
 * Schema helper untuk fitur tambahan v5.
 * Aman dipanggil berkali-kali.
 */

declare(strict_types=1);

function edugate_v5_ensure_tables(PDO $pdo): void {
  // Presensi guru
  $pdo->exec("CREATE TABLE IF NOT EXISTS absensi_guru (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    username VARCHAR(64) NOT NULL,
    nama VARCHAR(120) NOT NULL,
    status_terakhir VARCHAR(10) DEFAULT NULL,
    jam_masuk TIME DEFAULT NULL,
    jam_pulang TIME DEFAULT NULL,
    lokasi_masuk TEXT DEFAULT NULL,
    lokasi_pulang TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_absen_guru (tanggal, username)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $pdo->exec("CREATE TABLE IF NOT EXISTS absensi_guru_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    username VARCHAR(64) NOT NULL,
    waktu DATETIME NOT NULL,
    status VARCHAR(10) NOT NULL,
    ket TEXT DEFAULT NULL,
    lat DECIMAL(10,7) DEFAULT NULL,
    lng DECIMAL(10,7) DEFAULT NULL,
    akurasi FLOAT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_absen_guru_log_user (username),
    KEY idx_absen_guru_log_tgl (tanggal)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  // Jurnal KBM
  $pdo->exec("CREATE TABLE IF NOT EXISTS jurnal_guru (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    jam TIME DEFAULT NULL,
    guru_username VARCHAR(64) NOT NULL,
    guru_nama VARCHAR(120) NOT NULL,
    kelas VARCHAR(64) NOT NULL,
    mapel VARCHAR(80) NOT NULL,
    topik VARCHAR(255) NOT NULL,
    catatan TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_jurnal_guru_user (guru_username),
    KEY idx_jurnal_guru_tgl (tanggal),
    KEY idx_jurnal_guru_kelas (kelas)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  // Tugas tambahan guru
  $pdo->exec("CREATE TABLE IF NOT EXISTS guru_tugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guru_username VARCHAR(64) NOT NULL,
    guru_nama VARCHAR(120) NOT NULL,
    jenis VARCHAR(40) NOT NULL,
    nama_tugas VARCHAR(120) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_guru_tugas_guru (guru_username)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $pdo->exec("CREATE TABLE IF NOT EXISTS guru_tugas_anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tugas_id INT NOT NULL,
    siswa_username VARCHAR(64) NOT NULL,
    siswa_nama VARCHAR(120) NOT NULL,
    kelas VARCHAR(64) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_tugas_siswa (tugas_id, siswa_username),
    KEY idx_tugas_id (tugas_id),
    CONSTRAINT fk_tugas FOREIGN KEY (tugas_id) REFERENCES guru_tugas(id) ON DELETE CASCADE
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  // 7 Kebiasaan Anak Indonesia Hebat
  $pdo->exec("CREATE TABLE IF NOT EXISTS kebiasaan7 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    siswa_username VARCHAR(64) NOT NULL,
    siswa_nama VARCHAR(120) NOT NULL,
    kelas VARCHAR(64) DEFAULT NULL,
    data_json LONGTEXT NOT NULL,
    catatan TEXT DEFAULT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'draft',
    validator_username VARCHAR(64) DEFAULT NULL,
    validator_name VARCHAR(120) DEFAULT NULL,
    validator_note TEXT DEFAULT NULL,
    validated_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_k7 (tanggal, siswa_username),
    KEY idx_k7_kelas (kelas),
    KEY idx_k7_tgl (tanggal)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  // Pastikan tabel presensi siswa (untuk kiosk). Jika sudah ada, tidak mengubah.
  $pdo->exec("CREATE TABLE IF NOT EXISTS absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    username VARCHAR(64) NOT NULL,
    nama VARCHAR(120) NOT NULL,
    kelas VARCHAR(64) DEFAULT NULL,
    status_terakhir VARCHAR(10) DEFAULT NULL,
    jam_masuk TIME DEFAULT NULL,
    jam_pulang TIME DEFAULT NULL,
    foto_masuk VARCHAR(255) DEFAULT NULL,
    foto_pulang VARCHAR(255) DEFAULT NULL,
    lokasi_masuk TEXT DEFAULT NULL,
    lokasi_pulang TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_absen (tanggal, username)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $pdo->exec("CREATE TABLE IF NOT EXISTS absensi_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    username VARCHAR(64) NOT NULL,
    waktu DATETIME NOT NULL,
    status VARCHAR(10) NOT NULL,
    ket TEXT DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_absen_log_user (username),
    KEY idx_absen_log_tgl (tanggal)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}
