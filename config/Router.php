<?php
require_once(__DIR__ . '/../config/config.php'); 
/**
 * Clase auxiliar que se encarga deque controlador hay que invocarcon cada url que se introduzca enel navegador
 */
class Router {

    public static function enrutar($uri,$bd) {
        switch($uri) {
            // registro usuarios
            case '/index.php':
            case '/':
                require_once(__DIR__ . '/../app/vistas/layout.php'); // carga el layout con esa vista
                break;
            case '/registro':
                require_once(__DIR__ . '/../app/controladores/UsuarioController.php');
                $controlador= new UsuarioController($bd);
                $controlador->mostrar_registro();
                break;
            case '/registro/guardar':
                require_once(__DIR__ . '/../app/controladores/UsuarioController.php');
                $controlador= new UsuarioController($bd);
                $controlador->registrar_usuario();
                break;
            case '/login':
                require_once(__DIR__ . '/../app/controladores/UsuarioController.php');
                $controlador= new UsuarioController($bd);
                $controlador->logear_usuario();
                break;
            case '/logout':
                require_once(__DIR__ . '/../app/controladores/UsuarioController.php');
                $controlador= new UsuarioController($bd);
                $controlador->deslogear_usuario();
                break;
            case '/contacto':
                require_once(__DIR__ . '/../app/controladores/ContactoController.php');
                $controlador = new ContactoController();
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controlador->enviar_contacto();
                } else {
                    $controlador->mostrar_contacto();
                }
                break;
            default:
                http_response_code(404);
                echo "<h2> 404 - Página no encontrada </h2>";
                break;
        }
    }
}

?>