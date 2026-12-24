<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_post();

$d = input();
$roll = trim($d['roll_no'] ?? '');
$pass = $d['password'] ?? '';

// Find the user by roll number
$stmt = $pdo->prepare("SELECT * FROM users WHERE roll_no = ?");
$stmt->execute([$roll]);
$user = $stmt->fetch();

// Same error for a wrong roll number or a wrong password
if (!$user || !password_verify($pass, $user['password_hash'])) {
    respond(['success' => false, 'message' => 'Invalid roll number or password'], 401);
}

// Start a fresh session and store only the safe user details
session_regenerate_id(true);
$_SESSION['user'] = [
    'id' => (int)$user['id'],
    'name' => $user['name'],
    'roll_no' => $user['roll_no'],
    'role' => $user['role'],
];

respond(['success' => true, 'user' => $_SESSION['user']]);