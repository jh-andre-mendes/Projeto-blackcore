<?php
include "cons.php";
require_once "DLL.php";
session_start();

if (!isset($_SESSION['id'])){
    header("Location: index.php");
}

$id = $_SESSION['id'];

if ($id == 0) {
    header("Location: index.php");
    exit;
}

$sql_produto = "SELECT * FROM produtos WHERE id = $id";
$resultado   = banco($server, $user, $password, $db, $sql_produto);
$linha     = $resultado->fetch_assoc();


$linha['id']    = (int) $linha['id'];
$linha['preco'] = (float) $linha['preço'];

$produtos = [$linha];

$lista_especificaçoes = [];
if (!empty($linha['especificacoes'])) {
    $lista_especificaçoes =  explode(';', trim($linha['especificacoes']));
}
?>
<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo ($linha['nome']); ?> - Blackcore</title>
  <link rel="stylesheet" href="CSS/Estilo-compras.css" />
  <link rel="icon" type="image/png" href="Imagens/logo.png" />
</head>

<body>
  <header>
    <a href="index.php" class="logo-link">
      <img src="Imagens/logo.png" alt="Logo Blackcore" />
    </a>
    <div class="header-right">
      <h2>Blackcore - Compra</h2>
    </div>
  </header>

  <main>
    <h2><?php echo ($linha['nome']); ?></h2>

    <section class="produto-detalhes">
      <img src="<?php echo ($linha['imagem']); ?>"
           alt="<?php echo ($linha['nome']); ?>" />

      <div class="detalhes">
        <h3><?php echo ($linha['nome']); ?></h3>

          <p><?php echo (($linha['descriçao'])); ?></p>

          <ul>
            <?php foreach ($lista_especificaçoes as $especificacao): ?>
              <li><?php echo ($especificacao); ?></li>
            <?php endforeach; ?>
          </ul>

        <h3 class="preco">
          Preço: R$ <?php echo number_format($linha['preco'], 2, ',', '.'); ?>
        </h3>

        <label>Quantidade:</label>
        <input type="number" name="quantidade" id="quantidade" value="1" min="1" />

        <input type="hidden" id="produto-id" value="<?php echo $linha['id']; ?>" />

        <div class="botoes">
          <button class="btn-compra" onclick="comprarAgora()">
            Comprar Agora
          </button>
          <button class="btn-carrinho" onclick="adicionaraocarrinho(<?php echo $linha['id']; ?>)">
            Adicionar ao carrinho
          </button>
        </div>
      </div>
    </section>
    <?php if ($id == 1 || $id == 6 || $id == 9): ?>
      <a href="Desktops.html" class="btn-compra">← Voltar para Desktops</a>
    <?php elseif ($id == 2 || $id == 7 || $id == 8): ?>
      <a href="Monitores.html" class="btn-compra">← Voltar para Monitores</a>
    <?php elseif ($id == 3 || $id == 4 || $id == 5): ?>
      <a href="Perifericos.html" class="btn-compra">← Voltar para Periféricos</a>
    <?php endif; ?>
  </main>

  <footer>© 2026 Blackcore - Todos os direitos reservados.</footer>

  <script>var produtos = <?php echo json_encode($produtos); ?>;</script>
  <script src="Js/carrinho.js"></script>
  <?php if (isset($_SESSION['usuario_email'])): ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(<?php echo $linha['id']; ?>);
        window.location.href = "carrinho.php";
      }
    </script>
  <?php else: ?>
    <script>
      function comprarAgora() {
        adicionaraocarrinho(<?php echo $linha['id']; ?>);
        window.location.href = "login.html";
      }
    </script>
  <?php endif; ?>
</body>

</html>