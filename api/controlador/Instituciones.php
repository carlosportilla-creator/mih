<?php

require_once "ControladorBase.php";
require_once "modelo/instituciones.modelo.php";
require_once "Log.php";

class Instituciones extends ControladorBase{

   /*=============================================
	 DESPLEGAR Instituciones
	 =============================================*/

   public function index(){



     $token = $this->validar_token();
     $antes="Listar Registros INDEX";
     $despues="N/A";
     $tipo = "Instituciones";
     $funcion = "Listar Todo";
     $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


     $instituciones =  ModeloInstituciones::index("instituciones");

     $json = array(

        "status"=>200,
        "detalle"=>$instituciones

     );


     echo json_encode($instituciones, true);

     return;

   }

   public function indexselect(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Instituciones";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $instituciones =  ModeloInstituciones::index("instituciones");

    $respuesta='  <option value="0">Seleccione</option>';



      foreach ($instituciones as $key => $value) {


        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

      }



      echo  $respuesta;



    return;

  }


   /*============================================= */
   /*======== CREATE  INSTITUCIONES      =================*/
   /*==============================================*/
   public function create($datos){


      $datos = array(
      "nombre"=>$_POST["nombre"],
      "url"=>$_POST["url"],
      "institucion"=>$_POST["institucion"],
      "usuario"=>$_POST["usuario"]
      );

      $token = $this->validar_token();
      $antes="N/A";
      $despues=json_encode($datos);
      $tipo = "Instituciones";
      $funcion =  "Nuevo";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $create = ModeloInstituciones::create("instituciones", $datos);
       $json = array(
      "status"=>200,
      "detalle"=> $create
      );
      echo json_encode($json, true);
      return;
  }

   /*============================================= */
   /*======== UPDATE  INSTITUCIONES      =================*/
   /*==============================================*/
   public function update($datos){


    $datos = array(
    "nombre"=>$_POST["nombre"],
    "url"=>$_POST["url"],
    "institucion"=>$_POST["institucion"],
    "estado"=>$_POST["estado"],
    "id"=>$_POST["id"],
    "usuario"=>$_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes="N/A";
    $despues=json_encode($datos);
    $tipo = "Instituciones";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $create = ModeloInstituciones::update("instituciones", $datos);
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
      $despues=" id " . $id["instituciones"];
      $tipo = "instituciones";
      $funcion =  "Ver Registro";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $instituciones = ModeloInstituciones::show("instituciones", $id["instituciones"]);
      if(!empty($instituciones)){
          $json = array(
          "status"=>200,
          "detalle"=>$instituciones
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

    $id = $params["instituciones"];
    $token = $this->validar_token();
    $antes="N/A";
    $despues="id " . $id;
    $tipo = "instituciones";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $delete = ModeloInstituciones::delete("instituciones", $id);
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
