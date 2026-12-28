<?php

declare(strict_types=1);

if (PHP_VERSION_ID < 80200) {
    throw new RuntimeException('SmartTrack 2.0 requires PHP 8.2 or newer.');
}

$https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $https,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function verify_csrf_token(?string $submitted): bool
{
    $known = $_SESSION['_csrf_token'] ?? '';
    return is_string($submitted) && is_string($known)
        && $known !== '' && hash_equals($known, $submitted);
}

function require_role(string ...$allowedRoles): array
{
    $user = $_SESSION['smarttrack_user'] ?? null;
    if (!is_array($user) || empty($user['user_id']) || empty($user['role'])) {
        http_response_code(401);
        exit('Authentication required.');
    }
    if ($allowedRoles !== [] && !in_array($user['role'], $allowedRoles, true)) {
        http_response_code(403);
        exit('You are not authorized to access this resource.');
    }
    return $user;
}

function establish_user_session(int $userId, string $email, string $role): void
{
    session_regenerate_id(true);
    $_SESSION['smarttrack_user'] = [
        'user_id' => $userId,
        'email' => $email,
        'role' => $role,
    ];
    unset($_SESSION['_csrf_token']);
    csrf_token();
}

function destroy_user_session(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

require_once __DIR__ . '/Core/Database.php';
