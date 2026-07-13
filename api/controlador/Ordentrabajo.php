<?php

require_once "ControladorBase.php";
require_once "modelo/ordentrabajo.modelo.php";
require_once "Log.php";

class Ordentrabajo extends ControladorBase
{

    /*=============================================
	Mostrar una
	=============================================*/
    public function elidet($id)
    {

        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["eliminarordentrabajodet"];
        $tipo = "Eli Det Ordentrabajo";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $ot =  ModeloOT::elidet("ot", $id["eliminarordentrabajodet"]);

        if (!empty($ot)) {

            $json = array(

                "status" => 200,
                "detalle" => $ot

            );

            echo json_encode($ot, true);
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

    public function show($id)
    {

        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["ordentrabajo"];
        $tipo = "Ordentrabajo";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $ot =  ModeloOT::show("ot", $id["ordentrabajo"]);

        if (!empty($ot)) {

            $json = array(

                "status" => 200,
                "detalle" => $ot

            );

            echo json_encode($ot, true);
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
	 DESPLEGAR
	 =============================================*/

    public function index()
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $tipo = "OT";
        $funcion = "Listar Todo";
        
        // Capturar fechas con fallback al último mes por defecto
        $fechaInicio = $_POST["fechaInicio"] ?? $_GET["fechaInicio"] ?? date('Y-m-d', strtotime('-1 month'));
        $fechaFin = $_POST["fechaFin"] ?? $_GET["fechaFin"] ?? date('Y-m-d');

        $datos = array(
            "fechaInicio" => $fechaInicio,
            "fechaFin" => $fechaFin
        );
        $despues = json_encode($datos);

        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $ot =  ModeloOT::index("ot", $datos);

        $json = array(
            "status" => 200,
            "detalle" => $ot
        );

        echo json_encode($ot, true);
        return;
    }

    /*=============================================
	CREAR
	=============================================*/

    public function create($datos)
    {


        $datos = array(
            "tipo" => $_POST["tipo"],
            "operador" => $_POST["operador"],
            "tipoviaje" => $_POST["tipoviaje"],
            "nave" => $_POST["nave"],
            "puertoembarque" => $_POST["puertoembarque"],
            "puertodestino" => $_POST["puertodestino"],
            "compania" => $_POST["compania"],
            "obs" => $_POST["obs"],
            "usuario" => $_POST["usuario"]
        );


        /*=============================================
           Validar datos
          =============================================*/

        foreach ($datos as $key => $valueDatos) {
            if (isset($valueDatos) && !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)) {

                $json = array(

                    "status" => 404,
                    "detalle" => "Error en el campo " . $key

                );

                echo json_encode($json, true);

                return;
            }
        }





        /*=============================================
                 Llevar datos al modelo
                 =============================================*/

        /*
                 $datos = array( "tipo"=>$datos["tipo"],
                                 "usuario"=>$datos["usuario"]
                                 );

                                 */
        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "OT";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $create = ModeloOT::create("ot", $datos);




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
	CREAR
	=============================================*/

    public function createdet($datos) {


        $datos = array(
             "tipo" => $_POST["tipo"],
             "ot" => $_POST["ot"],
             "codigo" => $_POST["codigo"],
             "manifiesto" => $_POST["manifiesto"],
             "fechamanifiesto" => $_POST["fechamanifiesto"],
             "horamanifiesto" => $_POST["horamanifiesto"],
             "idcodigo" => $_POST["idcodigo"]   
        );

 

        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "OT";
        $funcion =  "Nuevo Det";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $create = ModeloOT::createdet("ot", $datos);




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



    public function createdeclaracion($datos)
    {


        $fecha = date('Y-m-d H:i:s');
        $datos = array(
            "ot" => $_POST["ot"],
            "manifiesto" => $_POST["manifiesto"],
            "cliente" => $_POST["cliente"],
            "tipo" => $_POST["tipo"],
            "unidades" => $_POST["unidades"],
            "fecha" => $fecha
        );

        //  var_dump($datos);

        // REGISTRAR LOG


        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "Declaracion Carga";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        //  echo "=>";
        $consulta = ModeloOT::consultaclaracion("declaracioncarga", $datos);

        $cantidad = $consulta[0]->cantidad;

        $res = "";
        if ($cantidad == 0) {

            $res = ModeloOT::createdeclaracion("declaracioncarga", $datos);
        } else {

            $res = ModeloOT::updatedeclaracion("declaracioncarga", $datos);
        }

        /*=============================================
                 Respuesta del modelo
                 =============================================*/

        $json = array(
            "status" => 200,
            "detalle" => $res
        );
        echo json_encode($json, true);
        return;
    }



    public function obtdeclarados($datos)
    {


        $datos = array(
            "ot" => $_POST["ot"],
            "manifiesto" => $_POST["manifiesto"]
        );


        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "Declaracion Carga";
        $funcion =  "Obtener";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        //  echo "=>";
        $consulta = ModeloOT::obtdeclarados("declaracioncarga", $datos);



        /*=============================================
                Respuesta del modelo
                =============================================*/

        $json = array(
            "status" => 200,
            "detalle" => $consulta
        );
        echo json_encode($consulta, true);
        return;
    }
    public function actdeclarados($datos)
    {
        $datos = array(
            "id" => $_POST["id"],
            "unidades" => $_POST["unidades"]
        );

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "Declaracion Carga";
        $funcion =  "Obtener";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        //  echo "=>";
        $update = ModeloOT::actdeclarados("declaracioncarga", $datos);

        if ($update == "ok") {

            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso, ha sido actualizado"

            );
            echo json_encode($json, true);
            return;
        }
    }

    public function consultamanifiesto($datos)
    {
        $datos = array("manifiesto" => $_POST["manifiesto"]);

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "Consulta Manifiesto";
        $funcion =  "Consulta";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


        $ot =  ModeloOT::consultamanifiesto("ot_puertoembarque", $datos);

        if (!empty($ot)) {
            $json = array(
                "status" => 200,
                "detalle" => $ot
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

    public function consultamanifiestoot($datos)
    {
        $datos = array(
            "manifiesto" => $_POST["manifiesto"],
            "ot" => $_POST["ot"]
        );
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "Consulta Manifiesto";
        $funcion =  "Consulta";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $ot =  ModeloOT::consultamanifiestoot("ot_puertoembarque", $datos);
        if (!empty($ot)) {
            $json = array(
                "status" => 200,
                "detalle" => $ot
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

    /*=============================================
	Editar un REGION
	=============================================*/

    public function update($params)
    {

        $id = $params["ordentrabajo"];

        parse_str(file_get_contents('php://input'), $datos);

        /*=============================================
		Validar credenciales del cliente
		=============================================*/



        /*=============================================
					Validar datos
					=============================================*/

        foreach ($datos as $key => $valueDatos) {

            if (isset($valueDatos) && !preg_match('/^[(\\)\\=\\&\\$\\;\\-\\_\\*\\"\\<\\>\\?\\¿\\!\\¡\\:\\,\\.\\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)) {

                $json = array(

                    "status" => 404,
                    "detalle" => "Error en el campo " . $key

                );

                echo json_encode($json, true);

                return;
            }
        }



        //   echo json_encode($id ."-". $datos["codigo"] ."-". $datos["nombre"], true);
        /*=============================================
							Llevar datos al modelo
							=============================================*/
        $fecha = date('Y-m-d H:i:s');
        $datos = array(
            "id" => $id,
            "operador" => $datos["operador"],
            "tipoviaje" => $datos["tipoviaje"],
            "nave" => $datos["nave"],
            "obs" => $datos["obs"]
        );


        $region = ModeloOT::show("ot", $id);

        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = json_encode($region);
        $despues = json_encode($datos);
        $tipo = "OT";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $update = ModeloOT::update("ot", $datos);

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
        }
    }

    /*=============================================
	 ELIMINAR REGION
	 =============================================*/
    public function delete($params)
    {

        $id = $params["ordentrabajo"];


        /*=============================================
		 l modelo
		=============================================*/


        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = "id " . $id;
        $tipo = "OrdenTrabajo";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $delete = ModeloOT::delete("ot", $id);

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


    /*=============================================
       ACTUALIZAR MANIFIESTO
	=============================================*/

    public function updatemanifiesto($params)
    {

        $id = $params["modmanifiesto"];

        parse_str(file_get_contents('php://input'), $datos);


        /*=============================================
		Llevar datos al modelo
		=============================================*/
        $fecha = date('Y-m-d H:i:s');
        $datos = array(
            "id" => $id,
            "manifiesto" => $datos["manifiesto"],
            "ot" => $datos["ot"]
        );


        $auxtabla = ModeloOT::showmanifiesto("ot_puertoembarque", $id);

        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = json_encode($auxtabla);
        $despues = json_encode($datos);
        $tipo = "OT";
        $funcion =  "Actualizar manifiesto";

        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $update = ModeloOT::updatemanifiesto("ot_puertoembarque", $datos);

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
        }
    }

    /*=============================================
	 ROLEO DE INSTRUCTIVOS (TODOS)
	 =============================================*/
    public function roleointructivos($params)
    {

        $datos = array(
            "ot_origen" => $_POST["ot_origen"],
            "ot_destino" => $_POST["ot_destino"]
        );

        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "OT";
        $funcion =  "Roleo Instructivos";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $respuesta = ModeloOT::RoleoIntructivos("dus", $datos);

        if (isset($respuesta["ok"])) {
            $json = array(
                "status" => 200,
                "detalle" => $respuesta["mensaje"]
            );
        } else {
            $json = array(
                "status" => 404,
                "detalle" => $respuesta["mensaje"]
            );
        }

        echo json_encode($json, true);
        return;
    }

    /*=============================================
	 ROLEO DE INSTRUCTIVO (UNICO)
	 =============================================*/
    public function roleounico($params)
    {
        $datos = array(
            "id_dus" => $_POST["id_dus"],
            "ot_destino" => $_POST["ot_destino"]
        );

        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "OT";
        $funcion =  "Roleo Unico";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $respuesta = ModeloOT::RoleoUnico("dus", $datos);

        if (isset($respuesta["ok"])) {
            $json = array(
                "status" => 200,
                "detalle" => $respuesta["mensaje"]
            );
        } else {
            $json = array(
                "status" => 404,
                "detalle" => $respuesta["mensaje"]
            );
        }

        echo json_encode($json, true);
        return;
    }

    /**
     * Cuenta instructivos DUS por OT
     */
    // En el controlador Ordentrabajo
    public function contarInstructivosPorOT($id)
    {
        $token = $this->validar_token();

        $cantidad = ModeloOT::contarInstructivosPorOT(
            "dus",
            $id["otId"]
        );

        $json = array(
            "status" => 200,
            "cantidad" => $cantidad
        );

        echo json_encode($json, true);
        return;
    }
}
