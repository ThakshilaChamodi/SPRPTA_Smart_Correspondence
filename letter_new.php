<?php
require_once 'config.php'; require_once 'functions.php'; require_login(); verify_csrf(); $page_title='Register a letter';
$originInstitutions=['Main Ministry','Main Secretariat','Transport Board','Engineering Services Office','Divisional Secretariat','Depot','District Office','Bus Associations','Municipal Council'];
$senderPositions=['Chairman','Director General','Director (Operations & Planning)','Director (Admin, Development & Financial)'];
$err='';$errSi='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $receivedDate=DateTimeImmutable::createFromFormat('!Y-m-d',(string)($_POST['received_date']??''));
 if(!$receivedDate || $receivedDate->format('Y-m-d')!==($_POST['received_date']??'')){$err='Enter a valid received date.';$errSi='වලංගු ලැබුණු දිනයක් ඇතුළත් කරන්න.';}
 $originInstitution=trim($_POST['sender_organization']??'');
 if(!in_array($originInstitution,$originInstitutions,true)){$err='Choose an originating institution from the list.';$errSi='ලැයිස්තුවෙන් ලිපිය ආරම්භ වූ ආයතනය තෝරන්න.';}
 $senderPosition=trim($_POST['sender_position']??'');
 if(!in_array($senderPosition,$senderPositions,true)){$err='Choose a sender position from the list.';$errSi='ලැයිස්තුවෙන් යවන්නාගේ තනතුර තෝරන්න.';}
 $path=null;
 if(!empty($_FILES['document']['name'])){
  $f=$_FILES['document']; $ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
  if(!in_array($ext,['pdf','jpg','jpeg','png'])) {$err='Only PDF, JPG and PNG files are allowed.';$errSi='PDF, JPG සහ PNG ගොනු පමණක් අවසර ඇත.';}
  elseif($f['size']>10*1024*1024) {$err='Maximum file size is 10 MB.';$errSi='ගොනුවේ උපරිම ප්‍රමාණය 10 MB වේ.';}
  elseif($f['error']===UPLOAD_ERR_OK){$name=uniqid('letter_',true).'.'.$ext;$dest=__DIR__.'/uploads/letters/'.$name;if(move_uploaded_file($f['tmp_name'],$dest))$path='uploads/letters/'.$name;}
 }
 if(!$err){
  try{
   $status='Received';
   $pdo->beginTransaction();
   $referenceDate=$receivedDate->format('Y-m-d');$referencePrefix='SPRPTA/'.$receivedDate->format('Y/m/d').'/';
   $counter=$pdo->prepare("INSERT INTO letter_reference_counters(reference_date,last_number) SELECT ?,COALESCE(MAX(CAST(SUBSTRING_INDEX(reference_no,'/',-1) AS UNSIGNED)),0)+1 FROM letters WHERE reference_no LIKE ? ON DUPLICATE KEY UPDATE last_number=last_number+1");
   $counter->execute([$referenceDate,$referencePrefix.'%']);
   $nextNumber=$pdo->prepare("SELECT last_number FROM letter_reference_counters WHERE reference_date=?");$nextNumber->execute([$referenceDate]);
   $ref=$referencePrefix.str_pad((string)$nextNumber->fetchColumn(),3,'0',STR_PAD_LEFT);
   $s=$pdo->prepare("INSERT INTO letters(reference_no,subject,sender_name,sender_position,sender_organization,recipient_name,received_date,received_time,letter_date,priority,status,due_date,description,file_path,created_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
   $s->execute([$ref,trim($_POST['subject']),'',$senderPosition,$originInstitution,trim($_POST['recipient_name']??''),$referenceDate,$_POST['received_time']?:null,$_POST['letter_date']?:null,$_POST['priority'],$status,$_POST['due_date']?:null,trim($_POST['description']),$path,user()['id']]);
   $id=(int)$pdo->lastInsertId(); $h=$pdo->prepare("INSERT INTO letter_history(letter_id,user_id,event_type,note,to_department_id) VALUES(?,?,?,?,?)");$h->execute([$id,user()['id'],'Letter registered','Initial registration',null]);
   log_activity($pdo,'Letter registered',$ref);$pdo->commit();flash('success',"Letter $ref was registered successfully.","$ref ලිපිය සාර්ථකව ලියාපදිංචි කරන ලදී.");header("Location: letter_view.php?id=$id");exit;
  }catch(PDOException $e){if($pdo->inTransaction())$pdo->rollBack();error_log('Letter registration failed: '.$e->getMessage());$driverCode=(int)($e->errorInfo[1]??0);if($driverCode===1062){$err='That reference number is already in use. Please try again.';$errSi='මෙම යොමු අංකය දැනටමත් භාවිතයේ ඇත. නැවත උත්සාහ කරන්න.';}elseif($driverCode===1054){$err='The database is missing a required field. Apply the latest database migration, then try again.';$errSi='දත්ත සමුදායේ අවශ්‍ය තීරුවක් නොමැත. නවතම database migration එක ක්‍රියාත්මක කර නැවත උත්සාහ කරන්න.';}else{$err='The letter could not be saved because of a database error. Please try again; if it continues, contact the system administrator.';$errSi='දත්ත සමුදායේ දෝෂයක් නිසා ලිපිය සුරැකිය නොහැක. නැවත උත්සාහ කරන්න. ගැටලුව පවතී නම් පද්ධති පරිපාලක අමතන්න.';}}
 }
}
include 'header.php';
?>
<div class="form-intro"><div class="eyebrow text-maroon"><?=bi('නව වාර්තාව · ලැබුණු ලිපි හුවමාරුව','NEW RECORD · INCOMING CORRESPONDENCE')?></div><h1><?=bi('ලැබුණු ලිපිය ලියාපදිංචි කරන්න','Register incoming letter')?></h1><p><?=bi('විස්තර ඇතුළත් කර ස්කෑන් කළ ලිපිය අමුණන්න.','Capture the details and attach the scanned letter.')?></p></div>
<?php if($err):?><div class="alert alert-danger"><?=bi($errSi,$err)?></div><?php endif;?>
<form method="post" enctype="multipart/form-data" class="panel-card form-card"><?=csrf_field()?>
<div class="form-section-title"><span>01</span><div><b><?=bi('ලිපි තොරතුරු','Letter information')?></b><small><?=bi('යොමු අංකය, මාතෘකාව සහ ලබන්නා','Reference, subject and recipient details')?></small></div></div>
<div class="row g-3"><div class="col-md-4"><label class="form-label"><?=bi('යොමු අංකය','Reference number')?></label><input class="form-control" value="" placeholder="SPRPTA/YYYY/MM/DD/001" readonly title="Generated automatically when saved"></div><div class="col-md-8"><label class="form-label"><?=bi('මාතෘකාව / ශීර්ෂය *','Subject / title *')?></label><input class="form-control" name="subject" required></div>
<div class="col-md-4"><label class="form-label"><?=bi('ලැබුණු දිනය *','Received date *')?></label><input class="form-control" type="date" name="received_date" value="<?=date('Y-m-d')?>" required></div><div class="col-md-4"><label class="form-label"><?=bi('ලැබුණු වේලාව','Received time')?></label><input class="form-control" type="time" name="received_time"></div><div class="col-md-4"><label class="form-label"><?=bi('ලිපියේ දිනය','Date on letter')?></label><input class="form-control" type="date" name="letter_date"></div>
<div class="col-md-6"><label class="form-label"><?=bi('ප්‍රමුඛතාව','Priority')?></label><select class="form-select" name="priority"><?php foreach(['Low','Normal','High','Urgent'] as $v):?><option value="<?=e($v)?>"><?=bi_option($v)?></option><?php endforeach;?></select></div><div class="col-md-6"><label class="form-label"><?=bi('අපේක්ෂිත පිළිතුරු දිනය','Expected response date')?></label><input class="form-control" type="date" name="due_date"></div></div>
<div class="row g-3 mt-1"><div class="col-md-6"><label class="form-label"><?=bi('ලිපිය ආරම්භ වූ ආයතනය *','Originating institution *')?></label><select class="form-select" name="sender_organization" required><option value=""><?=bi_option('Select an institution')?></option><?php foreach($originInstitutions as $institution):?><option value="<?=e($institution)?>"><?=e($institution)?></option><?php endforeach;?></select></div><div class="col-md-6"><label class="form-label"><?=bi('ලබන්නාගේ නම','Recipient name')?></label><input class="form-control" name="recipient_name"></div></div>
<hr class="soft-rule"><div class="form-section-title"><span>02</span><div><b><?=bi('යවන්නාගේ විස්තර','Sender details')?></b><small><?=bi('යවන්නාගේ තනතුර','Sender position')?></small></div></div>
<div class="row g-3"><div class="col-md-6"><label class="form-label"><?=bi('යවන්නාගේ තනතුර *','Sender position *')?></label><select class="form-select" name="sender_position" required><option value=""><?=bi_option('Select a position')?></option><?php foreach($senderPositions as $position):?><option value="<?=e($position)?>"><?=e($position)?></option><?php endforeach;?></select></div></div>
<hr class="soft-rule"><div class="form-section-title"><span>03</span><div><b><?=bi('ලිපි ඇමුණුම','Letter Attachment')?></b><small><?=bi('ස්කෑන් කළ ලිපිය අමුණන්න','Attach the scanned letter')?></small></div></div>
<div class="row g-3"><div class="col-md-6"><label class="form-label"><?=bi('ස්කෑන් කළ ලිපිය උඩුගත කරන්න (PDF/JPG/PNG, උපරිම 10MB)','Upload scanned letter (PDF/JPG/PNG, max 10MB)')?></label><input class="form-control" type="file" name="document" accept=".pdf,.jpg,.jpeg,.png"></div><div class="col-12"><label class="form-label"><?=bi('සටහන් / අවශ්‍ය ක්‍රියාමාර්ග','Notes / action required')?></label><textarea class="form-control" name="description" rows="3" placeholder="Briefly describe the expected action..."></textarea></div></div>
<div class="form-actions"><a href="letters.php" class="btn btn-light"><?=bi('අවලංගු කරන්න','Cancel')?></a><button class="btn btn-maroon"><i class="bi bi-check2-circle"></i> <?=bi('සුරකින්න සහ ලියාපදිංචි කරන්න','Save & register letter')?></button></div></form>
<?php include 'footer.php'; ?>