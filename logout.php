<?php
include 'layout.php';
session_start();
$_SESSION = [];
session_destroy();
header("Location: login.php");
exit;
?>