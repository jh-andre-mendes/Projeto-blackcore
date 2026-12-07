<?php
include "cons.php";
require_once "DLL.php";

session_start();
if (!isset($_SESSION['usuario_email'])) {
    header("Location: index.php");
    exit;
}
$email = $_SESSION['usuario_email'];
$sql_verefica = "SELECT * FROM categoria";
$resultado  = banco($server, $user, $password, $db, $sql_verefica);
$categorias = [];
while ($linha = $resultado->fetch_assoc()) {
    $categorias[] = $linha;
};

$sql_verifica = "SELECT p.id AS pedido_id, p.data_pedido, p.forma_pagamento,
               pr.id AS produto_id, pr.nome AS produto, pr.imagem, pr.categoria_id,
               i.quantidade, i.`preço_uni` AS preco
        FROM pedidos p
        JOIN usuarios u     ON u.id = p.usuario_id
        JOIN pedido_itens i ON i.pedido_id = p.id
        JOIN produtos pr    ON pr.id = i.produto_id
        WHERE u.email = '$email'
        ORDER BY p.data_pedido DESC, p.id DESC";
$resultado = banco($server, $user, $password, $db, $sql_verifica);

$pedidos = [];
while ($linha = $resultado->fetch_assoc()) {
    $pedidos[] = $linha;
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/Meuspedidos.css">
    <link rel="icon" type="image/png" href="Imagens/logo.png" />

    <title>Meus Pedidos</title>
</head>

<body>
    <header>
        <img src="Imagens/logo.png" alt="Logo CoreLab" />
        <nav>
            <a href="index.php#produtos">Produtos</a>
            <a href="index.php#precos">Preços</a>
            <a href="index.php#Fale_conosco">Fale Conosco</a>
            <?php if (isset($_SESSION['usuario_email'])): ?>
                <div class="menu-usuario">
                    <a href="carrinho.php">
                        <img src="Imagens/carrinho.png" alt="carrinho" class="avatar">
                    </a>

                    <a href="Area do Cliente.php">
                        <img src="Imagens/avatar.png" alt="Área do Cliente" class="avatar">
                    </a>

                    <a href="logout.php">
                        <img src="Imagens/logout.png" alt="Logout" class="avatar">
                    </a>

                </div>
            <?php else: ?>
                <a href="login.html" class="login">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>

        <div class="titulo">
            Meus Pedidos
        </div>
        <div class="semi-nav">
            <div class="buscar">
                <input id="busca" type="text" placeholder="Buscar...">
                <ul id="listadeprodutos">
                    <script>

                    </script>
                </ul>
            </div>
            <select name="categoria" id="categoria">
                <option value="">Todas as categorias</option>
            </select>
            <select name="periodo" id="periodo">
                <option value="">Todos os períodos</option>
                <option value="7">Últimos 7 dias</option>
                <option value="30">Últimos 30 dias</option>
                <option value="90">Últimos 90 dias</option>
            </select>
            <input type="date" id="data-pedido" name="data-pedido">
        </div>
        <div class="card" id="lista"></div>
        </div>
    </main>

    <script>
        const CATEGORIAS = <?= json_encode($categorias) ?>;
        const PEDIDOS = <?= json_encode($pedidos) ?>;
    </script>
    <script src="JS/meuspedidos.js"></script>
</body>


</html>