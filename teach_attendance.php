<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
$teacherEmail = legacy_require_role('teacher');
$message = '';
$months = ['January','February','March','April','May','June','July','August','September','October','November','December'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    legacy_require_csrf();
    $studentId = filter_var($_POST['stud_id'] ?? null, FILTER_VALIDATE_INT);
    $subjectId = trim((string) ($_POST['sub_id'] ?? ''));
    $month = (string) ($_POST['month'] ?? '');
    $total = filter_var($_POST['total'] ?? null, FILTER_VALIDATE_INT);
    $attended = filter_var($_POST['attendance'] ?? null, FILTER_VALIDATE_INT);

    if (!$studentId || $subjectId === '' || !in_array($month, $months, true)
        || $total === false || $attended === false || $total < 0 || $attended < 0 || $attended > $total) {
        $message = 'Please enter valid attendance values. Attendance cannot exceed total classes.';
    } else {
        $db = legacy_db();
        $assignment = $db->prepare('SELECT 1 FROM teacher_login WHERE t_email = ? AND sub_id = ? LIMIT 1');
        $assignment->bind_param('ss', $teacherEmail, $subjectId);
        $assignment->execute();
        $allowed = $assignment->get_result()->num_rows === 1;
        $assignment->close();

        $student = $db->prepare('SELECT 1 FROM student_login WHERE stud_id = ? LIMIT 1');
        $student->bind_param('i', $studentId);
        $student->execute();
        $studentExists = $student->get_result()->num_rows === 1;
        $student->close();

        if (!$allowed || !$studentExists) {
            http_response_code(403);
            $message = 'You are not assigned to this subject or the student does not exist.';
        } else {
            $insert = $db->prepare('INSERT INTO attendance (stud_id, sub_id, month, total, attendance) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE total = VALUES(total), attendance = VALUES(attendance)');
            $insert->bind_param('issii', $studentId, $subjectId, $month, $total, $attended);
            $insert->execute();
            $insert->close();
            $message = 'Attendance saved successfully.';
        }
        $db->close();
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Update Attendance | SmartTrack</title><link rel="stylesheet" href="design.css"><link rel="stylesheet" href="navigation.css"></head>
<body><div class="main_container" id="home"><div class="navbar"><div class="logo"><a href="home.php">SmartTrack</a></div><div class="navbar_items"><ul><li><a href="teach_portal.php">Portal</a></li><li><a href="logout.php">Logout</a></li></ul></div></div>
<div class="banner_image"><div class="form-box"><h2>Update Attendance</h2>
<?php if ($message !== ''): ?><p role="status"><?= legacy_escape($message) ?></p><?php endif; ?>
<form method="post">
<input type="hidden" name="_csrf" value="<?= legacy_escape(legacy_csrf_token()) ?>">
<input type="number" min="1" name="stud_id" class="input-field" placeholder="Student ID" required>
<input type="text" name="sub_id" class="input-field" placeholder="Assigned Subject ID" required>
<select name="month" class="input-field" required><option value="">Select month</option><?php foreach ($months as $month): ?><option value="<?= legacy_escape($month) ?>"><?= legacy_escape($month) ?></option><?php endforeach; ?></select>
<input type="number" min="0" name="total" class="input-field" placeholder="Total classes" required>
<input type="number" min="0" name="attendance" class="input-field" placeholder="Classes attended" required>
<button type="submit" class="submit-btn">Save Attendance</button>
</form></div></div></div></body></html>
