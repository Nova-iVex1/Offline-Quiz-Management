<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_post();
require_login('admin');

$questionId = (int)(input()['question_id'] ?? 0);

$q = $pdo->prepare("SELECT quiz_id FROM questions WHERE id = ?");
$q->execute([$questionId]);
$question = $q->fetch();
if (!$question) {
    respond(['success' => false, 'message' => 'Question not found'], 404);
}

// Do not change a quiz that students have already started
$a = $pdo->prepare("SELECT COUNT(*) FROM attempts WHERE quiz_id = ?");
$a->execute([$question['quiz_id']]);
if ((int)$a->fetchColumn() > 0) {
    respond(['success' => false, 'message' => 'Students have already started this quiz, so its questions cannot be changed'], 409);
}

$pdo->prepare("DELETE FROM questions WHERE id = ?")->execute([$questionId]);
respond(['success' => true]);