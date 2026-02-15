<?php
session_start();

function require_login(array $roles = []) {
  if (!isset($_SESSION['user'])) {
    header("Location: /index.php");
    exit;
  }
  if (!empty($roles)) {
    $role = $_SESSION['user']['role'] ?? '';
    if (!in_array($role, $roles, true)) {
      header("Location: /index.php");
      exit;
    }
  }
}
