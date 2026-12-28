<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
legacy_start_session();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Teacher Login | SmartTrack</title><link rel="stylesheet" href="./layout_stud.css"><link rel="stylesheet" href="./nav_stud.css"></head>
<body><div class="main_container" id="home"><div class="navbar"><div class="logo"><a href="home.php">SmartTrack</a></div><div class="navbar_items"><ul><li><a href="home.php">Home</a></li></ul></div></div>
<div class="hero"><div class="form-box"><h2>Teacher Login</h2><?php if(isset($_GET['error'])): ?><p role="alert">Invalid email or password.</p><?php endif; ?>
<form id="login" class="input-group" action="validation_t.php" method="post"><input type="hidden" name="_csrf" value="<?= legacy_escape(legacy_csrf_token()) ?>"><input type="email" name="t_email" class="input-field" placeholder="Teacher email" autocomplete="username" required><input type="password" name="t_password" class="input-field" placeholder="Password" autocomplete="current-password" required><button type="submit" class="submit-btn">Login</button></form>
<p>Teacher accounts are provisioned by an administrator. Contact your administrator if you need access.</p></div></div></div></body></html>
