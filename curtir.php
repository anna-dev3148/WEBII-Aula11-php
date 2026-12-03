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

$id_usuario = $_SESSION['id_usuario'];
$id_filme = $_POST['id_filme'];

$stm = $conexao->prepare("SELECT * FROM curtidas WHERE id_usuario = $id_usuario AND id_filme = $id_filme");
$stm->execute();

if ($stm->fetch(PDO::FETCH_ASSOC)) {
    $conexao->exec("DELETE FROM curtidas WHERE id_usuario = $id_usuario AND id_filme = $id_filme");
} else {
    $conexao->exec("INSERT INTO curtidas (id_usuario, id_filme) VALUES ($id_usuario, $id_filme)");
}

$conexao = null;
header("Location: filmes.php");
?>