<?php

require_once "conexion.php";

class ModeloControlDocumental
{
    /**
     * Devuelve los Documentos asociados a una OT.
     * Esqueleto inicial para evitar que la página falle mientras se desarrolla la consulta real.
     */
    public static function mostrarDocumentosOt($ot)
    {
        // NOTA: Esta es una data dummy para que la interfaz cargue correctamente.
        // Se debe reemplazar con la consulta SQL real proporcionada por el usuario en el siguiente paso.
        $datosDummy = [
            [
                "documento" => "BL Original",
                "tipo" => "Documento de Transporte",
                "estado" => "Recibido",
                "fecha_emision" => "2026-07-01",
                "referencia" => "BL-4421"
            ],
            [
                "documento" => "Certificado de Origen",
                "tipo" => "Certificado",
                "estado" => "Pendiente",
                "fecha_emision" => "-",
                "referencia" => "-"
            ]
        ];

        // Simularemos que si el OT no es nulo devuelve esta data, o array vacío si no hay.
        return $datosDummy;
    }
}
