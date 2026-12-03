<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "filmes";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$nome = $_POST['nome'];
$email = $_POST['email'];
$nascimento = $_POST['nascimento'];
$senha_cripto = hash("sha256", $_POST['senha']);

$comando = "INSERT INTO usuarios (nome, email, nascimento, senha) VALUES ('$nome', '$email', '$nascimento', '$senha_cripto')";
$linhas = $conexao->exec($comando);

if ($linhas > 0) {
    echo "Usuário cadastrado com sucesso!<br><br>";
    echo "<a href='login.html'>Ir para o login</a>";
} else {
    echo "Erro ao cadastrar usuário!";
}

$conexao = null;
?>