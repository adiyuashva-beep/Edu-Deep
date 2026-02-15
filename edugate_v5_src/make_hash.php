<?php
$pass = $_GET['p'] ?? '123456';
echo password_hash($pass, PASSWORD_DEFAULT);
