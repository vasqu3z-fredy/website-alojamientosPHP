<?php
declare(strict_types=1);
require_once __DIR__.'/../config/db.php';

function auth_start(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
}

function auth_user(): ?array {
    auth_start();
    return $_SESSION['user'] ?? null;
}

function auth_require(): void {
    if (!auth_user()) redirect('/?r=login');
}

function auth_is_admin(): bool {
    $u = auth_user();
    return $u && ($u['role'] === 'admin');
}

function auth_logout(): void {
    auth_start();
    $_SESSION = [];
    session_destroy();
}

function auth_login(string $email, string $password): bool {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if (!$u) return false;
    if (!password_verify($password, $u['password_hash'])) return false;
    auth_start();
    $_SESSION['user'] = [
        'id' => (int)$u['id'],
        'name' => $u['name'],
        'email' => $u['email'],
        'role' => $u['role'],
    ];
    return true;
}

function auth_register(string $name, string $email, string $password): bool {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) return false;
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare('INSERT INTO users(name, email, password_hash, role) VALUES(?, ?, ?, "user")');
    return $stmt->execute([$name, $email, $hash]);
}
