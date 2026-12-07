<?php
extract($_POST);


if (isset($aceitar)) {
    setcookie("cookies_Blackcore", "aceito", time() + (365 * 24 * 60 * 60), "/");
}

if (isset($recusar)) {
    setcookie("cookies_Blackcore", "recusado", time() + (365 * 24 * 60 * 60), "/");
}

if (!empty($_SERVER['HTTP_REFERER'])) {
    $redirect = $_SERVER['HTTP_REFERER'];
} else {
    $redirect = 'index.php';
}
