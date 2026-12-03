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
$comando = "SELECT * FROM filmes";
$stm = $conexao->prepare($comando);
$stm->execute();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Filmes Cadastrados</title>
</head>
<body>
    <p>Olá, <?php echo $_SESSION['nome']; ?> (<?php echo $_SESSION['idade']; ?> anos) | <a href="novo_filme.php">Cadastrar Filme</a> | <a href="amigos.php">Amigos</a> | <a href="sair.php">Sair</a></p>
    <h2>Filmes Cadastrados</h2>

    <?php
    while ($filme = $stm->fetch(PDO::FETCH_ASSOC)) {
        $id_filme = $filme['id'];
        $id_dono = $filme['id_usuario'];

        $stm_user = $conexao->prepare("SELECT nome FROM usuarios WHERE id = $id_dono");
        $stm_user->execute();
        $dono = $stm_user->fetch(PDO::FETCH_ASSOC);

        echo "<hr>";
        echo "<h3>" . $filme['nome'] . "</h3>";
        echo "<p>Postado por: " . $dono['nome'] . "</p>";
        echo "<img src='imagens/" . $filme['foto'] . "' width='150'><br>";
        echo "<p>Descrição: " . $filme['descricao'] . "</p>";
        echo "<p>Link: <a href='" . $filme['link'] . "'>" . $filme['link'] . "</a></p>";

        if ($filme['classificacao'] == 0) {
            echo "<p>Classificação: Livre</p>";
        } else {
            echo "<p>Classificação: " . $filme['classificacao'] . " anos</p>";
        }

        echo "<p>Nota do usuário: " . $filme['nota_usuario'] . "</p>";

        $stm_curtidas = $conexao->prepare("SELECT * FROM curtidas WHERE id_filme = $id_filme");
        $stm_curtidas->execute();
        $total_curtidas = 0;
        while ($stm_curtidas->fetch(PDO::FETCH_ASSOC)) {
            $total_curtidas++;
        }

        echo "<p>Curtidas: " . $total_curtidas . "</p>";
        echo "<form action='curtir.php' method='POST'>
                <input type='hidden' name='id_filme' value='$id_filme'>
                <input type='submit' value='Curtir'>
              </form><br>";

        $stm_amigo = $conexao->prepare("SELECT * FROM amigos WHERE id_usuario = $id_logado AND id_amigo = $id_dono");
        $stm_amigo->execute();

        if ($id_logado == $id_dono || $stm_amigo->fetch(PDO::FETCH_ASSOC)) {
            echo "<form action='comentar.php' method='POST'>
                    <input type='hidden' name='id_filme' value='$id_filme'>
                    <input type='text' name='comentario'>
                    <input type='submit' value='Comentar'>
                  </form>";

            echo "<p><b>Comentários:</b></p>";
            $stm_com = $conexao->prepare("SELECT * FROM comentarios WHERE id_filme = $id_filme");
            $stm_com->execute();
            while ($com = $stm_com->fetch(PDO::FETCH_ASSOC)) {
                $id_autor = $com['id_usuario'];
                $stm_autor = $conexao->prepare("SELECT nome FROM usuarios WHERE id = $id_autor");
                $stm_autor->execute();
                $autor = $stm_autor->fetch(PDO::FETCH_ASSOC);

                echo "<p>" . $autor['nome'] . ": " . $com['comentario'] . "</p>";
            }
        } else {
            echo "<p><i>Apenas amigos podem comentar e ver os comentários deste filme.</i></p>";
        }
    }
    $conexao = null;
    ?>
</body>
</html>
