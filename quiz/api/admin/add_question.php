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

$correct = strtoupper($d['correct_option']);
if (!in_array($correct, ['A', 'B', 'C', 'D'], true)) {
    respond(['success' => false, 'message' => 'correct_option must be A, B, C or D'], 422);
}

$stmt = $pdo->prepare("INSERT INTO questions
  (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, marks)
  VALUES (?,?,?,?,?,?,?,?)");
$stmt->execute([
    (int)$d['quiz_id'], trim($d['question_text']),
    trim($d['option_a']), trim($d['option_b']), trim($d['option_c']), trim($d['option_d']),
    $correct, (int)($d['marks'] ?? 1),
]);

respond(['success' => true, 'question_id' => (int)$pdo->lastInsertId()]);