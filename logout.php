<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
legacy_logout();
header('Location: home.php');
exit;
