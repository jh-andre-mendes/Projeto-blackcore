<?php
session_start();
?>
<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Compra - Monitor AOC Gaming Curvo - Blackcore</title>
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
    <h2>Monitor AOC Gaming Curvo</h2>
    <section class="produto-detalhes">
      <img src="Imagens\monitoraocgamer.jpg" alt="Monitor AOC Gaming Curvo" />

      <div class="detalhes">
        <h3>Monitor AOC Gaming Curvo</h3>
        <p>
          Eleve a experiência de jogo com o monitor curvo AOC, desenvolvido
          para proporcionar imersão total e uma performance de ponta. Equipado
          com um ecrã de 27 polegadas Full HD e uma taxa de atualização de 240
          Hz, este monitor oferece um tempo de resposta ultrarrápido de 1 ms e
          suporte para FreeSync, garantindo fluidez máxima e uma vantagem real
          em jogos competitivos.
        </p>
        <ul>
          <li>Resolução:1920x1080p</li>
          <li>Taxa de atualização: 240Hz</li>
          <li>Tempo de resposta: 1ms</li>
          <li>FreeSync</li>
        </ul>

        <p class="preco">Preço: R$ 900,00</p>

        <input
          type="hidden"
          name="produto"
          value="Monitor AOC Gaming Curvo" />
        <input type="hidden" name="preco" value="900.00" />
        <input
          type="hidden"
          name="imagem"
          value="Imagens\monitoraocgamer.jpg" />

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
            onclick="adicionaraocarrinho(7)">
            Adicionar ao carinho
          </button>
        </div>
      </div>
    </section>

    <a href="Monitores.html" class="btn-compra">← Voltar para Monitores</a>
  </main>

  <footer>© 2026 Blackcore - Todos os direitos reservados.</footer>
  <script src="Js/carrinho.js"></script>
  <?php if (isset($_SESSION['usuario_email'])): ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(7);
        window.location.href = "carrinho.php";
      }
    </script>
  <?php else: ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(7);
        window.location.href = "login.html";
      }
    </script>
  <?php endif; ?>
</body>

</html>