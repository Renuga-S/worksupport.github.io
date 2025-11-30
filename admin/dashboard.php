<?php
require '../includes/auth.php';
require '../includes/db.php';
if(!is_admin()){ header('Location: /daily-log-system/index.php'); exit; }
$title='Admin Dashboard';
include '../includes/header.php';

$today = date('Y-m-d');
$empCount = $pdo->query('SELECT COUNT(*) FROM users WHERE role="employee"')->fetchColumn();
$tasksToday = $pdo->prepare('SELECT COUNT(*) FROM tasks WHERE date=?');
$tasksToday->execute([$today]);
$tasksCount = $tasksToday->fetchColumn();
?>
<div class="card">
    <h3>Admin Dashboard</h3>
    <div class="row" style="margin-top:12px">
        <div class="card" style="flex:1"><strong>No. of employees</strong><div style="font-size:28px"><?=htmlspecialchars($empCount)?></div></div>
        <div class="card" style="flex:1"><strong>Total tasks logged today</strong><div style="font-size:28px"><?=htmlspecialchars($tasksCount)?></div></div>
    </div>
    <div style="margin-top:12px">
        <form method="get" action="view_employee_logs.php" style="display:flex;gap:8px;align-items:center">
            <input class="input" name="q" placeholder="Search employee name">
            <input class="input" type="date" name="date" value="<?=htmlspecialchars($today)?>">
            <button class="btn" type="submit">View Employee Logs</button>
        </form>
    </div>
    <div style="margin-top:12px">
        <a class="btn" href="manage_employees.php">Manage Employees</a>
    </div>
</div>
<?php include '../includes/footer.php'; ?>