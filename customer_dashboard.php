<?php
require_once 'config.php';
require_once 'functions.php';
require_login();
if ((user()['role']??'')!=='customer') { header('Location: dashboard.php'); exit; }

$customer=user();
$s=$pdo->prepare("SELECT reference_no,subject,received_date,status,due_date FROM letters WHERE customer_user_id=? ORDER BY created_at DESC");
$s->execute([$customer['id']]);
$letters=$s->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e(bi_plain('My correspondence'))?> | SPRPTA</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/style.css?v=8" rel="stylesheet">
<link href="assets/theme.css?v=7" rel="stylesheet"><link href="assets/scrollbar.css" rel="stylesheet">
</head>
<body>
<main class="container py-4 py-md-5">
  <header class="d-flex justify-content-between align-items-center gap-3 mb-4">
    <a class="side-brand p-0 text-dark" href="customer_dashboard.php">
      <img class="sprpta-logo sprpta-logo-sidebar" src="assets/sprpta-logo.png" alt="SPRPTA">
      <span><b>SPRPTA</b><small class="text-muted"><?=bi('පාරිභෝගික ද්වාරය','Customer portal')?></small></span>
    </a>
    <div class="d-flex gap-2"><a class="btn btn-outline-maroon" href="account.php"><i class="bi bi-person-gear"></i> <?=bi('ගිණුම් සැකසුම්','Account settings')?></a><a class="btn btn-outline-maroon" href="logout.php"><i class="bi bi-box-arrow-left"></i> <?=bi('ඉවත් වන්න','Sign out')?></a></div>
  </header>
  <section class="panel-card">
    <div class="welcome-row">
      <div>
        <div class="eyebrow text-maroon"><?=bi('ආයුබෝවන්','WELCOME')?>, <?=e($customer['full_name'])?></div>
        <h1><?=bi('මගේ ලිපි හුවමාරු','My correspondence')?></h1>
        <p class="text-muted mb-0"><?=bi('ඔබගේ ගිණුමට සම්බන්ධ කර ඇති ලිපිවල තත්ත්වය මෙතැනින් බලන්න.','Track the status of letters linked to your account.')?></p>
      </div>
    </div>
    <div class="table-responsive mt-4">
      <table class="table align-middle">
        <thead><tr>
          <th><?=bi('යොමු අංකය','Reference')?></th>
          <th><?=bi('මාතෘකාව','Subject')?></th>
          <th><?=bi('ලැබුණු දිනය','Received')?></th>
          <th><?=bi('තත්ත්වය','Status')?></th>
          <th><?=bi('අපේක්ෂිත දිනය','Expected date')?></th>
        </tr></thead>
        <tbody>
        <?php if(!$letters): ?><tr><td colspan="5" class="empty-state"><?=bi('ඔබගේ ගිණුමට තවමත් ලිපි සම්බන්ධ කර නැත. අධිකාරිය අමතන්න.','No letters are linked to your account yet. Please contact the Authority.')?></td></tr><?php endif; ?>
        <?php foreach($letters as $letter): ?>
          <tr>
            <td><b><?=e($letter['reference_no'])?></b></td>
            <td><?=e($letter['subject'])?></td>
            <td><?=e($letter['received_date'])?></td>
            <td><?=status_badge($letter['status'])?></td>
            <td><?=e($letter['due_date']??'—')?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
</body>
</html>
