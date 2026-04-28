<?php 
include 'layout.php'; 
include 'conexao.php';

if(!isset($_SESSION["usuario_id"])) { header("Location: login.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];

    $sql = "INSERT INTO tarefas (titulo, descricao) VALUES (:t, :d)";
    $smt = $conexao->prepare($sql);
    $smt->bindParam(':t', $titulo);
    $smt->bindParam(':d', $descricao);
    $smt->execute();
    header("Location: index.php");
}
?>
<div class="card col-md-6 mx-auto">
    <div class="card-body">
        <h3>Nova Tarefa</h3>
        <form method="post">
            <div class="mb-3">
                <label>Título:</label>
                <input type="text" name="titulo" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Descrição:</label>
                <textarea name="descricao" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Salvar</button>
            <a href="index.php" class="btn btn-secondary">Voltar</a>
        </form>
    </div>
</div>