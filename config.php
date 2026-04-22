<?php
$host = '127.0.0.1';
$port = '3307'; // SESUAIKAN dengan yang di screenshot
$db   = 'praktek_db';
$user = 'root';
$pass = 'Ferrencya2007.'; // Gunakan password kamu
$charset = 'utf8mb4';

// Tambahkan port pada DSN
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("Koneksi Database Gagal: " . $e->getMessage());
}
?>