<?php
if(!isset($title)) $title = 'Daily Log System';
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=htmlspecialchars($title)?></title>
<link rel="stylesheet" href="/daily-log-system/assets/css/style.css">
</head>
<body>
<div class="container">
<div class="header">
    <h2><?=htmlspecialchars($title)?></h2>
    <div class="nav">
        <?php if(isset($_SESSION['user'])): ?>
            <span class="badge"><?=htmlspecialchars($_SESSION['user']['name'])?></span>
            <a class="btn secondary" href="/daily-log-system/logout.php">Logout</a>
        <?php endif; ?>
    </div>
</div>
