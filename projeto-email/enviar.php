<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/vendor/autoload.php';

function enviarEmailConfirmacao($emailDestino, $nome, $link) {
    $config = require 'C:/xampp/config/smtp.php';
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $config['usuario'];
        $mail->Password = $config['senha'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom($config['usuario'], 'Blackcore');
        $mail->addAddress($emailDestino);
        $mail->isHTML(true);
        $mail->Subject = 'Confirme seu cadastro - Blackcore';
        $mail->Body = "
            <h2>Olá, " . htmlspecialchars($nome) . "!</h2>
            <p>Clique no botão abaixo para confirmar seu cadastro:</p>
            <a href='$link' style='background:#060c63;color:#fff;padding:12px 24px;
               text-decoration:none;border-radius:6px;display:inline-block'>
               Confirmar cadastro
            </a>
            <p>O link expira em 10 minutos.</p>";
        $mail->AltBody = "Confirme seu cadastro acessando: $link";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Erro PHPMailer: ' . $mail->ErrorInfo);
        return false;
    }
}