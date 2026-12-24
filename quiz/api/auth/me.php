<?php
require_once __DIR__ . '/../../includes/helpers.php';

// Tell the frontend who is logged in right now
if (empty($_SESSION['user'])) {
    respond(['success' => false, 'message' => 'Login required'], 401);
}
respond(['success' => true, 'user' => $_SESSION['user']]);