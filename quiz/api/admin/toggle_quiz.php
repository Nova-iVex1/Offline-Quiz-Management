<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_post();
require_login('admin');

$d = input();
$quizId = (int)($d['quiz_id'] ?? 0);
$active = !empty($d['is_active']) ? 1 : 0;

// The quiz must exist
$q = $pdo->prepare("SELECT id FROM quizzes WHERE id = ?");
$q->execute([$quizId]);
if (!$q->fetch()) {
    respond(['success' => false, 'message' => 'Quiz not found'], 404);
}

// A quiz without questions cannot be activated
if ($active) {
    $c = $pdo->prepare("SELECT COUNT(*) FROM questions WHERE quiz_id = ?");
    $c->execute([$quizId]);
    if ((int)$c->fetchColumn() === 0) {
        respond(['success' => false, 'message' => 'Add at least one question before activating this quiz'], 422);
    }
}

$pdo->prepare("UPDATE quizzes SET is_active = ? WHERE id = ?")->execute([$active, $quizId]);
respond(['success' => true]);