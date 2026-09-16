<?php
session_start();
include "cons.php";
require_once "DLL.php";

$sql_verifica = "SELECT * FROM produtos";
$resultado = banco($server, $user, $password, $db, $sql_verifica);

$produtos = [];
while ($linha = $resultado->fetch_assoc()) {
    $linha['id'] = (int)$linha['id'];
    $linha['preco'] = (float)$linha['preço'];
    $produtos[] = $linha;
}

$sql_verifica = "SELECT * FROM categoria";
$resultado = banco($server, $user, $password, $db, $sql_verifica);


?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blackcore - Tecnologia e Inovação</title>

    <link rel="stylesheet" href="CSS/estilo-index.css">
    <link rel="stylesheet" href="CSS/cookies.css">
    <link rel="stylesheet" href="CSS/popup.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="Imagens/logo.png">
    <script src="Js/carrosel.js" defer></script>
    <script src="Js/casdastro.js" defer></script>
    <script src="Js/pesquisa.js" defer></script>
</head>

<div class="cookie-banner" id="cookieBanner">
    <p>Utilizamos cookies para melhorar sua experiência no site.</p>
    <div class="cookie-botoes">
        <form method="POST" action="cookies.php">
            <button type="submit" name="aceitar">Aceitar</button>
            <button type="submit" name="recusar" class="recusar">Recusar</button>
        </form>
    </div>
</div>

<script>
    function getCookie(name) {
        return document.cookie
            .split('; ')
            .find(row => row.startsWith(name + '='))
            ?.split('=')[1];
    }

    if (getCookie('cookies_Blackcore')) {
        document.getElementById('cookieBanner').style.display = 'none';
    }
</script>

