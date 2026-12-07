<?php
declare(strict_types=1);
session_start();
date_default_timezone_set('Asia/Colombo');

define('APP_NAME', 'SPRPTA Smart Correspondence');
define('BASE_URL', '/SPRPTA_Smart_Correspondence');

$DB_HOST = 'localhost';
$DB_NAME = 'sprpta_correspondence';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('<h2>දත්ත සමුදායට සම්බන්ධ විය නොහැක / Database connection failed</h2><p>database.sql ගොනුව ආයාත කර config.php පරීක්ෂා කරන්න. / Import database.sql and check config.php.</p><pre>'.htmlspecialchars($e->getMessage()).'</pre>');
}
