<?php
include "cons.php";
require_once "DLL.php";
session_start();
$sql_verefica = "SELECT * FROM usuarios WHERE email = '{$_SESSION['usuario_email']}'";
$resultado = banco($server, $user, $password, $db, $sql_verefica);
$linha = $resultado->fetch_assoc();
$id = $linha['id'];
if($id != 1) {
    header("Location: index.php");
    exit;
}

$sql_verifica = "SELECT nome, id FROM categoria";
$resultado = banco($server, $user, $password, $db, $sql_verifica);

$categorias = [];
while ($linha = $resultado->fetch_assoc()) {
    $categorias[] = $linha;
}

$sql_verefica = "SELECT * FROM produtos";
$resultado = banco($server, $user, $password, $db, $sql_verefica);
$produtos = [];
while ($linha = $resultado->fetch_assoc()) {
    $produtos[] = $linha;
}

?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#090b12">
  <title>Adicionar produto | BlackCore</title>
  <link rel="stylesheet" href="CSS/admin.css">
  <link rel="icon" type="image/png" href="Imagens/logo.png">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
</head>

<body>

  <header>
    <img src="Imagens/logo.png" alt="Logo CoreLab" />

    <nav>
      <a href="index.php#produtos">Produtos</a>
      <a href="index.php#precos">Preços</a>
      <a href="index.php#Fale_conosco">Fale Conosco</a>
      <div class="menu-usuario">
        <a href="carrinho.php">
          <img src="Imagens/carrinho.png" alt="carrinho" class="avatar">
        </a>

        <a href="Area do Cliente.php">
          <img src="Imagens/avatar.png" alt="Área do Cliente" class="avatar">
        </a>

        <a href="logout.php">
          <img src="Imagens/logout.png" alt="Logout" class="avatar">
        </a>
      </div>
    </nav>
  </header>

  <main>
    <div class="semi-nav">
      <button type="button" class="btn-adicionar">Adicionar produto</button>
      <button type="button" class="btn-alterar">Alterar produto</button>
      <button type="button" class="btn-excluir">Excluir produto</button>
      <button type="button" class="btn-categorias">Adicionar categorias</button>
      <button type="button" class="btn-excluircat">Excluir categorias</button>
      <button type="button" class="btn-alterarcat">Alterar categorias</button>
      <button type="button" class="btn-listarped">Listar pedidos</button>
    </div>

    <div id="principal"></div>
  </main>

  <footer class="rodape">
    <p>© 2026 Blackcore - Tecnologia e Inovação</p>
  </footer>

  <script>
    const categorias = <?= json_encode($categorias) ?>;
    const produtos = <?= json_encode($produtos) ?>;
  </script>
  <script src="Js/admin.js"></script>
</body>

</html>