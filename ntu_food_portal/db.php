<?php
// PDO connection helper
function get_db() {
  static $pdo = null;
  if ($pdo === null) {
    $host = 'localhost';
    $dbname = 'ntu_food_portal';
    $user = 'root';
    $pass = ''; // set your password if any
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $options = [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    $pdo = new PDO($dsn, $user, $pass, $options);
  }
  return $pdo;
}
