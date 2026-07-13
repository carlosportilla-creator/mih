<?php
require_once "ControladorBase.php";
require_once "modelo/liquidacion.modelo.php";
require_once "Log.php";

class Liquidacion extends ControladorBase
{

    public function index()
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "controlembarque";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloLiquidacion::index("dus_encabezado");
        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($controlembarque, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }
    public function indexfinal()
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "controlembarque";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloLiquidacion::indexfinal("dus_encabezado");
        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($controlembarque, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }
    public function indexliquidado()
    {
        try {
            $fechaInicio = isset($_GET["fecha_inicio"]) ? $_GET["fecha_inicio"] : null;
            $fechaFin = isset($_GET["fecha_fin"]) ? $_GET["fecha_fin"] : null;

            $token = $this->validar_token();
            $antes = "Listar Registros INDEX";
            $despues = "N/A";
            $tipo = "controlembarque";
            $funcion =  "Listar Todo";
            $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
            $controlembarque = ModeloLiquidacion::indexliquidado("dus_encabezado", $fechaInicio, $fechaFin);
            if (!empty($controlembarque)) {
                $json = array(
                    "status" => 200,
                    "detalle" => $controlembarque
                );
                echo json_encode($controlembarque, JSON_INVALID_UTF8_SUBSTITUTE);
                return;
            } else {
                $json = array(
                    "status" => 404,
                    "total_registros" => 0,
                    "detalles" => "No hay ningún  registrado"
                );
                echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
                return;
            }
        } catch (\Throwable $th) {
            http_response_code(500);
            echo json_encode(["status" => 500, "detalles" => "Error fatal en backend: " . $th->getMessage()]);
            return;
        }
    }



    public function indexliquidado2()
    {
        try {
            $fechaInicio = isset($_GET["fecha_inicio"]) ? $_GET["fecha_inicio"] : null;
            $fechaFin = isset($_GET["fecha_fin"]) ? $_GET["fecha_fin"] : null;

            $token = $this->validar_token();
            $antes = "Listar Registros INDEX";
            $despues = "N/A";
            $tipo = "controlembarque";
            $funcion =  "Listar Todo";
            $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
            $controlembarque = ModeloLiquidacion::indexliquidado2("dus_encabezado", $fechaInicio, $fechaFin);
            if (!empty($controlembarque)) {
                $json = array(
                    "status" => 200,
                    "detalle" => $controlembarque
                );
                echo json_encode($controlembarque, JSON_INVALID_UTF8_SUBSTITUTE);
                return;
            } else {
                $json = array(
                    "status" => 404,
                    "total_registros" => 0,
                    "detalles" => "No hay ningún  registrado"
                );
                echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
                return;
            }
        } catch (\Throwable $th) {
            http_response_code(500);
            echo json_encode(["status" => 500, "detalles" => "Error fatal en backend: " . $th->getMessage()]);
            return;
        }
    }



