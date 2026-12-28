<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
legacy_require_role('student');
$months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>View Attendance | SmartTrack</title><link rel="stylesheet" href="design.css"><link rel="stylesheet" href="navigation.css"></head>
<body><div class="main_container" id="home"><div class="navbar"><div class="logo"><a href="home.php">SmartTrack</a></div><div class="navbar_items"><ul><li><a href="stud_portal.php">Portal</a></li><li><a href="logout.php">Logout</a></li></ul></div></div>
<div class="banner_image"><div class="form-box"><h2>View Attendance</h2><form method="post" action="attendance_chart.php">
<input type="hidden" name="_csrf" value="<?= legacy_escape(legacy_csrf_token()) ?>">
<input type="text" name="sub_id" class="input-field" placeholder="Subject ID" required>
<select name="month" class="input-field" required><option value="">Select month</option><?php foreach ($months as $month): ?><option value="<?= legacy_escape($month) ?>"><?= legacy_escape($month) ?></option><?php endforeach; ?></select>
<button type="submit" class="submit-btn">View Attendance</button></form></div></div></div></body></html>
