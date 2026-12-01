const conteudo = document.getElementById("principal");

function Adicionar() {
  let lista = [];

  if (typeof categorias != "undefined") {
    lista = categorias;
  }

  let opcoes = "";

  for (let i = 0; i < lista.length; i++) {
    opcoes += `<option value="${lista[i].id}">${lista[i].nome}</option>`;
  }

  return `
    <div class="card">
        <form action="adicionar-produto.php" method="POST" enctype="multipart/form-data">

            <label>Nome do Produto:</label>
            <input type="text" id="nome" name="nome" placeholder="Ex.: Desktop Gamer Ryzen 7">

            <label>Resumo para a lista</label>
            <input type="text" id="descricao_anuncio" name="descricao_anuncio" maxlength="150" placeholder="Uma frase curta que aparece no card da categoria">

            <label>Descrição</label>
            <textarea id="descricao" name="descricao" rows="5" maxlength="1200" placeholder="Descreva os principais recursos, benefícios e detalhes do produto..."></textarea>

            <label>Preço do Produto:</label>
            <div class="campo-preco">
                <span>R$</span>
                <input type="number" id="preco" name="preco" step="0.01" min="0" placeholder="Ex.: 1999.99">
            </div>

            <label>Especificações</label>
            <textarea id="especificacoes" name="especificacoes" rows="6" placeholder="Digite uma especificação por linha."></textarea>

            <label>Categoria do Produto:</label>
            <select id="categoria" name="categoria">
                <option value="">Selecione uma categoria</option>
                ${opcoes}
            </select>

            <label>Imagem do Produto:</label>
            <label class="baixar" id="baixar" for="imagem">
                <strong>Arraste uma imagem até aqui</strong>
                <span>ou <u>escolha um arquivo</u></span>
                <span class="arquivo" id="nome-arquivo"></span>
                <img id="previa" alt="Pré-visualização da imagem" hidden>
                <small>PNG ou JPG · até 2 MB</small>
            </label>

            <input type="file" id="imagem" name="imagem" accept=".jpg, .jpeg, .png" hidden><br>

            <div class="barra-acoes">
                <a href="index.php#produtos" class="btn-cancelar">Cancelar</a>
                <button type="submit" class="btn-salvar">Salvar produto</button>
            </div>

        </form>
    </div>`;
}

function Alterar() {
  let listaProdutos = [];
  let listaCategorias = [];

  if (typeof produtos != "undefined") {
    listaProdutos = produtos;
  }

  if (typeof categorias != "undefined") {
    listaCategorias = categorias;
  }

  let opcoesProdutos = "";
  let opcoesCategorias = "";

  for (let i = 0; i < listaProdutos.length; i++) {
    opcoesProdutos += `<option value="${listaProdutos[i].id}">${listaProdutos[i].nome}</option>`;
  }

  for (let i = 0; i < listaCategorias.length; i++) {
    opcoesCategorias += `<option value="${listaCategorias[i].id}">${listaCategorias[i].nome}</option>`;
  }

  return `
    <div class="card">

        <label>Escolha o produto:</label>
        <select id="produto-escolhido">
            <option value="">Selecione um produto</option>
            ${opcoesProdutos}
        </select>

        <form id="form-alterar" action="alterar-produto.php" method="POST" enctype="multipart/form-data" hidden>

            <input type="hidden" id="id" name="id">

            <label>Nome do Produto:</label>
            <input type="text" id="nome" name="nome" required>

            <label>Resumo para a lista</label>
            <input type="text" id="descricao_anuncio" name="descricao_anuncio" maxlength="150" placeholder="Uma frase curta que aparece no card da categoria">

            <label>Descrição</label>
            <textarea id="descricao" name="descricao" rows="5" maxlength="1200"></textarea>

            <label>Preço do Produto:</label>
            <div class="campo-preco">
                <span>R$</span>
                <input type="number" id="preco" name="preco" step="0.01" min="0">
            </div>

            <label>Especificações</label>
            <textarea id="especificacoes" name="especificacoes" rows="6" placeholder="Digite uma especificação por linha."></textarea>

            <label>Categoria do Produto:</label>
            <select id="categoria" name="categoria">
                <option value="">Selecione uma categoria</option>
                ${opcoesCategorias}
            </select>

            <label>Imagem do Produto:</label>
            <div class="imagemalt">

                <div class="imagematual">
                    <span class="spanimg">Atual</span>
                    <img id="atimagem" alt="Imagem atual" hidden>
                </div>

                <label class="baixar" id="baixar" for="imagem">
                    <strong>Arraste uma nova imagem até aqui</strong>
                    <span>ou <u>escolha um arquivo</u> (opcional)</span>
                    <span class="arquivo" id="nome-arquivo"></span>
                    <img id="previa" alt="Pré-visualização da nova imagem" hidden>
                    <small>PNG ou JPG · até 2 MB</small>
                </label>

                <input type="file" id="imagem" name="imagem" accept=".jpg, .jpeg, .png" hidden>
            </div>

            <div class="barra-acoes">
                <a href="index.php#produtos" class="btn-cancelar">Cancelar</a>
                <button type="submit" class="btn-salvar">Alterar produto</button>
            </div>

        </form>
    </div>`;
}

