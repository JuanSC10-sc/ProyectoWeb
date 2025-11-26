<?php
// Iniciar sesión
session_name('tienda_session');
session_start();

// Cargar la configuración de BD
require_once 'core/config.php';

// Definir la URL base
define('BASE_URL', '/TiendaProyecto/');

// Obtener el controlador y método de la URL
$url = $_GET['url'] ?? 'home/index';
$urlParts = explode('/', rtrim($url, '/'));

$controllerName = $urlParts[0] ?? 'home';
$methodName = $urlParts[1] ?? 'index';

// Login
// 5. El Control de Seguridad (El Login)
if (
    !isset($_SESSION['login']) &&  // Si no ha iniciado sesión
    // PERMITIMOS ESTOS ACCESOS PÚBLICOS:
    !($controllerName == 'usuario' && $methodName == 'validar') && // Permitir validar login
    !($controllerName == 'cliente' && $methodName == 'registro') && // Permitir ver registro
    !($controllerName == 'cliente' && $methodName == 'guardar')     // Permitir guardar registro
) {

    header('Location: ' . BASE_URL . 'Views/login.php');

    exit;
}

// Cargar el Controlador
$controllerFile = 'Controllers/' . ucfirst($controllerName) . 'Controller.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    // Construir el nombre completo de la clase con su namespace
    $fullControllerName = "App\\Controllers\\" . ucfirst($controllerName) . 'Controller';

    $controller = new $fullControllerName();

    if (method_exists($controller, $methodName)) {
        $controller->$methodName();
    } else {
        echo "Error: Método '{$methodName}' no encontrado.";
    }
} else {
    echo "Error: Controlador '{$controllerFile}' no encontrado.";
}
