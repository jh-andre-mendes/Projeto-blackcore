<?php
session_start();
include "cons.php";      
require_once "DLL.php";  
extract($_POST);
date_default_timezone_set('America/Bahia'); //horario da bahia


if (isset($confirma_compra)) {
    $estado = trim($estado);
    $cidade = trim($cidade);
    $bairro = trim($bairro);
    $rua    = trim($rua);
    $numero = trim($Numero_da_casa);
    $cep    = trim($CEP);
    $email  = $_SESSION['usuario_email'];

    $lista = json_decode($produtos_json, true);
    $pedidodata = date('Y-m-d H:i:s'); 

    if (empty($lista)) {
        header("Location: carrinho.php");
        exit;
    }

    $ids = [];
    foreach ($lista as $item) {
        if (isset($item['id'])) {
            $ids[] = (int) $item['id'];
        }
    }
   

    if (empty($ids)) {
        header("Location: carrinho.php");
        exit;
    }

    $ids_str = implode(',', $ids);
    $sql_verifica = "SELECT id, nome, preço FROM produtos WHERE id IN ($ids_str)";
    $resultado = banco($server, $user, $password, $db, $sql_verifica);

    $catalogo = [];
    while ($linha = $resultado->fetch_assoc()) {
        $catalogo[(int)$linha['id']] = [
            'nome'  => $linha['nome'],
            'preço' => (float) $linha['preço'],
        ];
    }

    $total    = 0;
    $itens_ok = [];

   foreach ($lista as $item) {
        if (isset($item['id'])) {
            $id = (int) $item['id'];
        } else {
            $id = 0;
        }

        if (isset($item['quantidade'])) {
            $qty = (int) $item['quantidade'];
        } else {
            $qty = 0;
        }

        if (isset($catalogo[$id]) && $qty > 0) {
            $preco_unit = $catalogo[$id]['preço'];
            $total     += $preco_unit * $qty;
            $itens_ok[] = ['id' => $id, 'qty' => $qty, 'preço' => $preco_unit];
        }
    }

    $sql_verifica =("SELECT id FROM usuarios WHERE email = '$email'");
    $resultado = banco($server, $user, $password, $db, $sql_verifica);
    $linha = $resultado->fetch_assoc();
    $usuario_id = (int) $linha['id'];

    $consulta = "INSERT INTO pedidos (usuario_id, forma_pagamento, estado, cidade, bairro, rua, numero, cep, total,data_pedido)VALUES($usuario_id, '$pagamento', '$estado', '$cidade', '$bairro', '$rua', '$numero', '$cep', $total,'$pedidodata')";
    $conexao = banco($server, $user, $password, $db, $consulta);

    $sql_verifica = "SELECT id FROM pedidos WHERE usuario_id = $usuario_id ORDER BY id DESC LIMIT 1";
    $resultado = banco($server, $user, $password, $db, $sql_verifica);
    $linha = $resultado->fetch_assoc();
    $pedido_id = (int) $linha['id'];

    foreach ($itens_ok as $item) {
        $consulta = "INSERT INTO pedido_itens (pedido_id, produto_id, quantidade, preço_uni) VALUES ($pedido_id, {$item['id']}, {$item['qty']}, {$item['preço']})";
        banco($server, $user, $password, $db, $consulta);
    }

    $_SESSION['comprafeita'] = 'Pedido ' . $pedido_id . ' realizado com sucesso!';
    header("Location: index.php");
    exit;
}
?>