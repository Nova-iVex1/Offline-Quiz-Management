<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_login('admin');

// All students with the number of quizzes each has completed
$stmt = $pdo->query("
  SELECT u.id, u.name, u.roll_no, u.created_at,
         (SELECT COUNT(*) FROM attempts a WHERE a.user_id = u.id AND a.status = 'submitted') AS quizzes_taken
  FROM users u
  WHERE u.role = 'student'
  ORDER BY u.roll_no
");

respond(['success' => true, 'students' => $stmt->fetchAll()]);