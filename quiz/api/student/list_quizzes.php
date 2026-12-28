<?php
require_once __DIR__ . '/../../includes/helpers.php';
$user = require_login('student');

// Active quizzes, plus this student's attempt status for each
$stmt = $pdo->prepare("
  SELECT q.id, q.title, q.duration_minutes,
         a.status AS attempt_status, a.score, a.total_marks
  FROM quizzes q
  LEFT JOIN attempts a ON a.quiz_id = q.id AND a.user_id = ?
  WHERE q.is_active = 1
  ORDER BY q.created_at DESC
");
$stmt->execute([$user['id']]);

respond(['success' => true, 'quizzes' => $stmt->fetchAll()]);