<?php
require '../includes/auth.php';
require '../includes/db.php';
$title='View Daily Log';
include '../includes/header.php';
$uid = $_SESSION['user']['id'];
$date = $_GET['date'] ?? date('Y-m-d');

$times = [];
for($h=9;$h<=17;$h++){
    $times[] = sprintf('%02d:00-%02d:00',$h,$h+1);
}

// fetch tasks
$stmt = $pdo->prepare('SELECT * FROM tasks WHERE user_id=? AND date=?');
$stmt->execute([$uid,$date]);
$rows = $stmt->fetchAll();
$map = [];
foreach($rows as $r) $map[$r['time_slot']] = $r;
?>
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center">
        <h3>Daily Log for <?=htmlspecialchars($date)?></h3>
        <div>
            <input type="date" onchange="location.href='?date='+this.value" value="<?=htmlspecialchars($date)?>">
            <a class="btn" href="add_task.php?date=<?=htmlspecialchars($date)?>">Add / Edit</a>
        </div>
    </div>
    <table class="table">
        <tr><th>Time slot</th><th>Task details</th><th>Last updated</th></tr>
        <?php foreach($times as $t): 
            $r = $map[$t] ?? null;
            $empty = !$r || trim($r['task_details'])==='';
        ?>
        <tr class="<?= $empty ? 'highlight-empty' : '' ?>">
            <td><?=htmlspecialchars($t)?></td>
            <td><?= $empty ? '<em>-- empty --</em>' : nl2br(htmlspecialchars($r['task_details'])) ?></td>
            <td><?= $r ? htmlspecialchars($r['updated_at']) : '-' ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php include '../includes/footer.php'; ?>