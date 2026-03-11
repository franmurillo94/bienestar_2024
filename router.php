<?php 

require_once './controllers/PageController.php';

$pageController = new PageController();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$action = trim($uri, '/');
$params = explode('/', $action);

switch ($params[0]) {
    case '':
    case 'inicio':
        $pageController->inicio();
        break;
    case 'contacto':
        $pageController->contacto();
        break;
    case 'servicios':
        if (isset($params[1])) {
            // Si hay un parámetro de servicio, lo pasamos al controlador
            $pageController->servicios($params[1]);
        } else {
            // Si no hay servicio específico, mostramos el listado
            $pageController->servicios();
        }
        break;
    case 'enviar-email': 
        $pageController->enviarMail(); 
        break;
    case 'templates':
    case 'resources':
    case 'views':
        http_response_code(403);
        $pageController->page403();
    default:
        http_response_code(404);
        $pageController->page404();
        break;
}