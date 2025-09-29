<?php
declare(strict_types=1);

function e(?string $v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

function method(): string {
    return $_SERVER['REQUEST_METHOD'] ?? 'GET';
}

function is_post(): bool { return method() === 'POST'; }
