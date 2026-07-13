<?php

require_once "ControladorBase.php";
require_once "modelo/impo_solicitud_pago.modelo.php";
require_once "Log.php";
require_once "controlador/CorreosGraph.php";

class ImpoSolicitudPago extends ControladorBase
{
    use \App\Traits\ImpoStorageTrait;

    /**
     * Obtener todas las solicitudes asociadas a un Expediente de Importación
     */
    public function indexByExpediente($params)
    {
        $token = $this->validar_token();

        // Extraer el ID correctamente desde la URI
        $uri_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        $uri = explode('/', $uri_path);
        $impo_expediente_id = end($uri);

        $antes = "Listar Pagos por Expediente: " . $impo_expediente_id;
        $despues = "N/A";
        Log::create($token, "ImpoSolicitudPago", "Listar por Expediente", $antes, $despues);

        try {
            $resultado = ModeloImpoSolicitudPago::indexByExpediente($impo_expediente_id);

            // Inyectar el prefijo formateado desde el diccionario
            require_once "app/Services/PrefixDictionary.php";
            $prefijo = \App\Services\PrefixDictionary::PAGO_IMPORTACION;

            if (is_array($resultado)) {
                foreach ($resultado as &$item) {
                    $item['id_formateado'] = $prefijo . $item['id'];
                }
            }

            echo json_encode(array("status" => 200, "detalle" => $resultado), true);
        } catch (Exception $e) {
            echo json_encode(array("status" => 500, "detalle" => $e->getMessage()), true);
        }
        return;
    }

