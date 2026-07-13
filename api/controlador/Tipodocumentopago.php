<?php
// DEPRECATED: Reemplazado por Arquitectura V2
require_once "ControladorBase.php";
require_once "modelo/tipodocumentopago.modelo.php";
require_once "Log.php";

class Tipodocumentopago extends ControladorBase{

   /*=============================================
	 DESPLEGAR tipodocumentopago
	 =============================================*/

   public function index(){

     $token = $this->validar_token();
     $antes="Listar Registros INDEX";
     $despues="N/A";
     $tipo = "tipodocumentopago";
     $funcion = "Listar Todo";
     $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


     $tipodocumentopago =  ModeloTipodocumentopago::index("tipodocumentopago");

     $json = array(

        "status"=>200,
        "detalle"=>$tipodocumentopago

     );


     echo json_encode($tipodocumentopago, true);

     return;

   }

   public function indexselect(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Tipodocumentopago";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $tipodocumentopago =  ModeloTipodocumentopago::index("tipodocumentopago");

    $respuesta='  <option value="0">Seleccione</option>';



      foreach ($tipodocumentopago as $key => $value) {


        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

      }



      echo  $respuesta;



    return;

  }

   /*============================================= */
   /*======== CREATE  tipodocumentopago      =================*/
   /*==============================================*/
   public function create($datos){


      $datos = array(
      "tipo"=>$_POST["tipo"],
      "codigo"=>$_POST["codigo"],
      "usuario"=>$_POST["usuario"]
      );

      $token = $this->validar_token();
      $antes="N/A";
      $despues=json_encode($datos);
      $tipo = "tipodocumentopago";
      $funcion =  "Nuevo";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $create = ModeloTipodocumentopago::create("tipodocumentopago", $datos);
       $json = array(
      "status"=>200,
      "detalle"=> $create
      );
      echo json_encode($json, true);
      return;
  }

   /*============================================= */
   /*======== UPDATE  tipodocumentopago     =================*/
   /*==============================================*/
   public function update($datos){


    $datos = array(
      "tipo"=>$_POST["tipo"],
      "codigo"=>$_POST["codigo"],
    "estado"=>$_POST["estado"],
    "id"=>$_POST["id"],
    "usuario"=>$_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes="N/A";
    $despues=json_encode($datos);
    $tipo = "tipodocumentopago";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $create = ModeloTipodocumentopago::update("tipodocumentopago", $datos);
     $json = array(
    "status"=>200,
    "detalle"=> $create
    );
    echo json_encode($json, true);
    return;
   }

   /*=============================================
    /*======== SOLO UN  tipodocumentopago   ===============
    =============================================*/
    public function show($id){

      $token = $this->validar_token();
      $antes="N/A";
      $despues=" id " . $id["tipodocumentopago"];
      $tipo = "tipodocumentopago";
      $funcion =  "Ver Registro";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $tipodocumentopago = ModeloTipodocumentopago::show("tipodocumentopago", $id["tipodocumentopago"]);
      if(!empty($tipodocumentopago)){
          $json = array(
          "status"=>200,
          "detalle"=>$tipodocumentopago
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

    $id = $params["tipodocumentopago"];
    $token = $this->validar_token();
    $antes="N/A";
    $despues="id " . $id;
    $tipo = "tipodocumentopago";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $delete = ModeloTipodocumentopago::delete("tipodocumentopago", $id);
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