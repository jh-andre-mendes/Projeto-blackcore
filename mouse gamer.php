<?php
session_start();
?>
<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Compra - Mouse Gamer - Blackcore</title>
  <link rel="stylesheet" href="CSS/Estilo-compras.css" />
  <link rel="icon" type="image/png" href="Imagens/logo.png" />
</head>

<body>
  <header>
    <a href="index.php" class="logo-link">
      <img src="Imagens/logo.png" alt="Logo Blackcore" />
    </a>
    <div class="header-right">
      <h1>Blackcore - Compra</h1>
    </div>
  </header>

  <main>
    <h2>Mouse Gamer</h2>

    <section class="produto-detalhes">
      <img src="Imagens/mouse gamer.jpg" alt="Mouse Gamer" />

      <div class="detalhes">
        <h3>Mouse Gamer 7200 DPI</h3>
        <ul>
          <li>7200 DPI</li>
          <li>RGB</li>
          <li>8 botões</li>
        </ul>

        <p class="preco">Preço: R$ 150,00</p>

        <input type="hidden" name="produto" value="Mouse Gamer" />
        <input type="hidden" name="preco" value="150.00" />
        <input type="hidden" name="imagem" value="Imagens\mouse gamer.jpg" />

        <label>Quantidade:</label>
        <input type="number" name="quantidade" id="quantidade" value="1" min="1" />

        <div class="botoes">
          <button class="btn-compra" onclick="comprarAgora()">
            Comprar Agora
          </button>
          <button
            type="submit"
            name="acao"
            value="carrinho"
            class="btn-carrinho"
            onclick="adicionaraocarrinho(4)">
            Adicionar ao Carrinho
          </button>
        </div>
      </div>
    </section>

    <a href="Perifericos.html" class="btn-compra">← Voltar para Periféricos</a>
  </main>

  <footer>© 2026 Blackcore - Todos os direitos reservados.</footer>
  <script src="Js/carrinho.js"></script>
  <?php if (isset($_SESSION['usuario_email'])): ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(4);
        window.location.href = "carrinho.php";
      }
    </script>
  <?php else: ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(4);
        window.location.href = "login.html";
      }
    </script>
  <?php endif; ?>
</body>

</html>