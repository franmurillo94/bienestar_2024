<?php

require_once 'views/PageView.php';
require_once 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

class PageController {
    private $view;

    public function __construct(){
        $this->view = new PageView();
    }

    public function inicio(){
       $this->view->inicio();
    }
    
    public function contacto(){
        $this->view->contacto();
    }
    
    public function servicios($servicio = null)
    {
        // Si no se especifica un servicio, mostramos el listado de servicios
        if ($servicio === null) {
            // Pasamos 'null' para mostrar la vista general
            include 'templates/servicios.phtml';  
        } else {
            // Si se pasa el nombre de un servicio, lo buscamos
            $servicioVista = 'templates/servicios/' . $servicio . '.phtml';
            if (file_exists($servicioVista)) {
                include 'templates/servicios.phtml';  // Usamos la misma plantilla
            } else {
                http_response_code(404);
                include 'templates/page404.phtml';
            }
        }
    }
    
     public function enviarMail() {
            echo 'Formulario recibido<br>';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Recibir los datos del formulario
            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            $telefono = $_POST['telefono'];
            $consulta = $_POST['consulta'];

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.hostinger.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'contacto@bienestartandil.com'; // Reemplaza con tu cuenta
                $mail->Password = '!Bienestar1'; // Reemplaza con tu contraseña
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;

                // Remitente y destinatario
                $mail->setFrom('contacto@bienestartandil.com', 'Bienestar Tandil');
                $mail->addAddress('bienestartandil1@gmail.com', $nombre);

                $mail->isHTML(true);
                $mail->Subject = 'Consulta';
                $mail->Body = "<strong>Nombre:</strong> $nombre <br><strong>Email:</strong> $email <br><strong>Telefono:</strong> $telefono <br><strong>Mensaje:</strong> $consulta";

                $mail->send();
                echo 'El mensaje ha sido enviado con éxito.';
            } catch (Exception $e) {
                echo "Hubo un error al enviar el mensaje. Error: {$mail->ErrorInfo}";
            }
        }
    }
 
    public function page404(){
        $this->view->page404();
    }
    public function page403(){
        $this->view->page403();
    }
}