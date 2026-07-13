<?php

namespace App\Services;

use App\Traits\ExcelDownloadableTrait;

/**
 * Clase PaymentRequestReportGenerator
 * 
 * Clase de dominio encargada de preparar los datos y la estructura para el reporte
 * de "Solicitud de Pagos". Utiliza el trait de infraestructura para gestionar la descarga.
 */
class PaymentRequestReportGenerator
{
    use ExcelDownloadableTrait;

    /**
     * Definición estática de las cabeceras del reporte según requerimiento.
     */
    public const REPORT_HEADERS = [
        "ID",
        "ESTADO",
        "PRIORIDAD",
        "FECHA / HORA",
        "TIPO VIAJE",
        "CLIENTE",
        "RUT CLIENTE",
        "PROVEEDOR",
        "RUT",
        "SERVICIO",
        "CANTIDAD",
        "MONTO",
        "CTA. CORRIENTE",
        "EMAIL",
        "NUM. IE / IMPO",
        "BOOKING / BL",
        "TRANSPORTE",
        "FECHA PAGO FINANZAS",
        "USUARIO",
        "NUM NC",
        "NOTA"
    ];

    /**
     * Procesa la colección de datos y dispara la descarga del reporte.
     *
     * @param array|object $rawCollection Colección de datos crudos obtenidos del modelo.
     * @param string $outputPath Opcional: Ruta física para guardar el archivo (útil para testing).
     * @return void
     */
    public function generate($rawCollection, string $outputPath = ''): void
    {
        $mappedData = [];

        foreach ($rawCollection as $item) {
            // Convertimos a objeto si es un arreglo para facilitar el acceso
            $row = (object) $item;

            // Mapeo riguroso de cada campo asegurando que coincida con el orden de las cabeceras
            $mappedData[] = [
                $row->id ?? '',
                $row->estado ?? '',
                $row->prioridad ?? '0',
                $row->fechacreacion ?? '',
                $row->tipoembarque ?? '',
                $row->cliente ?? '',
                $row->rut ?? '', // Este parece ser el RUT del cliente en este contexto
                $row->proveedor ?? '', // ID del proveedor
                $row->rut ?? '', // El modelo parece retornar un solo campo 'rut'
                $row->nombreservicio ?? '',
                $row->cantidad ?? '0',
                $row->monto ?? '0',
                $row->cuenta ?? '',
                $row->correo ?? '',
                $row->instructivo ?? '',
                $row->booking ?? '',
                $row->motonave ?? '',
                $row->fechapagado ?? '',
                $row->usuario ?? '',
                $row->notadecobro ?? '',
                $row->obs ?? ''
            ];
        }

        // Invocamos el método del Trait para generar y descargar el archivo
        $this->downloadExcel(
            'Payment_Request_Report',
            self::REPORT_HEADERS,
            $mappedData,
            $outputPath
        );
    }
}
