<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_login('admin');

// All quizzes (active or not) with question and submission counts
$stmt = $pdo->query("
  SELECT q.id, q.title, q.duration_minutes, q.is_active, q.created_at,
         (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) AS question_count,
         (SELECT COUNT(*) FROM attempts WHERE quiz_id = q.id AND status = 'submitted') AS submitted_count
  FROM quizzes q
  ORDER BY q.created_at DESC, q.id DESC
");

respond(['success' => true, 'quizzes' => $stmt->fetchAll()]);