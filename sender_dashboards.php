<?php
require_once 'config.php';
require_once 'functions.php';
require_login();

$allPositions=[
    'Chairman',
    'Director General',
    'Director (Operations & Planning)',
    'Director (Admin, Development & Financial)'
];
$directorGeneralPosition='Director General';
$isSender=(user()['role']??'')==='sender';
if($isSender){
    $senderPosition=user()['sender_position']??'';
    if(!in_array($senderPosition,$allPositions,true)){
        http_response_code(403);
        die(bi('ගිණුමට වලංගු යවන්නාගේ තනතුරක් සකසා නැත.','No valid sender position is assigned to this account.'));
    }
    $positions=[$senderPosition];
    $page_title=$senderPosition==='Director General'?'Director General Dashboard':$senderPosition.' Dashboard';
}else{
    $positions=$allPositions;
    $page_title='Sender dashboards';
}
$isDirectorGeneralSender=$isSender && $senderPosition===$directorGeneralPosition;
$canComment=is_admin() || $isDirectorGeneralSender;
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    if(!$canComment){
        http_response_code(403);
        die(bi('අදහස් එක් කිරීමට අවසර නැත.','You are not allowed to comment on these letters.'));
    }
    $letterIdInput=$_POST['letter_id']??null;
    $letterId=is_string($letterIdInput)?filter_var($letterIdInput,FILTER_VALIDATE_INT):false;
    $commentInput=$_POST['comment']??'';
    if(!is_string($commentInput)){
        http_response_code(400);
        die(bi('අදහස වලංගු නොවේ.','Invalid comment.'));
    }
    $comment=trim($commentInput);
    if($letterId===false || $letterId<1){
        http_response_code(400);
        die(bi('වලංගු ලිපියක් තෝරන්න.','Select a valid letter.'));
    }
    if($comment==='' || strlen($comment)>5000){
        flash('danger','Enter a comment of 1 to 5,000 characters.');
        header('Location: sender_dashboards.php');
        exit;
    }
    $letterQuery=$pdo->prepare("SELECT reference_no FROM letters WHERE id=? AND sender_position=?");
    $letterQuery->execute([$letterId,$directorGeneralPosition]);
    $letter=$letterQuery->fetch();
    if(!$letter){
        http_response_code(404);
        die(bi('ලිපිය හමු නොවීය.','Letter not found.'));
    }
    $pdo->beginTransaction();
    try{
        $commentQuery=$pdo->prepare("INSERT INTO letter_history(letter_id,user_id,event_type,note) VALUES(?,?,?,?)");
        $commentQuery->execute([$letterId,user()['id'],'Director General comment',$comment]);
        log_activity($pdo,'Director General letter comment added',$letter['reference_no']);
        $pdo->commit();
    }catch(PDOException $e){
        if($pdo->inTransaction())$pdo->rollBack();
        throw $e;
    }
    flash('success','Comment added.');
    header('Location: sender_dashboards.php');
    exit;
}
$scopeSql='';
$scopeParams=[];
if(!is_admin() && !$isSender){
    $scopeSql=' AND l.department_id=?';
    $scopeParams[]=(user()['department_id']??null);
}

$summaryQuery=$pdo->prepare("SELECT COUNT(*) total,COALESCE(SUM(l.status='Received'),0) received,COALESCE(SUM(l.status IN ('Routed','In Progress')),0) active,COALESCE(SUM(l.status='Pending Reply'),0) awaiting_reply,COALESCE(SUM(l.due_date<CURDATE() AND l.status NOT IN ('Completed','Archived')),0) overdue FROM letters l WHERE l.sender_position=?".$scopeSql);
$dashboards=[];
$letterIds=[];
foreach($positions as $position){
    $params=array_merge([$position],$scopeParams);
    $summaryQuery->execute($params);
    $summary=$summaryQuery->fetch();
    $limit=$position===$directorGeneralPosition?'':' LIMIT 5';
    $recentQuery=$pdo->prepare("SELECT l.id,l.reference_no,l.subject,l.sender_organization,l.recipient_name,l.received_date,l.status FROM letters l WHERE l.sender_position=?".$scopeSql." ORDER BY l.created_at DESC".$limit);
    $recentQuery->execute($params);
    $recent=$recentQuery->fetchAll();
    foreach($recent as $letter)$letterIds[]=(int)$letter['id'];
    $dashboards[]=[
        'position'=>$position,
        'summary'=>$summary,
        'recent'=>$recent
    ];
}
$commentsByLetter=[];
if($letterIds){
    $placeholders=implode(',',array_fill(0,count($letterIds),'?'));
    $commentList=$pdo->prepare("SELECT h.letter_id,h.note,h.created_at,u.full_name FROM letter_history h JOIN users u ON u.id=h.user_id WHERE h.event_type='Director General comment' AND h.letter_id IN ($placeholders) ORDER BY h.created_at");
    $commentList->execute($letterIds);
    foreach($commentList->fetchAll() as $commentRow)$commentsByLetter[$commentRow['letter_id']][]=$commentRow;
}

