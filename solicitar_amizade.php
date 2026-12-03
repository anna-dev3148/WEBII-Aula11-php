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
$id_amigo = $_POST['id_amigo'];

$stm1 = $conexao->prepare("SELECT * FROM amigos WHERE id_usuario = $id_usuario AND id_amigo = $id_amigo");
$stm1->execute();

$stm2 = $conexao->prepare("SELECT * FROM pendente WHERE id_usuario = $id_usuario AND id_amigo = $id_amigo");
$stm2->execute();

if (!$stm1->fetch(PDO::FETCH_ASSOC) && !$stm2->fetch(PDO::FETCH_ASSOC)) {
    $conexao->exec("INSERT INTO pendente (id_usuario, id_amigo) VALUES ($id_usuario, $id_amigo)");
}

$conexao = null;
header("Location: amigos.php");
?>