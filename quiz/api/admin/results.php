<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_login('admin');

$quizId = (int)($_GET['quiz_id'] ?? 0);

// The quiz must exist
$q = $pdo->prepare("SELECT id, title, duration_minutes FROM quizzes WHERE id = ?");
$q->execute([$quizId]);
$quiz = $q->fetch();
if (!$quiz) {
    respond(['success' => false, 'message' => 'Quiz not found'], 404);
}

// Submitted attempts first (highest score first), then attempts still in progress
$stmt = $pdo->prepare("
  SELECT u.name, u.roll_no, a.score, a.total_marks, a.status, a.started_at, a.submitted_at
  FROM attempts a
  JOIN users u ON u.id = a.user_id
  WHERE a.quiz_id = ?
  ORDER BY (a.status = 'submitted') DESC, a.score DESC, a.submitted_at ASC
");
$stmt->execute([$quizId]);

$totalStudents = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();

respond([
    'success' => true,
    'quiz' => $quiz,
    'total_students' => $totalStudents,
    'results' => $stmt->fetchAll(),
]);