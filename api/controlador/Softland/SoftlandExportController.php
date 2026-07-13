<?php

declare(strict_types=1);

require_once 'SoftlandAuditor.php';
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../modelo/softland.modelo.php';

/**
 * SoftlandExportController
 * 
 * Orquestador del proceso de exportación a Softland ERP.
 */
class SoftlandExportController
{
    private SoftlandAuditor $auditor;
    private ?array $mockData = null;

    public function __construct()
    {
        $this->auditor = new SoftlandAuditor();
    }

    /**
     * Permite inyectar datos para pruebas sin conexión a BD.
     */
    public function setMockData(array $data): void
    {
        $this->mockData = $data;
    }

    /**
     * Genera un archivo con solo las cabeceras (170 columnas) para verificación.
     */
    public function exportStructure(array $params): void
    {
        $headers0 = $this->auditor->getLayoutHeaders();
        // Convertir array 0-indexed a 1-indexed para que coincida con generateCSV
        $headers1 = array_combine(range(1, count($headers0)), $headers0);

        $csvContent = $this->generateCSV([$headers1]);

        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'SUCCESS',
            'csv' => base64_encode($csvContent),
            'filename' => "estructura_softland_170_cols.csv",
            'message' => "Estructura de 170 columnas generada correctamente."
        ]);
        exit();
    }

    /**
     * Endpoint para exportar por rango de fechas.
     */
    public function exportByRange(array $params): void
    {
        $fechaInicio = $_POST['fecha_inicio'] ?? '';
        $fechaFin = $_POST['fecha_fin'] ?? '';

        error_log("SoftlandExport: Range request received. Inicio: $fechaInicio, Fin: $fechaFin");

        if (empty($fechaInicio) || empty($fechaFin)) {
            echo json_encode(['status' => 'ERROR', 'message' => 'Rango de fechas incompleto.']);
            return;
        }

        $result = $this->auditByDateRange($fechaInicio, $fechaFin);
        error_log("SoftlandExport: Audit complete. Status: " . ($result['status'] ?? 'N/A') . ", Rows: " . ($result['processed_rows'] ?? 0));

        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        echo json_encode($result);
        exit();
    }

    /**
     * Endpoint para exportar por IDs seleccionados.
     */
    public function exportByIds(array $params): void
    {
        // Aumentar recursos para procesamiento masivo
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        $idsRaw = $_POST['ids'] ?? '';
        error_log("SoftlandExport: Ids request received. Raw IDs: " . (is_array($idsRaw) ? implode(',', $idsRaw) : $idsRaw));

        if (empty($idsRaw)) {
            echo json_encode(['status' => 'ERROR', 'message' => 'No se seleccionaron IDs para exportar.']);
            return;
        }

        try {
            $ids = is_array($idsRaw) ? $idsRaw : explode(',', $idsRaw);
            error_log("SoftlandExport: Calling auditByIds with " . count($ids) . " IDs.");

            $result = $this->auditByIds($ids);

            if (ob_get_length()) ob_clean();
            header('Content-Type: application/json');
            echo json_encode($result);
        } catch (Throwable $t) {
            error_log("SoftlandExport CRITICAL ERROR: " . $t->getMessage() . "\n" . $t->getTraceAsString());

            if (ob_get_length()) ob_clean();
            header('Content-Type: application/json', true, 200); // Forzar 200 para que el JS reciba el JSON
            echo json_encode([
                'status' => 'ERROR',
                'message' => 'Error crítico en el servidor: ' . $t->getMessage(),
                'line' => $t->getLine(),
                'file' => basename($t->getFile())
            ]);
        }
        exit();
    }

    /**
     * Ejecuta la auditoría masiva para un rango de fechas.
     */
    public function auditByDateRange(string $fechaInicio, string $fechaFin): array
    {
        $rawRecords = SoftlandModelo::obtExportPorRango($fechaInicio, $fechaFin);
        return $this->processRecords($rawRecords);
    }

    /**
     * Ejecuta la auditoría para una lista de IDs específicos.
     */
    public function auditByIds(array $ids): array
    {
        $idArray = array_map('intval', $ids);
        if (empty($idArray)) {
            return ['status' => 'ERROR', 'message' => 'No se seleccionaron IDs válidos.'];
        }
        $rawRecords = SoftlandModelo::obtExportPorIds($idArray);
        return $this->processRecords($rawRecords);
    }

    /**
     * Procesa y audita una colección de registros, retornando también el contenido del CSV.
     */
    private function processRecords(array $records): array
    {
        error_log("SoftlandExport: Processing " . count($records) . " records.");
        if (empty($records)) {
            error_log("SoftlandExport: No records found for processing.");
            return [
                'status' => 'ERROR',
                'message' => "No se encontraron datos para procesar."
            ];
        }

        $processedCount = 0;
        $invalidRows = 0;
        $validatedData = [];

        foreach ($records as $index => $record) {
            $rowIndex = $index + 1;
            // Opcional: Loguear progreso cada 10 registros
            if ($rowIndex % 10 === 0) {
                error_log("SoftlandExport: Progress - Processing record $rowIndex of " . count($records));
            }

            $rowForAuditor = $this->mapRecordToLayout($record);

            if (!$this->auditor->validateRow($rowIndex, $rowForAuditor)) {
                $invalidRows++;
            }

            $validatedData[] = $rowForAuditor;
            $processedCount++;
        }

        error_log("SoftlandExport: Mapping complete. Generating CSV.");
        // Generar contenido CSV si no hay errores críticos (o incluso si hay, para revisión)
        $csvContent = $this->generateCSV($validatedData);

        // --- DEBUG: GUARDAR ARCHIVO EN SERVIDOR ---
        $logPath = __DIR__ . '/../../logs/softland_debug_' . date('Ymd_His') . '.csv';
        error_log("SoftlandExport: Attempting to write debug CSV to $logPath");
        $writeResult = file_put_contents($logPath, $csvContent);
        if ($writeResult === false) {
            error_log("SoftlandExport: CRITICAL - Failed to write debug CSV to $logPath. Check permissions.");
        } else {
            error_log("SoftlandExport: Successfully wrote debug CSV ($writeResult bytes).");
        }

        return [
            'status' => $invalidRows === 0 ? 'SUCCESS' : 'WARNING',
            'processed_rows' => $processedCount,
            'invalid_rows' => $invalidRows,
            'errors' => $this->auditor->getErrors(),
            'csv' => base64_encode($csvContent),
            'filename' => "export_softland_" . date('Ymd_His') . ".csv",
            'message' => $invalidRows === 0
                ? "Auditoría completada con éxito. {$processedCount} filas listas."
                : "Se encontraron errores en {$invalidRows} filas de {$processedCount} procesadas."
        ];
    }

    /**
     * Genera un contenido CSV compatible con Softland (punto y coma como separador).
     */
    private function generateCSV(array $data): string
    {
        $output = "\xEF\xBB\xBF"; // UTF-8 BOM for Excel compatibility
        foreach ($data as $row) {
            // Softland layout pide 170 columnas. Aseguramos que existan todas.
            $line = [];
            for ($i = 1; $i <= 170; $i++) {
                $value = $row[$i] ?? '';
                // Escapar si es necesario (Softland suele ser simple)
                $line[] = str_replace([';', "\n", "\r"], [' ', ' ', ' '], (string)$value);
            }
            $output .= implode(';', $line) . "\r\n";
        }
        return $output;
    }

    /**
     * Mapea el objeto obtenido de ModeloLiquidacion::obtliquidacionPorRango
     * al layout estricto de 170 columnas de Softland.
     */
    private function mapRecordToLayout(object $record): array
    {
        $row = array_fill(1, 170, '');

        // --- 1. ENCABEZADO Y DATOS DEL DOCUMENTO ---
        $row[1]  = 'F'; // Tipo_de_Documento_de_Venta (F = Factura)
        $row[2]  = 'T'; // Subtipo_del_Documento (T = Afecto Electrónico / E = Exento)
        $row[3]  = 'V'; // Estado_del_Documento (V = Vigente)
        $row[4]  = '01'; // Bodega_Origen (Suele ser fija para servicios/exportación)
        $row[5]  = $record->factura ?? ''; // Numero_de_Documento
        $row[6]  = $this->formatDateForSoftland($record->fechaedt ?? ''); // Fecha_de_Generacion
        $row[7]  = '01'; // Concepto_del_Documento
        $row[9]  = $record->referencia ?? ''; // Observacion (Traído de dus_exportador)

        // --- 2. MONEDA ---
        $row[10] = 'USD'; // Moneda_del_Documento (Asumo USD por ser exportación. Validar).
        $row[11] = $record->dolar ?? ''; // Equivalencia_Moneda_Venta_Documento (Valor del dólar)

        // --- 3. DATOS DEL CLIENTE (RECEPTOR) ---
        // Softland trunca los nombres a 60 caracteres máximo
        $row[20] = substr($record->nombreexportador ?? '', 0, 60);

        $row[21] = $record->rutcliente ?? '';
        $row[22] = substr($record->girocliente ?? '', 0, 40);
        $row[24] = substr($record->direccioncliente ?? '', 0, 60);
        $row[26] = substr($record->comunacliente ?? '', 0, 20);
        $row[27] = substr($record->ciudadcliente ?? '', 0, 20);

        // --- 4. DETALLE DE PRODUCTOS / SERVICIOS ---
        // Total Final = Tarifa * Cajas
        $total = (float)($record->tarifa ?? 0) * (float)($record->cajas ?? 0);
        $row[61] = number_format($total, 2, '.', '');
        $row[64] = 'SERV-EXP';
        $row[67] = 'Servicio de Agenciamiento';
        $row[69] = (string)($record->cajas ?? '1');
        $row[72] = number_format((float)($record->tarifa ?? 0), 2, '.', '');

        // --- 5. CAMPOS CONDICIONALES DE EXPORTACIÓN (Softland cols 133-170) ---
        $row[133] = '3'; // Exportacion_Indicador_de_Servicio (3 = Factura de Servicios)
        $row[142] = ''; // FALTA EN SQL: Vía de transporte (Marítimo, aéreo, etc.)
        $row[147] = $record->booking ?? ''; // Exportacion_Booking
        $row[148] = $record->nombrenave ?? ''; // Exportacion_MotoNave
        $row[150] = $record->puerto ?? ''; // Exportacion_Puerto_de_Embarque (Código del puerto)

        return $row;
    }

    /**
     * Asegura el formato dd/mm/aaaa para Softland.
     */
    private function formatDateForSoftland(string $date): string
    {
        if (empty($date)) return '';
        $time = strtotime($date);
        return $time ? date('d/m/Y', $time) : $date;
    }
}
