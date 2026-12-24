<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_login('admin');

$quizId = (int)($_GET['quiz_id'] ?? 0);

$stmt = $pdo->prepare("
  SELECT u.name, u.roll_no, a.score, a.total_marks, a.status, a.started_at, a.submitted_at
  FROM attempts a
  JOIN users u ON u.id = a.user_id
  WHERE a.quiz_id = ?
  ORDER BY a.score DESC, a.submitted_at ASC
");
$stmt->execute([$quizId]);

respond(['success' => true, 'results' => $stmt->fetchAll()]);