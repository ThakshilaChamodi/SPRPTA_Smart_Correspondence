<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function bi(string $sinhala, string $english): string {
    return '<span class="bi-label"><span lang="si">'.e($sinhala).'</span><span class="bi-en" lang="en">'.e($english).'</span></span>';
}
function bi_inline(string $sinhala, string $english): string {
    return '<span class="bi-inline"><span lang="si">'.e($sinhala).'</span><span aria-hidden="true">/</span><span lang="en">'.e($english).'</span></span>';
}
function bi_dictionary(): array {
    return [
        'Received'=>'ලැබුණු','Routed'=>'යොමු කළ','In Progress'=>'ක්‍රියාත්මක වෙමින්','Pending Reply'=>'පිළිතුර අපේක්ෂාවෙන්','Completed'=>'සම්පූර්ණයි','Archived'=>'සංරක්ෂිතයි',
        'Low'=>'අඩු','Normal'=>'සාමාන්‍ය','High'=>'ඉහළ','Urgent'=>'හදිසි',
        'General'=>'සාමාන්‍ය','Request'=>'ඉල්ලීම','Complaint'=>'පැමිණිල්ල','Permit / Licence'=>'බලපත්‍ර','Payment / Finance'=>'ගෙවීම් / මූල්‍ය','Procurement'=>'ප්‍රසම්පාදන','Legal'=>'නීතිමය','Information'=>'තොරතුරු','Other'=>'වෙනත්',
        'Overview'=>'දළ විශ්ලේෂණය','Incoming letters'=>'ලැබුණු ලිපි','Register a letter'=>'ලිපියක් ලියාපදිංචි කරන්න','Reports & analytics'=>'වාර්තා සහ විශ්ලේෂණ','Divisions'=>'අංශ','Staff accounts'=>'කාර්ය මණ්ඩල ගිණුම්','Audit trail'=>'විගණන වාර්තාව','Letter details'=>'ලිපි විස්තර',
        'System Administrator'=>'පද්ධති පරිපාලක','Staff member'=>'කාර්ය මණ්ඩල සාමාජික','Administrator'=>'පරිපාලක','Department head'=>'අංශ ප්‍රධානී','Department Head'=>'අංශ ප්‍රධානී','Officer'=>'නිලධාරී','Customer'=>'පාරිභෝගික','Active'=>'සක්‍රිය','Inactive'=>'අක්‍රිය',
        'Staff & customer accounts'=>'කාර්ය මණ්ඩල සහ පාරිභෝගික ගිණුම්','My correspondence'=>'මගේ ලිපි හුවමාරු','Customer account created'=>'පාරිභෝගික ගිණුම සාදන ලදී',
        'All divisions'=>'සියලු අංශ','All statuses'=>'සියලු තත්ත්වයන්','Unassigned'=>'පවරා නැත','Not assigned'=>'පවරා නැත','Not specified'=>'සඳහන් කර නැත','Not provided'=>'සපයා නැත','Date not set'=>'දිනය සඳහන් කර නැත','Reply record'=>'පිළිතුරු වාර්තාව',
        'Chairman'=>'සභාපති','Director General'=>'මහා পরিচালক','Director Operations & Planning'=>'මෙහෙයුම් හා සැලසුම් අධ්‍යක්ෂ','Director Admin, Development & Finance'=>'පරිපාලන, සංවර්ධන හා මූල්‍ය අධ්‍යක්ෂ',
        'Official Letter'=>'නිල ලිපිය','Email'=>'විද්‍යුත් තැපෑල','Telephone'=>'දුරකථනය',
        'Letter registered'=>'ලිපිය ලියාපදිංචි කළා','Routing / status updated'=>'යොමු කිරීම / තත්ත්වය යාවත්කාලීන කළා','Reply recorded'=>'පිළිතුර සටහන් කළා','Internal note'=>'අභ්‍යන්තර සටහන','Division updated'=>'අංශය යාවත්කාලීන කළා','Staff account created'=>'කාර්ය මණ්ඩල ගිණුම සාදන ලදී','Login'=>'පිවිසීම','Logout'=>'පිටවීම','Letter routing updated'=>'ලිපිය යොමු කිරීම යාවත්කාලීන කළා'
    ];
}
function bi_value(string $english): string {
    $dictionary=bi_dictionary();
    return isset($dictionary[$english])?bi_inline($dictionary[$english],$english):e($english);
}
function bi_option(string $english): string {
    $dictionary=bi_dictionary();
    return e($dictionary[$english]??$english).' / '.e($english);
}
function bi_plain(string $english): string {
    $dictionary=bi_dictionary();
    return ($dictionary[$english]??$english).' / '.$english;
}
function user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!user()) { header('Location: login.php'); exit; }
    if ((user()['role']??'')==='customer' && basename($_SERVER['PHP_SELF'])!=='customer_dashboard.php') {
        header('Location: customer_dashboard.php'); exit;
    }
}
function is_admin(): bool { return user() && user()['role'] === 'admin'; }
function can_manage(): bool { return user() && in_array(user()['role'], ['admin','department_head'], true); }
function flash(string $type, string $message, ?string $sinhala=null): void { $_SESSION['flash'] = ['type'=>$type,'message'=>$message,'message_si'=>$sinhala??$message]; }
function get_flash(): ?array { $f=$_SESSION['flash']??null; unset($_SESSION['flash']); return $f; }
function log_activity(PDO $pdo, string $action, string $details=''): void {
    if (!user()) return;
    $s=$pdo->prepare("INSERT INTO activity_logs(user_id,action,details) VALUES(?,?,?)");
    $s->execute([user()['id'],$action,$details]);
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
