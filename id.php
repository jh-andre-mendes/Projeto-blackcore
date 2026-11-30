<?php
session_start();
extract($_POST);

  if (isset($id_categoria)) {
    $_SESSION['id_categoria'] = (int) $id_categoria;
    header("Location: categoria.php");
    exit;
}

if (isset($id)) {
    $_SESSION['id'] = (int) $id;
    header("Location: produtos.php");
    exit;
}

header("Location: index.php");
exit;
?>