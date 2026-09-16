# Blackcore

Loja virtual de informática desenvolvida em **PHP** e **MySQL**, com cadastro/login de cliente, carrinho de compras e catálogo de produtos (desktops, monitores e periféricos).

## Funcionalidades

- Cadastro e login de clientes
- Área do cliente (edição de perfil e endereço)
- Catálogo de produtos por categoria (desktops, monitores, periféricos)
- Carrinho de compras
- Finalização de pedido com escolha de forma de pagamento (PIX ou Cartão)
- Histórico de pedidos salvo no banco de dados

## Tecnologias utilizadas

- PHP
- MySQL
- HTML5 / CSS3
- JavaScript

## Estrutura do projeto

```
├── CSS/                 # Folhas de estilo
├── Imagens/              # Imagens do site e dos produtos
├── Js/                   # Scripts JavaScript (carrinho, carrossel, pesquisa)
├── index.php             # Página inicial
├── login.html / login.php
├── cadastrar.html / cadastro.php / cadastro2.html / cadastro2.php
├── categoria.php         # Listagem de produtos por categoria
├── produtos.php          # Detalhes de um produto
├── carrinho.php          # Carrinho de compras
├── salvarcarrinho.php    # Processa e salva o pedido no banco
├── Area do Cliente.php   # Área logada do cliente
├── perfil.php            # Edição de dados do perfil
├── cons.php               # Configurações de conexão com o banco
├── DLL.php                # Funções de acesso ao banco de dados
└── id.php / logout.php / cookies.php
```

## Autores

- André Jhonatas Silva Mendes
- Ana Luiza Almeida de Souza Araújo
