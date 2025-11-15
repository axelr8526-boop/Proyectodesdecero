<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

session_start();

$mail = new PHPMailer(true);

try {
    // Configuración SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    // TU CORREO AQUÍ
    $mail->Username = 'axelr8526@gmail.com';
    $mail->Password = 'unxj rrgd vgop dqsh';

    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Remitente
    $mail->setFrom('axelr8526@gmail.com', 'Tienda de juguetes');

    // Destinatario (el cliente)
    $mail->addAddress($_SESSION['correo']);

    // Contenido
    $mail->isHTML(true);
    $mail->Subject = 'Informacion del juguete seleccionado';
    $mail->Body = '
        Hola ' . $_SESSION['nombre'] . '<br><br>
        Juguete: ' . $_POST['juguete'] . '<br>
        Precio: $' . $_POST['precio'] . '<br><br>
        Gracias por visitarnos.
    ';

    $mail->send();
    echo "Correo enviado correctamente";

} catch (Exception $e) {
    echo "No se pudo enviar el correo. Error: {$mail->ErrorInfo}";
}
?>

