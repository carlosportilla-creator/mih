<?php

require_once "ControladorBase.php";
require_once "modelo/clientes.modelo.php";
require_once "modelo/servicios.modelo.php";
require_once "Log.php";

class Clientes extends ControladorBase
{


    public function create()
    {


        $datos = array(
            "razon" => $_POST["razon"],
            "rut" => $_POST["rut"],
            "nombre" => $_POST["nombre"],
            "giro" => $_POST["giro"],
            "correo" => $_POST["correo"],
            "fono" => $_POST["fono"],
            "pais" => $_POST["pais"],
            "region" => $_POST["region"],
            "comuna" => $_POST["comuna"],
            "direccion" => $_POST["direccion"],
            "usuario" => $_POST["usuario"]
        );

        $create = ModeloClientes::create("clientes", $datos);

        $json = array(
            "status" => 200,
            "detalle" => $create
        );

        echo json_encode($json, true);

        return;
    }


    public function obtitemcierre($id)
    {

        $datos = array(
            "item" => $_POST["item"],
            "cliente" => $_POST["cliente"],
            "usuario" => $_POST["usuario"]
        );

        $item =  ModeloClientes::showitemcierre("clientes_cierrenegocio",  $datos);
        /*
            $token = $this->validar_token();
            $antes="Listar Registros INDEX";
            $despues="N/A";
            $tipo = "Obt Item Cierre";
            $funcion = "Listar Todo";
            $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
        

        $servicios =  ModeloServicios::indexitemsclientes("servicios_items",  $id["serviciositemsprecio"]);

        $json = array(

          "status"=>200,
          "detalle"=>$servicios

        );


        echo json_encode($servicios, true);

        */


        echo json_encode($item, true);
        return;
    }
    public function indexitemsprecio($id)
    {

        /*
              $token = $this->validar_token();
              $antes="Listar Registros INDEX";
              $despues="N/A";
              $tipo = "Servicios Items";
              $funcion = "Listar Todo";
              $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
          */

        $servicios =  ModeloServicios::indexitemsclientes("servicios_items",  $id["serviciositemsprecio"]);

        $json = array(
            "status" => 200,
            "detalle" => $servicios
        );


        echo json_encode($servicios, true);

        return;
    }

    /*=============================================
	Mostrar una sola CLIENTE
	=============================================*/
    public function show($id)
    {

        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["clientes"];
        $tipo = "Clientes";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $clientes = ModeloClientes::show("clientes", $id["clientes"]);

        if (!empty($clientes)) {

            $json = array(

                "status" => 200,
                "detalle" => $clientes

            );

            echo json_encode($json, true);
            return;
        } else {

            $json = array(

                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"

            );

            echo json_encode($json, true);

            return;
        }
    }

    public function showconsig($id)
    {



        $clientes = ModeloClientes::showconsig("clientes_consignatarios", $id["clientesconsig"]);

        if (!empty($clientes)) {

            $json = array(

                "status" => 200,
                "detalle" => $clientes

            );

            echo json_encode($clientes, true);
            return;
        } else {

            $json = array(

                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"

            );

            echo json_encode($json, true);

            return;
        }
    }

    public function showavisos($id)
    {



        $clientes = ModeloClientes::showavisos("clientes_avisos", $id["clientesavisos"]);

        if (!empty($clientes)) {

            $json = array(

                "status" => 200,
                "detalle" => $clientes

            );

            echo json_encode($clientes, true);
            return;
        } else {

            $json = array(

                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"

            );

            echo json_encode($json, true);

            return;
        }
    }
    public function showvariedades($id)
    {



        $clientes = ModeloClientes::showvariedades("clientes_variedades", $id["clientesvariedades"]);

        if (!empty($clientes)) {

            $json = array(

                "status" => 200,
                "detalle" => $clientes

            );

            echo json_encode($clientes, true);
            return;
        } else {

            $json = array(

                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"

            );

            echo json_encode($json, true);

            return;
        }
    }

    public function showagentepuerto($id)
    {


        $clientes = ModeloClientes::showagentepuerto("clientes_agente_puerto", $id["clientesagentepuerto"]);

        if (!empty($clientes)) {

            $json = array(

                "status" => 200,
                "detalle" => $clientes

            );

            echo json_encode($clientes, true);
            return;
        } else {

            $json = array(

                "status" => 404,
                "total_registros" => 0,
                "detalles" => "No hay ningún  registrado"

            );

            echo json_encode($json, true);

            return;
        }
    }


    /*=============================================
	 DESPLEGAR CLIENTEES
	 =============================================*/

    public function index()
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Clientes";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


