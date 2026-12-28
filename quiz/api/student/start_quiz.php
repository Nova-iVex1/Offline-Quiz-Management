<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_post();
$user = require_login('student');

$quizId = (int)(input()['quiz_id'] ?? 0);

// The quiz must exist and be active
$q = $pdo->prepare("SELECT * FROM quizzes WHERE id = ? AND is_active = 1");
$q->execute([$quizId]);
$quiz = $q->fetch();
if (!$quiz) {
    respond(['success' => false, 'message' => 'Quiz is not available'], 404);
}

// Has this student already started or finished it?
$a = $pdo->prepare("SELECT * FROM attempts WHERE user_id = ? AND quiz_id = ?");
$a->execute([$user['id'], $quizId]);
$attempt = $a->fetch();

if ($attempt && $attempt['status'] === 'submitted') {
    respond(['success' => false, 'message' => 'You have already taken this quiz'], 409);
}

// First time: create the attempt. Otherwise resume the existing one.
if (!$attempt) {
    $pdo->prepare("INSERT INTO attempts (user_id, quiz_id, started_at) VALUES (?,?,NOW())")
        ->execute([$user['id'], $quizId]);
    $a->execute([$user['id'], $quizId]);
    $attempt = $a->fetch();
}

// Remaining time (so the timer stays correct after a page refresh)
$endTs = strtotime($attempt['started_at']) + $quiz['duration_minutes'] * 60;
$remaining = max(0, $endTs - time());

// Send questions WITHOUT the correct answer, in random order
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