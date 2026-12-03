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
$comentario = $_POST['comentario'];

$comando = "INSERT INTO comentarios (id_usuario, id_filme, comentario) VALUES ($id_usuario, $id_filme, '$comentario')";
$conexao->exec($comando);

$conexao = null;
header("Location: filmes.php");
?>