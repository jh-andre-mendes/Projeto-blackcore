if (document.readyState == "loading") {
    document.addEventListener("DOMContentLoaded", ready)
} else {
    ready()
}

function ready() {
    renderizarCarrinho()

   
}

function lerCarrinho() {
    return JSON.parse(localStorage.getItem("Blackcore_carrinho") || "[]")
}

function salvarCarrinho(carrinho) {
    localStorage.setItem("Blackcore_carrinho", JSON.stringify(carrinho))
}

function adicionaraocarrinho(idProduto) {
  
    const produto = produtos.find(p => Number(p.id) == Number(idProduto));

    if (!produto) {
        console.warn("Produto id=" + idProduto + " não encontrado no CATALOGO.");
        return;
    }

    const inputQtd = document.getElementById('quantidade');
    const qtd = inputQtd ? (parseInt(inputQtd.value) || 1) : 1;

    const carrinho = lerCarrinho();
    const existente = carrinho.find(i => Number(i.id) === Number(idProduto));
    
    if (existente) {
        existente.quantidade += qtd;
    } else {
        carrinho.push({ id: Number(idProduto), quantidade: qtd });
    }

    salvarCarrinho(carrinho);
    alert(produto.nome + " (x" + qtd + ") adicionado ao carrinho!");
}

function renderizarCarrinho() {
    const tbody = document.querySelector("tbody")
    if (!tbody) return

    const carrinho = lerCarrinho()
    tbody.innerHTML = ""

    if (carrinho.length == 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" style="
                    text-align:center;
                    padding:48px;
                    color:#6B6B6B;
                    font-size:13px;
                    letter-spacing:.08em;
                    text-transform:uppercase;
                ">
                    Seu carrinho está vazio
                </td>
            </tr>`
        updateTotal()
        return
    }

    carrinho.forEach(item => {
        const produto = produtos.find(p => p.id == item.id)
        if (!produto) return

        const subtotal = produto.preco * item.quantidade

        const tr = document.createElement("tr")
        tr.classList.add("cart-product")
        tr.dataset.id = produto.id

        tr.innerHTML = `
            <td>
                <div class="prod">
                    <img src="${produto.imagem}" alt="${(produto.nome)}">
                    <div class="info">
                        <div class="nome cart-prod-title">${(produto.nome)}</div>
                        <div class="categoria">${(produto.categoria)}</div>
                    </div>
                </div>
            </td>
            <td>R$ ${produto.preco.toFixed(2).replace(".", ",")}</td>
            <td>
                <div class="quantidade">
                    <button class="qty-btn btn-menos">-</button>
                    <span>${item.quantidade}</span>
                    <button class="qty-btn btn-mais">+</button>
                </div>
            </td>
            <td>R$ ${subtotal.toFixed(2).replace(".", ",")}</td>
            <td>
                <button class="remover-prod">
                    <i class="bx bx-x"></i>
                </button>
            </td>
        `

        tbody.appendChild(tr)
    })

    vincularBotoes()
    updateTotal()
}

function updateTotal() {
    const carrinho = lerCarrinho()
    let total = 0

    carrinho.forEach(item => {
        const produto = produtos.find(p => (p.id) == (item.id))
        if (produto) total += produto.preco * item.quantidade
    })

    const totalFormatado = "R$ " + total.toFixed(2).replace(".", ",")

    const infoSpans = document.querySelectorAll(".box .info div")
    if (infoSpans[0]) {
        const span = infoSpans[0].querySelector("span:last-child")
        if (span) span.innerText = totalFormatado
    }

    const footerSpan = document.querySelector(".box-footer span:last-child")
    if (footerSpan) footerSpan.innerText = totalFormatado
}

function vincularBotoes() {
    const tbody = document.querySelector("tbody")
    if (!tbody) return

    tbody.querySelectorAll(".btn-mais").forEach(btn => {
        btn.addEventListener("click", () => {
            alterarQuantidade(Number(btn.closest("tr").dataset.id), +1)
        })
    })

    tbody.querySelectorAll(".btn-menos").forEach(btn => {
        btn.addEventListener("click", () => {
            alterarQuantidade(Number(btn.closest("tr").dataset.id), -1)
        })
    })

    tbody.querySelectorAll(".remover-prod").forEach(btn => {
        btn.addEventListener("click", () => {
            removerItem(Number(btn.closest("tr").dataset.id))
        })
    })
}

function alterarQuantidade(id, delta) {
    let carrinho = lerCarrinho()
    const item   = carrinho.find(i => i.id == id)
    if (!item) return

    item.quantidade += delta

    if (item.quantidade <= 0) {
        carrinho = carrinho.filter(i => i.id !== id)
    }

    salvarCarrinho(carrinho)
    renderizarCarrinho()
}

function removerItem(id) {
    salvarCarrinho(lerCarrinho().filter(i => i.id !== id))
    renderizarCarrinho()
}

function escapeHtml(str) {
    const d = document.createElement("div")
    d.appendChild(document.createTextNode(String(str)))
    return d.innerHTML
}

function gerarCodigo() {
    const data = new Date()
    const dataFormatada = data.getFullYear().toString() +
        String(data.getMonth() + 1).padStart(2, '0') +
        String(data.getDate()).padStart(2, '0')
    const aleatorio = Math.floor(Math.random() * 9000) + 1000
    return `PED-${dataFormatada}-${aleatorio}`
}

function abrirModal() {
    const carrinho = lerCarrinho()
    if (carrinho.length == 0) return

    const codigo = gerarCodigo()

    document.getElementById('exibir-codigo').innerText = codigo
    document.getElementById('codigo_pedido').value     = codigo
    document.getElementById('produtos_json').value     = JSON.stringify(carrinho)

    document.getElementById('overlay').classList.add('ativo')

    const btnConfirmar = document.querySelector('.btn-confirmar')
    if (btnConfirmar) {
        btnConfirmar.onclick = function () {
            localStorage.clear('Blackcore_carrinho')
        }
    }
}

function fecharModal() {
    document.getElementById('overlay').classList.remove('ativo')
}

document.getElementById('overlay').addEventListener('click', function (e) {
    if (e.target == this) {
        fecharModal()
    }
})