<?php
include "cons.php";
require_once "DLL.php";
session_start();
extract($_POST);

if (isset($entrar)) {

    $email = trim($email);
    $senha = trim($senha);

    if (empty($email) || empty($senha)) {
        echo "<script>
                alert('Preencha todos os campos!');
                window.history.back();
              </script>";
        exit();
    }

    $sql_verifica = "SELECT * FROM usuarios WHERE email = '$email'";
    $resultado = banco($server, $user, $password, $db, $sql_verifica);
    $linha = $resultado->fetch_assoc();
    
    if ($email != $linha['email']) {
         echo "<script>
            alert('Conta não cadastrada!');
            window.history.back();
          </script>";
    exit();
}

    $senha_salva = $linha['senha'];
    $nome_salvo = $linha['nome'];


    if ($senha != $linha['senha']) {
        echo "<script>
                alert('Senha incorreta!');
                window.history.back();
              </script>";
        exit();
    }

    if ($linha['verificado'] != 1) {
        echo "<script>
                alert('Confirme seu e-mail antes de entrar!');
                window.history.back();
              </script>";
        exit();
    }

    $_SESSION['usuario_email'] = $email;
    $_SESSION['usuario_nome'] = $linha['nome'];

    header("Location: index.php?msg=conta_logada");
    exit();
}
?>