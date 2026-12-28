<?php
require_once __DIR__ . '/../../includes/helpers.php';
require_post();
$user = require_login('student');

$d = input();
$attemptId = (int)($d['attempt_id'] ?? 0);
$answers = is_array($d['answers'] ?? null) ? $d['answers'] : [];

// The attempt must belong to the logged-in student
$a = $pdo->prepare("SELECT a.*, q.duration_minutes
                    FROM attempts a
                    JOIN quizzes q ON q.id = a.quiz_id
                    WHERE a.id = ? AND a.user_id = ?");
$a->execute([$attemptId, $user['id']]);
$attempt = $a->fetch();

if (!$attempt) {
    respond(['success' => false, 'message' => 'Attempt not found'], 404);
}
if ($attempt['status'] === 'submitted') {
    respond(['success' => false, 'message' => 'This quiz has already been submitted'], 409);
}

// Time limit check (with a 15 second grace period)
$deadline = strtotime($attempt['started_at']) + $attempt['duration_minutes'] * 60 + 15;
$late = time() > $deadline;

$qs = $pdo->prepare("SELECT id, correct_option, marks FROM questions WHERE quiz_id = ?");
$qs->execute([$attempt['quiz_id']]);
$questions = $qs->fetchAll();

$score = 0;
$total = 0;

$pdo->beginTransaction();
try {
    $ins = $pdo->prepare("INSERT INTO answers (attempt_id, question_id, selected_option)
                          VALUES (?,?,?)
                          ON DUPLICATE KEY UPDATE selected_option = VALUES(selected_option)");

    foreach ($questions as $q) {
        $total += $q['marks'];
        $sel = strtoupper((string)($answers[$q['id']] ?? ''));
        if (!in_array($sel, ['A', 'B', 'C', 'D'], true)) {
            $sel = null;
        }

        // Late submissions are not graded
        if (!$late) {
            $ins->execute([$attemptId, $q['id'], $sel]);
            if ($sel === $q['correct_option']) {
                $score += $q['marks'];
            }
        }
    }

    $pdo->prepare("UPDATE attempts
                   SET status='submitted', submitted_at=NOW(), score=?, total_marks=?
                   WHERE id=?")
        ->execute([$score, $total, $attemptId]);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    respond(['success' => false, 'message' => 'Could not submit the quiz'], 500);
}

respond([
    'success' => true,
    'score' => $score,
    'total_marks' => $total,
    'late_submission' => $late,
]);