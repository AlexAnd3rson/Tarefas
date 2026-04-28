<?php 

include 'layout.php'; 
include 'conexao.php';


if(!isset($_SESSION["usuario_id"])) { 
    header("Location: login.php"); 
    exit; 
}


if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $status = $_POST['status'];

    $sql = "UPDATE tarefas SET titulo = :t, descricao = :d, status = :s WHERE id = :id";
    $smt = $conexao->prepare($sql);
    $smt->bindParam(':t', $titulo);
    $smt->bindParam(':d', $descricao);
    $smt->bindParam(':s', $status);
    $smt->bindParam(':id', $id);
    $smt->execute();
    
    header("Location: index.php");
    exit;
}


$smt = $conexao->prepare("SELECT * FROM tarefas WHERE id = :id");
$smt->execute([':id' => $id]);
$t = $smt->fetch();


if (!$t) {
    header("Location: index.php");
    exit;
}
?>

<div class="card col-md-6 mx-auto">
    <div class="card-body">
        <h3 class="card-title">Editar Tarefa</h3>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Título:</label>
                <input type="text" name="titulo" class="form-control" value="<?php echo htmlspecialchars($t['titulo']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Descrição:</label>
                <textarea name="descricao" class="form-control" rows="3"><?php echo htmlspecialchars($t['descricao']); ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Status:</label>
                <select name="status" class="form-select">
                    <option value="pendente" <?php echo $t['status'] == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                    <option value="concluida" <?php echo $t['status'] == 'concluida' ? 'selected' : ''; ?>>Concluída</option>
                </select>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Atualizar Tarefa</button>
                <a href="index.php" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

</div> </body>
</html>