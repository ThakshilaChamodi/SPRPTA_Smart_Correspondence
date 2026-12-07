<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function bi(string $localized, string $english): string {
    return e($english);
}
function bi_inline(string $localized, string $english): string {
    return e($english);
}
function bi_value(string $english): string {
    return e($english);
}
function bi_option(string $english): string {
    return e($english);
}
function bi_plain(string $english): string {
    return $english;
}
function user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!user()) { header('Location: login.php'); exit; }
    $page=basename($_SERVER['PHP_SELF']);
    if ((user()['role']??'')==='customer' && !in_array($page,['customer_dashboard.php','account.php'],true)) {
        header('Location: customer_dashboard.php'); exit;
    }
    if ((user()['role']??'')==='sender' && !in_array($page,['sender_dashboards.php','letter_view.php','account.php'],true)) {
        header('Location: sender_dashboards.php'); exit;
    }
}
function is_admin(): bool { return user() && user()['role'] === 'admin'; }
function can_manage(): bool { return user() && in_array(user()['role'], ['admin','department_head'], true); }
function flash(string $type, string $message, ?string $localizedMessage=null): void { $_SESSION['flash'] = ['type'=>$type,'message'=>$message]; }
function get_flash(): ?array { $f=$_SESSION['flash']??null; unset($_SESSION['flash']); return $f; }
function log_activity(PDO $pdo, string $action, string $details=''): void {
    if (!user()) return;
    try {
        $userId=(int)(user()['id']??0);
        if ($userId <= 0) return;

        $userCheck=$pdo->prepare("SELECT 1 FROM users WHERE id=?");
        $userCheck->execute([$userId]);
        if (!$userCheck->fetchColumn()) return;

        $s=$pdo->prepare("INSERT INTO activity_logs(user_id,action,details) VALUES(?,?,?)");
        $s->execute([$userId,$action,$details]);
    } catch (PDOException $e) {
        error_log('Unable to record activity log: '.$e->getMessage());
    }
}
function departments(PDO $pdo): array { return $pdo->query("SELECT * FROM departments WHERE is_active=1 ORDER BY name")->fetchAll(); }
function status_badge(string $status): string {
    $map=['Received'=>'primary','Routed'=>'info','In Progress'=>'warning','Pending Reply'=>'danger','Completed'=>'success','Archived'=>'secondary'];
    $c=$map[$status]??'secondary'; return '<span class="badge text-bg-'.$c.'">'.bi_value($status).'</span>';
}
function csrf_field(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD']==='POST' && (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf']??'', $_POST['csrf']))) {
        http_response_code(419); die(bi('පෝරමයේ ආරක්ෂක කේතය වලංගු නැත. නැවත උත්සාහ කරන්න.','Invalid form token. Please go back and try again.'));
    }
}
