<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
legacy_require_role('admin');
$db = legacy_db();
$message = '';
$id = filter_var($_POST['id'] ?? $_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid student identifier.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    legacy_require_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $year = filter_var($_POST['year'] ?? null, FILTER_VALIDATE_INT);
    $semester = filter_var($_POST['sem'] ?? null, FILTER_VALIDATE_INT);
    $department = trim((string)($_POST['dept'] ?? ''));
    $phone = trim((string)($_POST['phno'] ?? ''));
    $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
    if ($name === '' || $year === false || $year < 1 || $year > 9 || $semester === false || $semester < 1 || $semester > 12 || $department === '' || strlen($department)>20 || !preg_match('/^[0-9+() -]{7,15}$/',$phone) || !$email) {
        $message = 'Please correct the student details.';
    } else {
        $update = $db->prepare('UPDATE student_login SET stud_name=?, stud_year=?, stud_sem=?, stud_dept=?, stud_phno=?, stud_email=? WHERE stud_id=?');
        $update->bind_param('siisssi', $name, $year, $semester, $department, $phone, $email, $id);
        try { $update->execute(); $message = 'Student details updated.'; }
        catch (mysqli_sql_exception $error) { $message = 'Could not update. Check whether the email is already used.'; }
        $update->close();
    }
}
$stmt=$db->prepare('SELECT stud_id,stud_name,stud_year,stud_sem,stud_dept,stud_phno,stud_email FROM student_login WHERE stud_id=? LIMIT 1');
$stmt->bind_param('i',$id);$stmt->execute();$student=$stmt->get_result()->fetch_assoc();$stmt->close();$db->close();
if(!$student){http_response_code(404);exit('Student not found.');}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Student | SmartTrack</title><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="layout.css"></head><body><div class="banner_image"><div class="container" style="background:white;padding:2cm;border-radius:5px"><h2>Edit Student Details</h2><?php if($message!==''): ?><p role="status"><?=legacy_escape($message)?></p><?php endif; ?><form method="post"><input type="hidden" name="_csrf" value="<?=legacy_escape(legacy_csrf_token())?>"><input type="hidden" name="id" value="<?=$id?>">
<label>Name</label><input name="name" value="<?=legacy_escape($student['stud_name'])?>" required>
<label>Year</label><input type="number" name="year" min="1" max="9" value="<?=(int)$student['stud_year']?>" required>
<label>Semester</label><input type="number" name="sem" min="1" max="12" value="<?=(int)$student['stud_sem']?>" required>
<label>Department</label><input name="dept" maxlength="20" value="<?=legacy_escape($student['stud_dept'])?>" required>
<label>Phone</label><input name="phno" maxlength="15" value="<?=legacy_escape((string)$student['stud_phno'])?>" required>
<label>Email</label><input type="email" name="email" value="<?=legacy_escape($student['stud_email'])?>" required><button type="submit">Save changes</button></form><p><a href="stud_details.php">Back to students</a></p></div></div></body></html>
