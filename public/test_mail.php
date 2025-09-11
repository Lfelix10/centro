<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'levyfelix9@gmail.com';
    $mail->Password = 'ebbh ftyo dxws fcfm';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;

    $mail->setFrom('levyfelix9@gmail.com', 'Teste');
    $mail->addAddress('levyuatedev@gmail.com', 'Levy Felix');
    $mail->Subject = 'Teste Autoload';
    $mail->Body = 'E Ai copmadre.';

    $mail->send();
    echo 'Email enviado com sucesso!';
} catch (Exception $e) {
    echo "Erro: {$mail->ErrorInfo}";
}
?>