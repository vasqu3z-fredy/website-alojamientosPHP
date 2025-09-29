<?php
declare(strict_types=1);

function csrf_token(): string {
    if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): void {
    $t = csrf_token();
    echo '<input type="hidden" name="csrf" value="'.e($t).'">';
}

function csrf_verify(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
    $ok = isset($_POST['csrf']) && hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf']);
    if (!$ok) {
        http_response_code(419);
        echo 'CSRF token inválido.';
        exit;
    }
}
