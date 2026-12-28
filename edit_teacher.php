<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/legacy_security.php';
legacy_require_role('admin');
$db=legacy_db();$message='';
$originalEmail=trim((string)($_POST['original_email']??$_GET['email']??''));
if(!filter_var($originalEmail,FILTER_VALIDATE_EMAIL)){http_response_code(400);exit('A valid teacher email is required.');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 legacy_require_csrf();
 $name=trim((string)($_POST['name']??''));$subject=trim((string)($_POST['subject_code']??''));$subjectName=trim((string)($_POST['subject_name']??''));$phone=trim((string)($_POST['phno']??''));$email=filter_var(trim((string)($_POST['email']??'')),FILTER_VALIDATE_EMAIL);
 if($name===''||$subject===''||$subjectName===''||!preg_match('/^[0-9+() -]{7,15}$/',$phone)||!$email){$message='Please correct the teacher details.';}
 else{$update=$db->prepare('UPDATE teacher_login SET t_name=?,sub_id=?,sub_name=?,t_phno=?,t_email=? WHERE t_email=?');$update->bind_param('ssssss',$name,$subject,$subjectName,$phone,$email,$originalEmail);try{$update->execute();$message='Teacher details updated.';$originalEmail=$email;}catch(mysqli_sql_exception $error){$message='Could not update. Check whether the email is already used.';}$update->close();}
}
$stmt=$db->prepare('SELECT t_name,sub_id,sub_name,t_phno,t_email FROM teacher_login WHERE t_email=? LIMIT 1');$stmt->bind_param('s',$originalEmail);$stmt->execute();$teacher=$stmt->get_result()->fetch_assoc();$stmt->close();$db->close();
if(!$teacher){http_response_code(404);exit('Teacher not found.');}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Teacher | SmartTrack</title><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="layout.css"></head><body><div class="banner_image"><div class="container" style="background:white;padding:1cm;border-radius:5px"><h2>Edit Teacher Details</h2><?php if($message!==''): ?><p role="status"><?=legacy_escape($message)?></p><?php endif; ?><form method="post"><input type="hidden" name="_csrf" value="<?=legacy_escape(legacy_csrf_token())?>"><input type="hidden" name="original_email" value="<?=legacy_escape($originalEmail)?>">
<label>Name</label><input name="name" value="<?=legacy_escape($teacher['t_name'])?>" required>
<label>Subject Code</label><input name="subject_code" value="<?=legacy_escape($teacher['sub_id'])?>" required>
<label>Subject Name</label><input name="subject_name" value="<?=legacy_escape($teacher['sub_name'])?>" required>
<label>Phone</label><input name="phno" value="<?=legacy_escape((string)$teacher['t_phno'])?>" maxlength="15" required>
<label>Email</label><input type="email" name="email" value="<?=legacy_escape($teacher['t_email'])?>" required><button type="submit">Save changes</button></form><p><a href="teach_details.php">Back to teachers</a></p></div></div></body></html>