    /**
     * Crear una nueva solicitud de pago de importación
     */
    public function create()
    {
        $token = $this->validar_token();

        // Sanitización y validación estricta de monto
        $montoStr = trim($_POST["monto"] ?? '');
        $montoLimpio = str_replace(',', '.', $montoStr);

        $datos = array(
            "impo_expediente_id" => !empty($_POST["impo_expediente_id"]) ? $_POST["impo_expediente_id"] : null,
            "proveedor_id" => !empty($_POST["proveedor_id"]) ? $_POST["proveedor_id"] : null,
            "banco_id" => !empty($_POST["banco_id"]) ? $_POST["banco_id"] : null,
            "tipocuenta_id" => !empty($_POST["tipocuenta_id"]) ? $_POST["tipocuenta_id"] : null,
            "cuenta_id" => !empty($_POST["cuenta_id"]) ? $_POST["cuenta_id"] : null,
            "servicio_id" => !empty($_POST["servicio_id"]) ? $_POST["servicio_id"] : null,
            "tipo_servicio_id" => !empty($_POST["tipo_servicio_id"]) ? $_POST["tipo_servicio_id"] : null,
            "cantidad" => !empty($_POST["cantidad"]) ? $_POST["cantidad"] : null,
            "monto" => is_numeric($montoLimpio) ? $montoLimpio : null,
            "moneda_id" => !empty($_POST["moneda_id"]) ? $_POST["moneda_id"] : null,
            "observaciones" => !empty($_POST["observaciones"]) ? trim($_POST["observaciones"]) : null,
            "usuario_creacion" => !empty($_POST["usuario"]) ? $_POST["usuario"] : null
        );

        $antes = "Crear nueva solicitud de pago de impo";
        $despues = json_encode($datos);
        Log::create($token, "ImpoSolicitudPago", "Crear", $antes, $despues);

        // Validaciones básicas
        if (!$datos["impo_expediente_id"] || !$datos["proveedor_id"] || !$datos["monto"]) {
            echo json_encode(array("status" => 400, "detalle" => "Faltan datos obligatorios o monto no es numerico"), true);
            return;
        }

        require_once "modelo/clientes.modelo.php";
        require_once "modelo/importacion.modelo.php";

        try {
            // 1. Obtener datos del expediente para cliente
            $expediente = ModeloImportacion::show("impo_expediente", $datos["impo_expediente_id"]);
            if (!$expediente) {
                echo json_encode(array("status" => 404, "detalle" => "Expediente no encontrado"), true);
                return;
            }

            // Encontrar ID del cliente real
            $pdo = Conexion::conectar();
            $stmtC = $pdo->prepare("SELECT id FROM clientes WHERE rut = :rut1 OR id = :rut2 LIMIT 1");
            $stmtC->bindParam(":rut1", $expediente["rut_importador"], PDO::PARAM_STR);
            $stmtC->bindParam(":rut2", $expediente["rut_importador"], PDO::PARAM_STR);
            $stmtC->execute();
            $clienteDB = $stmtC->fetch(PDO::FETCH_ASSOC);
            $stmtC->closeCursor();
            
            if (!$clienteDB) {
                echo json_encode(array("status" => 404, "detalle" => "Cliente no encontrado para validar crédito"), true);
                return;
            }
            $cliente_id = $clienteDB["id"];

            // 2. Lógica de cascada: Anticipo -> Crédito
            $monto_sp2 = (float) $datos["monto"];
            $monto_cubierto_anticipo = 0;
            $monto_cubierto_credito = 0;

            $anticipo_total = ModeloImpoSolicitudPago::obtenerAnticipoTotal($datos["impo_expediente_id"]);
            $anticipo_consumido = ModeloImpoSolicitudPago::obtenerAnticipoConsumido($datos["impo_expediente_id"]);
            $anticipo_disponible = $anticipo_total - $anticipo_consumido;

            if ($anticipo_disponible > 0) {
                if ($anticipo_disponible >= $monto_sp2) {
                    $monto_cubierto_anticipo = $monto_sp2;
                    $monto_falta = 0;
                } else {
                    $monto_cubierto_anticipo = $anticipo_disponible;
                    $monto_falta = $monto_sp2 - $anticipo_disponible;
                }
            } else {
                $monto_falta = $monto_sp2;
            }

            // 3. Consumir crédito si el anticipo no cubrió
            if ($monto_falta > 0) {
                // Consumir (positivo descuenta el saldo en nuestra lógica si tratamos crédito como cupo limitante)
                // Usamos la transacción con bloqueo FOR UPDATE
                $resCredito = ModeloClientes::modificarCreditoTransaction($cliente_id, -$monto_falta); 
                
                if (!$resCredito["exito"]) {
                    echo json_encode(array("status" => 400, "detalle" => "Error de concurrencia: " . $resCredito["error"]), true);
                    return;
                }
                
                // Si el crédito quedó negativo, superamos el cupo. Revertimos y abortamos.
                if ($resCredito["nuevoCredito"] < 0) {
                    ModeloClientes::modificarCreditoTransaction($cliente_id, $monto_falta); // Revertir sumando de vuelta
                    echo json_encode(array("status" => 400, "detalle" => "El cliente no tiene crédito disponible."), true);
                    return;
                }
                $monto_cubierto_credito = $monto_falta;
            }

            $datos["monto_cubierto_anticipo"] = $monto_cubierto_anticipo;
            $datos["monto_cubierto_credito"] = $monto_cubierto_credito;

            // 4. Guardar
            $respuesta = ModeloImpoSolicitudPago::create($datos);

            echo json_encode(array("status" => 200, "detalle" => $respuesta), true);
        } catch (Exception $e) {
            echo json_encode(array("status" => 500, "detalle" => $e->getMessage()), true);
        }
        return;
    }

