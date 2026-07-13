<?php
require_once "ControladorBase.php";
require_once "modelo/naves.modelo.php";
require_once "Log.php";

class Naves extends ControladorBase{

    /*=============================================
    /*======== DELETE  naves   ===============
    =============================================*/
    public function delete($params){

        $id = $params["naves"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "naves";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloNaves::delete("naves", $id);
        if($delete == "ok"){
            $json = array(
            "status"=>200,
            "detalle"=>"Se ha borrado con exito"
            );
            echo json_encode($json, true);
            return;
        }else{
            $json = array(
            "status"=>404,
            "detalle"=>"No está autorizado para borrar "
            );
            echo json_encode($json, true);
            return;
        }

    }

    /*=============================================
    /*======== CREATE  naves   ===============
    =============================================*/
    public function create($datos){

        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"],
        "tipo"=>$_POST["tipo"],
        "usuario"=>$_POST["usuario"]
        );
        foreach ($datos as $key => $valueDatos) {
            if(isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)){
                $json = array(
                "status"=>404,
                "detalle"=>"Error en el campo ".$key
                );
                echo json_encode($json, true);
                return;
            }
        }
        $token = $this->validar_token();
        $antes="N/A";
        $despues=json_encode($datos);
        $tipo = "naves";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloNaves::create("naves", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true);
        return;
    }

    /*=============================================
    /*======== ACTUALIZAR  naves   ===============
    =============================================*/
    public function update($datos){

      $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"],
        "tipo"=>$_POST["tipo"],
        "id"=>$_POST["id"],
        "estado"=>$_POST["estado"],
        "usuario"=>$_POST["usuario"]
        );

        $id = $_POST["id"];

  //      parse_str(file_get_contents('php://input'), $datos);

        foreach ($datos as $key => $valueDatos) {

            if(isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)){

                $json = array(
                "status"=>404,
                "detalle"=>"Error en el campo ".$key
                );
                echo json_encode($json, true);
                return;
            }
        }

        $naves = ModeloNaves::show("naves", $id);
        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes=json_encode($naves);
        $despues=json_encode($datos);
        $tipo = "naves";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloNaves::update("naves", $datos);

        if($update == "ok"){

            $json = array(
            "status"=>200,
            "detalle"=>"Registro exitoso, ha sido actualizado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    /*=============================================
    /*======== SOLO UN  naves   ===============
    =============================================*/
    public function show($id){

        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["naves"];
        $tipo = "naves";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $naves = ModeloNaves::show("naves", $id["naves"]);
        if(!empty($naves)){
            $json = array(
            "status"=>200,
            "detalle"=>$naves
            );
            echo json_encode($json, true);
            return;
        }else{
            $json = array(
            "status"=>404,
            "total_registros"=>0,
            "detalles"=>"No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function showvias($id){


            $token = $this->validar_token();
            $antes="N/A";
            $despues=" id " . $id["navesvia"];
            $tipo = "naves";
            $funcion =  "Ver Registro";
            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

            $aux = intval($id["navesvia"]);

            $naves = ModeloNaves::showvias("naves", $aux);

            $respuesta='  <option value="0">Seleccione</option>';



            foreach ($naves as $key => $value) {


              $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

            }



            echo  $respuesta;



          return;

  }


    /*=============================================
    /*======== DESPLEGAR  naves   ===============
    =============================================*/
    public function index(){

        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "naves";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $naves = ModeloNaves::index("naves");
        if(!empty($naves)){
            $json = array(
            "status"=>200,
            "detalle"=>$naves
            );
            echo json_encode($naves, true);
            return;
        }else{
            $json = array(
            "status"=>404,
            "total_registros"=>0,
            "detalles"=>"No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function indexselect(){

      $token = $this->validar_token();
      $antes="Listar Registros INDEX";
      $despues="N/A";
      $tipo = "Naves";
      $funcion = "Listar Todo";
      $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


      $naves =  ModeloNaves::index("naves");

      $respuesta='  <option value="0">Seleccione</option>';

        foreach ($naves as $key => $value) {

          if ($value->estado > 0) {
            $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';
          }


        }



        echo  $respuesta;



      return;

    }

}
