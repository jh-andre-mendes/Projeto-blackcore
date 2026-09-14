<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compra - PC Gamer - Blackcore</title>
    <link rel="stylesheet" href="CSS/Estilo-compras.css">
    <link rel="icon" type="image/png" href="Imagens/logo.png">
</head>

<body>

    <header>
        <a href="index.php" class="logo-link">
            <img src="Imagens/logo.png" alt="Logo Blackcore">
        </a>
        <div class="header-right">
            <h1>Blackcore - Compra</h1>
        </div>
    </header>

    <main>
        <h2>Desktop Gamer Ryzen 7</h2>

        <section class="produto-detalhes">
            <img src="Imagens/1.jpg" alt="Desktop Gamer Ryzen 7">

            <div class="detalhes">
                <h3>Desktop Gamer Ryzen 7</h3>
                <p>Com o <strong>Processador Ryzen 7</strong>, 32GB de RAM e uma potente Placa de Vídeo RTX 4060, este
                    desktop é perfeito para quem busca desempenho máximo em jogos de última geração e produtividade.</p>
                <ul>
                    <li>Processador: Ryzen 7</li>
                    <li>Memória RAM: 32GB DDR5</li>
                    <li>Armazenamento: SSD 1TB</li>
                    <li>Placa de Vídeo: RTX 4060</li>
                </ul>

                <input type="hidden" name="produto" value="Desktop Gamer Ryzen 7">
                <input type="hidden" name="preco" value="7200.00">
                <input type="hidden" name="imagem" value="Imagens/pc gamer.jpg">
                <p class="preco">Preço: R$ 7200,00</p>
                <label>Quantidade:</label>
                <input type="number" name="quantidade" id="quantidade" value="1" min="1">

                <div class="botoes">
                    <button class="btn-compra" onclick="comprarAgora()">Comprar Agora</button>

                    <button type="submit" name="acao" value="carrinho" class="btn-carrinho" onclick="adicionaraocarrinho(1)">Adicionar ao carinho</button>
                </div>

            </div>
        </section>

        <a href="Desktops.html" class="btn-compra">← Voltar para Desktops</a>
    </main>

    <footer>
        © 2026 Blackcore - Todos os direitos reservados.
    </footer>
    <script src="Js/carrinho.js"></script>
    <?php if (isset($_SESSION['usuario_email'])): ?>
        <script>
            function comprarAgora() {
                adicionaraocarrinho(1);
                window.location.href = "carrinho.php";
            }
        </script>
    <?php else: ?>
        <script>
            function comprarAgora() {
                adicionaraocarrinho(1);
                window.location.href = "login.html";
            }
        </script>
    <?php endif; ?>
</body>

</html>
```