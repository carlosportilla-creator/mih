<?php
declare(strict_types=1);

// Verifica si la sesión ya está activa antes de llamar a session_start para poder leer el rol
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Obtiene la versión de caché para un archivo estático basada en su fecha de modificación.
 * Si el archivo no existe, retorna el timestamp actual como fallback.
 *
 * @param string $path Ruta relativa del archivo.
 * @return string Versión del archivo.
 */
function obtenerVersionArchivo(string $path): string {
    $realPath = __DIR__ . '/../' . ltrim($path, '/');
    return file_exists($realPath) ? (string)filemtime($realPath) : (string)time();
}

// Configuración de manejo de errores (Administradores rol 1 ven todo, el resto oculta)
ini_set('display_errors', '0'); // Desactivado para inyectar errores en UI y no romper HTML
ini_set('display_startup_errors', '0');

if (isset($_SESSION["rol"]) && (int)$_SESSION["rol"] === 1) {
    error_reporting(E_ALL);
} else {
    error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
}

$errors = []; // Variable para almacenar errores capturados dinámicamente

// Configuración de duración de la sesión desde .env
$sessionLifetime = isset($_ENV['SESSION_LIFETIME']) ? (int)$_ENV['SESSION_LIFETIME'] : 7200;
ini_set('session.cookie_lifetime', (string)$sessionLifetime);
ini_set('session.gc_maxlifetime', (string)$sessionLifetime);

// Manejo centralizado de errores de PHP
set_error_handler(function (int $errno, string $errstr, ?string $errfile = null, ?int $errline = null) use (&$errors): bool {
    $fileInfo = $errfile !== null ? " en {$errfile}" : "";
    $lineInfo = $errline !== null ? " línea {$errline}" : "";
    $errorMessage = "Error [$errno]: $errstr{$fileInfo}{$lineInfo}";
    $errors[] = $errorMessage;
    error_log($errorMessage); // Registrar en log de errores del servidor
    return false; // Permite continuar al flujo normal del motor PHP
});

// Manejador global único de excepciones para recolectar errores y renderizar alertas en la interfaz
set_exception_handler(function (\Throwable $exception) use (&$errors): void {
    $errorMessage = "Excepción no capturada: " . $exception->getMessage() . " en " . $exception->getFile() . " línea " . $exception->getLine();
    $errors[] = $errorMessage;
    error_log($errorMessage); // Registrar en log de errores del servidor

    // Renderizar caja de alerta de error en la UI de forma segura
    if (isset($_SESSION["rol"]) && (int)$_SESSION["rol"] === 1) {
        echo '<div class="alert alert-danger"><strong>Error (Solo Admin):</strong> ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') . '<br><small>' . htmlspecialchars($exception->getFile(), ENT_QUOTES, 'UTF-8') . ':' . $exception->getLine() . '</small></div>';
    } else {
        echo '<div class="alert alert-danger">Ocurrió un error en el sistema. Por favor, intente más tarde.</div>';
    }
});

// Registrar cierre seguro del script (Shutdown handler) para atrapar errores fatales de último momento
register_shutdown_function(function () use (&$errors): void {
    $lastError = error_get_last();
    if ($lastError !== null) {
        $errorMessage = "Shutdown error: {$lastError['message']} en {$lastError['file']} línea {$lastError['line']}";
        $errors[] = $errorMessage;
        error_log($errorMessage);
    }
});
?>
<!doctype html>
<html lang="es">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MIHSystem</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="Sistema de gestión MIH">
    <meta name="author" content="MIHSystem">

    <!-- Security Headers -->
    <meta http-equiv="X-Content-Type-Options" content="nosniff">

    <meta http-equiv="X-XSS-Protection" content="1; mode=block">
    <meta name="referrer" content="strict-origin-when-cross-origin">

    <link rel="icon" type="image/svg+xml" href="vista/favicon.svg">

    <!-- Critical CSS - Load first -->
    <link rel="stylesheet" type="text/css" href="assets/css/admin.css?v=<?php echo obtenerVersionArchivo('assets/css/admin.css'); ?>" />

    <!-- Non-critical CSS - Load asynchronously -->
    <link rel="preload" href="assets/css/datatables.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="assets/css/auth.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="assets/css/choices.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">

    <!-- Fallback for browsers that don't support preload -->
    <noscript>
        <link rel="stylesheet" type="text/css" href="assets/css/datatables.min.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/auth.css" />
        <link rel="stylesheet" href="assets/css/choices.min.css" />
    </noscript>
    <!-- Critical JavaScript - Load synchronously -->
    <script type="text/javascript" src="assets/js/jquery.min.js?v=<?php echo obtenerVersionArchivo('assets/js/jquery.min.js'); ?>"></script>
    <script type="text/javascript" src="assets/js/sweetalert2.all.js?v=<?php echo obtenerVersionArchivo('assets/js/sweetalert2.all.js'); ?>"></script>

    <!-- Non-critical JavaScript - Load asynchronously -->
    <script type="text/javascript" src="vista/js/api-client.js" defer></script>
    <script type="text/javascript" src="vista/js/usuarios.js" defer></script>
    <script type="text/javascript" src="vista/js/dselect.js" defer></script>

    <!-- Local libraries replacing external CDNs to ensure offline availability and security -->
    <script type="text/javascript" src="assets/js/jspdf.umd.min.js" defer></script>
    <script type="text/javascript" src="assets/js/html2canvas.min.js" defer></script>
    <script type="text/javascript" src="assets/js/html2pdf.bundle.min.js" defer></script>
    <script>
        window.API_TOKEN = "<?php echo htmlspecialchars((string)($_SESSION['token'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>";
        window.API_BASE = "<?php echo htmlspecialchars((string)($_SESSION['rapi'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>";
        window.API_USER_ID = "<?php echo htmlspecialchars((string)($_SESSION['idusuario'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>";
        window.USER_ROLE = "<?php echo htmlspecialchars((string)($_SESSION['rol'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>";
    </script>
