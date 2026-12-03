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
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Amigos</title>
</head>
<body>
    <p><a href="filmes.php">Ver Filmes</a> | <a href="novo_filme.php">Cadastrar Filme</a> | <a href="sair.php">Sair</a></p>

    <h2>Solicitações Recebidas</h2>
    <?php
    $stm_pend = $conexao->prepare("SELECT * FROM pendente WHERE id_amigo = $id_logado");
    $stm_pend->execute();

    while ($pend = $stm_pend->fetch(PDO::FETCH_ASSOC)) {
        $id_quem_pediu = $pend['id_usuario'];
        $stm_u = $conexao->prepare("SELECT nome FROM usuarios WHERE id = $id_quem_pediu");
        $stm_u->execute();
        $u = $stm_u->fetch(PDO::FETCH_ASSOC);

        echo "<form action='aprovar_amizade.php' method='POST'>
                " . $u['nome'] . " 
                <input type='hidden' name='id_solicitacao' value='" . $pend['id'] . "'>
                <input type='hidden' name='id_remetente' value='$id_quem_pediu'>
                <input type='submit' value='Aprovar'>
              </form><br>";
    }
    ?>

    <h2>Meus Amigos</h2>
    <?php
    $stm_amg = $conexao->prepare("SELECT * FROM amigos WHERE id_usuario = $id_logado");
    $stm_amg->execute();

    while ($amg = $stm_amg->fetch(PDO::FETCH_ASSOC)) {
        $id_amigo = $amg['id_amigo'];
        $stm_u = $conexao->prepare("SELECT nome FROM usuarios WHERE id = $id_amigo");
        $stm_u->execute();
        $u = $stm_u->fetch(PDO::FETCH_ASSOC);

        echo "<p>" . $u['nome'] . "</p>";
    }
    ?>

    <h2>Outros Usuários</h2>
    <?php
    $stm_todos = $conexao->prepare("SELECT * FROM usuarios WHERE id != $id_logado");
    $stm_todos->execute();

    while ($outro = $stm_todos->fetch(PDO::FETCH_ASSOC)) {
        echo "<form action='solicitar_amizade.php' method='POST'>
                " . $outro['nome'] . " 
                <input type='hidden' name='id_amigo' value='" . $outro['id'] . "'>
                <input type='submit' value='Solicitar Amizade'>
              </form><br>";
    }
    $conexao = null;
    ?>
</body>
</html>