<?php

require_once "modelo/reporte_rae.modelo.php";
require_once "app/Services/PrefixDictionary.php";

use App\Services\PrefixDictionary;

/**
 * Controlador para el Reporte de Ratificación de Embarque (RAE)
 */
class ReporteRAE
{
    /**
     * Endpoint para obtener los datos del reporte RAE
     * Ruta: /ratificacionembarque
     * Método: GET
     */
    public function index($params = [])
    {
        // 1. Validar Método
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $json = array("status" => 405, "detalle" => "Metodo no permitido");
            echo json_encode($json);
            return;
        }

        // 2. Parámetros (prioriza GET params para flexibilidad)
        $ot = isset($_GET["ot"]) ? $_GET["ot"] : (isset($params["ot"]) ? $params["ot"] : "");
        $clienteId = isset($_GET["cliente"]) ? $_GET["cliente"] : (isset($params["cliente"]) ? $params["cliente"] : 0);

        if (empty($ot) || empty($clienteId)) {
            $json = array("status" => 400, "detalle" => "OT y Cliente son obligatorios");
            echo json_encode($json);
            return;
        }

        // 3. Obtener Datos
        try {
            $resultado = ModeloReporteRAE::getReporte($ot, $clienteId);

            $json = array(
                "status" => 200,
                "total" => count($resultado),
                "detalle" => $resultado
            );
        } catch (Exception $e) {
            $json = array("status" => 500, "detalle" => $e->getMessage());
        }

