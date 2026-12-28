<?php

declare(strict_types=1);

/**
 * Compatibility security layer for the legacy spt schema.
 * New SmartTrack routes should use app/bootstrap.php and the v2 schema.
 */

function legacy_start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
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
    session_start();
}

function legacy_db(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli(
        getenv('LEGACY_DB_HOST') ?: 'localhost',
        getenv('LEGACY_DB_USER') ?: 'root',
        getenv('LEGACY_DB_PASSWORD') !== false ? (string) getenv('LEGACY_DB_PASSWORD') : '',
        getenv('LEGACY_DB_NAME') ?: 'spt',
        (int) (getenv('LEGACY_DB_PORT') ?: 3306)
    );
    $db->set_charset('utf8mb4');
    return $db;
}

function legacy_escape(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function legacy_csrf_token(): string
{
    legacy_start_session();
    if (empty($_SESSION['_legacy_csrf'])) {
        $_SESSION['_legacy_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_legacy_csrf'];
}

function legacy_require_csrf(): void
{
    legacy_start_session();
    $provided = $_POST['_csrf'] ?? null;
    $known = $_SESSION['_legacy_csrf'] ?? '';
    if (!is_string($provided) || !is_string($known) || $known === '' || !hash_equals($known, $provided)) {
        http_response_code(419);
        exit('Your form session expired. Go back, refresh the page and try again.');
    }
}

function legacy_require_role(string $role): string
{
    legacy_start_session();
    $sessionKey = [
        'admin' => 'admin_email',
        'teacher' => 't_email',
        'student' => 'stud_email',
    ][$role] ?? null;

    if ($sessionKey === null || empty($_SESSION[$sessionKey]) || !is_string($_SESSION[$sessionKey])) {
        header('Location: ' . ['admin' => 'admin_login.php', 'teacher' => 'teach_login.php', 'student' => 'stud_login.php'][$role]);
        exit;
    }

    return $_SESSION[$sessionKey];
}

function legacy_login(string $role, string $email, string $password): bool
{
    legacy_start_session();
    $config = [
        'admin' => ['table' => 'admin_login', 'email' => 'admin_email', 'password' => 'admin_password'],
        'student' => ['table' => 'student_login', 'email' => 'stud_email', 'password' => 'stud_password'],
        'teacher' => ['table' => 'teacher_login', 'email' => 't_email', 'password' => 't_password'],
    ];
    if (!isset($config[$role]) || $email === '' || $password === '') {
        return false;
    }

    $c = $config[$role];
    $db = legacy_db();
    $sql = "SELECT {$c['password']} AS stored_password FROM {$c['table']} WHERE {$c['email']} = ? LIMIT 1";
    $stmt = $db->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) {
        $db->close();
        return false;
    }

    $stored = (string) $row['stored_password'];
    $validHash = password_verify($password, $stored);
    $storedInfo = password_get_info($stored);
    $legacyPlaintext = !$validHash && ($storedInfo['algo'] ?? null) === null
        && hash_equals($stored, $password);

    if (!$validHash && !$legacyPlaintext) {
        $db->close();
        return false;
    }

    // Upgrade a legacy plaintext credential only after a successful login.
    if ($legacyPlaintext || password_needs_rehash($stored, PASSWORD_DEFAULT)) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $update = $db->prepare("UPDATE {$c['table']} SET {$c['password']} = ? WHERE {$c['email']} = ?");
        $update->bind_param('ss', $newHash, $email);
        $update->execute();
        $update->close();
    }

    session_regenerate_id(true);
    $sessionKey = ['admin' => 'admin_email', 'student' => 'stud_email', 'teacher' => 't_email'][$role];
    $_SESSION = [];
    $_SESSION[$sessionKey] = $email;
    legacy_csrf_token();
    $db->close();
    return true;
}

function legacy_logout(): void
{
    legacy_start_session();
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
    session_destroy();
}
