<?php

require_once "ControladorBase.php";
require_once "modelo/dus-archivo.modelo.php";
require_once "Log.php";

class DusArchivo extends ControladorBase
{
    /**
     * Procesa la carga física del archivo DUS.
     * Se espera una petición POST multipart/form-data.
     */
    public function create()
    {
        // 1. Validar token de seguridad
        $token = $this->validar_token();

        // 2. Obtener parámetros de la petición
        $id_dus = isset($_POST["id_dus"]) ? $_POST["id_dus"] : null;
        $tipo_archivo = isset($_POST["tipo_archivo"]) ? $_POST["tipo_archivo"] : null;

        if (!$id_dus || !$tipo_archivo) {
            $json = array(
                "status" => 400,
                "detalle" => "Faltan parámetros requeridos (id_dus, tipo_archivo)"
            );
            echo json_encode($json, true);
            return;
        }

        // 3. Verificar si se envió el archivo
        if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
            $error_code = isset($_FILES['archivo']) ? $_FILES['archivo']['error'] : 'missing';
            $post_keys = implode(", ", array_keys($_POST));
            $json = array(
                "status" => 400,
                "detalle" => "No se recibió un archivo válido (Code: $error_code | Files count: " . count($_FILES) . " | POST keys: $post_keys)"
            );
            echo json_encode($json, true);
            return;
        }

        // 3.5 Verificar que el DUS no esté anulado (status = 4)
        $stmt_status = Conexion::conectar()->prepare("SELECT status FROM dus WHERE id = :id_dus");
        $stmt_status->bindParam(":id_dus", $id_dus, PDO::PARAM_INT);
        $stmt_status->execute();
        $status_dus = $stmt_status->fetchColumn();
        $stmt_status->closeCursor();
        $stmt_status = null;

        if ($status_dus == 4) {
            $json = array(
                "status" => 400,
                "detalle" => "No se pueden subir documentos a un DUS Anulado"
            );
            echo json_encode($json, true);
            return;
        }

        // 4. Buscar o crear el registro en la base de datos
        $reserva = ModeloDusArchivo::obtenerArchivo($id_dus, $tipo_archivo);

        if (!$reserva) {
            // Si no existe, obtener datos del despacho para crearlo dinámicamente
            $dusInfo = ModeloDusArchivo::obtenerDatosDespacho($id_dus);

            if (!$dusInfo) {
                $json = array(
                    "status" => 404,
                    "detalle" => "El despacho (DUS) no existe en el sistema"
                );
                echo json_encode($json, true);
                return;
            }

            // Generar ruta dinámica: archives/DocDus/{Agente}/{Interno}/{Nombre_de_Archivo}.pdf
            // Siguiendo la lógica del usuario: Leg_{aduanadespacho}.pdf o {aduanadespacho}.pdf
            $identificador = $dusInfo->aduanadespacho ?? $id_dus;
            
            if ($tipo_archivo == 'LEG') {
                $nombre_archivo = "Leg_" . $identificador . ".pdf";
            } elseif ($tipo_archivo == 'AT') {
                $nombre_archivo = "At_" . $identificador . ".pdf";
            } else {
                $nombre_archivo = $identificador . ".pdf";
            }

            $ruta_db = RUTA_DOC_DUS . $dusInfo->codigodespachador . "/" . $dusInfo->numerointernodedespacho . "/" . $nombre_archivo;

            if (ModeloDusArchivo::crearRegistro($id_dus, $dusInfo->codigodespachador, $dusInfo->numerointernodedespacho, $dusInfo->aduanadespacho ?? 0, $tipo_archivo, $ruta_db) === "ok") {
                $reserva = ModeloDusArchivo::obtenerArchivo($id_dus, $tipo_archivo);
            } else {
                $json = array(
                    "status" => 500,
                    "detalle" => "Error al crear el registro del archivo en la base de datos"
                );
                echo json_encode($json, true);
                return;
            }
        }

        // 5. Definir la ruta física absoluta (Normalizar para asegurar que esté en archives/)
        $base_path = $_SERVER['DOCUMENT_ROOT'] ? $_SERVER['DOCUMENT_ROOT'] . '/' : './';

        $ruta_relativa = $reserva->ruta;
        $base_folder = explode('/', RUTA_DOC_DUS)[0] . '/';
        if (strpos($ruta_relativa, $base_folder) !== 0) {
            $ruta_relativa = $base_folder . $ruta_relativa;
        }

        $ruta_destino = $base_path . $ruta_relativa;

        // Asegurar que el directorio existe (por seguridad adicional)
        $directorio = dirname($ruta_destino);
        if (!file_exists($directorio)) {
            mkdir($directorio, 0755, true);
        }

