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

  <link
    href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
    rel="stylesheet" />

  <link rel="icon" type="image/png" href="Imagens/logo.png" />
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
    <div class="titulo">
        Adicionar produto
    </div>
    <div class="card">
        
        <form action="adicionar-produto.php" method="POST" enctype="multipart/form-data">
            <label >Nome do Produto:</label>
            <input type="text" id="nome" name="nome" placeholder="Ex.: Desktop Gamer Ryzen 7" >

            <label >Resumo para a lista</label>
            <input type="text" id="descricao_anuncio" name="descricao_anuncio" value="" maxlength="150" placeholder="Uma frase curta que aparece no card da categoria">

            <label >Descrição</label>
            <textarea id="descricao" name="descricao" rows="5" maxlength="1200" placeholder="Descreva os principais recursos, benefícios e detalhes do produto..."></textarea>
            
            <label >Preço do Produto:</label>
            <div class="campo-preco">
                <span>R$</span>
                <input type="number" id="preco" name="preco" step="0.01" placeholder="Ex.: 1999.99" min="0" > 
            </div>
            <label >Especificações</label>
            <textarea id="especificacoes" name="especificacoes" rows="6" placeholder="Digite uma especificação por linha. Exemplo:&#10;Processador: Ryzen 7&#10;Memória RAM: 16 GB DDR5&#10;Armazenamento: SSD 1 TB"></textarea>

            <label >Categoria do Produto:</label>
            <select id="categoria" name="categoria">
                <option value="">Selecione uma categoria</option>
                <?php
                    while ($linha = $resultado->fetch_assoc()) {
                    
                        echo "<option value='$linha[id]'>$linha[nome]</option>";
                    }
                 ?>
          </select>              

            <label>Imagem do Produto:</label><label class="baixar" id="baixar" for="imagem">
            <strong>Arraste uma imagem até aqui</strong>
            <span>ou <u>escolha um arquivo</u></span>
            <span class="arquivo" id="nome-arquivo"></span>
            <img id="previa" alt="Pré-visualização da imagem" hidden>
            <small>PNG, JPG ou WEBP · até 10 MB</small>
            <span class="arquivo" id="nome-arquivo"></span>
            </label>
            <input type="file" id="imagem" name="imagem" accept=".jpg, .jpeg, .png" hidden ><br/>

            <div class="barra-acoes">
                <a href="index.php#produtos" class="btn-cancelar">Cancelar</a>
                <button type="submit" class="btn-salvar"> Salvar produto</button>
            </div>        
        </form>
    </div>
  </main>  


      
  <footer class="rodape">
    <p>© 2026 Blackcore - Tecnologia e Inovação</p>
  </footer>
  <script src="Js/admin.js"></script>
</body>

</html>