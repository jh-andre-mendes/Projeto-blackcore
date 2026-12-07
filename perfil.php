<?php

session_start();
include "cons.php";
require_once "DLL.php";
extract($_POST);

if (!isset($_SESSION['usuario_email'])) {
    header("Location: login.html");
    exit;
}
$nome = $_SESSION['usuario_nome'];

$email_atual = $_SESSION['usuario_email'];
$sql_verifica = "SELECT * FROM usuarios WHERE  email = '$email_atual'";
$resultado = banco($server, $user, $password, $db, $sql_verifica);
$linha = $resultado->fetch_assoc();
$senha_atual = $linha['senha'];


if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {

    $arquivo = $_FILES['imagem'];

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('Falha no upload. Código: " . $arquivo['error'] . "'); window.history.back();</script>";
        exit;
    }

    $limite = 2 * 1024 * 1024;

    if ($arquivo['size'] <= 0 || $arquivo['size'] > $limite) {
        echo "<script>alert('A imagem deve ter até 2 MiB.'); window.history.back();</script>";
        exit;
    }

    $tipos = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
    ];

    $info = finfo_open(FILEINFO_MIME_TYPE);

    if ($info === false) {
        echo "<script>alert('A verificação de arquivo falhou.'); window.history.back();</script>";
        exit;
    }

    $mime = finfo_file($info, $arquivo['tmp_name']);
    finfo_close($info);

    if ($mime === false || !isset($tipos[$mime])) {
        echo "<script>alert('Formato inválido: use JPG ou PNG.'); window.history.back();</script>";
        exit;
    }

    $pasta = __DIR__ . '/Imagens/';

    if (!is_dir($pasta)) {
        if (!mkdir($pasta, 0755, true)) {
            echo "<script>alert('Não foi possível criar a pasta de perfis.'); window.history.back();</script>";
            exit;
        }
    }

    $origem = $arquivo['tmp_name'];

    $nome_arquivo = 'perfil_' . md5($email_atual . time()) . '.' . $tipos[$mime];
    $destino = $pasta . $nome_arquivo;

    if (!move_uploaded_file($origem, $destino)) {
        echo "<script>alert('Não foi possível salvar a imagem.'); window.history.back();</script>";
        exit;
    }

    $consulta = "UPDATE usuarios SET foto_perfil = '$nome_arquivo' WHERE email = '$email_atual'";
    banco($server, $user, $password, $db, $consulta);

    header("Location: Perfil.php");
    exit;
}

$sql_verifica = "SELECT * FROM usuarios WHERE email = '$email_atual'";
$resultado = banco($server, $user, $password, $db, $sql_verifica);
$linha = $resultado->fetch_assoc();
$senha_atual = $linha['senha'];

$foto = null;
if (!empty($linha['foto_perfil'])) {
    $arq = basename(str_replace('\\', '/', $linha['foto_perfil']));
    if (is_file(__DIR__ . '/Imagens/' . $arq)) {
        $foto = 'Imagens/' . $arq;
    }
}


