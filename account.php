<?php
require_once 'config.php';
require_once 'functions.php';
require_login();
verify_csrf();
//accont php page 
$page_title='Account settings';
$error='';
$message='';
$accountQuery=$pdo->prepare('SELECT id,username,password_hash FROM users WHERE id=? AND is_active=1');
$accountQuery->execute([user()['id']]);
$account=$accountQuery->fetch();
if (!$account) {
    http_response_code(403);
    die('This account is unavailable.');
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $usernameInput=$_POST['username']??'';
    $currentPassword=$_POST['current_password']??'';
    $newPassword=$_POST['new_password']??'';
    $confirmPassword=$_POST['confirm_password']??'';

    if (!is_string($usernameInput) || !is_string($currentPassword) || !is_string($newPassword) || !is_string($confirmPassword)) {
        $error='Invalid account settings form.';
    } elseif (!preg_match('/\A[A-Za-z0-9._-]{3,32}\z/',trim($usernameInput))) {
        $error='Username must be 3–32 characters using letters, numbers, dots, underscores or hyphens.';
    } elseif ($newPassword!=='' && strlen($newPassword)<8) {
        $error='New password must contain at least 8 characters.';
    } elseif (strlen($newPassword)>72) {
        $error='New password cannot exceed 72 characters.';
    } elseif ($newPassword!==$confirmPassword) {
        $error='New password and confirmation do not match.';
    } elseif (!password_verify($currentPassword,$account['password_hash'])) {
        $error='Current password is incorrect.';
    } else {
        $username=trim($usernameInput);
        $conflict=$pdo->prepare('SELECT id FROM users WHERE id<>? AND (username=? OR email=? OR full_name=?) LIMIT 1');
        $conflict->execute([$account['id'],$username,$username,$username]);
        if ($conflict->fetch()) {
            $error='That username is already in use.';
        } elseif ($username===$account['username'] && $newPassword==='') {
            $error='Enter a new username or password to save changes.';
        } else {
            $passwordHash=$newPassword!==''?password_hash($newPassword,PASSWORD_DEFAULT):$account['password_hash'];
            $update=$pdo->prepare('UPDATE users SET username=?,password_hash=? WHERE id=?');
            $update->execute([$username,$passwordHash,$account['id']]);
            $_SESSION['user']['username']=$username;
            $account['username']=$username;
            $account['password_hash']=$passwordHash;
            log_activity($pdo,'Account credentials updated','Username and/or password changed');
            $message='Account settings saved.';
        }
    }
}

$postedUsername=$_POST['username']??null;
$displayUsername=is_string($postedUsername)?$postedUsername:($account['username']??'');
include 'header.php';
?>
<div class="form-intro">
  <div class="eyebrow text-maroon"><?=bi('ගිණුම් ආරක්ෂාව','ACCOUNT SECURITY')?></div>
  <h1><?=bi('ගිණුම් සැකසුම්','Account settings')?></h1>
  <p class="text-muted"><?=bi('ඔබගේ පරිශීලක නාමය සහ මුරපදය යාවත්කාලීන කරන්න.','Update your username and password.')?></p>
</div>
<div class="row">
  <div class="col-lg-7">
    <div class="panel-card">
      <?php if($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?>
      <?php if($message): ?><div class="alert alert-success"><?=e($message)?></div><?php endif; ?>
      <form method="post" autocomplete="on">
        <?=csrf_field()?>
        <label class="form-label" for="account-username"><?=bi('පරිශීලක නාමය','Username')?></label>
        <input class="form-control mb-3" id="account-username" name="username" value="<?=e($displayUsername)?>" autocomplete="username" minlength="3" maxlength="32" pattern="[A-Za-z0-9._-]{3,32}" required>
        <label class="form-label" for="current-password"><?=bi('වත්මන් මුරපදය','Current password')?></label>
        <input class="form-control mb-3" id="current-password" type="password" name="current_password" autocomplete="current-password" required>
        <label class="form-label" for="new-password"><?=bi('නව මුරපදය (වෙනස් කිරීමට අවශ්‍ය නම් පමණක්)','New password (leave blank to keep current)')?></label>
        <input class="form-control mb-3" id="new-password" type="password" name="new_password" autocomplete="new-password" minlength="8" maxlength="72">
        <label class="form-label" for="confirm-password"><?=bi('නව මුරපදය තහවුරු කරන්න','Confirm new password')?></label>
        <input class="form-control mb-4" id="confirm-password" type="password" name="confirm_password" autocomplete="new-password" maxlength="72">
        <button class="btn btn-maroon" type="submit"><?=bi('සැකසුම් සුරකින්න','Save settings')?></button>
      </form>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
