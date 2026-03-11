<?php
// Asegúrate de incluir el autoloader de Composer
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibimos los datos del formulario
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $consulta = $_POST['consulta'];

    // Instanciamos PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.hostinger.com';  // SMTP de Hostinger
        $mail->SMTPAuth = true;
        $mail->Username = 'contacto@bienestartandil.com';  // Tu cuenta de correo de Hostinger
        $mail->Password = '!Bienestar1';  // La contraseña de tu cuenta de correo
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 465;

        // Remitente y receptor
        $mail->setFrom('contacto@bienestartandil.com', 'Bienestar Tandil');
        $mail->addAddress('franmurillo1994@gmail.com', 'Francisco Murillo');  // Dirección de destino

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = 'Nuevo mensaje de contacto';
        $mail->Body = "<strong>Nombre:</strong> $nombre <br>
                        <strong>Email:</strong> $email <br>
                        <strong>Telefono:</strong> $telefono <br>
                        <strong>Mensaje:</strong> $consulta";

        // Enviar el correo
        $mail->send();
        echo 'El mensaje ha sido enviado con éxito.';
    } catch (Exception $e) {
        echo "Hubo un error al enviar el mensaje. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo "Por favor, complete el formulario.";
}
?>