</head>

<body class="nav-fixed">
    <div id="loadingScreen" style="display:none">
        <div class="loading-screen">
            <div class="d-flex align-items-center">
                <div class="spinner-border text-primary" role="status" aria-hidden="true">
                    <span class="visually-hidden"></span>
                </div>
            </div>
        </div>
    </div>
 
    <?php
    try {
        if (isset($_SESSION["iniciarSesion"]) && $_SESSION["iniciarSesion"] === "ok") {
            // Manejo de rutas
            $ruta = $_GET["ruta"] ?? "inicio";

            if ($ruta === "inicio") {
                include "modulos/inicio.php";
            } elseif ($ruta === "salir") {
                include "modulos/salir.php";
            } else {
                $consultaURL = new ControladorUsuarios();
                $urlFinal = $consultaURL->ctrValidarULR($ruta);

                if ($urlFinal === "error" || empty($urlFinal) || !is_string($urlFinal)) {
                    throw new Exception("Error al validar la URL o permisos insuficientes.");
                }

                // Validación de seguridad adicional contra inyección de rutas (LFI)
                if (!preg_match('/^[a-zA-Z0-9_-]+$/', $urlFinal)) {
                    throw new Exception("Nombre de recurso no válido en la URL.");
                }

                $carp = explode("-", $urlFinal);

                // Definir las rutas base donde buscar las vistas
                $rutasBase = ["modulos", "reportes"];
                $archivoEncontrado = false;

                foreach ($rutasBase as $base) {
                    // Intentar estructura de directorio: vista/base/carpeta/archivo.php
                    // IMPORTANTE: $carp[0] se deriva de $urlFinal. Si $urlFinal es "reporte-ventas", $carp[0] es "reporte".
                    // Esto asume que dentro de "reportes" también se sigue la estructura "carpeta/archivo".

                    $archivoDirectorio = $base . "/" . $carp[0] . "/" . $urlFinal . ".php";
                    $archivoRaiz = $base . "/" . $urlFinal . ".php";

                    if (file_exists("vista/" . $archivoDirectorio)) {
                        include $archivoDirectorio;
                        $archivoEncontrado = true;
                        break;
                    } elseif (file_exists("vista/" . $archivoRaiz)) {
                        include $archivoRaiz;
                        $archivoEncontrado = true;
                        break;
                    }
                }

                // Si no se encontró en ninguna de las rutas base nuevas, intentar fallback legacy (solo modulos)
                if (!$archivoEncontrado) {
                    // Fallback original explícito
                    $rutaFallback = "modulos/" . $carp[0] . "/" . $urlFinal . ".php";
                    // Usar @include como en el original o file_exists
                    if (file_exists("vista/" . $rutaFallback)) {
                        include $rutaFallback;
                    } elseif (file_exists("vista/modulos/" . $urlFinal . ".php")) {
                        // Fallback raíz modulos
                        include "modulos/" . $urlFinal . ".php";
                    } else {
                        // Manejo de error 404
                        include "modulos/error/404.php";
                    }
                }
            }
        } else {
            include "modulos/login.php";
        }
        include "includes/modales.php";
    } catch (Exception $e) {
        // Captura cualquier excepción de forma segura
        echo '<main>
                <div class="container-xxl px-4 mt-n10">
                    <div class="alert alert-danger">Ocurrió un error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</div>
                </div>
            </main>';
        error_log($e->getMessage()); // Guarda en el log del servidor para depuración
    }
    ?>

    <!-- Core JavaScript Libraries -->
    <script type="text/javascript" src="assets/js/bootstrap.bundle.min.js?v=<?php echo obtenerVersionArchivo('assets/js/bootstrap.bundle.min.js'); ?>"></script>
    <script type="text/javascript" src="assets/js/feather.min.js?v=<?php echo obtenerVersionArchivo('assets/js/feather.min.js'); ?>"></script>

    <!-- Application Scripts - Load with defer for better performance -->
    <script type="text/javascript" src="assets/js/choices.min.js" defer></script>
    <script type="text/javascript" src="assets/js/fontawesome.min.js" defer></script>
    <script type="text/javascript" src="assets/js/pdfmake.min.js" defer></script>
    <script type="text/javascript" src="assets/js/vfs_fonts.js" defer></script>
    <script type="text/javascript" src="assets/js/datatables.min.js" defer></script>
    <script type="text/javascript" src="assets/js/datatables-config.js?v=<?php echo obtenerVersionArchivo('assets/js/datatables-config.js'); ?>" defer></script>
    <script type="text/javascript" src="assets/js/admin.js" defer></script>
    <script type="text/javascript" src="assets/js/PdfExporter.js"></script>
    <script type="text/javascript" src="vista/js/validaciones.js?v=<?php echo obtenerVersionArchivo('vista/js/validaciones.js'); ?>" defer></script>
    <script type="text/javascript" src="vista/js/components.js?v=<?php echo obtenerVersionArchivo('vista/js/components.js'); ?>" defer></script>
    <?php
    // Cargar el script JavaScript relacionado con la URL si no hubo errores
    if (isset($urlFinal) && $urlFinal !== "error") {
        $porciones = explode("-", $urlFinal);
        $jsEncontrado = false;
        $rutasJs = ["modulos", "reportes"];

        foreach ($rutasJs as $baseJs) {
            // Estructura: vista/base/carpeta/archivo.js (ej: vista/modulos/inicio/inicio.js o vista/reportes/libro/libro.js)
            // $porciones[0] corresponde al nombre de la carpeta del módulo
            $rutaBaseJs = 'vista/' . $baseJs . '/' . $porciones[0] . '/' . $porciones[0];
            $rutaRefactoredJs = $rutaBaseJs . '.refactored.js';
            $rutaJsDirectorio = $rutaBaseJs . '.js';

            if (file_exists($rutaRefactoredJs)) {
                echo '<script src="' . $rutaRefactoredJs . '?v=' . obtenerVersionArchivo($rutaRefactoredJs) . '" defer></script>';
                $jsEncontrado = true;
                break;
            } elseif (file_exists($rutaJsDirectorio)) {
                echo '<script src="' . $rutaJsDirectorio . '?v=' . obtenerVersionArchivo($rutaJsDirectorio) . '" defer></script>';
                $jsEncontrado = true;
                break;
            }
        }

        // Fallback: Si no se encontró en las rutas base, intentar la ruta legacy hardcoded
        if (!$jsEncontrado) {
            $rutaJsFallback = 'vista/modulos/' . $porciones[0] . '/' . $porciones[0] . '.js';
            echo '<script src="' . $rutaJsFallback . '?v=' . obtenerVersionArchivo($rutaJsFallback) . '" defer></script>';
        }
    }
    ?>

    <script>
        // Asegúrate de que feather replace se ejecuta una vez que se ha cargado el DOM de forma segura.
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof feather !== 'undefined') {
                const originalReplace = feather.replace;
                feather.replace = function(attrs) {
                    document.querySelectorAll('[data-feather]').forEach(elem => {
                        const name = elem.getAttribute('data-feather');
                        if (!name || !feather.icons[name]) {
                            console.warn(`Feather Icon no encontrado o inválido: "${name}"`, elem);
                            elem.removeAttribute('data-feather');
                        }
                    });
                    try {
                        originalReplace.call(feather, attrs);
                    } catch (e) {
                        console.error("Error en feather.replace original:", e);
                    }
                };
            }
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>

    <?php if (!empty($errors) && isset($_SESSION['rol']) && (int)$_SESSION['rol'] === 1): ?>
        <div id="php-error-card" class="card card-icon lift lift-sm mb-4 mt-4" style="display:none; border-left-color: #dc3545;">
            <div class="row g-0">
                <div class="col-auto card-icon-aside bg-danger">
                    <i data-feather="alert-triangle" class="text-white-50" style="width: 24px; height: 24px;"></i>
                </div>
                <div class="col">
                    <div class="card-body py-4">
                        <h5 class="card-title text-danger mb-2">Errores Capturados (Solo Webmaster):</h5>
                        <?php foreach ($errors as $error): ?>
                            <p class="card-text mb-1 small text-dark"><i data-feather="x-circle" class="me-1 text-danger" style="width:14px;height:14px;"></i> <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var errorCard = document.getElementById("php-error-card");
                if (errorCard) {
                    document.body.appendChild(errorCard);
                    errorCard.style.display = "block";
                    if(typeof feather !== 'undefined') feather.replace();
                }
            });
        </script>
    <?php endif; ?>

    <script>
        // Permisos de página según rol — disponibles globalmente para construirAcciones()
        // Las variables $auxDsp* son cargadas por detacceso.php en cada página.
        const auxPermLeer = <?php echo (int)($auxDspLeer       ?? 0); ?>;
        const auxPermActualizar = <?php echo (int)($auxDspActualizar ?? 0); ?>;
        const auxPermBorrar = <?php echo (int)($auxDspBorrar     ?? 0); ?>;
    </script>
</body>

</html>