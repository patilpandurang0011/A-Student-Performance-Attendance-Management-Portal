<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
legacy_require_role('admin');
$db = legacy_db();
$result = $db->query('SELECT t_name, sub_id, sub_name, t_phno, t_email FROM teacher_login ORDER BY t_name');
$teachers = $result->fetch_all(MYSQLI_ASSOC);
$db->close();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Teacher Details | SmartTrack</title><link rel="stylesheet" href="admin_chart.css"><link rel="stylesheet" href="navigation.css"><style>table{border-collapse:collapse;width:100%}th,td{text-align:left;padding:8px}tr:nth-child(even){background:#f2f2f2}th{background:#04AA6D;color:white}</style></head>
<body><div class="main_container" id="home"><div class="navbar"><div class="logo"><a href="home.php">SmartTrack</a></div><div class="navbar_items"><ul><li><a href="admin_portal.php">Portal</a></li><li><a href="logout.php">Logout</a></li></ul></div></div>
<div class="banner_image"><div class="form-box"><h2>Teacher Details</h2><table border="1"><thead><tr><th>Name</th><th>Subject Code</th><th>Subject Name</th><th>Phone</th><th>Email</th><th>Action</th></tr></thead><tbody>
<?php if (!$teachers): ?><tr><td colspan="6">No teacher records found.</td></tr><?php else: foreach ($teachers as $teacher): ?><tr><td><?= legacy_escape($teacher['t_name']) ?></td><td><?= legacy_escape($teacher['sub_id']) ?></td><td><?= legacy_escape($teacher['sub_name']) ?></td><td><?= legacy_escape((string)$teacher['t_phno']) ?></td><td><?= legacy_escape($teacher['t_email']) ?></td><td><a href="edit_teacher.php?email=<?= rawurlencode($teacher['t_email']) ?>">Edit</a></td></tr><?php endforeach; endif; ?>
</tbody></table></div></div></div></body></html>
