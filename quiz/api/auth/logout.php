<?php
require_once __DIR__ . '/../../includes/helpers.php';

// End the current session
session_destroy();
respond(['success' => true]);