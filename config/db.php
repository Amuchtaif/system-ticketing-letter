<?php
// config/db.php
$host = "localhost";
$dbname = "ticket-yac";
$user = "root";     // ganti sesuai user MySQL
$pass = "";         // ganti sesuai password MySQL

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
