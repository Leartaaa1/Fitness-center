<?php
$host = 'localhost';
$db   = 'fitness_center';
$user = 'root';
$pass = ''; // Lëre bosh në Mac

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Gabim lidhje me databazën: " . $e->getMessage());
}
?>