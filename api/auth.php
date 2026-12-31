<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'ok' => true,
    'authenticated' => !empty($_SESSION['user_id']),
    'user_id' => $_SESSION['user_id'] ?? null,
    'user_name' => $_SESSION['user_name'] ?? null,
    'role' => $_SESSION['role'] ?? 'guest',
    'csrf_token' => csrf_token(),
]);
