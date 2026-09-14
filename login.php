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

    $senha_salva = $linha['senha'];
    $nome_salvo = $linha['nome'];
   


   



    if (  $senha == $senha_salva ) {
        $_SESSION['usuario_email'] = $email;
        $_SESSION['usuario_nome'] = $nome_salvo;

        header("Location: index.php?msg=conta_logada");
        exit();
    } else {
        echo "<script>
                alert('Email ou senha incorretos!');
                window.history.back();
              </script>";
        exit();
    }
}
?>