    /**
     * Cambiar el estado de una solicitud (ej. a Pagado o Anulado)
     */
    public function updateStatus()
    {
        $token = $this->validar_token();
        $id = $_POST["id"] ?? null;
        $estado = $_POST["estado"] ?? null;

        if (!$id || !$estado) {
            echo json_encode(array("status" => 400, "detalle" => "Faltan datos"), true);
            return;
        }

        $antes = "Estado actual";
        $despues = "Nuevo estado: " . $estado;
        Log::create($token, "ImpoSolicitudPago", "Actualizar Estado", $antes, $despues);

        try {
            $respuesta = ModeloImpoSolicitudPago::updateStatus($id, $estado);

            // Guardar documentos si fueron subidos
            $solicitud_actual = ModeloImpoSolicitudPago::show($id);
            $expediente_id = $solicitud_actual['impo_expediente_id'] ?? 'sin_expediente';
            
            if (!empty($_FILES)) {
                $usuario_id = $token->data->id ?? 1;
                foreach ($_FILES as $key => $file) {
                    if (strpos($key, 'documento_') === 0 && $file["error"] == UPLOAD_ERR_OK) {
                        $resultadoArchivo = $this->procesarArchivoImportacion($file, $expediente_id, 'pagos', 'doc_' . $id);
                        if ($resultadoArchivo) {
                            $tipo_documento = 'Comprobante';
                            ModeloImpoSolicitudPago::guardarDocumento($id, $tipo_documento, $resultadoArchivo, $usuario_id);
                        }
                    }
                }
            }

            // Si es estado 4 (Pagado), enviamos correo con los adjuntos usando CorreosGraph
            if ($estado == 4) {
                ob_start();
                $correos = new CorreosGraph();
                $correos->proceso([
                    "aviso" => "9",
                    "indice" => $id,
                    "estado" => $estado
                ]);
                ob_end_clean();
            }

            echo json_encode(array("status" => 200, "detalle" => $respuesta), true);
        } catch (Exception $e) {
            echo json_encode(array("status" => 500, "detalle" => $e->getMessage()), true);
        }
        return;
    }

    /**
     * Eliminar (Anular) lógicamente una solicitud
     */
    public function delete($id)
    {
        $token = $this->validar_token();

        $antes = "Solicitud a anular: " . $id;
        $despues = "Anulado";
        Log::create($token, "ImpoSolicitudPago", "Anular", $antes, $despues);

        try {
            // Obtener solicitud para revertir fondos exactos antes de anular
            require_once "modelo/clientes.modelo.php";
            require_once "modelo/importacion.modelo.php";
            
            $solicitud = ModeloImpoSolicitudPago::show($id);
            if ($solicitud && $solicitud["estado"] != 3) {
                // Devolver el crédito consumido si hubo
                if ((float)$solicitud["monto_cubierto_credito"] > 0) {
                    $expediente = ModeloImportacion::show("impo_expediente", $solicitud["impo_expediente_id"]);
                    if ($expediente) {
                        $pdo = Conexion::conectar();
                        $stmtC = $pdo->prepare("SELECT id FROM clientes WHERE rut = :rut OR id = :rut LIMIT 1");
                        $stmtC->bindParam(":rut", $expediente["rut_importador"], PDO::PARAM_STR);
                        $stmtC->execute();
                        $clienteDB = $stmtC->fetch(PDO::FETCH_ASSOC);
                        $stmtC->closeCursor();
                        
                        if ($clienteDB) {
                            $monto_devolver = (float)$solicitud["monto_cubierto_credito"];
                            // Reponemos sumando
                            ModeloClientes::modificarCreditoTransaction($clienteDB["id"], $monto_devolver);
                        }
                    }
                }
            }

            $respuesta = ModeloImpoSolicitudPago::delete($id);

            echo json_encode(array("status" => 200, "detalle" => $respuesta), true);
        } catch (Exception $e) {
            echo json_encode(array("status" => 500, "detalle" => $e->getMessage()), true);
        }
        return;
    }

    /**
     * Auxiliares para cargar select dinámicos
     */
    public function getBancosProveedor($params)
    {
        $token = $this->validar_token();

        $uri_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        $uri = explode('/', $uri_path);
        $proveedor_id = end($uri);

        require_once "modelo/solicitudesdepago.modelo.php";
        $resultado = ModeloSolicitudesdepago::solicitudesdepagobancosproveedor("solicitudesdepago", $proveedor_id);
        echo json_encode(array("status" => 200, "detalle" => $resultado), true);
    }

