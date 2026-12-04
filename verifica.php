<?php
include "cons.php";
require_once "DLL.php";

if (isset($_GET['token'])) {
    $token = $_GET['token'];
} else {
    $token = '';
}
if ($token == '') {
    exit("Link inválido.");
}

$sql_verefica = "SELECT * FROM usuarios WHERE token_verificacao = '$token' AND token_expira > NOW() AND verificado = 0";
$resultado = banco($server, $user, $password, $db, $sql_verefica);

if ($resultado->num_rows > 0) {
    $consulta = "UPDATE usuarios SET verificado = 1, token_verificacao = NULL, token_expira = NULL WHERE token_verificacao = '$token'";
    banco($server, $user, $password, $db, $consulta);

    echo "<script>alert('Cadastro confirmado! Faça login.'); window.location.href='login.html';</script>";
} else {
    echo "<script>alert('Link inválido ou expirado.'); window.location.href='cadastrar.html';</script>";
}
?>