    public function obtliquidacion($datos)
    {


        $datos = array(
            "liquidacion" => $_POST["liquidacion"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $datos;
        $tipo = "Obt liquidacion";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $facturacion = ModeloLiquidacion::show("liquidacion", $datos);
        if (!empty($facturacion)) {
            $json = array(
                "status" => 200,
                "detalle" => $facturacion
            );
            echo json_encode($facturacion, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($facturacion, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }


    public function obtliquidacionid($datos)
    {


        $datos = array(
            "liquidacion" => $_POST["liquidacion"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $datos["liquidacion"];
        $tipo = "Obt liquidacion";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $facturacion = ModeloLiquidacion::showid("liquidacion", $datos);
        if (!empty($facturacion)) {
            $json = array(
                "status" => 200,
                "detalle" => $facturacion
            );
            echo json_encode($facturacion, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($facturacion, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function obtliquidacionfinal($datos)
    {

        $auxliquidacion = $_POST["liquidacion"];

        $datos = array(
            "liquidacion" => $auxliquidacion,
            "usuario" => $_POST["usuario"]
        );


        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $datos["liquidacion"];
        $tipo = "Obt liquidacion";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $auxcantidad = ModeloLiquidacion::cantidadliquidado("liquidacion", $auxliquidacion);

        $cantidad = $auxcantidad[0]->cantidad;


        //INFO PARA HONORARIOS
        if ($cantidad == 0) {
            $liquidacion = ModeloLiquidacion::obtliquidacionfinal("liquidacion", $datos);
            if (!empty($liquidacion)) {
                $json = array(
                    "status" => 201,
                    "detalle" => $liquidacion
                );
                echo json_encode($liquidacion, JSON_INVALID_UTF8_SUBSTITUTE);
                return;
            } else {
                $json = array(
                    "status" => 404,
                    "total_registros" => 0,
                    "detalles" => "No hay ningún  registrado"
                );
                echo json_encode($liquidacion, JSON_INVALID_UTF8_SUBSTITUTE);
                return;
            }
        }
        //INFO PARA SERVICIOS
        if ($cantidad > 0) {

            $liquidacion = ModeloLiquidacion::obtliquidacionfinalservicios("liquidacion", $auxliquidacion);

            if (!empty($liquidacion)) {
                $json = array(
                    "status" => 201,
                    "detalle" => $liquidacion
                );
                echo json_encode($liquidacion, JSON_INVALID_UTF8_SUBSTITUTE);
                return;
            } else {
                $json = array(
                    "status" => 404,
                    "total_registros" => 0,
                    "detalles" => "No hay ningún  registrado"
                );
                echo json_encode($liquidacion, JSON_INVALID_UTF8_SUBSTITUTE);
                return;
            }
        }
    }

    public function nuevoliquidado($datos)
    {

        $datos = array(
            "id" => $_POST["id"],
            "tipo" => $_POST["tipo"],
            "factura" => $_POST["factura"],
            "dolar" => $_POST["dolar"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . json_encode($datos);
        $tipo = "nuevo liquidado";
        $funcion =  "Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $liquidacion = ModeloLiquidacion::nuevoliquidado("liquidado", $datos);
        if (!empty($liquidacion)) {
            $json = array(
                "status" => 200,
                "detalle" => $liquidacion
            );
            echo json_encode($liquidacion, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }



    public function nuevoliquidadodetalle($datos)
    {

        $datos = array(
            "liquidado" => $_POST["liquidado"],
            "item" => $_POST["item"],
            "dus" => $_POST["dus"],
            "puertoembarque" => $_POST["puertoembarque"],
            "referencia" => $_POST["referencia"],
            "especie" => $_POST["especie"],
            "tarifa" => $_POST["tarifa"],
            "cajas" => $_POST["cajas"],
            "pallets" => $_POST["pallets"],
            "honorario" => $_POST["honorario"],
            "usuario" => $_POST["usuario"]
        );

        // [SECURE] Intercepción de Matemática Financiera para Liquidación de Honorarios
        // Ignoramos los valores inyectables de volumen y tarifas enviados desde el Frontend
        if (isset($_POST["dus"]) && $_POST["dus"] != "1") {
            $datosOficiales = ModeloLiquidacion::obtenerTarifaSeguraPorItem($_POST["item"]);
            if ($datosOficiales) {
                // 1. Forzar volumen real desde la base de datos
                $datos["cajas"] = floatval($datosOficiales->cajas);
                $datos["pallets"] = floatval($datosOficiales->pallets);

                $tarifa_contenedor = floatval($datosOficiales->tarifa_contenedor);
                $tarifa_pallet = floatval($datosOficiales->tarifa_pallet);
                $precio_agente_contenedor = floatval($datosOficiales->precio_agente_contenedor);
                $precio_agente_pallet = floatval($datosOficiales->precio_agente_pallet);

                // 2. Aplicar regla de negocio dura: Excepciones estricta por RUT
                $rut = isset($datosOficiales->rutexportador) ? $datosOficiales->rutexportador : "";
                
                $puertoEspecial = (isset($_POST["puertoembarque"]) && ($_POST["puertoembarque"] == "906" || $_POST["puertoembarque"] == "904"));
                if(isset($datosOficiales->codigopuertoembarque51)) {
                    $puertoEspecial = $datosOficiales->codigopuertoembarque51;
                } else {
                    $puertoEspecial = isset($_POST["puertoembarque"]) ? $_POST["puertoembarque"] : "";
                }

                $tipocarga = isset($datosOficiales->tipocarga) ? $datosOficiales->tipocarga : (isset($_POST["tipocarga"]) ? $_POST["tipocarga"] : "1");

                $usarLogicaPallet = ModeloLiquidacion::evaluarUsoLogicaPallet(
                    $rut,
                    $puertoEspecial,
                    $tipocarga,
                    $tarifa_contenedor,
                    $tarifa_pallet,
                    $precio_agente_contenedor,
                    $datos["pallets"]
                );

                if ($usarLogicaPallet) {
                    $volumenCalculo = $datos["pallets"];
                    $tarifaBase = $tarifa_pallet;
                    $precio_agente = $precio_agente_pallet; // FORZAR AGENTE A PALLET
                } else {
                    $volumenCalculo = 1; // Por defecto es contenedor (1 unidad)
                    $tarifaBase = $tarifa_contenedor;
                    $precio_agente = $precio_agente_contenedor;
                }

                // 3. Recalcular el Honorario matemáticamente: (Venta - Costo Agente) * Volumen
                $ventaTotal = $tarifaBase * $volumenCalculo;
                $costoTotal = $precio_agente * $volumenCalculo;
                $honorarioReal = $ventaTotal - $costoTotal;

                // 4. Sobrescribir el payload que irá al modelo
                $datos["tarifa"] = $tarifaBase;
                $datos["honorario"] = $honorarioReal;
            }
        }

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . json_encode($datos);
        $tipo = "nuevo liquidado detalle";
        $funcion =  "Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $liquidacion = ModeloLiquidacion::nuevoliquidadodetalle("liquidado_detalle", $datos);
        if (!empty($liquidacion)) {
            $json = array(
                "status" => 200,
                "detalle" => $liquidacion
            );
            echo json_encode($liquidacion, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }



    public function obthonorario($datos)
    {
        $datos = array(
            "dus" => $_POST["dus"],
            "tipocarga" => $_POST["tipocarga"],
            "usuario" => $_POST["usuario"]
        );

        // Excepción específica para cliente Frusan: siempre forzar tarifa de Pallet (1) para honorario de Agente
        // Se valida estructuralmente por prefijo de RUT Comercial (86381300) en lugar de búsqueda por nombre
        if (isset($_POST["dus"])) {
            $dusPrefix = explode("-", $_POST["dus"])[0];
            $stmt_frusan = Conexion::conectar()->prepare("SELECT 1 FROM dus_exportador 
                                                          WHERE instructivo = (SELECT instructivo FROM dus_encabezado WHERE aduanadespacho = :dus LIMIT 1) 
                                                          AND rutexportador LIKE '86381300%' 
                                                          AND estado = 1 LIMIT 1");
            $stmt_frusan->bindParam(":dus", $dusPrefix, PDO::PARAM_STR);
            $stmt_frusan->execute();
            if ($stmt_frusan->fetchColumn()) {
                $datos["tipocarga"] = "1";
            }
        }


        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $datos;
        $tipo = "Obt HOONORARIO";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $facturacion = ModeloLiquidacion::showhonorario("liquidacion", $datos);
        if (!empty($facturacion)) {
            $json = array(
                "status" => 200,
                "detalle" => $facturacion
            );
            echo json_encode($facturacion, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($facturacion, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function obthonorarioitem($datos)
    {

        $datos = array(
            "dus" => $_POST["dus"],
            "puerto" => $_POST["puerto"],
            "usuario" => $_POST["usuario"]
        );

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $datos;
        $tipo = "OBT HONORARIO";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $facturacion = ModeloLiquidacion::showhonorarioitem("liquidacion", $datos);

        if (!empty($facturacion)) {
            $json = array(
                "status" => 200,
                "detalle" => $facturacion
            );
            echo json_encode($facturacion, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"
            );
            echo json_encode($facturacion, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function obtdetalleConsolidado($datos)
    {
        $datos = array(
            "liquidacion" => $_POST["liquidacion"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $datos["liquidacion"];
        $tipo = "Obt Detalle Consolidado";
        $funcion = "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $facturacion = ModeloLiquidacion::obtdetalleConsolidado("liquidacion", $datos);
        if (!empty($facturacion)) {
            echo json_encode($facturacion, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }

    public function obtliquidacionfinalConsolidado($datos)
    {
        $datos = array(
            "liquidacion" => $_POST["liquidacion"],
            "usuario" => $_POST["usuario"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $datos["liquidacion"];
        $tipo = "Obt Liquidacion Final Consolidado";
        $funcion = "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $facturacion = ModeloLiquidacion::obtliquidacionfinalConsolidado("liquidacion", $datos);
        if (!empty($facturacion)) {
            echo json_encode($facturacion, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún registrado"
            );
            echo json_encode($json, JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
    }
}
