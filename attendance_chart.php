<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
$email = legacy_require_role('student');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Method not allowed.'); }
legacy_require_csrf();
$subjectId = trim((string) ($_POST['sub_id'] ?? ''));
$month = (string) ($_POST['month'] ?? '');
$months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
if ($subjectId === '' || !in_array($month, $months, true)) { http_response_code(400); exit('Invalid report selection.'); }

$db = legacy_db();
$studentStmt = $db->prepare('SELECT stud_id, stud_name FROM student_login WHERE stud_email = ? LIMIT 1');
$studentStmt->bind_param('s', $email);
$studentStmt->execute();
$student = $studentStmt->get_result()->fetch_assoc();
$studentStmt->close();
if (!$student) { http_response_code(403); exit('Student profile not found.'); }

$stmt = $db->prepare('SELECT sub_id, month, total, attendance FROM attendance WHERE stud_id = ? AND sub_id = ? AND month = ? LIMIT 1');
$stmt->bind_param('iss', $student['stud_id'], $subjectId, $month);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();
$db->close();
$chartRows = [['Attendance', 'Classes']];
if ($record) { $chartRows[] = ['Attended', (int) $record['attendance']]; $chartRows[] = ['Missed', max(0, (int) $record['total'] - (int) $record['attendance'])]; }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Attendance Report | SmartTrack</title><link rel="stylesheet" href="attend_chart.css"><link rel="stylesheet" href="navigation.css"><script src="https://www.gstatic.com/charts/loader.js"></script></head>
<body><div class="main_container" id="home"><div class="navbar"><div class="logo"><a href="home.php">SmartTrack</a></div><div class="navbar_items"><ul><li><a href="stud_portal.php">Portal</a></li><li><a href="logout.php">Logout</a></li></ul></div></div>
<div class="banner_image"><div class="form-box"><h2>My Attendance</h2><p>Student: <?= legacy_escape($student['stud_name']) ?></p><p>Subject: <?= legacy_escape($subjectId) ?> | Month: <?= legacy_escape($month) ?></p>
<?php if ($record): ?><div id="chart_div" style="min-height:300px"></div><table border="1"><tr><th>Total classes</th><th>Attended</th><th>Missed</th><th>Attendance %</th></tr><tr><td><?= (int) $record['total'] ?></td><td><?= (int) $record['attendance'] ?></td><td><?= max(0, (int) $record['total'] - (int) $record['attendance']) ?></td><td><?= (int) $record['total'] > 0 ? number_format(((int) $record['attendance'] / (int) $record['total']) * 100, 1) : 'N/A' ?>%</td></tr></table>
<script>google.charts.load('current',{packages:['corechart']});google.charts.setOnLoadCallback(function(){const data=google.visualization.arrayToDataTable(<?= json_encode($chartRows, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>);const chart=new google.visualization.PieChart(document.getElementById('chart_div'));chart.draw(data,{title:'Attendance summary',pieHole:0.35});});</script>
<?php else: ?><p>No attendance record found for this subject and month.</p><?php endif; ?>
</div></div></div></body></html>
