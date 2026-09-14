<?php
session_start();
extract($_POST);
$_SESSION['id'] = $id;
header("Location: produtos.php");
?>