<?php
// Ganti dengan detail database Anda
$db_host = 'localhost';
$db_name = 'diary'; // Nama database yang Anda buat
$db_user = 'root';       // Username database Anda
$db_pass = '';       // Password database Anda

try {
    // Buat koneksi PDO
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    // Set error mode ke exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("ERROR: Tidak bisa terhubung. " . $e->getMessage());
}
?>