function iniciarAlterar() {
  const seletor = document.getElementById("produto-escolhido");
  const form = document.getElementById("form-alterar");
  const inputImg = document.getElementById("imagem");
  const imgAtual = document.getElementById("atimagem");

  if (!seletor || !form) {
    return;
  }

  seletor.value = "";

  seletor.addEventListener("change", function () {
    let produto = null;

    for (let i = 0; i < produtos.length; i++) {
      if (String(produtos[i].id) == seletor.value) {
        produto = produtos[i];
        break;
      }
    }

    if (!produto) {
      form.hidden = true;
      return;
    }

    let partesSpec = produto.especificacoes.split(";");
    let textoSpec = "";

    for (let i = 0; i < partesSpec.length; i++) {
      if (i > 0) {
        textoSpec += "\n";
      }
      textoSpec += partesSpec[i];
    }

    document.getElementById("id").value = produto.id;
    document.getElementById("nome").value = produto.nome;
    document.getElementById("descricao_anuncio").value =
      produto.descricao_anuncio;
    document.getElementById("descricao").value = produto.descriçao;
    document.getElementById("preco").value = produto.preço;
    document.getElementById("especificacoes").value = textoSpec;
    document.getElementById("categoria").value = produto.categoria_id;

    if (produto.imagem) {
      imgAtual.src = produto.imagem;
      imgAtual.hidden = false;
    } else {
      imgAtual.hidden = true;
    }

    inputImg.value = "";
    inputImg.dispatchEvent(new Event("change"));

    form.hidden = false;
  });
}

function Excluir() {
  let listaProdutos = [];

  if (typeof produtos != "undefined") {
    listaProdutos = produtos;
  }

  let opcoesProdutos = "";

  for (let i = 0; i < listaProdutos.length; i++) {
    opcoesProdutos += `<option value="${listaProdutos[i].id}">${listaProdutos[i].nome}</option>`;
  }

  return `
    <div class="card">
        <form id="form-excluir" action="excluir-produto.php" method="POST">

            <label>Escolha o produto para excluir:</label>
            <select id="excluir-produto" name="id" required>
                <option value="">Selecione um produto</option>
                ${opcoesProdutos}
            </select>

            <div class="ficha" id="ficha" hidden>

                <span class="titulo">ID</span>
                <p id="id"></p>

                <span class="titulo">Nome do Produto</span>
                <p id="nome"></p>

                <span class="titulo">Resumo para a lista</span>
                <p id="resumo"></p>

                <span class="titulo">Descrição</span>
                <p id="descricao" class="texto-longo"></p>

                <span class="titulo">Preço do Produto</span>
                <p id="preco"></p>

                <span class="titulo">Especificações</span>
                <ul id="especificacoes"></ul>

                <span class="titulo">Categoria do Produto</span>
                <p id="categoria"></p>

                <span class="titulo">Imagem do Produto</span>
                <div class="ficha-imagem">
                    <img id="img" alt="Imagem do produto" hidden>
                    <p id="semimg" hidden>Sem imagem</p>
                </div>

            </div>

            <div class="barra-acoes">
                <a href="index.php#produtos" class="btn-cancelar">Cancelar</a>
                <button type="submit" class="btn-salvar">Excluir produto</button>
            </div>

        </form>
    </div>`;
}

function iniciarExcluir() {
  const form = document.getElementById("form-excluir");
  const seletor = document.getElementById("excluir-produto");
  const ficha = document.getElementById("ficha");
  const img = document.getElementById("img");
  const semImg = document.getElementById("semimg");

  if (!form || !seletor) {
    return;
  }

  seletor.addEventListener("change", function () {
    let produto = null;

    for (let i = 0; i < produtos.length; i++) {
      if (String(produtos[i].id) == seletor.value) {
        produto = produtos[i];
        break;
      }
    }

    if (!produto) {
      ficha.hidden = true;
      return;
    }

    let categoria = null;

    for (let i = 0; i < categorias.length; i++) {
      if (String(categorias[i].id) == String(produto.categoria_id)) {
        categoria = categorias[i];
        break;
      }
    }

    let valorPreco = 0;

    if (produto.preco !== undefined && produto.preco !== null) {
      valorPreco = produto.preco;
    } else if (produto.preço !== undefined && produto.preço !== null) {
      valorPreco = produto.preço;
    }

    const preco = Number(valorPreco).toFixed(2);

    document.getElementById("id").textContent = produto.id;
    document.getElementById("nome").textContent = produto.nome;
    document.getElementById("resumo").textContent = produto.descricao_anuncio;
    document.getElementById("descricao").textContent = produto.descriçao;
    document.getElementById("preco").textContent = "R$ " + preco;

    let nomeCategoria = "—";

    if (categoria) {
      nomeCategoria = categoria.nome;
    }

    document.getElementById("categoria").textContent = nomeCategoria;

    const lista = document.getElementById("especificacoes");
    lista.innerHTML = "";

    let partes = produto.especificacoes.split(";");
    let specs = [];

    for (let i = 0; i < partes.length; i++) {
      let itemLimpo = partes[i].trim();
      if (itemLimpo !== "") {
        specs.push(itemLimpo);
      }
    }

    if (specs.length == 0) {
      const li = document.createElement("li");
      li.textContent = "—";
      lista.appendChild(li);
    } else {
      for (let i = 0; i < specs.length; i++) {
        const li = document.createElement("li");
        li.textContent = specs[i];
        lista.appendChild(li);
      }
    }

    if (produto.imagem) {
      img.src = produto.imagem;
      img.hidden = false;
      semImg.hidden = true;
    } else {
      img.hidden = true;
      semImg.hidden = false;
    }

    ficha.hidden = false;
  });

  form.addEventListener("submit", function (event) {
    const nome = seletor.options[seletor.selectedIndex].text;

    if (
      !confirm(
        `Tem certeza que deseja excluir "${nome}"? Essa ação não pode ser desfeita.`,
      )
    ) {
      event.preventDefault();
    }
  });
}

