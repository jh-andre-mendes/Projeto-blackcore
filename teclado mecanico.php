<?php
session_start();
?>
<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Compra - Teclado Mecânico - Blackcore</title>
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
    <h2>Teclado Mecânico</h2>

    <section class="produto-detalhes">
      <img src="Imagens/teclado rgb.jpg" alt="Teclado Mecânico" />

      <div class="detalhes">
        <h3>Teclado RGB</h3>
        <ul>
          <li>Mecânico</li>
          <li>65%</li>
          <li>Garantia extendida</li>
        </ul>

        <p class="preco">Preço: R$ 360,00</p>

        <input type="hidden" name="produto" value="Teclado Mecânico" />
        <input type="hidden" name="preco" value="360.00" />
        <input type="hidden" name="imagem" value="Imagens\teclado rgb.jpg" />

        <label>Quantidade:</label>
        <input type="number" name="quantidade" value="1" min="1" />

        <div class="botoes">
          <button class="btn-compra" onclick="comprarAgora()">
            Comprar Agora
          </button>
          <button
            type="submit"
            name="acao"
            value="carrinho"
            class="btn-carrinho"
            onclick="adicionaraocarrinho(3)">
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
        adicionaraocarrinho(3);
        window.location.href = "carrinho.php";
      }
    </script>
  <?php else: ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(3);
        window.location.href = "login.html";
      }
    </script>
  <?php endif; ?>
</body>

</html>