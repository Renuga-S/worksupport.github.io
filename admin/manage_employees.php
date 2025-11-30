<?php
require '../includes/auth.php';
require '../includes/db.php';
if(!is_admin()){ header('Location: /daily-log-system/index.php'); exit; }
$title='Manage Employees';
include '../includes/header.php';

$act = $_GET['act'] ?? '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if($_POST['action']==='add'){
        $name=$_POST['name']; $email=$_POST['email']; $password=hash('sha256',$_POST['password']);
        $pdo->prepare('INSERT INTO users (name,email,password,role,created_at) VALUES (?,?,?,?,NOW())')->execute([$name,$email,$password,'employee']);
    } elseif($_POST['action']==='edit'){
        $id=intval($_POST['id']); $name=$_POST['name']; $email=$_POST['email'];
        $pdo->prepare('UPDATE users SET name=?,email=? WHERE id=?')->execute([$name,$email,$id]);
    }
    header('Location: manage_employees.php');
    exit;
}
if($act==='delete' && isset($_GET['id'])){
    $pdo->prepare('DELETE FROM users WHERE id=?')->execute([intval($_GET['id'])]);
    header('Location: manage_employees.php');
    exit;
}

$emps = $pdo->query('SELECT * FROM users WHERE role="employee" ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Document</title>
</head>
<body>
    

<div class="card">
    <h3>Manage Employees</h3>
    <div style="margin-top:12px">
        <form method="post" style="margin-bottom:12px">
            <input type="hidden" name="action" value="add">
            <input class="input" name="name" placeholder="Name" required>
            <input class="input" name="email" type="email" placeholder="Email" required>
            <input class="input" name="password" type="password" placeholder="Password" required>
            <button class="btn" type="submit">Add Employee</button>
        </form>
        <table class="table">
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr>
            <?php foreach($emps as $e): ?>
            <tr>
                <td><?=htmlspecialchars($e['id'])?></td>
                <td><?=htmlspecialchars($e['name'])?></td>
                <td><?=htmlspecialchars($e['email'])?></td>
                <td>
                    <a class="btn secondary" href="manage_employees.php?act=edit&id=<?=htmlspecialchars($e['id'])?>">Edit</a>
                    <a class="btn" href="manage_employees.php?act=delete&id=<?=htmlspecialchars($e['id'])?>" onclick="return confirmDelete('Delete employee?')"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>

</body>
</html>