<?php
// DEPRECATED: Reemplazado por Arquitectura V2

require_once "ControladorBase.php";
require_once "modelo/bancos.modelo.php";
require_once "Log.php";

class Bancos extends ControladorBase{

   /*=============================================
	 DESPLEGAR BANCOS
	 =============================================*/

   public function index(){

     $token = $this->validar_token();
     $antes="Listar Registros INDEX";
     $despues="N/A";
     $tipo = "Bancos";
     $funcion = "Listar Todo";
     $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


     $bancos =  ModeloBancos::index("bancos");

     $json = array(

        "status"=>200,
        "detalle"=>$bancos

     );


     echo json_encode($bancos, true);

     return;

   }

   public function indexselect(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Bancos";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $bancos =  ModeloBancos::index("bancos");

    $respuesta='  <option value="0">Seleccione</option>';



      foreach ($bancos as $key => $value) {


        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

      }



      echo  $respuesta;



    return;

  }

   /*============================================= */
   /*======== CREATE  BANCOS      =================*/
   /*==============================================*/
   public function create($datos){


      $datos = array(
      "nombre"=>$_POST["nombre"],
      "usuario"=>$_POST["usuario"]
      );

      $token = $this->validar_token();
      $antes="N/A";
      $despues=json_encode($datos);
      $tipo = "Bancos";
      $funcion =  "Nuevo";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $create = ModeloBancos::create("bancos", $datos);
       $json = array(
      "status"=>200,
      "detalle"=> $create
      );
      echo json_encode($json, true);
      return;
  }

   /*============================================= */
   /*======== UPDATE  BANCOS      =================*/
   /*==============================================*/
   public function update($datos){


    $datos = array(
    "nombre"=>$_POST["nombre"],
    "estado"=>$_POST["estado"],
    "id"=>$_POST["id"],
    "usuario"=>$_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes="N/A";
    $despues=json_encode($datos);
    $tipo = "Bancos";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $create = ModeloBancos::update("bancos", $datos);
     $json = array(
    "status"=>200,
    "detalle"=> $create
    );
    echo json_encode($json, true);
    return;
   }

   /*=============================================
    /*======== SOLO UN  banco   ===============
    =============================================*/
    public function show($id){

      $token = $this->validar_token();
      $antes="N/A";
      $despues=" id " . $id["bancos"];
      $tipo = "bancos";
      $funcion =  "Ver Registro";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $bancos = ModeloBancos::show("bancos", $id["bancos"]);
      if(!empty($bancos)){
          $json = array(
          "status"=>200,
          "detalle"=>$bancos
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

    $id = $params["bancos"];
    $token = $this->validar_token();
    $antes="N/A";
    $despues="id " . $id;
    $tipo = "bancos";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $delete = ModeloBancos::delete("bancos", $id);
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
