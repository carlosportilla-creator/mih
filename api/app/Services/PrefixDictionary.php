<?php

namespace App\Services;

class PrefixDictionary
{
    // Prefijos para Solicitudes de Pago (SP)
    const PAGO_EXPORTACION = "SP1"; // EXPO = 1
    const PAGO_IMPORTACION = "SP2"; // IMPO = 2
    const PAGO_AGENTE      = "SP3"; // AGENTE = 3

    // Prefijos para Expedientes (EX)
    const EXPEDIENTE_EXPORTACION = "EX1";
    const EXPEDIENTE_IMPORTACION = "EX2";

    // Prefijos para Notas de Cobro (2 letras + 2 números)
    const NOTA_COBRO_EXPORTACION = "NK1";
    const NOTA_COBRO_IMPORTACION = "NK2";

    // Prefijos para Liquidaciones
    const LIQUIDACION_EXPORTACION = "LT1";
    const LIQUIDACION_IMPORTACION = "LT2";

    /**
     * Obtener el prefijo según el tipo (Helper opcional)
     */
    public static function get($type)
    {
        $prefixes = [
            'pago_impo'       => self::PAGO_IMPORTACION,
            'pago_expo'       => self::PAGO_EXPORTACION,
            'pago_agente'     => self::PAGO_AGENTE,
            'nota_cobro_expo' => self::NOTA_COBRO_EXPORTACION,
            'nota_cobro_impo' => self::NOTA_COBRO_IMPORTACION,
        ];

        return $prefixes[$type] ?? "";
    }

    /**
     * Obtener el código homologado de puerto (2 caracteres) para el TXT RAE.
     * Si el puerto tiene un prefijo declarado manualmente, lo usa.
     * De lo contrario, mantiene la lógica de las primeras 2 letras del nombre.
     * 
     * @param int $id ID del puerto en base de datos.
     * @param string $nombre Nombre del puerto.
     */
    public static function getPuertoRAE($id, $nombre)
    {
        $puertosHomologados = [
            // Ejemplos de homologaciones forzadas solicitadas por el cliente
            // Asumiendo que San Antonio sea ID 3, se agregaría aquí. 
            // 3 => 'SI', 
            240 => 'SV',
        ];

        // Si existe un prefijo explícito declarado, lo usa
        if (isset($puertosHomologados[$id])) {
            return $puertosHomologados[$id];
        }

        // Fallback: Lógica anterior de extraer las 2 primeras letras del nombre
        return strtoupper(substr($nombre ?? 'XX', 0, 2));
    }
}
