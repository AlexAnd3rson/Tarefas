<?php
include 'layout.php';
include 'conexao.php';
session_start();
$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $senha = md5($_POST['senha']);

    $sql = "SELECT * FROM usuarios WHERE usuario = :u AND senha = :s";
    $smt = $conexao->prepare($sql);
    $smt->bindParam(':u', $usuario);
    $smt->bindParam(':s', $senha);
    $smt->execute();

    if ($smt->rowCount() > 0) {
        $dados = $smt->fetch();
        $_SESSION["usuario_id"] = $dados['id'];
        $_SESSION["usuario"] = $dados['usuario'];
        header("Location: index.php");
        exit;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h3 class="text-center">Login</h3>
                        <?php if($erro): ?>
                            <div class="alert alert-danger"><?php echo $erro; ?></div>
                        <?php endif; ?>
                        <form method="post">
                            <div class="mb-3">
                                <label>Usuário:</label>
                                <input type="text" name="usuario" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Senha:</label>
                                <input type="password" name="senha" class="form-control" required>
                            </div>
                            <input type="submit" class="btn btn-primary w-100" value="Logar">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>