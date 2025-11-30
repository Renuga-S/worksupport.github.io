<?php
require '../includes/auth.php';
require '../includes/db.php';
$title='Employee Dashboard';
include '../includes/header.php';

$uid = $_SESSION['user']['id'];
$today = date('Y-m-d');

// total hours = count distinct time slots today
$stmt = $pdo->prepare('SELECT COUNT(*) as cnt FROM tasks WHERE user_id=? AND date=?');
$stmt->execute([$uid,$today]);
$totalTasksToday = $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) as cnt2 FROM tasks WHERE user_id=? AND date=? AND task_details<>""');
$stmt->execute([$uid,$today]);
$completedToday = $stmt->fetchColumn();
?>
<div class="card">
    <h4>Welcome, <?=htmlspecialchars($_SESSION['user']['name'])?></h4>
    <div class="row" style="margin-top:12px">
        <div class="card" style="flex:1">
            <strong>Total time slots logged today</strong>
            <div style="font-size:28px"><?=htmlspecialchars($totalTasksToday)?></div>
        </div>
        <div class="card" style="flex:1">
            <strong>Tasks completed today</strong>
            <div style="font-size:28px"><?=htmlspecialchars($completedToday)?></div>
        </div>
    </div>
    <div style="margin-top:14px">
        <a class="btn" href="add_task.php">Add Task</a>
        <a class="btn secondary" href="view_log.php">View Daily Log</a>
    </div>
</div>
<?php include '../includes/footer.php'; ?>