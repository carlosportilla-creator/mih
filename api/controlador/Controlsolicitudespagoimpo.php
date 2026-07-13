<?php
require_once "ControladorBase.php";
require_once "modelo/controlsolicitudespago.modelo.php";
require_once "Log.php";

/**
 * Controlador de Solicitudes de Pago
 *
 * Gestiona las operaciones de lectura y filtrado para Solicitudes de Pago.
 *
 * @package Controladores
 * @author MIHSystem
 * @version 1.0
 * @since 2024
 */
class Controlsolicitudespagoimpo extends ControladorBase
{
    /**
     * Lista las solicitudes de pago, filtrando por rango de fechas si se proporcionan.
     * 
     * @api GET /controlsol
     * @return void Salida JSON directa
     */
    public function index()
    {
        // Validación de formato de fechas (YYYY-MM-DD)
        $fechaInicio = isset($_GET["fecha_inicio"]) ? $_GET["fecha_inicio"] : null;
        $fechaFin = isset($_GET["fecha_fin"]) ? $_GET["fecha_fin"] : null;

        $datePattern = '/^\d{4}-\d{2}-\d{2}$/';

        if (($fechaInicio && !preg_match($datePattern, $fechaInicio)) ||
            ($fechaFin && !preg_match($datePattern, $fechaFin))
        ) {

            http_response_code(400);
            echo json_encode([
                "status" => 400,
                "mensaje" => "Formato de fecha inválido. Utilice YYYY-MM-DD."
            ]);
            return;
        }

        try {
            $control = ModeloControlsolicitudespagoimpo::index("impo_solicitud_pago", $fechaInicio, $fechaFin);

            if (!empty($control)) {
                http_response_code(200);
                echo json_encode([
                    "status" => 200,
                    "detalle" => $control
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    "status" => 404,
                    "total_registros" => 0,
                    "detalles" => "No se encontraron registros."
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => 500,
                "mensaje" => "Error interno del servidor",
                "error_debug" => $e->getMessage()
            ]);
        }
    }

    /**
     * Genera y descarga el reporte de solicitudes de pago en formato Excel.
     * 
     * @api GET /controlsol/export
     * @return void Descarga directa de archivo
     */
    public function export()
    {
        ini_set('memory_limit', '512M');
        set_time_limit(120);

        $fechaInicio = isset($_GET["fecha_inicio"]) ? $_GET["fecha_inicio"] : null;
        $fechaFin = isset($_GET["fecha_fin"]) ? $_GET["fecha_fin"] : null;

        $this->registrarLogDescarga($fechaInicio, $fechaFin);

        try {
            $data = ModeloControlsolicitudespagoimpo::exportData("impo_solicitud_pago", $fechaInicio, $fechaFin);

            if (empty($data)) {
                http_response_code(404);
                echo "No se encontraron registros para el rango de fechas seleccionado.";
                return;
            }

            // Asegurar que el autoloader esté cargado para PhpSpreadsheet
            if (!class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
                require_once __DIR__ . '/../vendor/autoload.php';
            }

            // PhpSpreadsheet
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Headers según repo_sol.md + extras
            $headers = [
                "ID", "ESTADO", "PRIORIDAD", "FECHA / HORA", "TIPO VIAJE", 
                "CLIENTE", "RUT CLIENTE", "PROVEEDOR", "RUT", "SERVICIO", 
                "CANTIDAD", "MONTO", "CTA. CORRIENTE", "EMAIL", "NUM. IE / IMPO", 
                "BOOKING / BL", "TRANSPORTE", "FECHA PAGO FINANZAS", "USUARIO", "NUM NC", 
                "NOTA"
            ];

            foreach ($headers as $i => $title) {
                $sheet->setCellValueExplicit([\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1), 1], $title, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            }

            $rowIdx = 2;
            foreach ($data as $row) {
                $item = (object)$row;
                
                // Formatear RUTs (Sin puntos, con guion)
                $formatRut = function($rut) {
                    $rut = str_replace(['.', ' '], '', (string)$rut);
                    if (empty($rut)) return '';
                    if (strpos($rut, '-') === false && strlen($rut) > 1) {
                        return substr($rut, 0, -1) . '-' . substr($rut, -1);
                    }
                    return $rut;
                };
 
                // Formatear Fechas (D-M-Y)
                $formatDate = function($date) {
                    if (empty($date) || $date == '0000-00-00' || $date == '0000-00-00 00:00:00') return '';
                    return date('d-m-Y', strtotime($date));
                };

                $sheet->setCellValueExplicit('A' . $rowIdx, ($item->prefijo ?? '') . ($item->id ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('B' . $rowIdx, mb_strtoupper($item->nombre_estado ?? $item->estado), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('C' . $rowIdx, 'N/A', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING); // PRIORIDAD: BLANCO o N/A
                $sheet->setCellValueExplicit('D' . $rowIdx, $formatDate($item->fechacreacion ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('E' . $rowIdx, mb_strtoupper($item->tipoembarque_mapeado ?? $item->tipoembarque ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('F' . $rowIdx, mb_strtoupper($item->cliente ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('G' . $rowIdx, $formatRut($item->rut_exportador ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('H' . $rowIdx, mb_strtoupper($item->nombre_proveedor ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('I' . $rowIdx, $formatRut($item->rut_proveedor_limpio ?? $item->rut), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('J' . $rowIdx, mb_strtoupper($item->nombretiposervicio ?? $item->nombreservicio ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('K' . $rowIdx, $item->cantidad ?? '0', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('L' . $rowIdx, $item->monto_redondeado ?? $item->monto, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('M' . $rowIdx, mb_strtoupper($item->numerocuenta ?? $item->cuenta), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('N' . $rowIdx, mb_strtolower($item->correo ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('O' . $rowIdx, $item->num_ie_impo ?? '', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING); // NUM. IE / IMPO
                $sheet->setCellValueExplicit('P' . $rowIdx, mb_strtoupper($item->booking_final ?? $item->booking), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('Q' . $rowIdx, mb_strtoupper($item->motonave ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('R' . $rowIdx, $formatDate($item->fechapagado ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('S' . $rowIdx, mb_strtoupper($item->nombre_usuario ?? $item->usuario), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $numNc = (!empty($item->notadecobro) && $item->notadecobro > 0) ? $item->notadecobro : '';
                $sheet->setCellValueExplicit('T' . $rowIdx, $numNc, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING); // NUM NC
                $sheet->setCellValueExplicit('U' . $rowIdx, mb_strtoupper($item->obs ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                
                $rowIdx++;
            }

            while (ob_get_level() > 0) ob_end_clean();

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="Reporte_Solicitudes_Pago_' . date('Ymd_His') . '.xlsx"');
            header('Cache-Control: max-age=0');

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
        } catch (Throwable $th) {
            http_response_code(500);
            error_log("Error en exportación Excel: " . $th->getMessage());
            echo "Error al generar el archivo Excel: " . $th->getMessage();
        }
    }
    /**
     * Retorna los datos de exportación en formato JSON para construcción en el frontend.
     * 
     * @api GET /controlsol/export-json
     * @return void Salida JSON
     */
    public function exportJson()
    {
        $fechaInicio = isset($_GET["fecha_inicio"]) ? $_GET["fecha_inicio"] : null;
        $fechaFin = isset($_GET["fecha_fin"]) ? $_GET["fecha_fin"] : null;

        $this->registrarLogDescarga($fechaInicio, $fechaFin);

        try {
            $data = ModeloControlsolicitudespagoimpo::exportData("impo_solicitud_pago", $fechaInicio, $fechaFin);

            if (!empty($data)) {
                http_response_code(200);
                echo json_encode([
                    "status" => 200,
                    "detalle" => $data
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    "status" => 404,
                    "mensaje" => "No se encontraron registros."
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "status" => 500,
                "mensaje" => "Error al obtener datos: " . $e->getMessage()
            ]);
        }
    }

    /**
     * Registra un log de auditoría para la descarga/exportación de solicitudes.
     */
    private function registrarLogDescarga($fechaInicio, $fechaFin)
    {
        $usuario = 'Desconocido';
        try {
            $authorization = isset($_SERVER['HTTP_AUTHORIZATION']) ? $_SERVER['HTTP_AUTHORIZATION'] : '';
            if (!empty($authorization)) {
                $token = str_replace('Bearer ', '', $authorization);
                if (Token::validar_token($token) === 'OK') {
                    $usuario = Token::obtener_atributo_token($token, 'nombre_usuario') ?? 'Desconocido';
                }
            }
        } catch (Throwable $e) {
            error_log("Error al decodificar token en Controlsolicitudespagoimpo: " . $e->getMessage());
        }

        $logDir = __DIR__ . '/../logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        $logFile = $logDir . '/descarga_solicitudes_pago.log';
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'IP Desconocida';
        $fecha = date('Y-m-d H:i:s');
        $mensajeLog = sprintf(
            "[%s] EXPORT EXCEL | Usuario: %s | IP: %s | F. Inicio: %s | F. Fin: %s\n",
            $fecha,
            $usuario,
            $ip,
            $fechaInicio ?? 'N/A',
            $fechaFin ?? 'N/A'
        );
        $writeResult = @file_put_contents($logFile, $mensajeLog, FILE_APPEND);
        if ($writeResult === false) {
            error_log("FALLO LOG SOLICITUDES: No se pudo escribir en $logFile. Verifica permisos.");
        }
    }
}