if (isset($salvar)) {

    $x = 0;

    if (!empty(trim($senha)) and $senha_atual != $senha and $senha == $confirmar_senha) {
        $consulta = "UPDATE usuarios SET senha = '$senha' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
        $x = 1;
    } elseif (!empty(trim($senha)) and $senha_atual != $senha and $senha != $confirmar_senha) {
        $msg = "As senhas não coincidem!";
    } elseif (!empty(trim($senha)) and $senha_atual == $senha) {
        $msg = "A nova senha não pode ser igual a senha atual!";
    }
    if (!empty(trim($email)) and $email != $email_atual) {
        $consulta = "UPDATE usuarios SET email = '$email' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
        $_SESSION['usuario_email'] = $email;
        $email_atual = $email;
        $x = 1;
    }
    if (!empty(trim(mb_strtoupper($estado)))) {
        $consulta = "UPDATE usuarios SET estado = '$estado' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
        $x = 1;
    }
    if (!empty(trim($cidade))) {
        $consulta = "UPDATE usuarios SET cidade = '$cidade' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
        $x = 1;
    }
    if (!empty(trim($bairro))) {
        $consulta = "UPDATE usuarios SET bairro = '$bairro' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
        $x = 1;
    }
    if (!empty(trim($rua))) {
        $consulta = "UPDATE usuarios SET rua = '$rua' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
        $x = 1;
    }
    if (!empty(trim($numero))) {
        $consulta = "UPDATE usuarios SET numero = '$numero' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
        $x = 1;
    }
    if (!empty(trim($cep))) {
        $consulta = "UPDATE usuarios SET cep = '$cep' WHERE email = '$email_atual'";
        banco($server, $user, $password, $db, $consulta);
        $x = 1;
    }

    if ($x == 1) {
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
    <script src="Js/casdastro.js" defer></script>
    <link rel="icon" type="image/png" href="Imagens/logo.png">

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
        <div class="perfil-usuario">
            <aside class="perfil-container">
                <div class="usuario-card">
                    <form method="POST" enctype="multipart/form-data" id="form-foto">
                        <label class="avatar <?= $foto ? '' : 'sem-foto' ?>" for="input-foto" title="Alterar foto">
                            <?php if ($foto): ?>
                                <img src="<?= ($foto) ?>" alt="Foto de perfil">
                            <?php else: ?>
                                <img src="Imagens/avatar.png" alt="Sem foto de perfil">
                            <?php endif; ?>
                            <span class="avatar-camera">📷</span>
                        </label>
                        <input type="file" name="imagem" id="input-foto"
                            accept="image/png,image/jpeg" hidden
                            onchange="this.form.submit()">
                    </form>
                    <p>Adicione uma imagem a seu perfil</p>
                    <strong><?= ($nome) ?></strong>
                </div>
                <div class="menu-lateral">
                    <a href="#" class="ativo">👤 Dados pessoais</a>
                    <a href="Area do Cliente.php">↩ Voltar</a>
                    <a href="logout.php" id="sair">Sair da conta</a>

                </div>
            </aside>

            <section class="perfil-conteudo">
                <h2>Dados pessoais</h2>
                <p class="subtitulo">Mantenha seus dados atualizados para receber suas compras corretamente.</p>

                <?php if (isset($msg)): ?>
                    <p class="msg"><?= $msg ?></p>
                <?php endif; ?>

                <form method="POST">
                    <h3>Acesso</h3>
                    <div class="form-grid">
                        <div class="nome-campo">
                            <label>Nome</label>
                            <input type="text" name="nome" <?php echo 'value="' . $linha['nome'] . '"'; ?> placeholder="Nome" readonly>
                        </div>
                        <div class="campo">
                            <label>Email</label>
                            <input type="email" name="email" <?php echo 'value="' . $email_atual . '"'; ?> placeholder="Novo email">
                        </div>
                        <div class="campo">
                            <label>Nova senha</label>
                            <input type="password" name="senha" placeholder="Opcional">
                        </div>
                        <div class="cpf-campo">
                            <label>Cpf</label>
                            <input type="text" name="cpf" <?php echo 'value="' . $linha['cpf'] . '"'; ?> placeholder="Cpf" disabled>
                        </div>
                        <div class="campo">
                            <label>Confirmar senha</label>
                            <input type="password" name="confirmar_senha" placeholder="Confirme a nova senha">
                        </div>
                    </div>

                    <h3>Endereço</h3>
                    <div class="form-grid">
                        <div class="campo">
                            <label>Estado</label>
                            <input type="text" name="estado" <?php echo 'value="' . $linha['estado'] . '"'; ?> placeholder="Estado">
                        </div>
                        <div class="campo">
                            <label>Cidade</label>
                            <input type="text" name="cidade" <?php echo 'value="' . $linha['cidade'] . '"'; ?> placeholder="Cidade">
                        </div>
                        <div class="campo">
                            <label>Bairro</label>
                            <input type="text" name="bairro" <?php echo 'value="' . $linha['bairro'] . '"'; ?> placeholder="Bairro">
                        </div>
                        <div class="campo">
                            <label>Rua</label>
                            <input type="text" name="rua" <?php echo 'value="' . $linha['rua'] . '"'; ?> placeholder="Rua">
                        </div>
                        <div class="campo">
                            <label>Número</label>
                            <input type="text" name="numero" <?php echo 'value="' . $linha['numero'] . '"'; ?> placeholder="Nº">
                        </div>
                        <div class="campo">
                            <label>CEP</label>
                            <input type="text" name="cep" <?php echo 'value="' . $linha['cep'] . '"'; ?> placeholder="00000-000">
                        </div>
                    </div>

                    <button type="submit" name="salvar">Guardar alterações</button>
                </form>
            </section>

        </div>
    </main>

    <footer class="rodape">
        © 2026 Blackcore - Tecnologia e Inovação
    </footer>

</body>

</html>