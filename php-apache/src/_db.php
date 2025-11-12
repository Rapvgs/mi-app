<?php
$host = 'db';                // nombre del servicio en docker-compose
$db   = 'site_db';
$user = 'site_user';
$pass = 'site_pass';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass);
} catch (PDOException $e) {
    exit('DB connection error: ' . $e->getMessage());
}
?>