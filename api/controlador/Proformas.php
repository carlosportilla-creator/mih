<?php
require_once "ControladorBase.php";
require_once "modelo/proformas.modelo.php";

class Proformas extends ControladorBase {

    /*=============================================
    MOSTRAR PROFORMAS
    =============================================*/
    public function show($id = null) {
        $token = $this->validar_token();

        if ($id != null && is_array($id) && isset($id['proformas'])) {
            $id = $id['proformas'];
        } elseif ($id != null && !is_array($id)) {
            $id = $id;
        } else {
            $id = null;
        }

        if ($id != null) {
            $respuesta = ModeloProformas::show("id", $id);
        } else {
            $respuesta = ModeloProformas::show(null, null);
        }

        if (!empty($respuesta)) {
            $json = array(
                "status" => 200,
                "detalle" => $respuesta
            );
        } else {
            $json = array(
                "status" => 404,
                "detalle" => "No se encontraron proformas"
            );
        }

        echo json_encode($json, true);
        return;
    }

    /*=============================================
    MOSTRAR PROFORMAS APROBADAS Y DISPONIBLES
    =============================================*/
    public function obtenerAprobadasDisponibles() {
        $token = $this->validar_token();
        $respuesta = ModeloProformas::obtenerAprobadasDisponibles();

        if (!empty($respuesta)) {
            $json = array(
                "status" => 200,
                "detalle" => $respuesta
            );
        } else {
            $json = array(
                "status" => 404,
                "detalle" => "No hay proformas aprobadas disponibles"
            );
        }

        echo json_encode($json, true);
        return;
    }

    /*=============================================
    CREAR PROFORMA
    =============================================*/
    public function create($datos) {
        $token = $this->validar_token();
        $inputData = $_POST;
        if (empty($inputData)) {
            parse_str(file_get_contents('php://input'), $inputData);
        }
        
        error_log("DEBUG PROFORMAS API CREATE: " . json_encode($inputData));
        // Validar regex básicos
        if (
            isset($inputData["cliente_id"]) && preg_match('/^[0-9]+$/', $inputData["cliente_id"]) &&
            isset($inputData["consignante"]) && !empty($inputData["consignante"]) &&
            isset($inputData["moneda_id"]) && preg_match('/^[0-9]+$/', $inputData["moneda_id"])
        ) {
            $payload = array(
                "cliente_id" => $inputData["cliente_id"],
                "consignante" => $inputData["consignante"],
                "moneda_id" => $inputData["moneda_id"],
                "valor_total" => $inputData["valor_total"],
                "fecha_emision" => $inputData["fecha_emision"],
                "observaciones" => $inputData["observaciones"] ?? null,
                "usuario" => $inputData["usuario"] ?? 1
            );

            try {
                $respuesta = ModeloProformas::create($payload);
                $json = array(
                    "status" => 200,
                    "detalle" => "Proforma creada con ID: " . $respuesta
                );
            } catch (Exception $e) {
                $json = array(
                    "status" => 500,
                    "detalle" => $e->getMessage()
                );
            }
        } else {
            $json = array(
                "status" => 400,
                "detalle" => "Datos de entrada inválidos para crear Proforma. Recibido: " . json_encode($inputData)
            );
        }

        echo json_encode($json, true);
        return;
    }

    /*=============================================
    EDITAR PROFORMA
    =============================================*/
    public function update($params) {
        $token = $this->validar_token();
        $inputData = $_POST;
        if (empty($inputData)) {
            parse_str(file_get_contents('php://input'), $inputData);
        }
        
        $id = is_array($params) && isset($params['update']) ? $params['update'] : $params;

        if (
            preg_match('/^[0-9]+$/', $id) &&
            isset($inputData["cliente_id"]) && preg_match('/^[0-9]+$/', $inputData["cliente_id"]) &&
            isset($inputData["consignante"]) && !empty($inputData["consignante"]) &&
            isset($inputData["moneda_id"]) && preg_match('/^[0-9]+$/', $inputData["moneda_id"])
        ) {
            $payload = array(
                "id" => $id,
                "cliente_id" => $inputData["cliente_id"],
                "consignante" => $inputData["consignante"],
                "moneda_id" => $inputData["moneda_id"],
                "valor_total" => $inputData["valor_total"],
                "fecha_emision" => $inputData["fecha_emision"],
                "observaciones" => $inputData["observaciones"] ?? null
            );

            try {
                $respuesta = ModeloProformas::update($payload);
                $json = array(
                    "status" => 200,
                    "detalle" => "Proforma actualizada exitosamente"
                );
            } catch (Exception $e) {
                $json = array(
                    "status" => 500,
                    "detalle" => $e->getMessage()
                );
            }
        } else {
            $json = array(
                "status" => 400,
                "detalle" => "Datos de entrada inválidos para actualizar Proforma"
            );
        }

        echo json_encode($json, true);
        return;
    }

    /*=============================================
    CAMBIAR ESTADO PROFORMA
    =============================================*/
    public function updateEstado($params) {
        $token = $this->validar_token();
        $inputData = $_POST;
        if (empty($inputData)) {
            parse_str(file_get_contents('php://input'), $inputData);
        }
        
        $id = is_array($params) && isset($params['estado']) ? $params['estado'] : $params;
        $estado = $inputData["estado"];

        if (preg_match('/^[0-9]+$/', $id) && in_array($estado, ['Borrador','Emitida','Aceptada','Rechazada','Utilizada'])) {
            try {
                $respuesta = ModeloProformas::updateEstado($id, $estado);
                $json = array(
                    "status" => 200,
                    "detalle" => "Estado actualizado exitosamente"
                );
            } catch (Exception $e) {
                $json = array(
                    "status" => 500,
                    "detalle" => $e->getMessage()
                );
            }
        } else {
            $json = array(
                "status" => 400,
                "detalle" => "Datos de estado inválidos"
            );
        }

        echo json_encode($json, true);
        return;
    }
}
