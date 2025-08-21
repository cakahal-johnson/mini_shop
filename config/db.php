<?php
// config/db.php
// -------------
// Database connection using PDO
// Reads credentials from environment (.env) or hardcode for dev

$host = '127.0.0.1';
$db   = 'mini_shop';
$user = 'root';      // change if you set a MySQL password
$pass = '';          // your MySQL root password (if any)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // return assoc arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // use real prepared statements
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
