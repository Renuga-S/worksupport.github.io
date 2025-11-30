<?php
session_start();
session_unset();
session_destroy();
header('Location: /daily-log-system/index.php');
exit;
?>