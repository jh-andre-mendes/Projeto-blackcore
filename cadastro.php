<?php
include "cons.php";
require_once "DLL.php";
session_start();
extract($_POST);


if (isset($salvar)) {

    
    if (empty($Nome) || empty($CPF) || empty($rua) || empty($Numero_da_casa) || empty($cidade) || empty($estado) || empty($CEP) || empty($bairro)) {
        echo "Preencha todos os campos!";
        exit();
    }

    $nome   = trim($Nome);
    $cpf    = preg_replace('/[^0-9]/', '', trim($CPF));
    $estado = trim( mb_strtoupper($estado));
    $cidade = trim($cidade);
    $bairro = trim($bairro);
    $rua    = trim($rua);
    $numero = trim($Numero_da_casa);
    $cep    = trim($CEP);

    if  ($estado == "BAHIA"){
        $estado = "BA";
    }
    if  ($estado == "MINAS GERAIS"){
        $estado = "MG";
    }
    if  ($estado == "SÃO PAULO"){
        $estado = "SP";
    }   
    if  ($estado == "RIO DE JANEIRO"){
        $estado = "RJ";
    }
    if  ($estado == "ESPÍRITO SANTO"){
        $estado = "ES";
    }
    if  ($estado == "RIO GRANDE DO SUL"){
        $estado = "RS";
    }
    if  ($estado == "PARANÁ"){
        $estado = "PR";
    }
    if  ($estado == "SANTA CATARINA"){
        $estado = "SC";
    }
    if  ($estado == "GOIÁS"){
        $estado = "GO";
    }
    if  ($estado == "DISTRITO FEDERAL"){
        $estado = "DF";
    }
    if  ($estado == "MATO GROSSO"){
        $estado = "MT";
    }
    if  ($estado == "MATO GROSSO DO SUL"){
        $estado = "MS";
    }
    if  ($estado == "AMAZONAS"){
        $estado = "AM";
    }
    if  ($estado == "PARÁ"){
        $estado = "PA";
    }
    if  ($estado == "RONDÔNIA"){
        $estado = "RO";
    }
    if  ($estado == "RORAIMA"){
        $estado = "RR";
    }
    if  ($estado == "ACRE"){
        $estado = "AC";
    }
    if  ($estado == "TOCANTINS"){
        $estado = "TO";
    }
    if  ($estado == "PERNAMBUCO"){
        $estado = "PE";
    }
    if  ($estado == "CEARÁ"){
        $estado = "CE";
    }
    if  ($estado == "PIAUÍ"){
        $estado = "PI";
    }
    if  ($estado == "MARANHÃO"){
        $estado = "MA";
    }
    if  ($estado == "ALAGOAS"){
        $estado = "AL";
    }
    if  ($estado == "SERGIPE"){
        $estado = "SE";
    }
    if  ($estado == "PARAÍBA"){
        $estado = "PB";
    }
    if  ($estado == "RIO GRANDE DO NORTE"){
        $estado = "RN";
    }
    if  ($estado == "AMAPÁ"){
        $estado = "AP";
    }
    


    

    if (isset($cpf)) {
        if (strlen($cpf) == 11) {
            $cont = 10;
            $soma = 0;
            $resto = 0;
            for ($i = 0; $i < 9; $i++) {
                $veri_1 = $cpf[$i] * $cont;
                $cont -= 1;
                $soma += $veri_1;
            }
            $resto = $soma % 11;
            if ($resto < 2) {
                $digito_10 = 0;
            } else {
                $digito_10 = 11 - $resto;
            }
            $cont_2 = 11;
            $soma_2 = 0;
            $resto_2 = 0;
            for ($i = 0; $i < 10; $i++) {
                $veri_2 = $cpf[$i] * $cont_2;
                $cont_2 -= 1;
                $soma_2 += $veri_2;
            }
            $resto_2 = $soma_2 % 11;
            if ($resto_2 < 2) {
                $digito_11 = 0;
            } else {
                $digito_11 = 11 - $resto_2;
            }
            if ($cpf[9] == $digito_10 && $cpf[10] == $digito_11) {
                $liberado = 1;
            } else {
                echo "<script>
                        alert('CPF inválido!');
                        window.history.back();
                      </script>";
                exit();
            }
        } else {
            echo "<script>
                    alert('CPF inválido!');
                    window.history.back();
                  </script>";
            exit();
        }
    }
    
    $sql_verifica = "SELECT * FROM usuarios WHERE cpf = '$cpf'";
    $resultado = banco($server, $user, $password, $db, $sql_verifica);

    if ($resultado->num_rows > 0) {
        echo "<script>
                alert('CPF já cadastrado!');
                window.location.href = 'cadastrar.html';
              </script>";
        exit();
    }

    $consulta = "INSERT INTO usuarios (Id, nome, cpf, estado, cidade, bairro, rua, numero, cep  ) VALUES (NULL, '$nome', '$cpf', '$estado',  '$cidade', '$bairro', '$rua', '$numero', '$cep')";    
    banco($server, $user, $password, $db, $consulta);


    $_SESSION['cadastro'] = [
        'cpf' => $cpf
    ];

    

    header("Location: cadastro2.html");
    exit();

} else {
    echo "Preencha todos os campos corretamente!";
}
