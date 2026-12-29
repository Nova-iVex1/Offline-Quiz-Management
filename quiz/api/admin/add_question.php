<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_post();
require_login('admin');

$d = input();
$required = ['quiz_id', 'question_text', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_option'];
foreach ($required as $f) {
    if (!isset($d[$f]) || trim((string)$d[$f]) === '') {
        respond(['success' => false, 'message' => "$f is missing"], 422);
    }
}

$quizId = (int)$d['quiz_id'];
$marks = (int)($d['marks'] ?? 1);

$correct = strtoupper($d['correct_option']);
if (!in_array($correct, ['A', 'B', 'C', 'D'], true)) {
    respond(['success' => false, 'message' => 'correct_option must be A, B, C or D'], 422);
}
if ($marks < 1 || $marks > 100) {
    respond(['success' => false, 'message' => 'Marks must be between 1 and 100'], 422);
}

// The quiz must exist
$q = $pdo->prepare("SELECT id FROM quizzes WHERE id = ?");
$q->execute([$quizId]);
if (!$q->fetch()) {
    respond(['success' => false, 'message' => 'Quiz not found'], 404);
}

// Do not change a quiz that students have already started
$a = $pdo->prepare("SELECT COUNT(*) FROM attempts WHERE quiz_id = ?");
$a->execute([$quizId]);
if ((int)$a->fetchColumn() > 0) {
    respond(['success' => false, 'message' => 'Students have already started this quiz, so its questions cannot be changed'], 409);
}

$stmt = $pdo->prepare("INSERT INTO questions
  (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, marks)
  VALUES (?,?,?,?,?,?,?,?)");
$stmt->execute([
    $quizId, trim($d['question_text']),
    trim($d['option_a']), trim($d['option_b']), trim($d['option_c']), trim($d['option_d']),
    $correct, $marks,
]);

respond(['success' => true, 'question_id' => (int)$pdo->lastInsertId()]);