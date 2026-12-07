<?php
require_once 'config.php';
require_once 'functions.php';
require_login();
$id=(int)($_GET['id']??0);
$s=$pdo->prepare("SELECT l.*,d.name department_name FROM letters l LEFT JOIN departments d ON d.id=l.department_id WHERE l.id=?");
$s->execute([$id]);
$l=$s->fetch();
if(!$l) die(bi('ලිපිය හමු නොවීය','Letter not found'));
$fields=[
    ['යවන්නා','Sender',$l['sender_name']],
    ['ආයතනය','Organization',$l['sender_organization']],
    ['ලැබුණු දිනය','Received date',$l['received_date']],
    ['ලිපියේ දිනය','Letter date',$l['letter_date']],
    ['අංශය','Division',$l['department_name']],
    ['ප්‍රමුඛතාව','Priority',$l['priority']],
    ['තත්ත්වය','Status',$l['status']],
    ['අවසන් දිනය','Due date',$l['due_date']]
];
?>
<!doctype html>
<html lang="si">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($l['reference_no'])?> | SPRPTA</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Sinhala:wght@400;500;600;700&display=swap');
body{font:14px Arial,sans-serif;margin:40px;color:#172b45}
.head{text-align:center;border-bottom:3px solid #173f70;padding-bottom:18px}
h1{font-size:21px}
.meta{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin:25px 0}
.meta div{border-bottom:1px solid #dce7f1;padding:10px}
small{display:block;color:#71839a;font-size:10px;margin-bottom:5px}
.bi-label{display:inline-flex;flex-direction:column;line-height:1.35}
.bi-label [lang="si"]{font-family:"Noto Sans Sinhala",Arial,sans-serif}
.bi-en{font-size:.8em;color:#627891}
button{padding:10px 20px;background:#173f70;color:#fff;border:0;border-radius:6px;cursor:pointer}
@media print{button{display:none}}
</style>
</head>
<body>
<div class="head">
  <h2><?=bi('දකුණු පළාත් මාර්ග මගී ප්‍රවාහන අධිකාරිය','SOUTHERN PROVINCIAL ROAD PASSENGER TRANSPORT AUTHORITY')?></h2>
  <h1><?=bi('ලැබුණු ලිපි හුවමාරු වාර්තාව','INCOMING CORRESPONDENCE RECORD')?></h1>
</div>
<p><b><?=bi('යොමු අංකය','Reference')?>:</b> <?=e($l['reference_no'])?></p>
<h2><?=e($l['subject'])?></h2>
<div class="meta"><?php foreach($fields as [$si,$en,$value]):?><div><small><?=bi($si,$en)?></small><?=bi_value((string)($value??'Not specified'))?></div><?php endforeach;?></div>
<h3><?=bi('සටහන් / අවශ්‍ය ක්‍රියාමාර්ග','Notes / Action required')?></h3>
<p><?=nl2br(e($l['description']))?></p>
<p style="margin-top:60px"><?=bi('සටහන් කළේ','Recorded by')?>: <?=e(user()['full_name'])?> ____________________</p>
<button onclick="window.print()"><?=bi('මෙම වාර්තාව මුද්‍රණය කරන්න','Print this record')?></button>
</body>
</html>