        $clientes =  ModeloClientes::index("clientes");

        $json = array(

            "status" => 200,
            "detalle" => $clientes

        );


        echo json_encode($clientes, true);

        return;
    }


    public function indexselect()
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Clientes - Select";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


        $clientes =  ModeloClientes::index("clientes");

        $respuesta = '  <option value="0">Seleccione</option>';

        foreach ($clientes as $key => $value) {
            if ($value->estado == "1") {
                $respuesta = $respuesta . '<option value="' . $value->id . '" value-direccion="' . $value->direccion . '" value-comuna="' . $value->codigocomuna . '" value-razon="' . $value->razon . '" value-correo="' . $value->correo . '"  >' . $value->nombre . '</option>';
            }
        }

        echo  $respuesta;

        return;
    }

    public function indexselectot($id)
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Clientes - Select";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


        $clientes =  ModeloClientes::indexot("clientes", $id["clientesotselect"]);

        $respuesta = '<option value="0">Seleccione</option>';

        foreach ($clientes as $key => $value) {

            $respuesta = $respuesta . '<option value="' . $value->id . '" >' . $value->nombre . '</option>';
        }

        echo  $respuesta;

        return;
    }



    public function acttipoembalaje()
    {
        $datos = array(
            "id" => $_POST["id"],
            "tipo" => $_POST["tipo"],
            "usuario" => $_POST["usuario"]
        );


        $create = ModeloClientes::acttipoembalaje("clientes", $datos);

        $json = array(
            "status" => 200,
            "detalle" => $create
        );

        echo json_encode($json, true);

        return;
    }

    public function createprecioitemact()
    {
        $datos = array(
            "item" => $_POST["item"],
            "precio" => $_POST["precio"],
            "cliente" => $_POST["cliente"],
            "usuario" => $_POST["usuario"]
        );


        $create = ModeloClientes::existeprecioitem("clientes_cierrenegocio", $datos);

        $auxcantidad = $create[0]->cantidad;

        if ($auxcantidad == "0") {
            $create = ModeloClientes::createprecioitem("clientes_cierrenegocio", $datos);
        }


        $json = array(
            "status" => 200,
            "detalle" => $create
        );

        echo json_encode($json, true);

        return;
    }

    public function createprecioitem()
    {
        $datos = array(
            "item" => $_POST["item"],
            "precio" => $_POST["precio"],
            "cliente" => $_POST["cliente"],
            "usuario" => $_POST["usuario"]
        );


        $create = ModeloClientes::createprecioitem("clientes_cierrenegocio", $datos);

        $json = array(
            "status" => 200,
            "detalle" => $create
        );

        echo json_encode($json, true);

        return;
    }


    public function createconsig($datos)
    {


        $datos = array(
            "cliente" => $_POST["cliente"],
            "consignatario" => $_POST["consignatario"],
            "codigo" => isset($_POST["codigo"]) ? $_POST["codigo"] : "",
            "usuario" => $_POST["usuario"]
        );


        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "Clientes Consig";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $create = ModeloClientes::createconsig("clientes_consignatarios", $datos);




        /*=============================================
                 Respuesta del modelo
                 =============================================*/


        $json = array(
            "status" => 200,
            "detalle" => $create
        );

        echo json_encode($json, true);

        return;
        /*
                 if($create == "ok"){

                     $json = array(
                          "status"=>200,
                          "detalle"=>"Registro exitoso, su region ha sido creada"

                     );

                     echo json_encode($json, true);

                     return;

                     }else{

                     $json = array(
                         "status"=>200,
                        "detalle"=>"error al registrar"

                    );

                    echo json_encode($json, true);

                    return;
                 }
                 */
    }

    public function createavisos($datos)
    {


        $datos = array(
            "cliente" => $_POST["cliente"],
            "nombre" => $_POST["nombre"],
            "correo" => $_POST["correo"],
            "tipo" => $_POST["tipo"],
            "usuario" => $_POST["usuario"]
        );


        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "Clientes Consig";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $create = ModeloClientes::createavisos("clientes_avisos", $datos);


        $json = array(
            "status" => 200,
            "detalle" => $create
        );

        echo json_encode($json, true);

        return;
    }


    public function createvariedad($datos)
    {


        $datos = array(
            "cliente" => $_POST["cliente"],
            "variedad" => $_POST["variedad"],
            "homologacion" => $_POST["homologacion"],
            "homologacion_especie" => isset($_POST["homologacion_especie"]) ? $_POST["homologacion_especie"] : "",
            "usuario" => $_POST["usuario"]
        );


        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "Clientes Consig";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $create = ModeloClientes::createvariedad("clientes_variedades", $datos);




        /*=============================================
             Respuesta del modelo
             =============================================*/


        $json = array(
            "status" => 200,
            "detalle" => $create
        );

        echo json_encode($json, true);

        return;
    }

    public function createagentepuerto($datos)
    {


        $datos = array(
            "cliente" => $_POST["cliente"],
            "agente" => $_POST["agente"],
            "puerto" => $_POST["puerto"],
            "usuario" => $_POST["usuario"]
        );


        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "Clientes Agente Puerto";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $create = ModeloClientes::createagentepuerto("clientes_agente_puerto", $datos);




        /*=============================================
             Respuesta del modelo
             =============================================*/


        $json = array(
            "status" => 200,
            "detalle" => $create
        );

        echo json_encode($json, true);

        return;
    }


    /*=============================================
	Editar un CLIENTE
	=============================================*/

    public function update($params)
    {

        $id = $params["clientes"] ?? $params["clientesupdate"] ?? null;

        if (empty($_POST)) {
            parse_str(file_get_contents("php://input"), $datos);
        } else {
            $datos = $_POST;
        }

        /*=============================================
		Validar credenciales del cliente
		=============================================*/


        /*=============================================
					Validar datos
					=============================================*/
        foreach ($datos as $key => $valueDatos) {

            if (isset($valueDatos) && !preg_match('~^[(@/\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\+0-9a-zA-ZñÑáéíóúÁÉÍÓÚ \']*$~', (string)$valueDatos)) {

                $json = array(

                    "status" => 404,
                    "detalle" => "Error en el campo " . $key . "-" . $datos["codigo"] . "-" . $datos["razon"]

                );

                echo json_encode($json, true);

                return;
            }
        }



        //   echo json_encode($id ."-". $datos["codigo"] ."-". $datos["nombre"], true);
        /*=============================================
							Llevar datos al modelo
							=============================================*/





        $datosModel = array(
            "id" => $id,
            "rut" => $datos["codigo"],
            "nombre" => (isset($datos["nombre"]) ? $datos["nombre"] : ""),
            "razon" => (isset($datos["razon"]) ? $datos["razon"] : ""),
            "giro" => (isset($datos["giro"]) ? $datos["giro"] : ""),
            "correo" => (isset($datos["correo"]) ? $datos["correo"] : ""),
            "fono" => (isset($datos["fono"]) ? $datos["fono"] : ""),
            "pais" => (isset($datos["pais"]) ? $datos["pais"] : 1),
            "region" => (isset($datos["region"]) ? $datos["region"] : 0),
            "comuna" => (isset($datos["comuna"]) ? $datos["comuna"] : 0),
            "direccion" => (isset($datos["direccion"]) ? $datos["direccion"] : ""),
            "credito" => (isset($datos["credito"]) ? str_replace(',', '.', $datos["credito"]) : 0),
            "stat" => $datos["stat"]
        );



        $clientes = ModeloClientes::show("clientes", $id);

        // Verificar si hay cambios antes de procesar
        $hayCambios = false;
        if (!empty($clientes)) {
            $actual = (array)$clientes[0];
            if (
                trim($actual["rut"]) != trim($datosModel["rut"]) ||
                trim($actual["nombre"]) != trim($datosModel["nombre"]) ||
                trim($actual["razon"]) != trim($datosModel["razon"]) ||
                trim($actual["giro"]) != trim($datosModel["giro"]) ||
                trim($actual["correo"]) != trim($datosModel["correo"]) ||
                trim($actual["fono"]) != trim($datosModel["fono"]) ||
                $actual["pais"] != $datosModel["pais"] ||
                $actual["region"] != $datosModel["region"] ||
                $actual["comuna"] != $datosModel["comuna"] ||
                trim($actual["direccion"]) != trim($datosModel["direccion"]) ||
                $actual["credito"] != $datosModel["credito"] ||
                $actual["stat"] != $datosModel["stat"]
            ) {
                $hayCambios = true;
            }
        }

        if (!$hayCambios && !empty($clientes)) {
            echo json_encode(array(
                "status" => 200,
                "detalle" => "Sin cambios detectados, registro mantenido"
            ), true);
            return;
        }


        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = json_encode($clientes);
        $despues = json_encode($datosModel);
        $tipo = "Clientes";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $update = ModeloClientes::update("clientes", $datosModel);

        /*=============================================
							Respuesta del modelo
							=============================================*/

        if ($update == "ok") {

            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso, ha sido actualizado"

            );

            echo json_encode($json, true);

            return;
        } else {
            $status = 400;
            $detalle = "Error desconocido";
            if (is_array($update)) {
                $detalle = isset($update["error"]) ? $update["error"] : (isset($update["mensaje"]) ? $update["mensaje"] : "Error desconocido");
                $status = ModeloClientes::obtenerCodigoErrorRUT($detalle);
            }
            $json = array(
                "status" => $status,
                "detalle" => $detalle
            );
            echo json_encode($json, true);
            return;
        }
    }

    /*=============================================
	 ELIMINAR CLIENTE
	 =============================================*/
    public function delete($params)
    {

        $id = $params["clientes"];


        /*=============================================
		 l modelo
		=============================================*/


        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = "id " . $id;
        $tipo = "Clientes";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $delete = ModeloClientes::delete("clientes", $id);

        /*=============================================
			Respuesta del modelo
		 =============================================*/

        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Se ha borrado con exito"
            );

            echo json_encode($json, true);

            return;
        } else {

            $json = array(

                "status" => 404,
                "detalle" => "No está autorizado para borrar "

            );

            echo json_encode($json, true);

            return;
        }
    }

    public function deleteconsignatario($params)
    {

        $id = $params["clientesconsignatario"];


        /*=============================================
		 l modelo
		=============================================*/



        $delete = ModeloClientes::delete("clientes_consignatarios", $id);

        /*=============================================
			Respuesta del modelo
		 =============================================*/

        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Se ha borrado con exito"
            );

            echo json_encode($json, true);

            return;
        } else {

            $json = array(

                "status" => 404,
                "detalle" => "No está autorizado para borrar "

            );

            echo json_encode($json, true);

            return;
        }
    }


    public function deleteaviso($params)
    {

        $id = $params["clientesaviso"];


        /*=============================================
		 l modelo
		=============================================*/



        $delete = ModeloClientes::delete("clientes_avisos", $id);

        /*=============================================
			Respuesta del modelo
		 =============================================*/

        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Se ha borrado con exito"
            );

            echo json_encode($json, true);

            return;
        } else {

            $json = array(

                "status" => 404,
                "detalle" => "No está autorizado para borrar "

            );

            echo json_encode($json, true);

            return;
        }
    }



    public function deletevariedad($params)
    {

        $id = $params["clientesvariedad"];


        /*=============================================
		 l modelo
		=============================================*/



        $delete = ModeloClientes::delete("clientes_variedades", $id);

        /*=============================================
			Respuesta del modelo
		 =============================================*/

        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Se ha borrado con exito"
            );

            echo json_encode($json, true);

            return;
        } else {

            $json = array(

                "status" => 404,
                "detalle" => "No está autorizado para borrar "

            );

            echo json_encode($json, true);

            return;
        }
    }

    public function deleteagentepuerto($params)
    {

        $id = $params["clientesagentepuerto"];


        /*=============================================
		 l modelo
		=============================================*/



        $delete = ModeloClientes::delete("clientes_agente_puerto", $id);

        /*=============================================
			Respuesta del modelo
		 =============================================*/

        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Se ha borrado con exito"
            );

            echo json_encode($json, true);

            return;
        } else {

            $json = array(

                "status" => 404,
                "detalle" => "No está autorizado para borrar "

            );

            echo json_encode($json, true);

            return;
        }
    }

    /**
     * Obtiene los detalles de un cliente a partir de su RUT
     * 
     * @param array $params Parametros de la ruta conteniendo 'rut'
     * @return void
     */
    public function obtclienteporrut($params)
    {
        $token = $this->validar_token();
        $rut = $params["rut"] ?? null;

        if (empty($rut)) {
            $json = array(
                "status" => 400,
                "detalle" => "RUT requerido"
            );
            echo json_encode($json, true);
            return;
        }

        $clientes = ModeloClientes::showbyrut("clientes", $rut);

        if (!empty($clientes)) {
            $json = array(
                "status" => 200,
                "detalle" => $clientes
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "detalle" => "Cliente no encontrado"
            );
            echo json_encode($json, true);
            return;
        }
    }


    public function actConsigHomo($datos)
    {
        if (isset($datos["clientesconsignatariohomo"]) && !empty($datos["clientesconsignatariohomo"])) {
            $id = $datos["clientesconsignatariohomo"];
            $codigo = isset($_POST["codigo"]) ? $_POST["codigo"] : null;
            $usuario = $_POST["usuario"];

            $respuesta = ModeloClientes::actConsigHomo("clientes_consignatarios", $id, $codigo, $usuario);
            if ($respuesta == "ok") {
                $json = array("status" => 200, "detalle" => "ok");
                echo json_encode($json, true);
            } else {
                $json = array("status" => 500, "detalle" => "Error Interno del servidor");
                echo json_encode($json, true);
            }
        }
    }

    public function actVarHomo($datos)
    {
        if (isset($datos["clientesvariedadeshomo"]) && !empty($datos["clientesvariedadeshomo"])) {
            $id = $datos["clientesvariedadeshomo"];
            $homologacion = isset($_POST["homologacion"]) ? $_POST["homologacion"] : null;
            $homologacion_especie = isset($_POST["homologacion_especie"]) ? $_POST["homologacion_especie"] : null;
            $usuario = $_POST["usuario"];

            $respuesta = ModeloClientes::actVarHomo("clientes_variedades", $id, $homologacion, $homologacion_especie, $usuario);
            if ($respuesta == "ok") {
                $json = array("status" => 200, "detalle" => "ok");
                echo json_encode($json, true);
            } else {
                $json = array("status" => 500, "detalle" => "Error Interno del servidor");
                echo json_encode($json, true);
            }
        }
    }


    public function guardarBrokersCliente($datos) {
        $cliente = $_POST["cliente"];
        $brokers = json_decode($_POST["brokers"], true);
        $broker_default = $_POST["broker_default"];
        $usuario = $_POST["usuario"];

        $token = $this->validar_token();
        $antes="N/A";
        $despues="Actualización Brokers";
        $tipo = "clientes_broker";
        $funcion =  "Guardar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

        // Delete previous associations
        $stmt = Conexion::conectar()->prepare("DELETE FROM clientes_broker WHERE cliente = :cliente");
        $stmt->bindParam(":cliente", $cliente, PDO::PARAM_INT);
        $stmt->execute();

        // Insert Default
        if ($broker_default && $broker_default > 1) {
            $stmt = Conexion::conectar()->prepare("INSERT INTO clientes_broker (cliente, broker, is_default, usuario) VALUES (:cliente, :broker, 1, :usuario)");
            $stmt->bindParam(":cliente", $cliente, PDO::PARAM_INT);
            $stmt->bindParam(":broker", $broker_default, PDO::PARAM_INT);
            $stmt->bindParam(":usuario", $usuario, PDO::PARAM_INT);
            $stmt->execute();
        }

        // Insert Optionals
        if (is_array($brokers)) {
            foreach ($brokers as $broker_id) {
                if ($broker_id != $broker_default && $broker_id > 1) {
                    $stmt = Conexion::conectar()->prepare("INSERT INTO clientes_broker (cliente, broker, is_default, usuario) VALUES (:cliente, :broker, 0, :usuario)");
                    $stmt->bindParam(":cliente", $cliente, PDO::PARAM_INT);
                    $stmt->bindParam(":broker", $broker_id, PDO::PARAM_INT);
                    $stmt->bindParam(":usuario", $usuario, PDO::PARAM_INT);
                    $stmt->execute();
                }
            }
        }

        $json = array(
            "status"=>200,
            "detalle"=> "Brokers guardados correctamente"
        );
        echo json_encode($json, true);
        return;
    }

    public function obtenerBrokersCliente($params) {
        $cliente = $params["clientesbrokers"];
        
        $token = $this->validar_token();
        $antes="N/A";
        $despues="N/A";
        $tipo = "clientes_broker";
        $funcion = "Obtener";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);

        $stmt = Conexion::conectar()->prepare("SELECT * FROM clientes_broker WHERE cliente = :cliente AND estado = 1");
        $stmt->bindParam(":cliente", $cliente, PDO::PARAM_INT);
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $json = array(
            "status"=>200,
            "detalle"=> $resultados
        ); 
        echo json_encode($json, true);
        return;
    }

    public function obtenerBrokersSelect($params) {
        $cliente = $params["brokersporcliente"];
        $token = $this->validar_token();
        
        // Return global brokers (titular = 0) OR brokers associated to this client
        $sql = "SELECT DISTINCT b.id, b.nombre 
                FROM broker b 
                LEFT JOIN clientes_broker cb ON b.id = cb.broker AND cb.estado = 1 AND cb.cliente = :cliente
                WHERE (b.titular = 0 OR cb.id IS NOT NULL) AND b.estado = 1 
                ORDER BY b.nombre ASC";
                
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":cliente", $cliente, PDO::PARAM_INT);
        $stmt->execute();
        $brokers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $respuesta="<option value=\"0\">Seleccione</option>";
        foreach ($brokers as $value) {
            $respuesta .= "<option value=\"".$value["id"]."\">".$value["nombre"]."</option>";
        }

        echo $respuesta;
        return;
    }

}
