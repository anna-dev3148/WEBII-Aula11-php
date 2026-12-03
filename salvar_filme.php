<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
}

$classificacao = $_POST['classificacao'];

if ($classificacao > $_SESSION['idade']) {
    echo "Você não pode cadastrar um filme com classificação maior que a sua idade (" . $_SESSION['idade'] . " anos)!<br><br>";
    echo "<a href='novo_filme.php'>Voltar</a>";
} else {
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $banco = "filmes";
    $conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

    $id_usuario = $_SESSION['id_usuario'];
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $link = $_POST['link'];
    $nota_usuario = $_POST['nota_usuario'];

    $nome_foto = $_FILES['foto']['name'];
    $destino = "imagens/" . $nome_foto;
    move_uploaded_file($_FILES['foto']['tmp_name'], $destino);

    $comando = "INSERT INTO filmes (id_usuario, nome, descricao, foto, link, classificacao, nota_usuario) 
                VALUES ($id_usuario, '$nome', '$descricao', '$nome_foto', '$link', $classificacao, $nota_usuario)";
    $linhas = $conexao->exec($comando);

    if ($linhas > 0) {
        echo "Filme cadastrado com sucesso!<br><br>";
        echo "<a href='filmes.php'>Ver filmes cadastrados</a>";
    } else {
        echo "Erro ao cadastrar filme!";
    }

    $conexao = null;
}
?>