<body>
    <?php
    if (isset($_GET['msg']) && $_GET['msg'] == 'conta_logada') {
        echo '
    <div class="popup-sucesso" id="popupSucesso">
        <span class="icone">&#10004;</span>
        <div class="texto-mensagem">
            <strong>Sucesso!</strong> Sua conta foi iniciada com sucesso.<br>
        </div>
        <span class="fechar" onclick="document.getElementById(\'popupSucesso\').style.display=\'none\';">&times;</span>
    </div>
    <script>
        // remove ?msg da URL
        history.replaceState(null, null, window.location.pathname);

        // Faz o popup sumir automaticamente depois de 5 segundos
        setTimeout(function() {
            var popup = document.getElementById("popupSucesso");
            if (popup) {
                popup.style.opacity = "0";
                setTimeout(function(){ popup.style.display = "none"; }, 500);
            }
        }, 5000);
    </script>
    ';
    }
    ?>
    <?php
    if (isset($_SESSION['comprafeita'])) {
        echo '
    <div class="popup-sucesso" id="popupSucesso">
        <span class="icone">&#10004;</span>
        <div class="texto-mensagem">
            <strong>Sucesso!</strong> Sua compra foi feita com sucesso.<br>
        </div>
        <span class="fechar" onclick="document.getElementById(\'popupSucesso\').style.display=\'none\';">&times;</span>
    </div>
    <script>
        // remove ?msg da URL
        history.replaceState(null, null, window.location.pathname);

        // Faz o popup sumir automaticamente depois de 5 segundos
        setTimeout(function() {
            var popup = document.getElementById("popupSucesso");
            if (popup) {
                popup.style.opacity = "0";
                setTimeout(function(){ popup.style.display = "none"; }, 500);
            }
        }, 5000);
     </script>
    ';
    }
    unset($_SESSION['comprafeita']);
    ?>


    <header>
        <img src="Imagens/logo.png" alt="Logo CoreLab">

        <nav>
            <a href="#produtos">Produtos</a>
            <a href="#precos">Preços</a>
            <a href="#Fale_conosco">Fale Conosco</a>

            <div class="buscar">
                <input id="busca" onkeyup="filtrar()" type="text" placeholder="Buscar...">
                <ul id="listadeprodutos">
                   <script>
                        var produtosBusca = <?php echo json_encode($produtos); ?>;
                    </script>
                </ul>
            </div>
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


    <section class="hero">

        <div class="hero-slide">
            <div class="hero-slide-content">

                <input type="radio" name="bnt-radio" id="radio1">
                <input type="radio" name="bnt-radio" id="radio2">
                <input type="radio" name="bnt-radio" id="radio3">

                <div class="slid-principal" id="slid1">
                    <div class="hero_container">
                        <h1>Blackcore</h1>
                        <p>Tecnologia e desempenho que impulsionam o futuro digital.</p>
                        <button onclick="document.getElementById('produtos').scrollIntoView({behavior: 'smooth'})">
                            Conheça nossos produtos
                        </button>
                    </div>
                </div>

                <div class="slides" id="slid2">
                    <div class="hero-container2">
                        <a href="produto.php">
                        <form method="post" action="id.php">
                            <input type="hidden"  name="id" value="1">
                            <button class="btn-slid">
                            Comprar agora
                            </button>
                        </form>
                        </a>
                    </div>
                </div>
                <div class="slides" id="slid3">
                    
                </div>

                <div class="passar-automatico">
                    <div class="auto-btn1"></div>
                    <div class="auto-btn2"></div>
                    <div class="auto-btn3"></div>
                </div>

                <div class="passar-manual">
                    <label for="radio1" class="manual-btn"></label>
                    <label for="radio2" class="manual-btn"></label>
                    <label for="radio3" class="manual-btn"></label>
                </div>
                <button class=" seta-esquerda" onclick="mudarSlide(-1)"><i class='bx bx-chevron-left'></i></button>
                <button class=" seta-direita" onclick="mudarSlide(1)"> <i class='bx bx-chevron-right'></i></button>
            </div>
        </div>

    </section>

    <section id="produtos" class="produtos">
        <h2>Nossos Produtos</h2>
        <div class="grid-produtos">
            <?php
             while ($linha = $resultado->fetch_assoc()) {
                $linha['id'] = (int)$linha['id'];
                echo "<div class='card'>";
                    echo "<form method='POST' action='id.php'>";
                        echo "<button type='submit'  class=''>";
                        echo "<input type='hidden' name='id' value='" . $linha['id'] . "'>";
                        echo    "<img src='" . $linha['imagem'] . "' alt='" . $linha['nome'] . "'>";
                        echo    "<h3>" . $linha['nome'] . "</h3>";
                        echo "</button>";
                        echo    "<p>" . $linha['descricao'] . "</p>";
                        echo "<input type='hidden' name='tipo' value='categoria'>";
                echo "</form>";
                    echo "</div>";
}
             ?>

        </div>
    </section>

    <section id="precos" class="precos">
        <h2>Preços de alguns dos nossos produtos</h2>
        <table>
            <tr>
                <th>Produto</th>
                <th>Descrição</th>
                <th>Preço (R$)</th>
            </tr>
            <tr>
                <td>Desktop Gamer</td>
                <td>Ryzen 7 / RTX 4060 / 16GB RAM</td>
                <td>7.200</td>
            </tr>
            <tr>
                <td>Monitor AOC Curvo</td>
                <td>27” / 240Hz / 1ms</td>
                <td>900</td>
            </tr>
            <tr>
                <td>Kit Teclado + Mouse</td>
                <td>Mecânico RGB + Mouse 7200 DPI</td>
                <td>510</td>
            </tr>
        </table>
    </section>

    <section id="Fale_conosco" class="contato">
        <h2>Fale Conosco</h2>
        <form  id="form-contato" onsubmit="enviarMensagem(); return false;">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Digite seu email" required>

            <label for="mensagem">Mensagem:</label>
            <textarea id="mensagem" name="mensagem" rows="4" placeholder="Escreva sua mensagem..." required></textarea>

            <button type="submit">Enviar Mensagem</button>
        </form>
    </section>

    <section id="video" class="video-apresentacao">
        <h2>Video sobre nosso principal Desktop!</h2>
        <div class="video-container">
            <iframe width="800" height="450" src="https://www.youtube.com/embed/mIUZZ2TarAI"
                title="Vídeo sobre computadores" allowfullscreen>
            </iframe>
        </div>
    </section>


    <footer>
        <p>© 2026 Blackcore - Tecnologia e Inovação. Todos os direitos reservados.</p>
    </footer>

    <script>
        function enviarMensagem() {
            const nome = document.getElementById("nome").value;
            alert(`Obrigado, ${nome}! Entraremos em contato em breve`);
        }
    </script>
</body>

</html>