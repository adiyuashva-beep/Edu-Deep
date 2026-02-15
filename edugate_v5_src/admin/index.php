<?php
declare(strict_types=1);
session_start();

if (!empty($_SESSION['login'])) {
  header("Location: /admin_full.php");
  exit;
}
header("Location: /index.php");
exit;
