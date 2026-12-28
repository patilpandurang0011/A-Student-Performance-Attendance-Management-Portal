<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
$studentEmail = legacy_require_role('student');
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Student Portal | SmartTrack</title><link rel="stylesheet" href="portal.css"></head>
<body><div class="main_container" id="home"><div class="navbar"><div class="logo"><a href="home.php">SmartTrack</a></div><div class="navbar_items"><ul><li><a href="home.php">Home</a></li><li><a href="logout.php">Logout</a></li></ul></div></div>
<main class="banner_image"><h2>Student Portal</h2><p>Signed in as <?= legacy_escape($studentEmail) ?></p><button class="submit-btn bb1" onclick="location.href='stud_attendance.php'"><b>VIEW ATTENDANCE</b></button><button class="submit-btn bb2" onclick="location.href='stud_marks.php'"><b>VIEW RESULT</b></button></main></div></body></html>
