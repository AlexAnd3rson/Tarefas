<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>To-Do List - Bootstrap 5</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php if(isset($_SESSION["usuario_id"])): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Tarefas</a>
        <div class="navbar-nav ms-auto">
            <span class="nav-link text-white">Olá, <?php echo $_SESSION["usuario"]; ?></span>
            <a class="nav-link btn btn-danger btn-sm ms-2" href="logout.php">Sair</a>
        </div>
    </div>
</nav>
<?php endif; ?>
<div class="container">