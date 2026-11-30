<?php
session_start();
include "cons.php";
require_once "DLL.php";

if (!isset($_SESSION['id_categoria'])) {
    header("Location: index.php");
}
$id = $_SESSION['id_categoria'];
if ($id == 0) {
    header("Location: index.php");
    exit;
}


$sql_verifica = "SELECT * FROM categoria where id = '$id'";
$resultado = banco($server, $user, $password, $db, $sql_verifica);
$linha = $resultado->fetch_assoc();
if ($resultado->num_rows <= 0){
    header("Location:index.php");
}
$nomecategoria = $linha['nome'];

$sql_verifica = "SELECT * FROM produtos where categoria_id = '$id'";
$resultado = banco($server, $user, $password, $db, $sql_verifica);

?>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nomecategoria; ?> - Blackcore</title>
    <link rel="icon" type="image/png" href="Imagens/logo.png">
    <link rel="stylesheet" href="CSS/Estilo-Pcs.css">


</head>

<body>
    <header>
        <a href="index.php" class="logo-link">
            <img src="Imagens/logo.png" alt="Logo Blackcore">
        </a>
        <h2>Blackcore - <?php echo $nomecategoria; ?></h2>
    </header>

    <main>
        <h2><?php echo $nomecategoria; ?> em Destaque</h2>

        <section class="produtos">
            <?php
            while ($linha = $resultado->fetch_assoc()) {
                $linha['id'] = (int)$linha['id'];
                    echo "<form method='POST' action='id.php'>";
                        echo "<input type='hidden' name='id' value='" . $linha['id'] . "'>";
                        echo "<button type='submit' class='produto-btn'>";
                            echo "<img src='" . $linha['imagem'] . "' alt='" . $linha['nome'] . "'>";
                            echo "<h3>" . $linha['nome'] . "</h3>";
                            echo "<p>" . $linha['descricao_anuncio'] . "</p>";
                            echo "<div class='produto-footer'>";
                                echo "<div class='preco'>";
                                 echo "<strong>R$ " . number_format($linha['preço'], 2, ',', '.') . "</strong>";
                                echo "</div>";
                            echo "</div>";
                        echo "</button>";
                    echo "</form>";
            }
            ?>
        </section>

        <a href="index.php#produtos" class="voltar">← Voltar para Tela Inicial</a>
    </main>


    <footer>
        © 2026 Blackcore - Todos os direitos reservados.
    </footer>
</body>

</html>