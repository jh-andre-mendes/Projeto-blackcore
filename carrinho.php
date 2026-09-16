<?php
include "cons.php";
require_once "DLL.php";
session_start();

if (!isset($_SESSION['usuario_email'])) {
  header("Location: index.php");
  exit;
}
  $email_atual = $_SESSION['usuario_email'];
  $sql_verifica = "SELECT * FROM usuarios WHERE email = '$email_atual'";
  $resultado = banco($server, $user, $password, $db, $sql_verifica);
  $linha = $resultado->fetch_assoc();

  $nome = $linha['nome'];
  $cpf = $linha['cpf'];
  $estado = $linha['estado']; 
  $cidade = $linha['cidade'];
  $bairro = $linha['bairro'];
  $rua = $linha['rua'];
  $numero = $linha['numero'];
  $cep = $linha['cep'];

  $sql_verifica = "SELECT * FROM produtos";
  $resultado = banco($server, $user, $password, $db, $sql_verifica);

  $produtos = [];
  while ($linha = $resultado->fetch_assoc()) {
    $categoria_id = $linha['categoria_id'];
    $sql_verifica = "SELECT nome FROM categoria WHERE id = '$categoria_id'";
    $resultadocategoria = banco($server, $user, $password, $db, $sql_verifica);
    $linhacate =$resultadocategoria -> fetch_assoc();

    $linha['categoria'] = $linhacate['nome'];
    $linha['id'] = (int)$linha['id'];
    $linha['preco'] = (float)$linha['preço'];
    $produtos[] = $linha;
  }

?>
<!doctype html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Carrinho - Blackcore</title>

  <link rel="stylesheet" href="CSS/carrinho.css" />
  <link rel="icon" type="image/png" href="Imagens/logo.png">

  <link
    href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
    rel="stylesheet" />
  <script>var produtos = <?php echo json_encode($produtos); ?>;</script>
  <script src="Js/carrinho.js" defer></script>

  <link rel="icon" type="image/png" href="Imagens/logo.png" />
</head>

<body>

  <header>

    <img src="Imagens/logo.png" alt="Logo CoreLab" />

    <nav>
      <a href="index.php#produtos">Produtos</a>
      <a href="index.php#precos">Preços</a>
      <a href="index.php#Fale_conosco">Fale Conosco</a>
      <?php if (isset($_SESSION['usuario_email'])): ?>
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
      <?php else: ?>
        <a href="login.html" class="login">Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <main>

    <div class="titulo">
      Seu Carrinho
    </div>

    <div class="tabela-produtos">

      <section>

        <table>

          <thead>

            <tr>
              <th>Produto</th>
              <th>Preço</th>
              <th>Quantidade</th>
              <th>Total</th>
              <th>--</th>
            </tr>

          </thead>

          <tbody>

            <tr>



            </tr>

          </tbody>

        </table>

      </section>

      <aside>

        <div class="box">

          <div class="topo">
            Resumo da Compra
          </div>

          <div class="info">

            <div>
              <span>Sub-total</span>
              <span>R$ 0</span>
            </div>

            <div>
              <span>Frete</span>
              <span>Gratuito</span>
            </div>

          </div>

          <div class="box-footer">

            <span>Total</span>

            <span>R$ 0</span>

          </div>

          <button class="purchase-button" onclick="abrirModal()">
            Finalizar Compra
          </button>

        </div>

      </aside>

    </div>

    <div id="overlay" class="overlay">
      <div class="modal">
        <h2>Confirmar Pedido</h2>

        <form action="salvarcarrinho.php" method="POST">

          <div class="campo">
            <label>Código do Pedido</label>
            <div id="exibir-codigo">

            </div>
          </div>

          <div class="campo">
            <label>Nome Completo</label>
            <input type="text" name="Nome" placeholder="Nome Completo"
              value="<?php echo $nome; ?>">
          </div>

          <div class="campo">
            <label>CPF</label>
            <input type="text" name="CPF" placeholder="000.000.000-00" maxlength="14"
              value="<?php echo $cpf; ?>">
          </div>

          <div class="linha">
            <div class="campo">
              <label>Estado</label>
              <input type="text" name="estado" placeholder="Estado"
                value="<?php echo $estado; ?>">
            </div>
            <div class="campo">
              <label>Cidade</label>
              <input type="text" name="cidade" placeholder="Cidade"
                value="<?php echo $cidade; ?>">
            </div>
          </div>

          <div class="campo">
            <label>Bairro</label>
            <input type="text" name="bairro" placeholder="Bairro"
              value="<?php echo $bairro; ?>">
          </div>

          <div class="linha linha3">
            <div class="campo rua">
              <label>Rua</label>
              <input type="text" name="rua" placeholder="Rua"
                value="<?php echo $rua; ?>">
            </div>
            <div class="campo numero">
              <label>Número</label>
              <input type="text" name="Numero_da_casa" placeholder="Nº"
                value="<?php echo $numero; ?>">
            </div>
          </div>

          <div class="campo">
            <label>CEP</label>
            <input type="text" name="CEP" placeholder="00000-000" maxlength="9"
              value="<?php echo $cep; ?>">
          </div>

          <div class="campo">
            <label>Método de Pagamento</label>
            <div class="metodos-pagamento">
              <label class="metodo">
                <input type="radio" name="pagamento" value="pix" required>
                <span>PIX</span>
              </label>
              <label class="metodo">
                <input type="radio" name="pagamento" value="cartao">
                <span>Cartão</span>
              </label>
            </div>
          </div>

          <input type="hidden" name="codigo_pedido" id="codigo_pedido">
          <input type="hidden" name="produtos_json" id="produtos_json">

          <div class="modal-footer">
            <button type="button" class="btn-cancelar" onclick="fecharModal()">Cancelar</button>
            <button type="submit" name="confirma_compra" class="btn-confirmar">Confirmar Pedido</button>
          </div>

        </form>
      </div>
    </div>


  </main>

  <footer class="rodape">
    <p>© 2026 Blackcore - Tecnologia e Inovação</p>
  </footer>

</body>

</html>