const busca = document.getElementById("busca");
const categoria = document.getElementById("categoria");
const periodo = document.getElementById("periodo");
const data = document.getElementById("data-pedido");
const lista = document.getElementById("lista");

for (let i = 0; i < CATEGORIAS.length; i++) {
  const opt = document.createElement("option");

  opt.value = CATEGORIAS[i].id;
  opt.textContent = CATEGORIAS[i].nome;

  categoria.appendChild(opt);
}

const MESES = [
  "jan.",
  "fev.",
  "mar.",
  "abr.",
  "mai.",
  "jun.",
  "jul.",
  "ago.",
  "set.",
  "out.",
  "nov.",
  "dez.",
];

function dataValida(texto) {
  if (texto == null || texto == "") {
    return false;
  }

  if (texto.startsWith("0000")) {
    return false;
  }

  return true;
}

function formatarData(texto) {
  if (!dataValida(texto)) {
    return "data não informada";
  }

  const partes = texto.split(" ")[0].split("-");

  const dia = parseInt(partes[2]);
  const mes = parseInt(partes[1]);

  return dia + " de " + MESES[mes - 1];
}

function formatarPreco(valor) {
  return Number(valor).toLocaleString("pt-BR", {
    style: "currency",
    currency: "BRL",
  });
}

function escapeHtml(texto) {
  if (texto == null) {
    texto = "";
  }

  const div = document.createElement("div");
  div.textContent = texto;

  return div.innerHTML;
}

function normalizar(texto) {
  if (texto == null) {
    texto = "";
  }

  return String(texto).toLowerCase();
}

function filtrar() {
  const termo = normalizar(busca.value.trim());
  const dias = Number(periodo.value);

  const limite = new Date();

  limite.setHours(0, 0, 0, 0);
  limite.setDate(limite.getDate() - dias);

  const itens = [];

  for (let i = 0; i < PEDIDOS.length; i++) {
    const pedido = PEDIDOS[i];

    if (termo != "") {
      const produto = normalizar(pedido.produto);
      const numero = String(pedido.pedido_id);

      if (!produto.includes(termo) && !numero.includes(termo)) {
        continue;
      }
    }

    if (categoria.value != "") {
      if (String(pedido.categoria_id) != categoria.value) {
        continue;
      }
    }

    if (data.value != "") {
      if (!dataValida(pedido.data_pedido)) {
        continue;
      }

      if (!pedido.data_pedido.startsWith(data.value)) {
        continue;
      }
    } else if (periodo.value != "") {
      if (!dataValida(pedido.data_pedido)) {
        continue;
      }

      const dataPedido = new Date(pedido.data_pedido.replace(" ", "T"));

      if (dataPedido < limite) {
        continue;
      }
    }

    itens.push(pedido);
  }

  return itens;
}

function renderizar() {
  const itens = filtrar();

  if (itens.length == 0) {
    lista.innerHTML = '<p class="vazio">Nenhum pedido encontrado.</p>';
    return;
  }

  let conteudo = "";

  for (let i = 0; i < itens.length; i++) {
    const pedido = itens[i];

    conteudo += `
            <div class="item-pedido">

                <img src="${escapeHtml(pedido.imagem)}"
                     alt="${escapeHtml(pedido.produto)}">

                <div class="info">

                    <h3>${escapeHtml(pedido.produto)}</h3>

                    <p>
                        Comprado em ${formatarData(pedido.data_pedido)} |
                        ${formatarPreco(pedido.preco)}
        `;

    if (Number(pedido.quantidade) > 1) {
      conteudo += " x " + pedido.quantidade;
    }

    conteudo += `
                    </p>

                    <small>
                        Pedido #${pedido.pedido_id} ·
                        ${escapeHtml(pedido.forma_pagamento)}
                    </small>

                </div>

                <div class="acoes">

                    <a class="btn-link" href="index.php#produtos">
                        Comprar novamente
                    </a>


                </div>

            </div>
        `;
  }

  lista.innerHTML = conteudo;
}

busca.addEventListener("input", renderizar);
categoria.addEventListener("change", renderizar);
periodo.addEventListener("change", renderizar);
data.addEventListener("change", renderizar);

renderizar();
