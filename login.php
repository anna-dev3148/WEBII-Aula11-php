<?php
session_start();

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "filmes";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$email = $_POST['email'];
$senha_cripto = hash("sha256", $_POST['senha']);

$comando = "SELECT id, nome, nascimento FROM usuarios WHERE email = '$email' AND senha = '$senha_cripto'";
$stm = $conexao->prepare($comando);
$stm->execute();

if ($dados = $stm->fetch(PDO::FETCH_ASSOC)) {
    $partes = explode("-", $dados['nascimento']);
    $idade = 2026 - $partes[0];

    $_SESSION['id_usuario'] = $dados['id'];
    $_SESSION['nome'] = $dados['nome'];
    $_SESSION['idade'] = $idade;

    header("Location: filmes.php");
} else {
    echo "E-mail ou senha incorretos!<br><br>";
    echo "<a href='login.html'>Tentar novamente</a>";
}

$conexao = null;
?>