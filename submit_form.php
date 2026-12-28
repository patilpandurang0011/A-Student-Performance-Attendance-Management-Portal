<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Method not allowed.'); }
legacy_start_session();
legacy_require_csrf();

$email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
$subject = trim((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
if (!$email || strlen($email) > 255 || $subject === '' || strlen($subject) > 180 || $message === '' || strlen($message) > 10000) {
    http_response_code(422);
    exit('Please provide a valid email, a subject of up to 180 characters and a message of up to 10,000 characters.');
}
try {
    $db = legacy_db();
    $stmt = $db->prepare('INSERT INTO contact_us (email, subject, message) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $email, $subject, $message);
    $stmt->execute();
    $stmt->close();
    $db->close();
    header('Location: home.php?contact=sent');
    exit;
} catch (Throwable $error) {
    error_log('Contact form submission failed: ' . $error->getMessage());
    http_response_code(500);
    exit('Your message could not be saved. Please try again later.');
}
