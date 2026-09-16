document.addEventListener('DOMContentLoaded', function () {
    const ul = document.getElementById('listadeprodutos');

    produtosBusca.forEach(function (produto) {
        const li = document.createElement('li');
        li.innerHTML = `
            <form method="POST" action="id.php">
                <input type="hidden" name="id" value="${produto.id}">
                <button type="submit" class="item-busca">
                    <img width="30px" src="${produto.imagem}" alt="Produto">
                    <span class="nome-item" nome="${produto.nome}"  especificacoes="${produto.especificacoes}" preco="${produto.preço}"> ${produto.nome} </span>
                </button>
            </form>
        `;
        ul.appendChild(li);
    });
});

document.addEventListener('click', function(diminuir) {
    const buscar = document.querySelector('.buscar');
    const listadeprodutos = document.getElementById('listadeprodutos');

    if (!buscar.contains(diminuir.target)) {
        if (listadeprodutos) listadeprodutos.style.display = 'none'; 
    }
});

function filtrar() {
    var input,
    filter, 
    ul, 
    li, 
    span,
    i, 
    especificacoes,
    preco,
    nomeOriginal,
    count = 0

    input = document.getElementById('busca');
    ul = document.getElementById('listadeprodutos');

    filter = input.value.toUpperCase();

    li = ul.getElementsByTagName('li');

     if (filter.trim() == "") {
        ul.style.display = "none";
        return;
    }

    for (i = 0; i < li.length; i++) {
        span = li[i].querySelector('.nome-item');
        nomeOriginal = span.getAttribute('nome');
        especificacoes = span.getAttribute('especificacoes');
        preco = span.getAttribute('preco');

        encontrou = 0;

        if (nomeOriginal.toUpperCase().indexOf(filter) > -1) {
            encontrou = 1;
        }
        if (especificacoes.toUpperCase().indexOf(filter) > -1) {
            encontrou = 1;
        }
        if (preco.indexOf(filter) > -1) {
            encontrou = 1;
        }


        if (encontrou) {
            li[i].style.display = "";
            count++;
             if (nomeOriginal.toUpperCase().indexOf(filter) > -1) {
                span.innerHTML = nomeOriginal.replace(new RegExp(filter, 'gi'), (match) => `<strong>${match}</strong>`);
            } else {
                span.innerHTML = nomeOriginal;
            }
        } else {
            li[i].style.display = "none";
            span.innerHTML = nomeOriginal;
        }
    }
    if (count == 0) {
     ul.style.display = "none";
    } else {
        ul.style.display = "block";
    }

}



