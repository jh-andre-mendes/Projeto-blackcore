<?php
session_start();
?>
<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Compra - Monitor AOC 24B31H</title>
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
    <h2>Monitor AOC 24B31H</h2>
    <section class="produto-detalhes">
      <img src="Imagens/monitor aoc.jpg" alt="Monitor AOC padrao" />

      <div class="detalhes">
        <h3>Monitor AOC 2F4B31H</h3>
        <p>
          O <strong>Monitor AOC 24B31H</strong> oferece excelente qualidade de
          imagem em Full HD, ideal para trabalho, estudo e entretenimento
          diário. Com design fino e bordas reduzidas, proporciona uma
          experiência visual ampla e confortável.
        </p>

        <ul>
          <li>Resolução: 1920x1080p</li>
          <li>Tamanho da tela: 23,8"</li>
          <li>Taxa de atualização: 75Hz</li>
          <li>Tecnologia: AMD FreeSync</li>
          <li>Entradas: HDMI e VGA</li>
        </ul>

        <p class="preco">Preço: R$ 570,00</p>


        <input type="hidden" name="produto" value="Monitor AOC Padrão" />
        <input type="hidden" name="preco" value="570.00" />
        <input type="hidden" name="imagem" value="Imagens\monitor aoc.jpg" />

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
            onclick="adicionaraocarrinho(2)">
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
        adicionaraocarrinho(2);
        window.location.href = "carrinho.php";
      }
    </script>
  <?php else: ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(2);
        window.location.href = "login.html";
      }
    </script>
  <?php endif; ?>
</body>

</html>