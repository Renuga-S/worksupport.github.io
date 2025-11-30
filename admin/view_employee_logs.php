<?php
require '../includes/auth.php';
require '../includes/db.php';
if(!is_admin()){ header('Location: /daily-log-system/index.php'); exit; }
$title='View Employee Logs';
include '../includes/header.php';

$date = $_GET['date'] ?? date('Y-m-d');
$employee_id = $_GET['employee_id'] ?? '';

$emps = $pdo->query('SELECT id,name FROM users WHERE role="employee"')->fetchAll();

$times = [];
for($h=9;$h<=17;$h++) $times[] = sprintf('%02d:00-%02d:00',$h,$h+1);

$rows = [];
if($employee_id){
    $stmt = $pdo->prepare('SELECT * FROM tasks WHERE user_id=? AND date=?');
    $stmt->execute([$employee_id,$date]);
    $rows = $stmt->fetchAll();
    $map = [];
    foreach($rows as $r) $map[$r['time_slot']] = $r;
}
?>
<div class="card">
    <h3>View Employee Logs</h3>
    <form method="get">
        <select class="input" name="employee_id" required>
            <option value="">-- select employee --</option>
            <?php foreach($emps as $e): ?>
                <option value="<?=htmlspecialchars($e['id'])?>" <?=($employee_id==$e['id'])?'selected':''?>><?=htmlspecialchars($e['name'])?></option>
            <?php endforeach; ?>
        </select>
        <input class="input" type="date" name="date" value="<?=htmlspecialchars($date)?>">
        <button class="btn" type="submit">Show Logs</button>
        <?php if($employee_id): ?>
            <a class="btn secondary" href="?employee_id=<?=htmlspecialchars($employee_id)?>&date=<?=htmlspecialchars($date)?>&export=csv">Export CSV</a>
        <?php endif; ?>
    </form>
    <?php if($employee_id): ?>
        <h4 style="margin-top:12px">Logs for <?=htmlspecialchars($date)?></h4>
        <table class="table">
            <tr><th>Time slot</th><th>Details</th><th>Last updated</th></tr>
            <?php foreach($times as $t):
                $r = $map[$t] ?? null;
                $missing = !$r || trim($r['task_details'])==='';
            ?>
            <tr style="<?= $missing ? 'background:#ffecec' : '' ?>">
                <td><?=htmlspecialchars($t)?></td>
                <td><?= $r ? nl2br(htmlspecialchars($r['task_details'])) : '<em>-- missing --</em>' ?></td>
                <td><?= $r ? htmlspecialchars($r['updated_at']) : '-' ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>
<?php
// CSV export handling (simple)
if(isset($_GET['export']) && $_GET['export']==='csv' && $employee_id){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="employee_'.$employee_id.'_'.'_'.$date.'.csv"');
    $out = fopen('php://output','w');
    fputcsv($out, ['time_slot','task_details','updated_at']);
    foreach($times as $t){
        $r = $map[$t] ?? null;
        fputcsv($out, [$t, $r['task_details'] ?? '', $r['updated_at'] ?? '']);
    }
    fclose($out);
    exit;
}
include '../includes/footer.php';
?>