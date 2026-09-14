<?php
include "cons.php";
require_once "DLL.php";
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

    $consulta = "UPDATE usuarios SET email = '$email' , senha = '$senha' WHERE cpf = '$cpf'";
    banco($server, $user, $password, $db, $consulta);

    

    unset($_SESSION['cadastro']);

    header("Location: login.html");
    exit();
} else {
    echo "Preencha todos os campos corretamente!";
}
