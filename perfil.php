<?php

use function PHPSTORM_META\sql_injection_subst;

session_start();
include "cons.php";
require_once "DLL.php";
extract($_POST);

if (!isset($_SESSION['usuario_email'])) {
    header("Location: login.html");
    exit;
}
    $email_atual = $_SESSION['usuario_email'];


if (isset($salvar)) {

    if (!empty(trim($senha))) {
        $consulta = "UPDATE usuarios SET senha = '$senha' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
    }
    if (!empty(trim($email))) {
        $consulta = "UPDATE usuarios SET email = '$email' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
        $_SESSION['usuario_email'] = $email;
        $email_atual = $email;
    }
    if (!empty(trim(mb_strtoupper($estado)))) {
        $consulta = "UPDATE usuarios SET estado = '$estado' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
    }
    if (!empty(trim($cidade))) {
        $consulta = "UPDATE usuarios SET cidade = '$cidade' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
    }
    if (!empty(trim($bairro))) {
        $consulta = "UPDATE usuarios SET bairro = '$bairro' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
    }
    if (!empty(trim($rua))) {
        $consulta = "UPDATE usuarios SET rua = '$rua' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
    }
    if (!empty(trim($numero))) {
        $consulta = "UPDATE usuarios SET numero = '$numero' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
    }
    if (!empty(trim($cep))) {
        $consulta = "UPDATE usuarios SET cep = '$cep' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
    }
    
    $sql_verifica = "SELECT * FROM usuarios WHERE email = '$email_atual'";
    $resultado = banco($server, $user, $password, $db, $sql_verifica);
    $linha = $resultado->fetch_assoc();
    if($linha['email'] != $email_atual or $linha['senha'] != $senha or $linha['estado'] != $estado or $linha['cidade'] != $cidade or $linha['bairro'] != $bairro or $linha['rua'] != $rua or $linha['numero'] != $numero or $linha['cep'] != $cep){
         $msg = "Dados atualizados com sucesso!";
    }
    
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/perfil.css">
    <title>Editar Perfil | Blackcore</title>
</head>

<body>

    <header class="topo">
        <a href="index.php" class="logo-link">
            <img src="Imagens/logo.png" alt="Logo">
        </a>
        <h1>Editar Perfil</h1>
        <a href="Area do Cliente.php" class="btn-sair">Voltar</a>
    </header>

    <main class="container">
        <h2>Meus dados</h2>
        <div class="perfil-grid">
            <div class="card">

                <?php if (isset($msg)): ?>
                    <p class="msg"><?= $msg ?></p>
                <?php endif; ?>

                <form method="POST">

                    <h3>Acesso</h3>
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Novo email">

                    <label>Nova senha</label>
                    <input type="password" name="senha" placeholder="Opcional">

                    <h3>Endereço</h3>
                    <label>Estado</label>
                    <input type="text" name="estado" placeholder="Estado">

                    <label>Cidade</label>
                    <input type="text" name="cidade" placeholder="Cidade">

                    <label>Bairro</label>
                    <input type="text" name="bairro" placeholder="Bairro">

                    <label>Rua</label>
                    <input type="text" name="rua" placeholder="Rua">

                    <label>Número</label>
                    <input type="text" name="numero" placeholder="Nº">

                    <label>CEP</label>
                    <input type="text" name="cep" placeholder="00000-000">

                    <button type="submit" name="salvar">Guardar alterações</button>

                </form>

            </div>
        </div>
    </main>

    <footer class="rodape">
        © 2026 Blackcore - Tecnologia e Inovação
    </footer>

</body>

</html>