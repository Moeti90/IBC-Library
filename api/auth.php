<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/json.php';
$action = $_GET['action'] ?? '';
$in = json_input();
try {
    if ($action === 'signup') {
        $email = trim($in['email'] ?? '');
        $password = $in['password'] ?? '';
        $name = trim($in['full_name'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6 || $name === '') {
            json_out(['error' => 'Invalid input'], 400);
        }
        json_out(['user' => signup($email, $password, $name)]);
    } elseif ($action === 'login') {
        $u = login(trim($in['email'] ?? ''), $in['password'] ?? '');
        if (!$u) json_out(['error' => 'Invalid credentials'], 401);
        json_out(['user' => $u, 'roles' => user_roles($u['id'])]);
    } elseif ($action === 'logout') {
        logout();
        json_out(['ok' => true]);
    } elseif ($action === 'me') {
        $u = current_user();
        json_out(['user' => $u, 'roles' => $u ? user_roles($u['id']) : []]);
    } else {
        json_out(['error' => 'Unknown action'], 404);
    }
} catch (PDOException $e) {
    if ($e->getCode() === '23000') json_out(['error' => 'Email already registered'], 409);
    json_out(['error' => 'Database error'], 500);
}
