<?php 
/**
 * Framework utilizado:
 * Bootstrap 5 — https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css
 */
include 'layout.php'; 
include 'conexao.php'; 

if(!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM tarefas";
$smt = $conexao->query($sql);
$tarefas = $smt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Minhas Tarefas</h2>
    <a href="nova.php" class="btn btn-success">Nova Tarefa</a>
</div>

<table class="table table-striped table-bordered bg-white">
    <thead class="table-dark">
        
        <tr>
            <th>Título</th>
            <th>Status</th>
            <th>Data de Criação</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($tarefas as $t): ?>
        <tr>
            <td><?php echo htmlspecialchars($t['titulo']); ?></td>
            <td>
                <?php if($t['status'] == 'pendente'): ?>
                    <span class="badge bg-warning text-dark">Pendente</span>
                <?php else: ?>
                    <span class="badge bg-success">Concluída</span>
                <?php endif; ?>
            </td>
            <td><?php echo date('d/m/Y H:i', strtotime($t['data_criacao'])); ?></td>
            <td>
                <a href="editar.php?id=<?php echo $t['id']; ?>" class="btn btn-primary btn-sm">Editar</a>
                <a href="concluir.php?id=<?php echo $t['id']; ?>" class="btn btn-success btn-sm">Concluir</a>
                <a href="excluir.php?id=<?php echo $t['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div></body></html>