<?php
include "cons.php";
require_once "DLL.php";
session_start();

if (!isset($_SESSION['usuario_email'])) {
    header("Location: index.php");
    exit;
}
$email = $_SESSION['usuario_email'];
$sql_verifica = ("SELECT id FROM usuarios WHERE email = '$email'");
$resultado = banco($server, $user, $password, $db, $sql_verifica);
$linha = $resultado->fetch_assoc();
$id_cliente = (int) $linha['id'];

?>


<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área do Cliente | Blackcore</title>

    <link rel="stylesheet" href="CSS/Clientes.css">
    <link rel="icon" type="image/png" href="Imagens/logo.png" />

</head>

<body>

    <header class="topo">
        <a href="index.php" class="logo-link">
            <img src="Imagens/logo.png" alt="Logo Blackcore">
        </a>
        <h1>Blackcore | Área do Cliente</h1>
        <div class="botoes-topo">
            <a href="index.php" class="btn-sair">Voltar</a>
            <a href="logout.php" class="btn-sair">Logout</a>
        </div>
    </header>

    <main class="container">

        <section class="boas-vindas">
            <h2>Bem-vindo(a), <?php if (isset($_SESSION['usuario_nome'])) {
                                    echo $_SESSION['usuario_nome'];
                                } else {
                                    echo 'Cliente';
                                } ?></h2>

            <p>Gerencie suas informações, pedidos e produtos da Blackcore.</p>
        </section>

        <section class="grid">


            <div class="card">
                <h3>Ver produtos</h3>
                <p>Nossos produtos</p>
                <a href="index.php#produtos">Ver produtos</a>
            </div>

            <div class="card">
                <h3>Carrinho</h3>
                <p>Veja e edite seu carrinho.</p>
                <a href="carrinho.php">Ver Carrinho</a>
            </div>

            <div class="card">
                <h3>Perfil</h3>
                <p>Veja e edite suas informações.</p>
                <a href="Perfil.php">Ver Perfil</a>
            </div>

            <div class="card">
                <h3>Meus Pedidos</h3>
                <p>Veja seus pedidos.</p>
                <a href="Meuspedido.php">Ver Pedidos</a>
            </div>


            <?php if ($id_cliente == 1) {
                echo '<div class="card">';
                echo '<h3>Administração</h3>';
                echo '<p>Adicionar produtos e gerenciar o sistema.</p>';
                echo '<a href="admin.php">Acessar Admin</a>';
                echo '</div>';
            }
            ?>

        </section>

    </main>

    <footer class="rodape">
        © 2026 Blackcore - Tecnologia e Inovação
    </footer>

</body>

</html>