        // 6. Mover el archivo subido
        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_destino)) {

            // Marcar como subido (Estado 2)
            ModeloDusArchivo::marcarComoSubido($reserva->id);

            // Registrar Log
            $antes = "Registro reserva ID: " . $reserva->id;
            $despues = "Archivo cargado en: " . $reserva->ruta;
            Log::create($token, "DusArchivo", "Carga Física", $antes, $despues);

            $json = array(
                "status" => 200,
                "detalle" => "Archivo cargado exitosamente",
                "ruta" => $reserva->ruta
            );
        } else {
            $json = array(
                "status" => 500,
                "detalle" => "Error al mover el archivo al servidor",
                "ruta_destino" => $ruta_destino // Útil para depuración
            );
        }

        echo json_encode($json, true);
        return;
    }

    /**
     * Lista todos los archivos (Vista Global).
     */
    public function index($params)
    {
        $this->validar_token();

        $fechaInicio = $_GET["fecha_inicio"] ?? null;
        $fechaFin = $_GET["fecha_fin"] ?? null;
        $estado = $_GET["estado"] ?? null;

        $archivos = ModeloDusArchivo::index($fechaInicio, $fechaFin, $estado);

        // Prepend URL_BASE to each file's route for frontend use
        $base_folder = explode('/', RUTA_DOC_DUS)[0] . '/';
        foreach ($archivos as $archivo) {
            if (isset($archivo->ruta) && !empty($archivo->ruta)) {
                $ruta_relativa = $archivo->ruta;
                if (strpos($ruta_relativa, $base_folder) !== 0) {
                    $ruta_relativa = $base_folder . $ruta_relativa;
                }
                $archivo->ruta = URL_BASE . '/' . $ruta_relativa;
            }
        }

        $json = array(
            "status" => 200,
            "detalle" => $archivos
        );

        echo json_encode($json, true);
        return;
    }

    /**
     * Lista los archivos asociados a un DUS específico.
     */
    public function show($params)
    {
        $this->validar_token();

        // El ruteador pasa los parámetros dinámicos en el array $params
        $id_dus = $params["dusarchivo"] ?? null;

        if (!$id_dus) {
            $json = array(
                "status" => 400,
                "detalle" => "ID de DUS no proporcionado"
            );
            echo json_encode($json, true);
            return;
        }

        $archivos = ModeloDusArchivo::obtenerArchivosPorDus($id_dus);

        // Prepend URL_BASE to each file's route for frontend use
        $base_folder = explode('/', RUTA_DOC_DUS)[0] . '/';
        foreach ($archivos as $archivo) {
            if (isset($archivo->ruta) && !empty($archivo->ruta)) {
                $ruta_relativa = $archivo->ruta;
                if (strpos($ruta_relativa, $base_folder) !== 0) {
                    $ruta_relativa = $base_folder . $ruta_relativa;
                }
                $archivo->ruta = URL_BASE . '/' . $ruta_relativa;
            }
        }

        $json = array(
            "status" => 200,
            "detalle" => $archivos
        );

        echo json_encode($json, true);
        return;
    }

    /**
     * Obtiene los archivos AT por id_declaracion
     */
    public function atPorDeclaracion($params)
    {
        $this->validar_token();

        $id_declaracion = isset($params["id_declaracion"]) ? $params["id_declaracion"] : (isset($params["at-por-declaracion"]) ? $params["at-por-declaracion"] : null);
        
        // Fallback for custom routing params
        if (!$id_declaracion && !empty($params)) {
            $vals = array_values($params);
            $id_declaracion = $vals[0];
        }

        if (!$id_declaracion) {
            $json = array("status" => 400, "detalle" => "Falta id_declaracion", "params_received" => $params);
            echo json_encode($json, true);
            return;
        }

        $archivos = ModeloDusArchivo::obtenerAtPorDeclaracion($id_declaracion);

        $base_folder = 'archives/DocDus/';
        if ($archivos) {
            foreach ($archivos as &$archivo) {
                $ruta_relativa = $archivo["ruta"];
                // Corrección de ruta base si no la tiene
                if (strpos($ruta_relativa, $base_folder) !== 0) {
                    $ruta_relativa = $base_folder . $ruta_relativa;
                }
                $archivo["ruta_absoluta"] = URL_BASE . '/' . $ruta_relativa;
            }
        }

        // Limpiar strings de caracteres no UTF-8 (compatibilidad con todas las versiones de PHP)
        array_walk_recursive($archivos, function(&$item) {
            if (is_string($item)) {
                $item = mb_convert_encoding($item, 'UTF-8', 'UTF-8');
            }
        });

        $json = array(
            "status" => 200,
            "detalle" => $archivos
        );

        $jsonEncoded = json_encode($json);
        if ($jsonEncoded === false) {
            $jsonEncoded = json_encode(array("status" => 500, "detalle" => "Error interno en json_encode"));
        }
        
        echo $jsonEncoded;
        return;
    }
}
