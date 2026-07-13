<?php
require_once "ControladorBase.php";
require_once "modelo/importacion.modelo.php";
require_once "modelo/proformas.modelo.php";
require_once "Log.php";
require_once "app/Services/PrefixDictionary.php";

/**
 * Controlador Importacion
 * 
 * Expone la API para gestionar los expedientes maestros de importación,
 * validando permisos, limpiando inputs y manteniendo la auditoría (Log).
 */
class Importacion extends ControladorBase
{
    /**
     * Crea un expediente maestro de importación de forma transaccional.
     *
     * @param array $datos No se usan directamente ya que el estándar actual consume $_POST
     */
    public function create($datos)
    {
        $token = $this->validar_token();

        // 1. Armar payload con validaciones básicas y valores por defecto
        $payload = array(
            // Cabecera
            "codigo_expediente" => null, // Generado automáticamente por el modelo
            "rut_importador" => $_POST["rut_importador"] ?? null,
            "eta_fecha" => $_POST["eta_fecha"] ?? null,
            "semana_planificacion" => $_POST["semana_planificacion"] ?? null,
            "estado_operativo" => $_POST["estado_operativo"] ?? 'En tránsito',
            "fecha_retiro" => $_POST["fecha_retiro"] ?? null,
            "proforma_id" => $_POST["proforma_id"] ?? null,
            "tema_regulatorio_id" => $_POST["tema_regulatorio_id"] ?? null,
            "usuario_creacion" => $_POST["usuario"] ?? null,
            
            // Aduana
            "agente_aduana_id" => $_POST["agente_aduana_id"] ?? null,
            "numero_di" => $_POST["numero_di"] ?? null,
            "fecha_aceptacion_din" => $_POST["fecha_aceptacion_din"] ?? null,
            "numero_dapi" => $_POST["numero_dapi"] ?? null,
            "estado_documental" => $_POST["estado_documental"] ?? null,
            
            // Comercial
            "consignante" => $_POST["consignante"] ?? null,
            "numero_invoice" => $_POST["numero_invoice"] ?? null,
            "intercom_id" => $_POST["intercom_id"] ?? null,
            "moneda_id" => $_POST["moneda_id"] ?? null,
            "valor_fob" => $_POST["valor_fob"] ?? null,
            "valor_total" => $_POST["valor_total"] ?? null,
            
            // Logística
            "tipo_documento_transporte" => $_POST["tipo_documento_transporte"] ?? null,
            "numero_documento_transporte" => $_POST["numero_documento_transporte"] ?? null,
            "nave_id" => $_POST["nave_id"] ?? null,
            "puerto_origen_id" => $_POST["puerto_origen_id"] ?? null,
            "puerto_destino_id" => $_POST["puerto_destino_id"] ?? null,
            "tipo_carga_id" => $_POST["tipo_carga_id"] ?? null,
            "cantidad_bultos" => $_POST["cantidad_bultos"] ?? null,
            "peso_bruto" => $_POST["peso_bruto"] ?? null,
            
            // Financiero
            "valor_cif" => $_POST["valor_cif"] ?? null,
            "tributos_iva" => $_POST["tributos_iva"] ?? null,
            "tributos_derechos" => $_POST["tributos_derechos"] ?? null,
            "estado_pago" => $_POST["estado_pago"] ?? 'Pendiente',
            "fecha_pago" => $_POST["fecha_pago"] ?? null,
            
            // Regulatorio (Múltiples CDA)
            "cdas" => isset($_POST["cdas"]) ? (is_string($_POST["cdas"]) ? json_decode($_POST["cdas"], true) : $_POST["cdas"]) : [],
            
            // Seguro
            "tiene_poliza" => isset($_POST["tiene_poliza"]) ? (int)$_POST["tiene_poliza"] : 1,
            "valor_poliza" => $_POST["valor_poliza"] ?? null,
            "numero_poliza" => $_POST["numero_poliza"] ?? null,
            "detalle_poliza" => $_POST["detalle_poliza"] ?? null,
        );

        // Lógica: Si no tiene póliza, se asume un 2% teórico sobre el valor FOB.
        if ($payload["tiene_poliza"] == 0 && !empty($payload["valor_fob"])) {
            $fobNum = (float) str_replace(',', '.', $payload["valor_fob"]);
            $payload["valor_poliza"] = $fobNum * 0.02;
        }

        // Sanitizar strings y convertir strings vacíos a null para evitar errores SQL en campos de fecha o enteros
        foreach ($payload as $key => $value) {
            if (is_string($value)) {
                $value = trim($value);
            }
            if ($value === "") {
                $payload[$key] = null;
            } else {
                $payload[$key] = $value;
            }
        }

        // 2. Validación de Proforma
        if (empty($payload["proforma_id"])) {
            $json = array("status" => 400, "detalle" => "Error: Se requiere una Proforma para crear la Importación.");
            echo json_encode($json, true);
            return;
        }

        $proforma = ModeloProformas::show("id", $payload["proforma_id"]);
        if (!$proforma || $proforma["estado"] !== "Aceptada") {
            $json = array("status" => 400, "detalle" => "Error: La Proforma no existe o no está Aceptada.");
            echo json_encode($json, true);
            return;
        }

        // 3. Registro de auditoría
        $antes = "N/A";
        $despues = json_encode($payload);
        $tipo = "Importacion";
        $funcion = "Nuevo Expediente Maestro";
        Log::create($token, $tipo, $funcion, $antes, $despues);

        // 4. Inserción Transaccional a través del Modelo
        $create = ModeloImportacion::create("impo_expediente", $payload);

        // 5. Manejo de respuesta
        if (isset($create["status"]) && $create["status"] == 500) {
            echo json_encode($create, true);
            return;
        }

        // Marcar proforma como utilizada
        ModeloProformas::updateEstado($payload["proforma_id"], "Utilizada");

        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);
        return;
    }

    /**
     * Obtiene el listado general de importaciones
     */
    public function index()
    {
        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Importacion";
        $funcion = "Listar Todo";
        Log::create($token, $tipo, $funcion, $antes, $despues);

        $importaciones = ModeloImportacion::index("impo_expediente");

        if (!empty($importaciones)) {
            // Inyectar el código formateado visualmente con el prefijo oficial
            foreach ($importaciones as $key => $item) {
                if (is_object($item)) {
                    $item->codigo_formateado = \App\Services\PrefixDictionary::EXPEDIENTE_IMPORTACION . '-' . $item->id;
                } else {
                    $importaciones[$key]['codigo_formateado'] = \App\Services\PrefixDictionary::EXPEDIENTE_IMPORTACION . '-' . $item['id'];
                }
            }

            $json = array(
                "status" => 200,
                "detalle" => $importaciones
            );
            // El cliente JS (importacion.js) espera el wrapper con status y detalle
            echo json_encode($json, true);
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay registros de importación."
            );
            echo json_encode($json, true);
        }
        return;
    }

    /**
     * Obtiene el detalle completo de una importacion específica
     */
    public function show($id)
    {
        $token = $this->validar_token();
        
        $idExpediente = is_array($id) && isset($id["importacion"]) ? $id["importacion"] : $id;
        
        $importacion = ModeloImportacion::show("impo_expediente", $idExpediente);

        if (!empty($importacion)) {
            // Inyectar el código formateado
            if (is_object($importacion)) {
                $importacion->codigo_formateado = \App\Services\PrefixDictionary::EXPEDIENTE_IMPORTACION . '-' . $importacion->id;
            } else {
                $importacion['codigo_formateado'] = \App\Services\PrefixDictionary::EXPEDIENTE_IMPORTACION . '-' . $importacion['id'];
            }

            $json = array(
                "status" => 200,
                "detalle" => $importacion
            );
            echo json_encode($json, true);
        } else {
            $json = array(
                "status" => 404,
                "detalles" => "No se encontró el expediente solicitado."
            );
            echo json_encode($json, true);
        }
        return;
    }

    /**
     * Actualiza una importación existente
     */
    public function update($id)
    {
        $token = $this->validar_token();
        $datos = $this->get_data();

        $idExpediente = is_array($id) && isset($id["update"]) ? $id["update"] : $id;

        if (empty($idExpediente)) {
            $json = array("status" => 404, "detalle" => "ID no proporcionado");
            echo json_encode($json, true);
            return;
        }

        // Sanitización rápida para nulos en lugar de strings vacíos
        $sanitized_data = [];
        foreach ($datos as $key => $val) {
            if ($val === "" || $val === "null") {
                $sanitized_data[$key] = null;
            } else {
                $sanitized_data[$key] = $val;
            }
        }
        $sanitized_data["id"] = $idExpediente;

        // Lógica: Si no tiene póliza, se asume un 2% teórico sobre el valor FOB.
        if (isset($sanitized_data["tiene_poliza"]) && $sanitized_data["tiene_poliza"] == 0 && !empty($sanitized_data["valor_fob"])) {
            $fobNum = (float) str_replace(',', '.', $sanitized_data["valor_fob"]);
            $sanitized_data["valor_poliza"] = $fobNum * 0.02;
        }

        $antes = "ID " . $idExpediente;
        $despues = "Expediente Actualizado";
        Log::create($token, "Importacion", "Actualizar", $antes, $despues);

        $update = ModeloImportacion::update("impo_expediente", $sanitized_data);

        if ($update == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "ok"
            );
        } else {
            $json = array(
                "status" => 500,
                "detalle" => $update["detalle"] ?? "Error interno al actualizar"
            );
        }
        echo json_encode($json, true);
        return;
    }
}
