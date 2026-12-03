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
                <button type="submit" class="btn-salvar" name="Adicionarproduto">Salvar produto</button>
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

        <form id="form-alterar" action="adicionar-produto.php" method="POST" enctype="multipart/form-data" hidden>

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
                <button type="submit" class="btn-salvar" name="Alterarproduto">Alterar produto</button>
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
                <button type="submit" class="btn-salvar" name="Excluirproduto">Excluir produto</button>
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

function AdicionarCategoria() {
  return `
    <div class="card">
        <form id="form-categoria" action="adicionar-categoria.php" method="POST" enctype="multipart/form-data">

            <label>Nome da Categoria:</label>
            <input type="text" id="nome" name="nome" maxlength="60" placeholder="Ex.: Periféricos">

            <label>Descrição</label>
            <textarea id="descricao" name="descricao" rows="4" maxlength="300" placeholder="Uma frase que aparece no card da categoria..."></textarea>

            <label>Imagem da Categoria:</label>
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
                <button type="submit" class="btn-salvar" name="Adicionarcategoria">Salvar categoria</button>
            </div>

        </form>
    </div>`;
}

function AlterarCategoria() {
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

        <label>Escolha a categoria:</label>
        <select id="categoria-escolhida">
            <option value="">Selecione uma categoria</option>
            ${opcoes}
        </select>

        <form id="form-alterar-categoria" action="alterar-categoria.php" method="POST" enctype="multipart/form-data" hidden>

            <input type="hidden" id="id" name="id">

            <label>Nome da Categoria:</label>
            <input type="text" id="nome" name="nome" maxlength="60" required>

            <label>Descrição</label>
            <textarea id="descricao" name="descricao" rows="4" maxlength="300" required></textarea>

            <label>Imagem da Categoria:</label>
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
                <button type="submit" class="btn-salvar" name="Alterarcategoria">Alterar categoria</button>
            </div>

        </form>
    </div>`;
}

function iniciarAlterarCategoria() {
  const seletor = document.getElementById("categoria-escolhida");
  const form = document.getElementById("form-alterar-categoria");
  const inputImg = document.getElementById("imagem");
  const imgAtual = document.getElementById("atimagem");

  if (!seletor || !form) {
    return;
  }

  seletor.value = "";

  seletor.addEventListener("change", function () {
    let categoria = null;

    for (let i = 0; i < categorias.length; i++) {
      if (String(categorias[i].id) == seletor.value) {
        categoria = categorias[i];
        break;
      }
    }

    if (!categoria) {
      form.hidden = true;
      return;
    }

    document.getElementById("id").value = categoria.id;
    document.getElementById("nome").value = categoria.nome;
    document.getElementById("descricao").value = categoria.descricao;

    if (categoria.imagem) {
      imgAtual.src = categoria.imagem;
      imgAtual.hidden = false;
    } else {
      imgAtual.hidden = true;
    }

    inputImg.value = "";
    inputImg.dispatchEvent(new Event("change"));

    form.hidden = false;
  });
}

function ExcluirCategoria() {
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
        <form id="form-excluir-categoria" action="excluir-categoria.php" method="POST">

            <label>Escolha a categoria para excluir:</label>
            <select id="excluir-categoria" name="id" required>
                <option value="">Selecione uma categoria</option>
                ${opcoes}
            </select>

            <div class="ficha" id="ficha" hidden>

                <span class="titulo">ID</span>
                <p id="id"></p>

                <span class="titulo">Nome da Categoria</span>
                <p id="nome"></p>

                <span class="titulo">Descrição</span>
                <p id="descricao" class="texto-longo"></p>

                <span class="titulo">Produtos nesta categoria</span>
                <p id="qtd-produtos"></p>

                <span class="titulo">Imagem da Categoria</span>
                <div class="ficha-imagem">
                    <img id="img" alt="Imagem da categoria" hidden>
                    <p id="semimg" hidden>Sem imagem</p>
                </div>

            </div>

            <div class="barra-acoes">
                <a href="index.php#produtos" class="btn-cancelar">Cancelar</a>
                <button type="submit" class="btn-salvar" name="Excluircategoria">Excluir categoria</button>
            </div>

        </form>
    </div>`;
}

