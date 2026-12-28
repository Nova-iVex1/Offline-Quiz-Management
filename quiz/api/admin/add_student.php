<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_post();
require_login('admin');

$d = input();
$name = trim($d['name'] ?? '');
$roll = trim($d['roll_no'] ?? '');
$pass = $d['password'] ?? '';

if ($name === '' || $roll === '' || strlen($pass) < 4) {
    respond(['success' => false, 'message' => 'Name, roll number and a password (min 4 characters) are required'], 422);
}

try {
    $stmt = $pdo->prepare("INSERT INTO users (name, roll_no, password_hash, role) VALUES (?,?,?,'student')");
    $stmt->execute([$name, $roll, password_hash($pass, PASSWORD_DEFAULT)]);
    respond(['success' => true, 'id' => (int)$pdo->lastInsertId()]);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'This roll number already exists'], 409);
}