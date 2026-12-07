<?php
require_once 'config.php'; require_once 'functions.php'; require_login(); verify_csrf(); $page_title='Register a letter'; $deps=departments($pdo);
$customers=$pdo->query("SELECT id,full_name,email FROM users WHERE role='customer' AND is_active=1 ORDER BY full_name")->fetchAll();
$err='';$errSi='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $ref=trim($_POST['reference_no']??''); if($ref==='') $ref='SPRPTA-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(2)));
 $path=null;
 if(!empty($_FILES['document']['name'])){
  $f=$_FILES['document']; $ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
  if(!in_array($ext,['pdf','jpg','jpeg','png'])) {$err='Only PDF, JPG and PNG files are allowed.';$errSi='PDF, JPG සහ PNG ගොනු පමණක් අවසර ඇත.';}
  elseif($f['size']>10*1024*1024) {$err='Maximum file size is 10 MB.';$errSi='ගොනුවේ උපරිම ප්‍රමාණය 10 MB වේ.';}
  elseif($f['error']===UPLOAD_ERR_OK){$name=uniqid('letter_',true).'.'.$ext;$dest=__DIR__.'/uploads/letters/'.$name;if(move_uploaded_file($f['tmp_name'],$dest))$path='uploads/letters/'.$name;}
 }
 if(!$err){
  try{
   $dept=$_POST['department_id']!==''?(int)$_POST['department_id']:null;
   $customerId=null;
   if(($_POST['customer_user_id']??'')!==''){
    $customerId=filter_var($_POST['customer_user_id'],FILTER_VALIDATE_INT);
    $customerCheck=$pdo->prepare("SELECT id FROM users WHERE id=? AND role='customer' AND is_active=1");
    if($customerId===false || !$customerCheck->execute([$customerId]) || !$customerCheck->fetch()) throw new InvalidArgumentException('Choose an active customer account.');
   }
   $status=$dept?'Routed':'Received';
   $s=$pdo->prepare("INSERT INTO letters(reference_no,subject,sender_name,sender_organization,sender_address,received_date,received_time,letter_date,category,priority,status,department_id,customer_user_id,due_date,description,file_path,created_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
   $s->execute([$ref,trim($_POST['subject']),trim($_POST['sender_name']),trim($_POST['sender_organization']),trim($_POST['sender_address']),$_POST['received_date'],$_POST['received_time']?:null,$_POST['letter_date']?:null,$_POST['category'],$_POST['priority'],$status,$dept,$customerId,$_POST['due_date']?:null,trim($_POST['description']),$path,user()['id']]);
   $id=(int)$pdo->lastInsertId(); $h=$pdo->prepare("INSERT INTO letter_history(letter_id,user_id,event_type,note,to_department_id) VALUES(?,?,?,?,?)");$h->execute([$id,user()['id'],'Letter registered','Initial registration',$dept]);
   log_activity($pdo,'Letter registered',$ref); flash('success',"Letter $ref was registered successfully.","$ref ලිපිය සාර්ථකව ලියාපදිංචි කරන ලදී.");header("Location: letter_view.php?id=$id");exit;
  }catch(InvalidArgumentException $e){$err=$e->getMessage();$errSi='සක්‍රිය පාරිභෝගික ගිණුමක් තෝරන්න.';}catch(PDOException $e){$err='Could not save. The reference number may already exist.';$errSi='සුරැකිය නොහැක. මෙම යොමු අංකය දැනටමත් භාවිතයේ තිබිය හැක.';}
 }
}
include 'header.php';
?>
<div class="form-intro"><div class="eyebrow text-maroon"><?=bi('නව වාර්තාව · ලැබුණු ලිපි හුවමාරුව','NEW RECORD · INCOMING CORRESPONDENCE')?></div><h1><?=bi('ලැබුණු ලිපිය ලියාපදිංචි කරන්න','Register incoming letter')?></h1><p><?=bi('විස්තර ඇතුළත් කර, ක්‍රියාමාර්ග සඳහා ලිපිය අදාළ අංශයට යොමු කරන්න.','Capture the details once, then route the letter to the correct division for action.')?></p></div>
<?php if($err):?><div class="alert alert-danger"><?=bi($errSi,$err)?></div><?php endif;?>
<form method="post" enctype="multipart/form-data" class="panel-card form-card"><?=csrf_field()?>
<div class="form-section-title"><span>01</span><div><b><?=bi('ලිපි තොරතුරු','Letter information')?></b><small><?=bi('යොමු අංකය සහ මාතෘකාව','Reference and subject details')?></small></div></div>
<div class="row g-3"><div class="col-md-4"><label class="form-label"><?=bi('යොමු අංකය','Reference number')?></label><input class="form-control" name="reference_no" placeholder="හිස් නම් ස්වයංක්‍රීයව සකසයි / Auto-generate if blank"></div><div class="col-md-8"><label class="form-label"><?=bi('මාතෘකාව / ශීර්ෂය *','Subject / title *')?></label><input class="form-control" name="subject" required></div>
<div class="col-md-4"><label class="form-label"><?=bi('ලැබුණු දිනය *','Received date *')?></label><input class="form-control" type="date" name="received_date" value="<?=date('Y-m-d')?>" required></div><div class="col-md-4"><label class="form-label"><?=bi('ලැබුණු වේලාව','Received time')?></label><input class="form-control" type="time" name="received_time"></div><div class="col-md-4"><label class="form-label"><?=bi('ලිපියේ දිනය','Date on letter')?></label><input class="form-control" type="date" name="letter_date"></div>
<div class="col-md-4"><label class="form-label"><?=bi('වර්ගය','Category')?></label><select class="form-select" name="category"><?php foreach(['General','Request','Complaint','Permit / Licence','Payment / Finance','Procurement','Legal','Information','Other'] as $v):?><option value="<?=e($v)?>"><?=bi_option($v)?></option><?php endforeach;?></select></div><div class="col-md-4"><label class="form-label"><?=bi('ප්‍රමුඛතාව','Priority')?></label><select class="form-select" name="priority"><?php foreach(['Low','Normal','High','Urgent'] as $v):?><option value="<?=e($v)?>"><?=bi_option($v)?></option><?php endforeach;?></select></div><div class="col-md-4"><label class="form-label"><?=bi('අපේක්ෂිත පිළිතුරු දිනය','Expected response date')?></label><input class="form-control" type="date" name="due_date"></div></div>
<hr class="soft-rule"><div class="form-section-title"><span>02</span><div><b><?=bi('යවන්නාගේ විස්තර','Sender details')?></b><small><?=bi('ලිපිය එවූ පුද්ගලයා හෝ ආයතනය','Person or institution that sent the letter')?></small></div></div>
<div class="row g-3"><div class="col-md-6"><label class="form-label"><?=bi('යවන්නාගේ නම *','Sender name *')?></label><input class="form-control" name="sender_name" required></div><div class="col-md-6"><label class="form-label"><?=bi('ආයතනය','Organization')?></label><input class="form-control" name="sender_organization"></div><div class="col-md-6"><label class="form-label"><?=bi('පාරිභෝගික ගිණුමට සම්බන්ධ කරන්න','Link to customer account')?></label><select class="form-select" name="customer_user_id"><option value=""><?=bi_option('Unassigned')?></option><?php foreach($customers as $customer):?><option value="<?=$customer['id']?>"><?=e($customer['full_name'].' — '.$customer['email'])?></option><?php endforeach;?></select><small class="text-muted"><?=bi('තෝරාගත් පාරිභෝගිකයාට මෙම ලිපියේ තත්ත්වය පමණක් පෙනේ.','The selected customer can view this letter’s status only.')?></small></div><div class="col-12"><label class="form-label"><?=bi('ලිපිනය / සම්බන්ධතා විස්තර','Address / contact details')?></label><textarea class="form-control" name="sender_address" rows="2"></textarea></div></div>
<hr class="soft-rule"><div class="form-section-title"><span>03</span><div><b><?=bi('යොමු කිරීම සහ ඇමුණුම','Routing & attachment')?></b><small><?=bi('වගකීම පවරා ස්කෑන් කළ ලිපිය අමුණන්න','Assign responsibility and attach the scanned letter')?></small></div></div>
<div class="row g-3"><div class="col-md-6"><label class="form-label"><?=bi('අංශයට යොමු කරන්න','Forward to division')?></label><select class="form-select" name="department_id"><option value=""><?=bi_option('Unassigned')?></option><?php foreach($deps as $d):?><option value="<?=$d['id']?>"><?=bi_value($d['name'])?></option><?php endforeach;?></select></div><div class="col-md-6"><label class="form-label"><?=bi('ස්කෑන් කළ ලිපිය උඩුගත කරන්න (PDF/JPG/PNG, උපරිම 10MB)','Upload scanned letter (PDF/JPG/PNG, max 10MB)')?></label><input class="form-control" type="file" name="document" accept=".pdf,.jpg,.jpeg,.png"></div><div class="col-12"><label class="form-label"><?=bi('සටහන් / අවශ්‍ය ක්‍රියාමාර්ග','Notes / action required')?></label><textarea class="form-control" name="description" rows="3" placeholder="අපේක්ෂිත ක්‍රියාමාර්ග කෙටියෙන් විස්තර කරන්න / Briefly describe what action is expected..."></textarea></div></div>
<div class="form-actions"><a href="letters.php" class="btn btn-light"><?=bi('අවලංගු කරන්න','Cancel')?></a><button class="btn btn-maroon"><i class="bi bi-check2-circle"></i> <?=bi('සුරකින්න සහ ලියාපදිංචි කරන්න','Save & register letter')?></button></div></form>
<?php include 'footer.php'; ?>