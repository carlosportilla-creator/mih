<?php
require_once "ControladorBase.php";
require_once "modelo/variedades.modelo.php";
require_once "Log.php";

class Variedades extends ControladorBase
{

    /*============================================= 
    /*======== DELETE  variedades   =============== 
    =============================================*/
    public function delete($params)
    {

        $id = $params["variedades"];
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = "id " . $id;
        $tipo = "variedades";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $delete = ModeloVariedades::delete("variedades", $id);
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
    /*======== CREATE  variedades   =============== 
    =============================================*/
    public function create($datos)
    {

        $datos = array(
            "arancel" => $_POST["arancel"],
            "descripcion" => strtoupper($_POST["descripcion"]),
            "especie" => $_POST["especie"],
            "usuario" => $_POST["usuario"]
        );
        foreach ($datos as $key => $valueDatos) {
            if (isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)) {
                $json = array(
                    "status" => 404,
                    "detalle" => "Error en el campo " . $key
                );
                echo json_encode($json, true);
                return;
            }
        }
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "variedades";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloVariedades::create("variedades", $datos);

        if (is_array($create) && isset($create[0]) && is_object($create[0])) {
            $json = array(
                "status" => 200,
                "detalle" => $create
            );
        } else {
            $json = array(
                "status" => 404,
                "detalle" => "Error en Base de Datos: " . (is_array($create) ? $create[2] : "Fallo desconocido")
            );
        }

        echo json_encode($json, true);
        return;
    }

    /*============================================= 
    /*======== ACTUALIZAR  variedades   =============== 
    =============================================*/
    public function update($datos)
    {

        foreach ($datos as $key => $valueDatos) {

            if (isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)) {

                $json = array(
                    "status" => 404,
                    "detalle" => "Error en el campo " . $key
                );
                echo json_encode($json, true);
                return;
            }
        }

        $datos = array(
            "arancel" => $_POST["arancel"],
            "descripcion" => strtoupper($_POST["descripcion"]),
            "especie" => $_POST["especie"],
            "estado" => $_POST["estado"],
            "id" => $_POST["id"]
        );
        $variedades = ModeloVariedades::show("variedades", $_POST["id"]);
        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = json_encode($variedades);
        $despues = json_encode($datos);
        $tipo = "variedades";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $update = ModeloVariedades::update("variedades", $datos);

        if ($update === "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso, ha sido actualizado"
            );
        } else {
            $json = array(
                "status" => 404,
                "detalle" => "Error al actualizar: " . (is_array($update) ? $update[2] : "Fallo desconocido")
            );
        }
        echo json_encode($json, true);
        return;
    }

    /*============================================= 
    /*======== SOLO UN  variedades   =============== 
    =============================================*/
    public function show($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["variedades"];
        $tipo = "variedades";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $variedades = ModeloVariedades::show("variedades", $id["variedades"]);
        if (!empty($variedades)) {
            $json = array(
                "status" => 200,
                "detalle" => $variedades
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
	Mostrar VARIEDADES ESPECIE
    =============================================*/
    public function show2($id)
    {



        $variedades = ModeloVariedades::show2("variedades", $id["variedadesespecie"]);

        if (!empty($variedades)) {

            $json = array(

                "status" => 200,
                "detalle" => $variedades

            );

            echo json_encode($variedades, true);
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
    /*======== DESPLEGAR  variedades   =============== 
    =============================================*/
    public function index()
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "variedades";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $variedades = ModeloVariedades::index("variedades");
        if (!empty($variedades)) {
            $json = array(
                "status" => 200,
                "detalle" => $variedades
            );
            echo json_encode($variedades, true);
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

    public function showselect($id)
    {



        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "variedades";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $variedades = ModeloVariedades::showselect("variedades", $id["variedadesselect"]);
        $respuesta = '<option value="0">Seleccione</option>';



        foreach ($variedades as $key => $value) {

            $respuesta = $respuesta . '<option value="' . $value->id . '" value-id="' . $value->id . '" value-arancel="' . $value->arancel . '" >' . $value->descripcion . '</option>';
        }



        echo  $respuesta;



        return;
    }

    public function showselectcliente($datos)
    {

        $datos = array(
            "rut" => $_POST["rut"],
            "especie" => $_POST["especie"],
            "usuario" => $_POST["usuario"]
        );



        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "variedades";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $variedades = ModeloVariedades::showselectcliente("variedades", $datos);
        $respuesta = '  <option value="0">Seleccione</option><option value="00">Todos</option>';

        foreach ($variedades as $key => $value) {

            $respuesta = $respuesta . '<option value="' . $value->arancel . '" value-id="' . $value->id . '" value-arancel="' . $value->arancel . '" >' . $value->descripcion . '</option>';
        }



        echo  $respuesta;



        return;
    }


    public function showselectclienteleg($datos)
    {

        $datos = array(
            "rut" => $_POST["rut"],
            "especie" => $_POST["especie"],
            "usuario" => $_POST["usuario"]
        );



        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "variedades";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $variedades = ModeloVariedades::showselectclienteleg("variedades", $datos);
        $respuesta = '  <option value="0">Seleccione</option>';

        foreach ($variedades as $key => $value) {

            $respuesta = $respuesta . '<option value="' . $value->arancel . '" value-id="' . $value->id . '" value-arancel="' . $value->arancel . '" >' . $value->descripcion . '</option>';
        }



        echo  $respuesta;



        return;
    }

    public function showcliente($datos)
    {

        $datos = array(
            "rut" => $_POST["rut"],
            "especie" => $_POST["especie"],
            "usuario" => $_POST["usuario"]
        );


        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "variedades";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $variedades = ModeloVariedades::showselectcliente("variedades", $datos);



        echo json_encode($variedades, true);



        return;
    }
}
