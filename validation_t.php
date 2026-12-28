<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Method not allowed.'); }
legacy_require_csrf();
$email = filter_var(trim((string) ($_POST['t_email'] ?? '')), FILTER_VALIDATE_EMAIL);
$password = (string) ($_POST['t_password'] ?? '');
if ($email && legacy_login('teacher', $email, $password)) { header('Location: teach_portal.php'); exit; }
header('Location: teach_login.php?error=1'); exit;
