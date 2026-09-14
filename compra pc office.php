<?php
include "cons.php";
require_once "DLL.php";
session_start();

$sql_verifica = "SELECT * FROM produtos WHERE id = 6";
$resultado = banco($server, $user, $password, $db, $sql_verifica);
$linha = $resultado->fetch_assoc();
$linha['id'] = (int)$linha['id'];
$linha['preco'] = (float)$linha['preço'];
$produtos = [$linha];

?>
<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Compra - PC Office - Blackcore</title>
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
    <h2>PC Office Pro</h2>

    <section class="produto-detalhes">
      <img src="Imagens/6.jpg" alt="Desktop Office" />

      <div class="detalhes">
        <h3>Desktop Office</h3>
        <p>
          Com o <strong>Processador I5 12400F</strong>, 8GB de RAM e uma boa
          Placa de Vídeo RTX 550, este desktop é perfeito para o ambiente de
          trabalho e para aumentar a produtividade.
        </p>
        <ul>
          <li>Processador: Intel i5 12400F</li>
          <li>Memória RAM: 8GB DDR4</li>
          <li>Armazenamento: SSD 512GB</li>
          <li>Placa de Vídeo: RX 550</li>
        </ul>

        <p class="preco">Preço: R$ 3000,00</p>

        <label>Quantidade:</label>
        <input type="number" name="quantidade" id="quantidade" value="1" min="1" />

        <div class="botoes">
          <button class="btn-compra" onclick="comprarAgora()">
            Comprar Agora
          </button>
          <button class="btn-carrinho" onclick="adicionaraocarrinho(6)">
            Adicionar ao carrinho
          </button>
        </div>
      </div>
    </section>

    <a href="Desktops.html" class="btn-compra">← Voltar para Desktops</a>
  </main>

  <footer>© 2026 Blackcore - Todos os direitos reservados.</footer>
  <script>var produtos = <?php echo json_encode($produtos); ?>;</script>
  <script src="Js/carrinho.js"></script>
  <?php if (isset($_SESSION['usuario_email'])): ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(6);
        window.location.href = "carrinho.php";
      }
    </script>
  <?php else: ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(6);
        window.location.href = "login.html";
      }
    </script>
  <?php endif; ?>
</body>

</html>