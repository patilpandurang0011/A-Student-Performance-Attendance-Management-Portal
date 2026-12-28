<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
legacy_require_role('admin');
$db = legacy_db();
$result = $db->query('SELECT stud_id, stud_name, stud_year, stud_sem, stud_dept, stud_phno, stud_email FROM student_login ORDER BY stud_id');
$students = $result->fetch_all(MYSQLI_ASSOC);
$db->close();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Student Details | SmartTrack</title><link rel="stylesheet" href="admin_chart.css"><link rel="stylesheet" href="navigation.css"><style>.table-container{max-height:70vh;overflow:auto}table{border-collapse:collapse;width:100%}th,td{text-align:left;padding:8px}tr:nth-child(even){background:#f2f2f2}th{background:#04AA6D;color:white}</style></head>
<body><div class="main_container" id="home"><div class="navbar"><div class="logo"><a href="home.php">SmartTrack</a></div><div class="navbar_items"><ul><li><a href="admin_portal.php">Portal</a></li><li><a href="logout.php">Logout</a></li></ul></div></div>
<div class="banner_image"><div class="form-box"><h2>Student Details</h2><div class="table-container"><table border="1"><thead><tr><th>ID</th><th>Name</th><th>Year</th><th>Semester</th><th>Department</th><th>Phone</th><th>Email</th><th>Action</th></tr></thead><tbody>
<?php if (!$students): ?><tr><td colspan="8">No student records found.</td></tr><?php else: foreach ($students as $student): ?><tr><td><?= (int)$student['stud_id'] ?></td><td><?= legacy_escape($student['stud_name']) ?></td><td><?= (int)$student['stud_year'] ?></td><td><?= (int)$student['stud_sem'] ?></td><td><?= legacy_escape($student['stud_dept']) ?></td><td><?= legacy_escape((string)$student['stud_phno']) ?></td><td><?= legacy_escape($student['stud_email']) ?></td><td><a href="edit_student.php?id=<?= (int)$student['stud_id'] ?>">Edit</a></td></tr><?php endforeach; endif; ?>
</tbody></table></div></div></div></div></body></html>
