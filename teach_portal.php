<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
$teacherEmail = legacy_require_role('teacher');
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Teacher Portal | SmartTrack</title><link rel="stylesheet" href="portal.css"></head>
<body><div class="main_container" id="home"><div class="navbar"><div class="logo"><a href="home.php">SmartTrack</a></div><div class="navbar_items"><ul><li><a href="home.php">Home</a></li><li><a href="logout.php">Logout</a></li></ul></div></div>
<main class="banner_image"><h2>Teacher Portal</h2><p>Signed in as <?= legacy_escape($teacherEmail) ?></p><button class="submit-btn bb1" onclick="location.href='teach_attendance.php'"><b>UPDATE ATTENDANCE</b></button><button class="submit-btn bb2" onclick="location.href='teach_marks.php'"><b>UPDATE MARKS</b></button></main></div></body></html>
