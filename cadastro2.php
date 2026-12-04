<?php
include "cons.php";
require_once "DLL.php";
require_once "projeto-email/enviar.php";
session_start();
extract($_POST);

//etapa 2

if (!isset($_SESSION['cadastro'])) {
    echo "<script>
        alert('Realize o primeiro cadastro!');
        window.location.href = 'cadastrar.html';
    </script>";
    exit();
}
if (isset($Cadastrar)) {

    
    if (empty($senha) || empty($Email)) {
        echo "Preencha todos os campos!";
        exit();
    }

    $email = trim($Email);
    $senha = trim($senha);


    $dados = $_SESSION['cadastro'];
    $cpf = $dados['cpf'];

    $sql_verifica = "SELECT * FROM usuarios where email = '$email'";
    $resultado = banco($server, $user, $password, $db, $sql_verifica);

    if ($resultado->num_rows > 0) {
        echo "<script>
                alert('Email já cadastrado!');
                window.location.href = 'cadastro2.html';
              </script>";
        exit();
    }

    $token = (string) random_int(100000, 999999);

    $consulta = "UPDATE usuarios SET email = '$email', senha = '$senha', verificado = 0, token_verificacao = '$token', token_expira = DATE_ADD(NOW(), INTERVAL 10 MINUTE) WHERE cpf = '$cpf'";
    banco($server, $user, $password, $db, $consulta);

    $sql_verefica = "SELECT nome FROM usuarios WHERE cpf = '$cpf'";
    $resultado = banco($server, $user, $password, $db, $sql_verefica);
    $nome = $resultado->fetch_assoc()['nome'];

    $link = "http://localhost/atividades/atividade-de-web-André-e-Analuiza/verifica.php?token=$token";
    if (enviarEmailConfirmacao($email, $nome, $link)) {
        unset($_SESSION['cadastro']);
        echo "<script>
                alert('Enviamos um e-mail de confirmação. Clique no botão dele para ativar sua conta.');
                window.location.href = 'login.html';
              </script>";
    } else {
        echo "<script>
                alert('Não foi possível enviar o e-mail. Tente novamente.');
                window.history.back();
              </script>";
    }
    exit();

} else {
    echo "Preencha todos os campos corretamente!";
}
?>
