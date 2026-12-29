<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_post();
require_login('admin');

$d = input();
$userId = (int)($d['user_id'] ?? 0);
$pass = (string)($d['password'] ?? '');

if (strlen($pass) < 4) {
    respond(['success' => false, 'message' => 'Password must be at least 4 characters'], 422);
}

// Only student accounts can be changed here
$u = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'student'");
$u->execute([$userId]);
if (!$u->fetch()) {
    respond(['success' => false, 'message' => 'Student not found'], 404);
}

$pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?")
    ->execute([password_hash($pass, PASSWORD_DEFAULT), $userId]);

respond(['success' => true]);