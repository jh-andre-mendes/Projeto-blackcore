<?php
session_start();
?>
<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Compra - Mini PC - Blackcore</title>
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
    <h2>Mini PC</h2>

    <section class="produto-detalhes">
      <img src="Imagens/mini pc.jpg" alt="Mini PC" />

      <div class="detalhes">
        <h3>Mini PC Blackcore</h3>
        <p>
          Compacto e eficiente, o <strong>Mini PC Blackcore</strong> com Ryzen
          5 5600GT é ideal para uso doméstico, escritório e tarefas do dia a
          dia com desempenho ágil e confiável.
        </p>
        <ul>
          <li>Processador: Ryzen 5 5600GT</li>
          <li>Memória RAM: 8GB DDR4</li>
          <li>Armazenamento: SSD 256GB</li>
          <li>Placa de Vídeo Integrada</li>
        </ul>

        <p class="preco">Preço: R$ 1.800,00</p>

        <label>Quantidade:</label>
        <input type="number" name="quantidade" id="quantidade" value="1" min="1" />

        <div class="botoes">
          <button class="btn-compra" onclick="comprarAgora()">
            Comprar Agora
          </button>
          <button class="btn-carrinho" onclick="adicionaraocarrinho(9)">
            Adicionar ao Carrinho
          </button>
        </div>
      </div>
    </section>

    <a href="Desktops.html" class="btn-compra">← Voltar para Desktops</a>
  </main>

  <footer>© 2026 Blackcore - Todos os direitos reservados.</footer>
  <script src="Js/carrinho.js"></script>
  <?php if (isset($_SESSION['usuario_email'])): ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(9);
        window.location.href = "carrinho.php";
      }
    </script>
  <?php else: ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(9);
        window.location.href = "login.html";
      }
    </script>
  <?php endif; ?> </div>
</body>

</html>