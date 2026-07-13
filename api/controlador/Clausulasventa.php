<?php
// DEPRECATED: Reemplazado por Arquitectura V2
require_once "ControladorBase.php";
require_once "modelo/clausulasventa.modelo.php";
require_once "Log.php";

class Clausulasventa extends ControladorBase{

   /*=============================================
	 DESPLEGAR clausulasventa
	 =============================================*/

   public function index(){

     $token = $this->validar_token();
     $antes="Listar Registros INDEX";
     $despues="N/A";
     $tipo = "clausulasventa";
     $funcion = "Listar Todo";
     $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


     $clausulasventa =  ModeloClausulasventa::index("clausulasventa");

     $json = array(

        "status"=>200,
        "detalle"=>$clausulasventa

     );


     echo json_encode($clausulasventa, true);

     return;

   }

   public function indexselect(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Clausulasventa";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $clausulasventa =  ModeloClausulasventa::index("clausulasventa");

    $respuesta='  <option value="0">Seleccione</option>';



      foreach ($clausulasventa as $key => $value) {


        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

      }



      echo  $respuesta;



    return;

  }

   /*============================================= */
   /*======== CREATE  clausulasventa      =================*/
   /*==============================================*/
   public function create($datos){


      $datos = array(
      "nombre"=>$_POST["nombre"],
      "codigo"=>$_POST["codigo"],
      "usuario"=>$_POST["usuario"]
      );

      $token = $this->validar_token();
      $antes="N/A";
      $despues=json_encode($datos);
      $tipo = "clausulasventa";
      $funcion =  "Nuevo";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $create = ModeloClausulasventa::create("clausulasventa", $datos);
       $json = array(
      "status"=>200,
      "detalle"=> $create
      );
      echo json_encode($json, true);
      return;
  }

   /*============================================= */
   /*======== UPDATE  clausulasventa     =================*/
   /*==============================================*/
   public function update($datos){


    $datos = array(
      "nombre"=>$_POST["nombre"],
      "codigo"=>$_POST["codigo"],
    "estado"=>$_POST["estado"],
    "id"=>$_POST["id"],
    "usuario"=>$_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes="N/A";
    $despues=json_encode($datos);
    $tipo = "clausulasventa";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $create = ModeloClausulasventa::update("clausulasventa", $datos);
     $json = array(
    "status"=>200,
    "detalle"=> $create
    );
    echo json_encode($json, true);
    return;
   }

   /*=============================================
    /*======== SOLO UN  clausulasventa   ===============
    =============================================*/
    public function show($id){

      $token = $this->validar_token();
      $antes="N/A";
      $despues=" id " . $id["clausulasventa"];
      $tipo = "clausulasventa";
      $funcion =  "Ver Registro";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $clausulasventa = ModeloClausulasventa::show("clausulasventa", $id["clausulasventa"]);
      if(!empty($clausulasventa)){
          $json = array(
          "status"=>200,
          "detalle"=>$clausulasventa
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

   public function delete($params){

    $id = $params["clausulasventa"];
    $token = $this->validar_token();
    $antes="N/A";
    $despues="id " . $id;
    $tipo = "clausulasventa";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $delete = ModeloClausulasventa::delete("clausulasventa", $id);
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

}
?>