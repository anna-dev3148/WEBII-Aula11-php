<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
}

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "filmes";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$id_logado = $_SESSION['id_usuario'];
$id_solicitacao = $_POST['id_solicitacao'];
$id_remetente = $_POST['id_remetente'];

$conexao->exec("DELETE FROM pendente WHERE id = $id_solicitacao");
$conexao->exec("INSERT INTO amigos (id_usuario, id_amigo) VALUES ($id_logado, $id_remetente)");
$conexao->exec("INSERT INTO amigos (id_usuario, id_amigo) VALUES ($id_remetente, $id_logado)");

$conexao = null;
header("Location: amigos.php");
?>