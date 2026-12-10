<?php
/**
 * Front controller del escape room ROOT ACCESS.
 *   index.php                 -> bienvenida
 *   index.php?sala=reto04     -> Reto04Controller
 *   index.php?sala=final      -> reto final
 *   index.php?reiniciar=1     -> nueva partida
 * GET llama a mostrar(), POST llama a comprobar().
 * (HECHO – no modificar)
 */

// Entorno de desarrollo: queremos ver todos los errores
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Autocarga: busca la clase en Controllers, Models y Models/Retos
spl_autoload_register(function (string $clase): void {
    foreach (['Controllers', 'Models', 'Models/Retos'] as $carpeta) {
        $fichero = __DIR__ . '/../app/' . $carpeta . '/' . $clase . '.php';
        if (is_file($fichero)) {
            require $fichero;
            return;
        }
    }
});

try {
    Partida::iniciar();

    if (isset($_GET['reiniciar'])) {
        Partida::reiniciar();
        header('Location: index.php');
        exit;
    }

    $sala = $_GET['sala'] ?? 'inicio';

    if ($sala === 'inicio') {
        $controlador = new InicioController();
    } elseif ($sala === 'final') {
        $controlador = new FinalController();
    } elseif (array_key_exists($sala, Config::salasActivas())) {
        $clase = ucfirst($sala) . 'Controller';       // reto04 -> Reto04Controller
        if (!class_exists($clase)) {
            throw new RuntimeException(
                "No se encuentra la clase $clase. Revisa que exista app/Controllers/$clase.php " .
                "y que el nombre de la clase y del fichero coincidan exactamente (mayúsculas incluidas)."
            );
        }
        $controlador = new $clase();
    } else {
        http_response_code(404);
        $controlador = null;
    }

    if ($controlador === null) {
        echo '<h1>404</h1><p>Esa sala no existe. <a href="index.php">Volver</a></p>';
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controlador->comprobar();
    } else {
        $controlador->mostrar();
    }
} catch (Throwable $e) {
    http_response_code(500);
    $mensaje = htmlspecialchars($e->getMessage());
    $donde = htmlspecialchars(str_replace(dirname(__DIR__), '', $e->getFile()) . ':' . $e->getLine());
    echo <<<HTML
    <!DOCTYPE html>
    <html lang="es"><head><meta charset="UTF-8"><title>Error</title>
    <link rel="stylesheet" href="css/estilos.css"></head>
    <body><main class="contenedor"><section class="tarjeta error-fatal">
    <h1>Kernel panic</h1>
    <p><strong>$mensaje</strong></p>
    <p class="mono">$donde</p>
    <p><a href="index.php">Volver al inicio</a></p>
    </section></main></body></html>
    HTML;
}
