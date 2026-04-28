<?php
include 'layout.php';
$_SESSION = [];
session_destroy();
header("Location: login.php");
exit;
?>