    public function getTiposCuenta($params)
    {
        $token = $this->validar_token();

        $uri_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        $uri = explode('/', $uri_path);
        // uri = [..., 'impo-pagos', 'tipos-cuenta', PROVEEDOR, BANCO]
        $banco_id = end($uri);
        $proveedor_id = prev($uri);

        require_once "modelo/solicitudesdepago.modelo.php";
        $datos = array("proveedor" => $proveedor_id, "banco" => $banco_id);
        $resultado = ModeloSolicitudesdepago::solicitudesdepagotipo("solicitudesdepago", $datos);
        echo json_encode(array("status" => 200, "detalle" => $resultado), true);
    }

    public function getCuentas($params)
    {
        $token = $this->validar_token();

        $uri_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        $uri = explode('/', $uri_path);
        // uri = [..., 'impo-pagos', 'cuentas', PROVEEDOR, BANCO, TIPOCUENTA]
        $tipocuenta_id = end($uri);
        $banco_id = prev($uri);
        $prov_id = prev($uri);

        require_once "modelo/solicitudesdepago.modelo.php";
        $datos = array("proveedor" => $prov_id, "banco" => $banco_id, "tipocuenta" => $tipocuenta_id);
        $resultado = ModeloSolicitudesdepago::solicitudesdepagocuenta("solicitudesdepago", $datos);
        echo json_encode(array("status" => 200, "detalle" => $resultado), true);
    }

    public function getTiposServicio($params)
    {
        $token = $this->validar_token();
        require_once "modelo/solicitudesdepago.modelo.php";
        // En el sistema original, los tipos de servicio no están filtrados por el servicio padre
        $resultado = ModeloSolicitudesdepago::index("tiposervicioproveedores");
        echo json_encode(array("status" => 200, "detalle" => $resultado), true);
    }

    /**
     * Obtiene los expedientes que tienen solicitudes pendientes de nota de cobro
     */
    public function obtsolicitudesdepagoproc()
    {
        $token = $this->validar_token();
        $antes = "Listar Registros INDEX Impo";
        $despues = "N/A";
        Log::create($token, "ImpoSolicitudPago", "Listar Todo", $antes, $despues);
        
        $certificacion = ModeloImpoSolicitudPago::obtsolicitudesdepagoproc();
        
        echo json_encode(array("status" => 200, "detalle" => $certificacion), true);
        return;
    }

    /**
     * Crea un nuevo registro de nota de cobro agrupador
     */
    public function createnota($datos)
    {
        $token = $this->validar_token();
        
        $datosArray = array(
            "indice" => $_POST["indice"] ?? null,
            "total" => $_POST["total"] ?? null,
            "usuario" => $_POST["usuario"] ?? $token->data->id
        );
        
        $antes = "N/A";
        $despues = json_encode($datosArray);
        Log::create($token, "ImpoSolicitudPago", "Nuevo nota", $antes, $despues);
        
        $create = ModeloImpoSolicitudPago::createnota($datosArray);
        echo json_encode($create, true);
        return;
    }

    /**
     * Actualiza la Solicitud de Pago asignándole la Nota de Cobro
     */
    public function updatenota($datos)
    {
        $token = $this->validar_token();
        $datosArray = array(
            "id" => $_POST["id"] ?? null,
            "nota" => $_POST["nota"] ?? null,
            "usuario" => $_POST["usuario"] ?? $token->data->id
        );
        
        $antes = "N/A";
        $despues = json_encode($datosArray);
        Log::create($token, "ImpoSolicitudPago", "Update nota", $antes, $despues);
        
        $create = ModeloImpoSolicitudPago::updatenota($datosArray);
        echo json_encode(array("status" => 200, "detalle" => $create), true);
        return;
    }
}
