<?php

namespace App\Traits;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Trait ExcelDownloadableTrait
 * 
 * Provee funcionalidad de infraestructura para generar y descargar archivos Excel (XLSX)
 * de forma dinámica, abstrayendo la manipulación de la librería PhpSpreadsheet y los
 * encabezados HTTP.
 */
trait ExcelDownloadableTrait
{
    /**
     * Genera un archivo Excel en memoria y lo envía al navegador para su descarga inmediata.
     *
     * @param string $filename Nombre del archivo resultante (sin extensión).
     * @param array $headers Arreglo simple con los nombres de las columnas para la cabecera.
     * @param array $data Arreglo multidimensional con las filas de datos.
     * @param string $outputPath Opcional: Ruta física para guardar el archivo (útil para testing).
     * @return void Finaliza la ejecución enviando el stream binario si no hay outputPath.
     */
    public function downloadExcel(string $filename, array $headers, array $data, string $outputPath = ''): void
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Establecer las cabeceras del documento en la primera fila (Fila 1)
        foreach ($headers as $index => $headerTitle) {
            // El índice de columna en PhpSpreadsheet comienza en 1 (A=1, B=2, ...)
            $sheet->setCellValueExplicit([$index + 1, 1], $headerTitle, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        }

        // Estilizar cabecera: Negrita y auto-ajuste de columnas
        $sheet->getStyle('1:1')->getFont()->setBold(true);

        // Poblar los datos a partir de la segunda fila
        $currentRow = 2;
        foreach ($data as $rowData) {
            $currentColumn = 1;
            foreach ($rowData as $cellValue) {
                $sheet->setCellValueExplicit([$currentColumn, $currentRow], $cellValue, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $currentColumn++;
            }
            $currentRow++;
        }

        // Aplicar auto-dimensionamiento a todas las columnas que contienen datos
        $columnCount = count($headers);
        for ($i = 1; $i <= $columnCount; $i++) {
            $sheet->getColumnDimensionByColumn($i)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        // Si se proporciona una ruta de salida, guardamos el archivo en disco (Modo Test/Job)
        if (!empty($outputPath)) {
            $writer->save($outputPath);
            return;
        }

        // Configurar encabezados HTTP para forzar la descarga del archivo binario
        $safeFilename = $filename . '_' . date('Y-m-d_His') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $safeFilename . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');

        // Enviar el archivo directamente a la salida estándar
        $writer->save('php://output');

        // Finalizar el script para evitar que se añadan caracteres adicionales al buffer
        exit;
    }
}
