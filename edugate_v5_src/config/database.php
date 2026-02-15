<?php
// GANTI sesuai hostinger kamu
$db_host = "localhost";
$db_name = "u802536289_edugate_app";
$db_user = "u802536289_edugate_user";
$db_pass = "Jirolup@t1"; // ini yang dari Hostinger

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";

$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

$pdo = new PDO($dsn, $db_user, $db_pass, $options);
