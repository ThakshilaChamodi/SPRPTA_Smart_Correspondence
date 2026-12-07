<?php
require_once 'config.php'; require_once 'functions.php';
if (user()) { header('Location: '.(user()['role']==='customer'?'customer_dashboard.php':'dashboard.php')); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $s=$pdo->prepare("SELECT u.*,d.name department_name FROM users u LEFT JOIN departments d ON d.id=u.department_id WHERE (u.email=? OR u.full_name=?) AND u.is_active=1");
 $login=trim($_POST['email']??'');
 if (strcasecmp($login,'admin')===0) $login='admin@sprpta.lk';
 $s->execute([$login,$login]); $u=$s->fetch();
 if ($u && password_verify($_POST['password']??'', $u['password_hash'])) {
   unset($u['password_hash']); $_SESSION['user']=$u; log_activity($pdo,'Login','Signed in'); header('Location: '.($u['role']==='customer'?'customer_dashboard.php':'dashboard.php')); exit;
 } else $error='Invalid email or password.';
}
 ?><!doctype html><html lang="si"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>පිවිසෙන්න / Sign in | SPRPTA</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"><link href="assets/theme.css?v=5" rel="stylesheet"></head><body class="login-bg">
 <div class="login-wrap"><div class="login-brand"><div class="brand-mark">SP</div><div><div class="eyebrow"><?=bi('දකුණු පළාත · ශ්‍රී ලංකාව','SOUTHERN PROVINCE · SRI LANKA')?></div><h1>SPRPTA</h1><p><?=bi('ස්මාර්ට් ලිපි හුවමාරු කළමනාකරණය','Smart Correspondence Management')?></p></div></div>
 <div class="login-card"><div class="eyebrow text-maroon"><?=bi('කාර්ය මණ්ඩල සහ පාරිභෝගික ආරක්ෂිත පිවිසුම','SECURE STAFF & CUSTOMER ACCESS')?></div><h2><?=bi('නැවත සාදරයෙන් පිළිගනිමු','Welcome back')?></h2><p class="text-muted"><?=bi('ඔබගේ ගිණුමට පිවිසෙන්න.','Sign in to your account.')?></p>
 <?php if($error): ?><div class="alert alert-danger"><?=bi('විද්‍යුත් තැපෑල හෝ මුරපදය වැරදියි.',$error)?></div><?php endif; ?>
 <form method="post"><?=csrf_field()?><label class="form-label"><?=bi('පරිශීලක නාමය හෝ විද්‍යුත් තැපෑල','Username or email address')?></label><input class="form-control form-control-lg mb-3" type="text" name="email" required placeholder="admin / name@sprpta.lk"><label class="form-label"><?=bi('මුරපදය','Password')?></label><input class="form-control form-control-lg mb-4" type="password" name="password" required placeholder="මුරපදය ඇතුළත් කරන්න / Enter your password"><button class="btn btn-maroon btn-lg w-100"><?=bi('ආරක්ෂිතව පිවිසෙන්න','Sign in securely')?> <span>→</span></button></form>
 <div class="login-foot"><?=bi('නිල අභ්‍යන්තර ලිපි හුවමාරු කාර්ය පද්ධතිය','Official internal correspondence workspace')?><br><small><?=bi('දකුණු පළාත් මාර්ග මගී ප්‍රවාහන අධිකාරිය','Southern Provincial Road Passenger Transport Authority')?></small></div></div></div><script src="assets/app.js"></script></body></html>