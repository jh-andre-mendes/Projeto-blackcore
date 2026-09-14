<?php
session_start();
?>
<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Compra - Monitor Acer Nitro - Blackcore</title>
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
    <h2>Monitor AOC Gaming Acer Nitro</h2>
    <section class="produto-detalhes">
      <img
        src="Imagens/monitor acer nitro.jpg"
        alt="Monitor AOC Gaming Curvo" />

      <div class="detalhes">
        <h3>Monitor Gaming Acer Nitro</h3>
        <p>
          O <strong> Gaming Acer Nitro</strong> oferece imagem fluida e cores
          vibrantes com 144 Hz e 1 ms de resposta, ideal para jogos rápidos e
          imersivos. Design moderno e tecnologia AMD FreeSync garantem
          desempenho sem falhas nem rasgos na imagem.
        </p>
        <ul>
          <li>Resolução:1920x1080p</li>
          <li>Taxa de atualização: 180Hz</li>
          <li>Tempo de resposta: 1ms</li>
          <li>FreeSync Premium</li>
        </ul>

        <p class="preco">Preço: R$ 732,00</p>

        <input
          type="hidden"
          name="produto"
          value="Monitor AOC Gaming Acer Nitro" />
        <input type="hidden" name="preco" value="732.00" />
        <input
          type="hidden"
          name="imagem"
          value="Imagens/monitor acer nitro.jpg" />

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
            onclick="adicionaraocarrinho(8)">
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
        adicionaraocarrinho(8);
        window.location.href = "carrinho.php";
      }
    </script>
  <?php else: ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(8);
        window.location.href = "login.html";
      }
    </script>
  <?php endif; ?> </div>
</body>

</html>