        echo json_encode($json);
    }

    /**
     * Endpoint para generar y descargar el archivo TXT posicional
     * Ruta simulada: /ratificacionembarque/txt
     * Método: GET
     */
    public function generar_txt()
    {
        // 1. Parámetros
        $ot = isset($_GET["ot"]) ? $_GET["ot"] : "";
        $clienteId = isset($_GET["cliente"]) ? $_GET["cliente"] : 0;
        $referencia = isset($_GET["referencia"]) ? $_GET["referencia"] : "";

        if (empty($ot) || empty($clienteId) || empty($referencia)) {
            echo "Faltan parametros obligatorios";
            return;
        }

        // --- LÍNEA 1 (CONTENEDORES Y AGRUPACIÓN) ---
        // Consultar los datos dinámicos de los contenedores que ahora traen información de puerto
        $contenedores = ModeloReporteRAE::getContenedoresTXT($ot, $clienteId, $referencia);
        
        if (empty($contenedores)) {
            echo "No se puede generar el RAE: El cliente no tiene carga ni contenedores asignados en el Control de Embarque para esta referencia.";
            return;
        }

        // Agrupar contenedores por puerto de destino
        $gruposPorPuerto = [];
        foreach ($contenedores as $cont) {
            $puertoDest = strtoupper(trim($cont->puerto_destino));
            $gruposPorPuerto[$puertoDest][] = $cont;
        }

        $output = "";
        
        // Referencia sin guiones, máximo 4 caracteres rellenados con espacios si es menor
        $refLimpia = str_replace('-', '', $referencia);
        $refStr = str_pad(substr($refLimpia, 0, 4), 4, " ", STR_PAD_RIGHT); 

        // El puerto de salida debería ser el mismo para toda la referencia, tomamos el del primer contenedor
        $primerCont = $contenedores[0];
        $puertoSalida = str_pad(PrefixDictionary::getPuertoRAE($primerCont->puerto_origen_id, $primerCont->puerto_origen_nombre), 2, " ", STR_PAD_RIGHT);

        foreach ($gruposPorPuerto as $puertoLlegadaNombre => $contsGrupo) {
            // --- LÍNEA 0 (CABECERA POR GRUPO) ---
            $primerContGrupo = $contsGrupo[0];
            
            // Año (Ej. desde la fecha ETD)
            $year = !empty($primerContGrupo->fecha_zarpe) ? date("Y", strtotime($primerContGrupo->fecha_zarpe)) : date("Y");
            
            // Limpiar el puerto de llegada de caracteres especiales (como puntos o slashes) que SAP rechaza
            $puertoDestinoLimpio = preg_replace('/[^A-Z0-9 ]/', '', $puertoLlegadaNombre);
            $puertoLlegadaPad = str_pad($puertoDestinoLimpio, 15, " ", STR_PAD_RIGHT);
            
            // Fechas (Formato Ymd, ej: 20260425)
            $fechaETD = !empty($primerContGrupo->fecha_zarpe) ? date("Ymd", strtotime($primerContGrupo->fecha_zarpe)) : "00000000";
            $fechaETA = !empty($primerContGrupo->fecha_llegada) ? date("Ymd", strtotime($primerContGrupo->fecha_llegada)) : "00000000";
            
            // Sin prefijo "0" por instrucción del cliente
            $linea0 = "{$year}{$refStr}{$puertoSalida}{$puertoLlegadaPad}{$fechaETD}{$fechaETA}";
            $output .= $linea0 . "\r\n";

            $lineasContenedores = [];
            $lineasCamiones = [];
            $patentesProcesadas = [];

            foreach ($contsGrupo as $cont) {
                // --- LÍNEA 1 (CONTENEDORES) ---
                $contLimpio = str_replace('-', '', $cont->contenedor);
                $contStr = str_pad(substr($contLimpio, 0, 11), 11, " ", STR_PAD_RIGHT);
                
                $sobrec = " SOBRE-CUBIERTA 0000000000000000"; // 32 caracteres fijos según ejemplo
                
                // Rellenamos con ceros a la izquierda usando los códigos de homologación reales
                $recib = str_pad((string)$cont->recibidor_homologado, 4, "0", STR_PAD_LEFT);
                $espec = str_pad((string)$cont->especie, 2, "0", STR_PAD_LEFT);
                $varie = str_pad((string)$cont->arancelvariedad, 4, "0", STR_PAD_LEFT);
                
                // El peso en BD está almacenado como Total en Kilos (ej: 19551). SAP exige el Peso Neto Unitario (Kilos/Caja) en 7 chars (Ej: 019.0KN).
                $cajas_num = floatval($cont->cajas) > 0 ? floatval($cont->cajas) : 1;
                $unitario = floatval($cont->totalkn) / $cajas_num;
                $kn_txt = sprintf("%05.1fKN", $unitario);
                
                $tvacio = "    "; // 4 espacios en blanco
                $etique = str_pad(substr((string)$cont->cliente_nombre, 0, 10), 10, " ", STR_PAD_RIGHT);
                $cntcaj = str_pad(substr((string)$cont->cajas, 0, 6), 6, "0", STR_PAD_LEFT);
                $cntpal = str_pad(substr((string)$cont->pallets, 0, 4), 4, "0", STR_PAD_LEFT);

                $linea1 = "1{$contStr}{$sobrec}{$recib}{$espec}{$varie}{$kn_txt}{$tvacio}{$etique}{$cntcaj}{$cntpal}";
                $lineasContenedores[] = $linea1;

                // --- LÍNEA 2 (PATENTE / CAMIÓN) ---
                $patenteLimpia = str_replace('-', '', $cont->patente ?? '');
                
                // Evitamos duplicar la línea 2 si el mismo camión trajo múltiples contenedores (o ítems)
                if (!empty($patenteLimpia) && !in_array($patenteLimpia, $patentesProcesadas)) {
                    $patenteStr = str_pad(substr($patenteLimpia, 0, 7), 7, " ", STR_PAD_RIGHT);
                    
                    // Base: Fecha y Hora de Embarque/Zarpe (ETD)
                    $fecemb = !empty($cont->fecha_zarpe) ? date("Ymd", strtotime($cont->fecha_zarpe)) : "00000000";
                    $horemb = !empty($cont->hora_zarpe) ? date("H:i", strtotime($cont->hora_zarpe)) : "00:00";
                    $horter = $horemb;

                    // Llegada del Camión: Usamos la guía si existe, si no, repetimos el Zarpe (como indicó el usuario)
                    $tieneFechaGuia = !empty($cont->fechaguia) && $cont->fechaguia != '0000-00-00';
                    $feclle = $tieneFechaGuia ? date("Ymd", strtotime(str_replace('/', '-', $cont->fechaguia))) : $fecemb;

                    $tieneHoraGuia = !empty($cont->horaguia) && $cont->horaguia != '00:00:00' && $cont->horaguia != '00:00';
                    $horlle = $tieneHoraGuia ? date("H:i", strtotime($cont->horaguia)) : $horemb;
                    $horrev = $horlle;

                    $linea2 = "2{$patenteStr}{$feclle}{$horlle}{$horrev}{$fecemb}{$horemb}{$horter}00.00ORIGEN    NO";
                    $lineasCamiones[] = $linea2;
                    $patentesProcesadas[] = $patenteLimpia;
                }
            }

            // Construir output final en el orden correcto por grupo
            foreach ($lineasContenedores as $l1) {
                $output .= $l1 . "\r\n";
            }
            foreach ($lineasCamiones as $l2) {
                $output .= $l2 . "\r\n";
            }
        }

        // El backend define la fuente de la verdad para el nombre del archivo (usando PrefixDictionary)
        // Se limpia cualquier espacio en blanco sobrante del str_pad
        $filename = "RAE" . trim($refStr) . trim($puertoSalida) . ".TXT";

        // Retornar un JSON para que el proxy lo empaquete como archivo sin adivinar el nombre
        echo json_encode([
            "filename" => $filename,
            "content" => $output
        ]);
    }
}
