<?php
session_start();
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=utf-8');

// Send a JSON response and stop the script
function respond(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

// Read input from a JSON body or a normal POST form
function input(): array {
    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);
    return is_array($json) ? $json : $_POST;
}

// Allow only logged-in users (optionally only a specific role)
function require_login(?string $role = null): array {
    if (empty($_SESSION['user'])) {
        respond(['success' => false, 'message' => 'Login required'], 401);
    }
    if ($role && $_SESSION['user']['role'] !== $role) {
        respond(['success' => false, 'message' => 'Access denied'], 403);
    }
    return $_SESSION['user'];
}

// Allow only POST requests
function require_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        respond(['success' => false, 'message' => 'POST required'], 405);
    }
}