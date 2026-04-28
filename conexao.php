<?php
$host = "127.0.0.1";
$user = "root";
$porta = "3306";
$password = "ceub123456";
$db = "tarefas";

try {
    $conexao = new PDO('mysql:host='.$host.';port='.$porta.';dbname='.$db, $user, $password);
} catch (PDOException $e) {
    echo "Erro na conexão: " . $e->getMessage();
}
?>