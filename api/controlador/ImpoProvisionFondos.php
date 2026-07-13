<?php
require_once "modelo/impo_provision_fondos.modelo.php";

class ImpoProvisionFondos
{
    use \App\Traits\ImpoStorageTrait;

    public function index($impo_expediente_id)
    {
        if (is_array($impo_expediente_id)) {
            $impo_expediente_id = reset($impo_expediente_id) ?: "";
        }

        if (!preg_match('/^[0-9]+$/', $impo_expediente_id)) {
            $this->responder(400, "ID de expediente inválido");
            return;
        }

        $respuesta = ModeloImpoProvisionFondos::index($impo_expediente_id);

        $ingresos = ModeloImpoProvisionFondos::totalIngresos($impo_expediente_id);
        $egresos = ModeloImpoProvisionFondos::totalEgresos($impo_expediente_id);
        $saldo = $ingresos - $egresos;

        $json = array(
            "status" => 200,
            "detalle" => $respuesta,
            "resumen" => array(
                "ingresos" => $ingresos,
                "egresos" => $egresos,
                "saldo" => $saldo
            )
        );
        echo json_encode($json, true);
    }

    public function create()
    {
        if (isset($_POST["impo_expediente_id"]) && isset($_POST["monto"])) {

            if (
                !preg_match('/^[0-9]+$/', $_POST["impo_expediente_id"]) ||
                !preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $_POST["monto"])
            ) {
                $this->responder(400, "Formato de datos inválido");
                return;
            }

            $comprobanteUrl = "";
            if (isset($_FILES["comprobante"]) && $_FILES["comprobante"]["error"] == UPLOAD_ERR_OK) {
                $resultadoArchivo = $this->procesarArchivoImportacion($_FILES["comprobante"], $_POST["impo_expediente_id"], 'fondos', 'fondo');
                if ($resultadoArchivo) {
                    $comprobanteUrl = $resultadoArchivo;
                }
            } else if (isset($_POST["comprobante"]) && !empty($_POST["comprobante"])) {
                // Para mantener compatibilidad si envían solo texto
                $comprobanteUrl = $_POST["comprobante"];
            }

            $datos = array(
                "impo_expediente_id" => $_POST["impo_expediente_id"],
                "monto" => $_POST["monto"],
                "fecha" => date("Y-m-d"),
                "comprobante" => $comprobanteUrl,
                "observaciones" => isset($_POST["observaciones"]) ? $_POST["observaciones"] : "",
                "usuario_creacion" => isset($_POST["usuario_creacion"]) ? $_POST["usuario_creacion"] : 1
            );

            $respuesta = ModeloImpoProvisionFondos::create($datos);

            if ($respuesta === "ok") {
                $this->responder(200, "ok");
            } else {
                $this->responder(500, "Error al guardar el registro: " . json_encode($respuesta));
            }
        } else {
            $this->responder(400, "Faltan campos obligatorios");
        }
    }

    public function delete()
    {
        if (isset($_POST["id"])) {
            if (!preg_match('/^[0-9]+$/', $_POST["id"])) {
                $this->responder(400, "ID inválido");
                return;
            }

            $respuesta = ModeloImpoProvisionFondos::delete($_POST["id"]);

            if ($respuesta == "ok") {
                $this->responder(200, "ok");
            } else {
                $this->responder(500, "Error al eliminar el registro");
            }
        } else {
            $this->responder(400, "ID requerido");
        }
    }

    private function responder($codigo, $mensaje)
    {
        $json = array(
            "status" => $codigo,
            "detalle" => $mensaje
        );
        echo json_encode($json, true);
        exit;
    }
}
