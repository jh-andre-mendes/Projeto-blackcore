<?php
session_start();
?>
<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Compra - Headset Gamer - Blackcore</title>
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
    <h2>Headset Gamer</h2>

    <section class="produto-detalhes">
      <img src="Imagens/headset gamer.jpeg" alt="Headset Gamer" />

      <div class="detalhes">
        <h3>Headset Gamer</h3>
        <ul>
          <li>Som Surround 7.1</li>
          <li>Adaptador 2.4 Ghz</li>
          <li>Bluethoot</li>
        </ul>

        <p class="preco">Preço: R$ 480,00</p>

        <input type="hidden" name="produto" value="Headset Gamer" />
        <input type="hidden" name="preco" value="480.00" />
        <input
          type="hidden"
          name="imagem"
          value="Imagens/headset gamer.jpeg" />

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
            onclick="adicionaraocarrinho(5)">
            Adicionar ao carinho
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
        adicionaraocarrinho(5);
        window.location.href = "carrinho.php";
      }
    </script>
  <?php else: ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(5);
        window.location.href = "login.html";
      }
    </script>
  <?php endif; ?>
</body>

</html>