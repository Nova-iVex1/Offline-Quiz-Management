<?php
// Use Indian Standard Time so PHP and MySQL always agree
date_default_timezone_set('Asia/Kolkata');

$DB_HOST = '127.0.0.1';
$DB_NAME = 'quiz_db';
$DB_USER = 'root';
$DB_PASS = '';   // XAMPP default: empty password

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    $pdo->exec("SET time_zone = '+05:30'");
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}