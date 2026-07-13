<?php
require_once "ControladorBase.php";
require_once "modelo/comunas.modelo.php";
require_once "Log.php";

class Comunas extends ControladorBase{

   /*=============================================
	 DESPLEGAR comunas
	 =============================================*/

   public function index(){

     $token = $this->validar_token();
     $antes="Listar Registros INDEX";
     $despues="N/A";
     $tipo = "comunas";
     $funcion = "Listar Todo";
     $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


     $comunas =  ModeloComunas::index("comunas");

     $json = array(

        "status"=>200,
        "detalle"=>$comunas

     );


     echo json_encode($comunas, true);

     return;

   }

   public function indexselect($id){
     

     $region = $id["comunasselect"];
     $token = $this->validar_token();
     $antes="Listar Registros INDEX";
     $despues="N/A";
     $tipo = "Comunas";
     $funcion = "Listar Todo";
     $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


     $comunas =  ModeloComunas::index("comunas");

     $respuesta='  <option value="0">Seleccione</option>';



      foreach ($comunas as $key => $value) {

           if($region == $value->region){ 
              $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';
           }
        

      }



      echo  $respuesta;



    return;

  }

   /*============================================= */
   /*======== CREATE  comunas      =================*/
   /*==============================================*/
   public function create($datos){


      $datos = array(
      "region"=>$_POST["region"],
      "nombre"=>$_POST["nombre"],
      "codigo"=>$_POST["codigo"],
      "usuario"=>$_POST["usuario"]
      );

      $token = $this->validar_token();
      $antes="N/A";
      $despues=json_encode($datos);
      $tipo = "comunas";
      $funcion =  "Nuevo";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $create = ModeloComunas::create("comunas", $datos);
       $json = array(
      "status"=>200,
      "detalle"=> $create
      );
      echo json_encode($json, true);
      return;
  }

   /*============================================= */
   /*======== UPDATE  comunas     =================*/
   /*==============================================*/
   public function update($datos){


    $datos = array(
      "region"=>$_POST["region"],
      "nombre"=>$_POST["nombre"],
      "codigo"=>$_POST["codigo"],
    "estado"=>$_POST["estado"],
    "id"=>$_POST["id"],
    "usuario"=>$_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes="N/A";
    $despues=json_encode($datos);
    $tipo = "comunas";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $create = ModeloComunas::update("comunas", $datos);
     $json = array(
    "status"=>200,
    "detalle"=> $create
    );
    echo json_encode($json, true);
    return;
   }

   /*=============================================
    /*======== SOLO UN  comunas   ===============
    =============================================*/
    public function show($id){

      $token = $this->validar_token();
      $antes="N/A";
      $despues=" id " . $id["comunas"];
      $tipo = "comunas";
      $funcion =  "Ver Registro";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $comunas = ModeloComunas::show("comunas", $id["comunas"]);
      if(!empty($comunas)){
          $json = array(
          "status"=>200,
          "detalle"=>$comunas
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

    $id = $params["comunas"];
    $token = $this->validar_token();
    $antes="N/A";
    $despues="id " . $id;
    $tipo = "comunas";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $delete = ModeloComunas::delete("comunas", $id);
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