<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
legacy_start_session();
$token = legacy_csrf_token();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Student Login | SmartTrack</title><link rel="stylesheet" href="./layout_stud.css"><link rel="stylesheet" href="./nav_stud.css"></head>
<body><div class="main_container" id="home"><div class="navbar"><div class="logo"><a href="home.php">SmartTrack</a></div><div class="navbar_items"><ul><li><a href="home.php">Home</a></li><li><a href="teach_login.php">Teacher</a></li></ul></div></div>
<div class="hero"><div class="form-box"><div class="button-box"><div id="btn"></div><button type="button" class="toggle-btn" onclick="login()">Login</button><button type="button" class="toggle-btn" onclick="register()">Register</button></div>
<?php if(isset($_GET['error'])): ?><p role="alert">Invalid email or password.</p><?php endif; ?>
<form id="login" class="input-group" action="validation_s.php" method="post"><input type="hidden" name="_csrf" value="<?= legacy_escape($token) ?>"><input type="email" name="stud_email" class="input-field" placeholder="Email" autocomplete="username" required><input type="password" name="stud_password" class="input-field" placeholder="Password" autocomplete="current-password" required><button type="submit" class="submit-btn">Login</button></form>
<form id="register" class="input-groupss" action="reg_s.php" method="post"><input type="hidden" name="_csrf" value="<?= legacy_escape($token) ?>"><input type="text" name="stud_name" class="input-field" placeholder="Student Name" maxlength="255" required><input type="number" name="stud_id" class="input-field" placeholder="Roll Number" min="1" required><input type="number" name="stud_year" class="input-field" placeholder="Study Year" min="1" max="9" required><input type="number" name="stud_sem" class="input-field" placeholder="Semester" min="1" max="12" required><input type="text" name="stud_dept" class="input-field" placeholder="Department" maxlength="20" required><input type="email" name="stud_email" class="input-field" placeholder="Email" maxlength="255" required><input type="text" name="stud_phno" class="input-field" placeholder="Contact Number" maxlength="15" required><input type="password" name="stud_password" class="input-field" placeholder="Password (minimum 12 characters)" minlength="12" required><button type="submit" class="submit-btn">Register</button></form>
</div></div></div>
<script>
const loginForm=document.getElementById("login"),registerForm=document.getElementById("register"),toggle=document.getElementById("btn");
function register(){loginForm.style.left="-400px";registerForm.style.left="50px";toggle.style.left="110px";}
function login(){loginForm.style.left="50px";registerForm.style.left="450px";toggle.style.left="0px";}
</script></body></html>
