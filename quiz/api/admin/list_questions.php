<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_login('admin');

$quizId = (int)($_GET['quiz_id'] ?? 0);

$q = $pdo->prepare("SELECT id, title, is_active FROM quizzes WHERE id = ?");
$q->execute([$quizId]);
$quiz = $q->fetch();
if (!$quiz) {
    respond(['success' => false, 'message' => 'Quiz not found'], 404);
}

$qs = $pdo->prepare("SELECT id, question_text, option_a, option_b, option_c, option_d, correct_option, marks
                     FROM questions WHERE quiz_id = ? ORDER BY id");
$qs->execute([$quizId]);

// Questions are locked once any student has started this quiz
$a = $pdo->prepare("SELECT COUNT(*) FROM attempts WHERE quiz_id = ?");
$a->execute([$quizId]);
$locked = (int)$a->fetchColumn() > 0;

respond([
    'success' => true,
    'quiz' => $quiz,
    'locked' => $locked,
    'questions' => $qs->fetchAll(),
]);