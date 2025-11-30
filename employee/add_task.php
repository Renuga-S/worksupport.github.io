<?php
require '../includes/auth.php';
require '../includes/db.php';
$title='Add / Edit Task';
include '../includes/header.php';

$uid = $_SESSION['user']['id'];
$date = $_POST['date'] ?? ($_GET['date'] ?? date('Y-m-d'));
$time_slot = $_POST['time_slot'] ?? '';
$task_details = $_POST['task_details'] ?? '';
$msg='';

$times = [];
for($h=9;$h<=17;$h++){
    $label = sprintf('%dam-%s', $h, $h+1);
    $times[] = sprintf('%02d:00-%02d:00',$h,$h+1);
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    // prevent editing past dates (optional) - allow only today or future
    if($date < date('Y-m-d')){
        $msg = 'Editing past dates is blocked.';
    } else {
        // check existing
        $stmt = $pdo->prepare('SELECT id FROM tasks WHERE user_id=? AND date=? AND time_slot=?');
        $stmt->execute([$uid,$date,$time_slot]);
        $existing = $stmt->fetch();
        if($existing){
            $pdo->prepare('UPDATE tasks SET task_details=?, updated_at=NOW() WHERE id=?')->execute([$task_details,$existing['id']]);
            $msg = 'Updated.';
        } else {
            $pdo->prepare('INSERT INTO tasks (user_id,date,time_slot,task_details,updated_at) VALUES (?,?,?,?,NOW())')->execute([$uid,$date,$time_slot,$task_details]);
            $msg = 'Saved.';
        }
    }
}
?>
<div class="card">
    <h3>Add / Edit Task</h3>
    <?php if($msg): ?><div style="color:green"><?=htmlspecialchars($msg)?></div><?php endif; ?>
    <form method="post">
        <label>Date</label><br>
        <input class="input" type="date" name="date" value="<?=htmlspecialchars($date)?>" required><br>
        <label>Time slot</label><br>
        <select class="input" name="time_slot" required>
            <?php foreach($times as $t): ?>
                <option value="<?=htmlspecialchars($t)?>" <?=($time_slot==$t)?'selected':''?>><?=htmlspecialchars($t)?></option>
            <?php endforeach; ?>
        </select><br>
        <label>Task Details</label><br>
        <textarea class="input" name="task_details" rows="5"><?=htmlspecialchars($task_details)?></textarea><br>
        <button class="btn" type="submit">Save Task</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>