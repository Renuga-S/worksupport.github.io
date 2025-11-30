<?php
session_start();
require 'includes/db.php';

function sha256($s){ return hash('sha256',$s); }
$err = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if($user && $user['password'] === sha256($password)){
        // set session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name'=> $user['name'],
            'email'=> $user['email'],
            'role'=> $user['role']
        ];
        if($user['role']==='admin') header('Location: /daily-log-system/admin/dashboard.php');
        else header('Location: /daily-log-system/employee/dashboard.php');
        exit;
    } else {
        $err = 'Invalid credentials';
    }
}
?>
<?php $title='Login - Daily Log System'; include 'includes/header.php'; ?>
<div class="center-login">
    <div class="login-box card">
        <h3>Login</h3>
        <?php if($err): ?><div style="color:#b91c1c"><?=htmlspecialchars($err)?></div><?php endif; ?>
        <form method="post">
            <input class="input" type="email" name="email" placeholder="Email" required>
            <input class="input" type="password" name="password" placeholder="Password" required>
            <button class="btn" type="submit">Sign in</button>
        </form>
        <p style="margin-top:10px;font-size:13px;color:#6b7280">Default admin: admin@example.com / admin123</p>
    </div>
</div>
<?php include 'includes/footer.php'; ?>