include 'header.php';
?>
<div class="welcome-row">
    <div>
        <div class="eyebrow text-maroon"><?=e(strtoupper($page_title))?></div>
        <h1><?=e($page_title)?></h1>
        <p class="text-muted mb-0"><?=bi('යවන්නාගේ තනතුර අනුව ලියාපදිංචි කළ ලිපි සහ ඒවායේ ප්‍රගතිය බලන්න.','Review letter volume and status by sender position.')?></p>
    </div>
</div>
<?php foreach($dashboards as $dashboard): $summary=$dashboard['summary']; $isDirectorGeneralDashboard=$dashboard['position']===$directorGeneralPosition; ?>
<section class="panel-card mt-4">
    <div class="panel-heading">
        <div>
            <h3><?=e($dashboard['position'])?></h3>
            <p><?=bi('මෙම තනතුරෙන් ලැබුණු ලිපි','Correspondence received from this position')?></p>
        </div>
        <span class="badge text-bg-light"><?=bi('මුළු ලිපි','Total')?>: <?=$summary['total']?></span>
    </div>
    <div class="row g-3">
        <?php $metrics=[
            ['Received','bi-inbox',$summary['received']],
            ['Routed / in progress','bi-arrow-repeat',$summary['active']],
            ['Pending reply','bi-hourglass-split',$summary['awaiting_reply']],
            ['Overdue','bi-alarm',$summary['overdue']]
        ]; foreach($metrics as [$label,$icon,$value]): ?>
        <div class="col-6 col-xl-3">
            <div class="metric-card">
                <div class="metric-top"><span><?=bi_value($label)?></span><i class="bi <?=$icon?>"></i></div>
                <div class="metric-value"><?=$value?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="table-responsive mt-3">
        <table class="table align-middle mb-0">
            <thead><tr>
                <th><?=bi('යොමු අංකය / මාතෘකාව','Reference / subject')?></th>
                <th><?=bi('ආරම්භක ආයතනය','Originating institution')?></th>
                <th><?=bi('ලබන්නා','Recipient')?></th>
                <th><?=bi('ලැබුණු දිනය','Received')?></th>
                <th><?=bi('තත්ත්වය','Status')?></th>
                <?php if($isDirectorGeneralDashboard): ?><th><?=bi('අදහස්','Comments')?></th><?php endif; ?>
                <?php if($isDirectorGeneralDashboard): ?><th><?=bi('විස්තර','Action')?></th><?php endif; ?>
            </tr></thead>
            <tbody>
            <?php if(!$dashboard['recent']): ?>
                <tr><td colspan="<?=$isDirectorGeneralDashboard?7:5?>" class="empty-state"><?=bi('මෙම තනතුර සඳහා ලිපි නොමැත.','No letters for this position yet.')?></td></tr>
            <?php endif; ?>
            <?php foreach($dashboard['recent'] as $letter): ?>
                <tr>
                    <td><a class="letter-link" href="letter_view.php?id=<?=$letter['id']?>"><?=e($letter['reference_no'])?></a><div class="small text-muted"><?=e($letter['subject'])?></div></td>
                    <td><?=bi_value($letter['sender_organization']??'Not specified')?></td>
                    <td><?=bi_value($letter['recipient_name']?:'Not specified')?></td>
                    <td><?=e($letter['received_date'])?></td>
                    <td><?=status_badge($letter['status'])?></td>
                    <?php if($isDirectorGeneralDashboard): ?>
                    <td>
                        <?php foreach($commentsByLetter[$letter['id']]??[] as $comment): ?>
                            <div class="border-bottom pb-2 mb-2">
                                <b><?=e($comment['full_name'])?></b><small class="d-block text-muted"><?=e($comment['created_at'])?></small>
                                <div><?=nl2br(e($comment['note']))?></div>
                            </div>
                        <?php endforeach; ?>
                        <?php if($canComment): ?>
                            <form method="post" class="mt-2">
                                <?=csrf_field()?>
                                <input type="hidden" name="letter_id" value="<?=$letter['id']?>">
                                <label class="form-label small" for="comment-<?=$letter['id']?>"><?=bi('අදහසක් එක් කරන්න','Add a comment')?></label>
                                <textarea class="form-control form-control-sm mb-2" id="comment-<?=$letter['id']?>" name="comment" rows="2" maxlength="5000" required></textarea>
                                <button class="btn btn-sm btn-outline-primary" type="submit"><?=bi('අදහස යවන්න','Post comment')?></button>
                            </form>
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                    <?php if($isDirectorGeneralDashboard): ?><td><a class="btn btn-sm btn-letter-view" href="letter_view.php?id=<?=$letter['id']?>"><i class="bi bi-eye"></i> <?=bi('ලිපිය බලන්න','View letter')?></a></td><?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endforeach; ?>
<?php include 'footer.php'; ?>
