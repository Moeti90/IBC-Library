<?php
require_once __DIR__ . '/db.php';
function start_session_safe(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}
function current_user(): ?array {
    start_session_safe();
    if (empty($_SESSION['user_id'])) return null;
    $stmt = db()->prepare("SELECT id, email FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}
function user_roles(string $userId): array {
    $stmt = db()->prepare("SELECT role FROM user_roles WHERE user_id = ?");
    $stmt->execute([$userId]);
    return array_column($stmt->fetchAll(), 'role');
}
function require_auth(): array {
    $u = current_user();
    if (!$u) { http_response_code(401); echo json_encode(['error' => 'Unauthorized']); exit; }
    return $u;
}
function require_staff(): array {
    $u = require_auth();
    $roles = user_roles($u['id']);
    if (!array_intersect($roles, ['super_admin', 'librarian'])) {
        http_response_code(403); echo json_encode(['error' => 'Forbidden']); exit;
    }
    return $u;
}
function login(string $email, string $password): ?array {
    $stmt = db()->prepare("SELECT id, email, password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if (!$u || !password_verify($password, $u['password_hash'])) return null;
    start_session_safe();
    session_regenerate_id(true);
    $_SESSION['user_id'] = $u['id'];
    return ['id' => $u['id'], 'email' => $u['email']];
}
function signup(string $email, string $password, string $fullName): array {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $id = uuid();
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO users (id, email, password_hash) VALUES (?,?,?)")
            ->execute([$id, $email, $hash]);
        $membership = 'IBC-' . strtoupper(substr(str_replace('-', '', $id), 0, 8));
        $pdo->prepare("INSERT INTO profiles (id, full_name, membership_id) VALUES (?,?,?)")
            ->execute([$id, $fullName, $membership]);
        $pdo->prepare("INSERT INTO user_roles (id, user_id, role) VALUES (?,?, 'member')")
            ->execute([uuid(), $id]);
        $pdo->commit();
        return ['id' => $id, 'email' => $email];
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
function logout(): void {
    start_session_safe();
    $_SESSION = [];
    session_destroy();
}