function iniciarExcluirCategoria() {
  const form = document.getElementById("form-excluir-categoria");
  const seletor = document.getElementById("excluir-categoria");
  const ficha = document.getElementById("ficha");
  const img = document.getElementById("img");
  const semImg = document.getElementById("semimg");

  if (!form || !seletor) {
    return;
  }

  seletor.addEventListener("change", function () {
    let categoria = null;

    for (let i = 0; i < categorias.length; i++) {
      if (String(categorias[i].id) == seletor.value) {
        categoria = categorias[i];
        break;
      }
    }

    if (!categoria) {
      ficha.hidden = true;
      return;
    }

    let quantidade = 0;

    if (typeof produtos != "undefined") {
      for (let i = 0; i < produtos.length; i++) {
        if (String(produtos[i].categoria_id) == String(categoria.id)) {
          quantidade++;
        }
      }
    }

    document.getElementById("id").textContent = categoria.id;
    document.getElementById("nome").textContent = categoria.nome;
    document.getElementById("descricao").textContent = categoria.descricao;
    document.getElementById("qtd-produtos").textContent = quantidade;

    if (categoria.imagem) {
      img.src = categoria.imagem;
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
        `Tem certeza que deseja excluir a categoria "${nome}"? Essa ação não pode ser desfeita.`,
      )
    ) {
      event.preventDefault();
    }
  });
}

function ListarPedidos() {
  let opcoes = "";

  if (typeof usuarios != "undefined") {
    for (let i = 0; i < usuarios.length; i++) {
      opcoes += `<option value="${usuarios[i].id}">${usuarios[i].nome} (${usuarios[i].email})</option>`;
    }
  }

  return `
    <div class="card">

        <label>Filtrar por cliente:</label>
        <select id="filtro-cliente">
            <option value="">Todos os clientes</option>
            ${opcoes}
        </select>

        <table class="tabela-pedidos">
            <thead>
                <tr>
                    <th>Pedido</th>
                    <th>Cliente</th>
                    <th>Data</th>
                    <th>Pagamento</th>
                    <th>Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="corpo-pedidos"></tbody>
        </table>

        <p id="sem-pedidos" hidden>Nenhum pedido encontrado.</p>

        <div class="ficha" id="ficha" hidden>

            <span class="titulo">Pedido</span>
            <p id="ped-id"></p>

            <span class="titulo">Cliente</span>
            <p id="ped-cliente"></p>

            <span class="titulo">Data</span>
            <p id="ped-data"></p>

            <span class="titulo">Forma de pagamento</span>
            <p id="ped-pagamento"></p>

            <span class="titulo">Endereço de entrega</span>
            <p id="ped-endereco"></p>

            <span class="titulo">Itens</span>
            <table class="tabela-pedidos">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Qtd.</th>
                        <th>Preço un.</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody id="ped-itens"></tbody>
            </table>

            <span class="titulo">Total do pedido</span>
            <p id="ped-total"></p>

        </div>

        <div class="barra-acoes">
            <a href="index.php#produtos" class="btn-cancelar">Voltar</a>
        </div>

    </div>`;
}

