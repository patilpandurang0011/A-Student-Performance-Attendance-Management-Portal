<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Method not allowed.'); }
legacy_start_session();
legacy_require_csrf();

$name = trim((string) ($_POST['stud_name'] ?? ''));
$studentId = filter_var($_POST['stud_id'] ?? null, FILTER_VALIDATE_INT);
$year = filter_var($_POST['stud_year'] ?? null, FILTER_VALIDATE_INT);
$semester = filter_var($_POST['stud_sem'] ?? null, FILTER_VALIDATE_INT);
$department = trim((string) ($_POST['stud_dept'] ?? ''));
$phone = trim((string) ($_POST['stud_phno'] ?? ''));
$email = filter_var(trim((string) ($_POST['stud_email'] ?? '')), FILTER_VALIDATE_EMAIL);
$password = (string) ($_POST['stud_password'] ?? '');

if ($name === '' || strlen($name) > 255 || !$studentId || $year === false || $year < 1 || $year > 9
    || $semester === false || $semester < 1 || $semester > 12 || $department === '' || strlen($department) > 20
    || $phone === '' || !preg_match('/^[0-9+() -]{7,15}$/', $phone)
    || !$email || strlen($email) > 255 || strlen($password) < 12) {
    http_response_code(422);
    exit('Please check the registration fields. Passwords must contain at least 12 characters.');
}

try {
    $db = legacy_db();
    $check = $db->prepare('SELECT 1 FROM student_login WHERE stud_email = ? OR stud_id = ? LIMIT 1');
    $check->bind_param('si', $email, $studentId);
    $check->execute();
    if ($check->get_result()->num_rows > 0) { $check->close(); $db->close(); header('Location: stud_login.php?registered=0'); exit; }
    $check->close();

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $db->prepare('INSERT INTO student_login (stud_id, stud_name, stud_year, stud_sem, stud_dept, stud_phno, stud_email, stud_password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $insert->bind_param('isiissss', $studentId, $name, $year, $semester, $department, $phone, $email, $hash);
    $insert->execute();
    $insert->close();
    $db->close();
    header('Location: stud_login.php?registered=1');
    exit;
} catch (Throwable $error) {
    error_log('Student registration failed: ' . $error->getMessage());
    http_response_code(500);
    exit('Registration could not be completed. Please contact the administrator.');
}
