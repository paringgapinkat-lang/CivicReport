<?php
$host = 'YOUR_HOST';
$db = 'YOUR_DATABASE';
$user = 'YOUR_USERNAME';
$pass = 'YOUR_PASSWORD';

try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
  ]);
} catch(PDOException $e) {
  exit('Database connection failed. Check database configuration.');
}