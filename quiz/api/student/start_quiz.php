<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_post();
$user = require_login('student');

$quizId = (int)(input()['quiz_id'] ?? 0);

$q = $pdo->prepare("SELECT * FROM quizzes WHERE id = ? AND is_active = 1");
$q->execute([$quizId]);
$quiz = $q->fetch();
if (!$quiz) {
    respond(['success' => false, 'message' => 'Quiz available nahi hai'], 404);
}

$a = $pdo->prepare("SELECT * FROM attempts WHERE user_id = ? AND quiz_id = ?");
$a->execute([$user['id'], $quizId]);
$attempt = $a->fetch();

if ($attempt && $attempt['status'] === 'submitted') {
    respond(['success' => false, 'message' => 'Aap ye quiz already de chuke ho'], 409);
}

if (!$attempt) {
    $pdo->prepare("INSERT INTO attempts (user_id, quiz_id, started_at) VALUES (?,?,NOW())")
        ->execute([$user['id'], $quizId]);
    $a->execute([$user['id'], $quizId]);
    $attempt = $a->fetch();
}

// Bacha hua time (refresh karne par bhi timer sahi rahe)
$endTs = strtotime($attempt['started_at']) + $quiz['duration_minutes'] * 60;
$remaining = max(0, $endTs - time());

$qs = $pdo->prepare("SELECT id, question_text, option_a, option_b, option_c, option_d, marks
                     FROM questions WHERE quiz_id = ? ORDER BY RAND()");
$qs->execute([$quizId]);

respond([
    'success' => true,
    'attempt_id' => (int)$attempt['id'],
    'title' => $quiz['title'],
    'remaining_seconds' => $remaining,
    'questions' => $qs->fetchAll(),
]);