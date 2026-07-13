<?php

// Verifica si la sesión ya está activa antes de llamar a session_start
// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }

// $curl = curl_init();

// curl_setopt_array($curl, array(
//     CURLOPT_URL => $_SESSION["rapi"] . '/pagina-permiso/' . $_SESSION["rol"],
//     CURLOPT_RETURNTRANSFER => true,
//     CURLOPT_ENCODING => '',
//     CURLOPT_MAXREDIRS => 10,
//     CURLOPT_TIMEOUT => 0,
//     CURLOPT_FOLLOWLOCATION => true,
//     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//     CURLOPT_CUSTOMREQUEST => 'PUT',
//     CURLOPT_POSTFIELDS => 'pagina=' . $_GET["ruta"],
//     CURLOPT_HTTPHEADER => array(
//         'Authorization: Bearer ' . $_SESSION["token"]
//     ),
// ));

// $response = curl_exec($curl);

// curl_close($curl);
// $array = json_decode($response, true);

// $auxDspCrear      = $array[0]["crear"];
// $auxDspLeer       = $array[0]["leer"];
// $auxDspActualizar = $array[0]["actualizar"];
// $auxDspBorrar     = $array[0]["borrar"];



// Verifica si la sesión ya está activa antes de llamar a session_start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$curl = curl_init();

// Extraer la ruta base limpia (el módulo principal) para la API de permisos.
// Todas las páginas heredan los permisos de su módulo padre (ej. memo-detalle -> memo).
$ruta_get = isset($_GET["ruta"]) ? $_GET["ruta"] : "inicio";
$ruta_parts = explode("-", $ruta_get);
$ruta = $ruta_parts[0];

curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . '/pagina-permiso/' . $_SESSION["rol"],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'PUT',
    CURLOPT_POSTFIELDS => 'pagina=' . $ruta,
    CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
    ),
));
 
$response = curl_exec($curl);

curl_close($curl);
$array = json_decode($response, true);

// Verifica si el array no está vacío y si los índices existen
if (isset($array[0])) {
    $auxDspCrear = isset($array[0]["crear"]) ? $array[0]["crear"] : null;
    $auxDspLeer = isset($array[0]["leer"]) ? $array[0]["leer"] : null;
    $auxDspActualizar = isset($array[0]["actualizar"]) ? $array[0]["actualizar"] : null;
    $auxDspBorrar = isset($array[0]["borrar"]) ? $array[0]["borrar"] : null;

    // Aquí puedes hacer lo que necesites con las variables
} else {
    // Si no hay datos, maneja la situación mostrando un modal de error
    //     echo '
    //    <div class="modal fade" id="modalErrorPermiso" tabindex="-1" role="dialog" aria-labelledby="modalErrorPermisoLabel" aria-hidden="true">
    //         <div class="modal-dialog" role="document">
    //             <div class="modal-content">
    //                 <div class="modal-header">
    //                     <h5 class="modal-title" id="modalErrorPermisoLabel">Error de Permisos</h5>
    //                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    //                 </div>
    //                 <div class="modal-body">
    //                     No se encontraron permisos para esta página o rol.
    //                 </div>
    //                 <div class="modal-footer">
    //                     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
    //                 </div>
    //             </div>
    //         </div>
    //     </div>

    //     <script type="text/javascript">
    //         // Abrir el modal de error automáticamente
    //         document.addEventListener("DOMContentLoaded", function() {
    //             var errorModal = new bootstrap.Modal(document.getElementById("modalErrorPermiso"));
    //             errorModal.show();
    //         });
    //             // Mostrar un mensaje en la consola
    //             console.log("No se encontraron permisos para la página: ' . $_GET["ruta"] . '");
    //     </script>
    //     ';

    //     error_log("No se encontraron permisos para la página: " . $_GET["ruta"]);
}

////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////

// // Validar si las variables de sesión necesarias están definidas
// if (!isset($_SESSION["rapi"]) || !isset($_SESSION["rol"]) || !isset($_SESSION["token"])) {
//     die("Error: Variables de sesión no definidas. Verifique la configuración.");
// }

// try {
//     // Construir la URL del API y definir la ruta actual
//     $apiUrl = $_SESSION["rapi"] . '/pagina-permiso/' . $_SESSION["rol"];
//     $rutaPagina = isset($_GET["ruta"]) ? $_GET["ruta"] : '';

//     // Verificar si la ruta está definida
//     if (empty($rutaPagina)) {
//         throw new Exception("Error: Ruta de página no definida en la solicitud.");
//     }

//     // Inicializar cURL con las opciones adecuadas
//     $curl = curl_init();
//     curl_setopt_array($curl, array(
//         CURLOPT_URL => $apiUrl,
//         CURLOPT_RETURNTRANSFER => true,
//         CURLOPT_ENCODING => '',
//         CURLOPT_MAXREDIRS => 10,
//         CURLOPT_TIMEOUT => 0,
//         CURLOPT_FOLLOWLOCATION => true,
//         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//         CURLOPT_CUSTOMREQUEST => 'PUT',
//         CURLOPT_POSTFIELDS => 'pagina=' . $rutaPagina,
//         CURLOPT_HTTPHEADER => array(
//             'Authorization: Bearer ' . $_SESSION["token"]
//         ),
//     ));

//     // Ejecutar la solicitud y manejar la respuesta
//     $response = curl_exec($curl);
//     if (curl_errno($curl)) {
//         throw new Exception("Error de cURL: " . curl_error($curl));
//     }

//     curl_close($curl);

//     // Decodificar la respuesta JSON
//     $array = json_decode($response, true);

//     // Validar la estructura de la respuesta
//     if (json_last_error() !== JSON_ERROR_NONE || !isset($array[0])) {
//         throw new Exception("Error: Respuesta JSON no válida o estructura incorrecta.");
//     }

//     // Asignar permisos a las variables
//     $permisoCrear = isset($array[0]["crear"]) ? $array[0]["crear"] : "0";
//     $permisoVer = isset($array[0]["leer"]) ? $array[0]["leer"] : "0";
//     $permisoActualizar = isset($array[0]["actualizar"]) ? $array[0]["actualizar"] : "0";
//     $permisoEliminar = isset($array[0]["borrar"]) ? $array[0]["borrar"] : "0";

//     // Imprimir las variables para ser utilizadas en JavaScript
//     echo "<script>
//         let permisoEliminar = '{$permisoEliminar}';
//         let permisoActualizar = '{$permisoActualizar}';
//         let permisoVer = '{$permisoVer}';
//         let permisoCrear = '{$permisoCrear}';
//     </script>";
// } catch (Exception $e) {
//     // Mostrar un error de manera controlada
//     echo "<script>console.error('Error en la carga de permisos: " . $e->getMessage() . "');</script>";
// }
