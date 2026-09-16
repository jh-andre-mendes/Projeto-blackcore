<?php
session_start();
extract($_POST);
if ($tipo == 'categoria'){
    $_SESSION['id'] = $id;
    header("Location: categoria.php");
}else{
    $_SESSION['id'] = $id;
    header("location:produtos.php");
}
?>