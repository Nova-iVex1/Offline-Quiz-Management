<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_post();
$admin = require_login('admin');

$d = input();
$title = trim($d['title'] ?? '');
$duration = (int)($d['duration_minutes'] ?? 30);
$active = !empty($d['is_active']) ? 1 : 0;

if ($title === '' || $duration < 1) {
    respond(['success' => false, 'message' => 'A title and a valid duration are required'], 422);
}

$stmt = $pdo->prepare("INSERT INTO quizzes (title, duration_minutes, is_active, created_by) VALUES (?,?,?,?)");
$stmt->execute([$title, $duration, $active, $admin['id']]);

respond(['success' => true, 'quiz_id' => (int)$pdo->lastInsertId()]);