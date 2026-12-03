<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Filme</title>
</head>
<body>
    <p><a href="filmes.php">Ver Filmes</a> | <a href="amigos.php">Amigos</a> | <a href="sair.php">Sair</a></p>
    <h2>Cadastrar Novo Filme</h2>

    <form action="salvar_filme.php" method="POST" enctype="multipart/form-data">
        <label for="">Nome do Filme:</label><br>
        <input type="text" name="nome"><br><br>

        <label for="">Descrição:</label><br>
        <input type="text" name="descricao"><br><br>

        <label for="">Foto (capa):</label><br>
        <input type="file" name="foto"><br><br>

        <label for="">Link:</label><br>
        <input type="text" name="link"><br><br>

        <label for="">Classificação indicativa (digite 0 para Livre):</label><br>
        <input type="number" name="classificacao" min="0"><br><br>

        <label for="">Sua nota (0 a 10):</label><br>
        <input type="text" name="nota_usuario"><br><br>

        <input type="submit" value="Salvar Filme">
    </form>
</body>
</html>