<?php
include 'layout.php';
include 'conexao.php';
session_start();
if(!isset($_SESSION["usuario_id"])) { exit; }

$id = $_GET['id'];
$sql = "UPDATE tarefas SET status = 'concluida' WHERE id = :id";
$smt = $conexao->prepare($sql);
$smt->bindParam(':id', $id);
$smt->execute();

header("Location: index.php");
exit;
?>