function iniciarListarPedidos() {
  const corpo = document.getElementById("corpo-pedidos");
  const semPedidos = document.getElementById("sem-pedidos");
  const ficha = document.getElementById("ficha");
  const filtro = document.getElementById("filtro-cliente");

  if (!corpo || !ficha || !filtro) {
    return;
  }

  let lista = [];

  if (typeof pedidos != "undefined") {
    lista = pedidos;
  }

  // ALTERADO: agora devolve nome + email
  function nomeCliente(pedido) {
    if (pedido.email_cliente && pedido.cliente) {
      return pedido.cliente + " (" + pedido.email_cliente + ")";
    }

    if (pedido.email_cliente) {
      return pedido.email_cliente;
    }

    if (pedido.cliente) {
      return pedido.cliente;
    }

    return "Usuário #" + pedido.usuario_id;
  }

  function mostrarPedido(pedido) {
    let endereco = pedido.rua + ", " + pedido.numero;

    if (pedido.complemento) {
      endereco += " (" + pedido.complemento + ")";
    }

    endereco += " - " + pedido.bairro + ", " + pedido.cidade + "/" + pedido.estado;
    endereco += " - CEP " + pedido.cep;

    document.getElementById("ped-id").textContent = "#" + pedido.id;
    document.getElementById("ped-cliente").textContent = nomeCliente(pedido);
    document.getElementById("ped-data").textContent = formatarData(pedido.data_pedido);
    document.getElementById("ped-pagamento").textContent = pedido.forma_pagamento;
    document.getElementById("ped-endereco").textContent = endereco;
    document.getElementById("ped-total").textContent = formatarPreco(totalPedido(pedido.id));

    const corpoItens = document.getElementById("ped-itens");
    corpoItens.innerHTML = "";

    const itens = itensPed(pedido.id);

    for (let i = 0; i < itens.length; i++) {
      const subtotal = Number(itens[i].quantidade) * Number(itens[i].preco_uni);
      const tr = document.createElement("tr");

      let nomeProduto = "Produto #" + itens[i].produto_id;

      if (itens[i].produto) {
        nomeProduto = itens[i].produto;
      }

      tr.appendChild(criarCelula(nomeProduto));
      tr.appendChild(criarCelula(itens[i].quantidade));
      tr.appendChild(criarCelula(formatarPreco(itens[i].preco_uni)));
      tr.appendChild(criarCelula(formatarPreco(subtotal)));
      corpoItens.appendChild(tr);
    }

    ficha.hidden = false;
    ficha.scrollIntoView({ behavior: "smooth" });
  }

  function fazerLista() {
    corpo.innerHTML = "";
    ficha.hidden = true;

    let mostrados = 0;

    for (let i = 0; i < lista.length; i++) {
      const pedido = lista[i];

      if (filtro.value != "" && String(pedido.usuario_id) != filtro.value) {
        continue;
      }

      const tr = document.createElement("tr");

      tr.appendChild(criarCelula("#" + pedido.id));
      tr.appendChild(criarCelula(nomeCliente(pedido)));
      tr.appendChild(criarCelula(formatarData(pedido.data_pedido)));
      tr.appendChild(criarCelula(pedido.forma_pagamento));
      tr.appendChild(criarCelula(formatarPreco(totalPedido(pedido.id))));

      const td = document.createElement("td");
      const botao = document.createElement("button");
      botao.type = "button";
      botao.textContent = "Ver itens";
      botao.addEventListener("click", function () {
        mostrarPedido(pedido);
      });

      td.appendChild(botao);
      tr.appendChild(td);
      corpo.appendChild(tr);
      mostrados++;
    }

    semPedidos.hidden = mostrados > 0;
  }

  filtro.addEventListener("change", fazerLista);
  fazerLista();
}

function formatarData(texto) {
  if (!texto || String(texto).startsWith("0000")) {
    return "—";
  }

  const partes = String(texto).split(" ");
  const data = partes[0].split("-");
  let resultado = data[2] + "/" + data[1] + "/" + data[0];

  if (partes[1]) {
    resultado += " " + partes[1].substring(0, 5);
  }

  return resultado;
}

function formatarPreco(valor) {
  return "R$ " + Number(valor).toFixed(2).replace(".", ",");
}

function itensPed(idPedido) {
  let resultado = [];

  if (typeof itensPedido != "undefined") {
    for (let i = 0; i < itensPedido.length; i++) {
      if (String(itensPedido[i].pedido_id) == String(idPedido)) {
        resultado.push(itensPedido[i]);
      }
    }
  }

  return resultado;
}

function totalPedido(idPedido) {
  const itens = itensPed(idPedido);
  let total = 0;

  for (let i = 0; i < itens.length; i++) {
    total += Number(itens[i].quantidade) * Number(itens[i].preco_uni);
  }

  return total;
}

function criarCelula(texto) {
  const td = document.createElement("td");
  td.textContent = texto;
  return td;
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
  conteudo.innerHTML = AdicionarCategoria();
  iniciarimagem();
});

btnExcluirCat.addEventListener("click", function () {
  marcarAtivo(btnExcluirCat);
  conteudo.innerHTML = ExcluirCategoria();
  iniciarExcluirCategoria();
});

btnAlterarCat.addEventListener("click", function () {
  marcarAtivo(btnAlterarCat);
  conteudo.innerHTML = AlterarCategoria();
  iniciarAlterarCategoria();
  iniciarimagem();
});

btnListarPed.addEventListener("click", function () {
  marcarAtivo(btnListarPed);
  conteudo.innerHTML = ListarPedidos();
  iniciarListarPedidos();
});

function iniciarimagem() {
  const input = document.getElementById("imagem");
  const area = document.getElementById("baixar");
  const nomeArquivo = document.getElementById("nome-arquivo");
  const previa = document.getElementById("previa");

  if (!input || !area) {
    return;
  }

  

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