function htmlVazio(titulo) {
  return `
    <div class="card">
        <h2>${titulo}</h2>
        <p>Em construção.</p>
    </div>`;
}

const btnAdicionar = document.querySelector(".btn-adicionar");
const btnAlterar = document.querySelector(".btn-alterar");
const btnExcluir = document.querySelector(".btn-excluir");
const btnCategorias = document.querySelector(".btn-categorias");
const btnExcluirCat = document.querySelector(".btn-excluircat");
const btnAlterarCat = document.querySelector(".btn-alterarcat");
const btnListarPed = document.querySelector(".btn-listarped");

const botoes = document.querySelectorAll(".semi-nav button");

function marcarAtivo(botao) {
  for (let i = 0; i < botoes.length; i++) {
    botoes[i].classList.remove("ativo");
  }

  botao.classList.add("ativo");
}

btnAdicionar.addEventListener("click", function () {
  marcarAtivo(btnAdicionar);
  conteudo.innerHTML = Adicionar();
  iniciarimagem();
});

btnAlterar.addEventListener("click", function () {
  marcarAtivo(btnAlterar);
  conteudo.innerHTML = Alterar();
  iniciarAlterar();
  iniciarimagem();
});

btnExcluir.addEventListener("click", function () {
  marcarAtivo(btnExcluir);
  conteudo.innerHTML = Excluir();
  iniciarExcluir();
});

btnCategorias.addEventListener("click", function () {
  marcarAtivo(btnCategorias);
  conteudo.innerHTML = htmlVazio("Adicionar categorias");
});

btnExcluirCat.addEventListener("click", function () {
  marcarAtivo(btnExcluirCat);
  conteudo.innerHTML = htmlVazio("Excluir categorias");
});

btnAlterarCat.addEventListener("click", function () {
  marcarAtivo(btnAlterarCat);
  conteudo.innerHTML = htmlVazio("Alterar categorias");
});

btnListarPed.addEventListener("click", function () {
  marcarAtivo(btnListarPed);
  conteudo.innerHTML = htmlVazio("Listar pedidos");
});

function iniciarimagem() {
  const input = document.getElementById("imagem");
  const area = document.getElementById("baixar");
  const nomeArquivo = document.getElementById("nome-arquivo");
  const previa = document.getElementById("previa");

  if (!input || !area) {
    return;
  }

  const tiposPermitidos = ["image/jpeg", "image/png", "image/webp"];
  const limite = 2 * 1024 * 1024;

  function liberarPrevia() {
    if (previa.src && previa.src.startsWith("blob:")) {
      URL.revokeObjectURL(previa.src);
    }
  }

  function limpar() {
    liberarPrevia();
    input.value = "";
    nomeArquivo.textContent = "";
    previa.removeAttribute("src");
    previa.hidden = true;
    area.classList.remove("com-arquivo");
  }

  function mostrarArquivo() {
    const arquivo = input.files[0];

    if (!arquivo) {
      limpar();
      return;
    }

    if (!tiposPermitidos.includes(arquivo.type)) {
      alert("Use uma imagem PNG ou JPG.");
      limpar();
      return;
    }

    if (arquivo.size > limite) {
      alert("A imagem deve ter até 2 MB.");
      limpar();
      return;
    }

    liberarPrevia();
    nomeArquivo.textContent = arquivo.name;
    previa.src = URL.createObjectURL(arquivo);
    previa.hidden = false;
    area.classList.add("com-arquivo");
  }

  input.addEventListener("change", mostrarArquivo);

  area.addEventListener("dragenter", function (event) {
    event.preventDefault();
    area.classList.add("arrastando");
  });

  area.addEventListener("dragover", function (event) {
    event.preventDefault();
    area.classList.add("arrastando");
  });

  area.addEventListener("dragleave", function (event) {
    event.preventDefault();
    area.classList.remove("arrastando");
  });

  area.addEventListener("drop", function (event) {
    event.preventDefault();
    area.classList.remove("arrastando");

    if (event.dataTransfer.files.length > 0) {
      input.files = event.dataTransfer.files;
      mostrarArquivo();
    }
  });
}
