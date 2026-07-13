<?php

// DEPRECATED: Reemplazado por Arquitectura V2


require_once "ControladorBase.php";
require_once "modelo/regiones.modelo.php";
require_once "Log.php";

class Regiones extends ControladorBase{

   /*=============================================
	 DESPLEGAR regiones
	 =============================================*/

   public function index(){

     $token = $this->validar_token();
     $antes="Listar Registros INDEX";
     $despues="N/A";
     $tipo = "regiones";
     $funcion = "Listar Todo";
     $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


     $regiones =  ModeloRegiones::index("regiones");

     $json = array(

        "status"=>200,
        "detalle"=>$regiones

     );


     echo json_encode($regiones, true);

     return;

   }

   public function indexselect(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Regiones";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $regiones =  ModeloRegiones::index("regiones");

    $respuesta='  <option value="0">Seleccione</option>';



      foreach ($regiones as $key => $value) {

            if($value->estado > 0 ){
                  $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';
            }
        

      }



      echo  $respuesta;



    return;

  }

   /*============================================= */
   /*======== CREATE  regiones      =================*/
   /*==============================================*/
   public function create($datos){


      $datos = array(
      "iso"=>$_POST["iso"],
      "nombre"=>$_POST["nombre"],
      "codigo"=>$_POST["codigo"],
      "pais"=>$_POST["pais"],
      "usuario"=>$_POST["usuario"]
      );

      $token = $this->validar_token();
      $antes="N/A";
      $despues=json_encode($datos);
      $tipo = "regiones";
      $funcion =  "Nuevo";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $create = ModeloRegiones::create("regiones", $datos);
       $json = array(
      "status"=>200,
      "detalle"=> $create
      );
      echo json_encode($json, true);
      return;
  }

   /*============================================= */
   /*======== UPDATE  regiones     =================*/
   /*==============================================*/
   public function update($datos){


    $datos = array(
      "iso"=>$_POST["iso"],
      "nombre"=>$_POST["nombre"],
      "codigo"=>$_POST["codigo"],
    "estado"=>$_POST["estado"],
    "id"=>$_POST["id"],
    "pais"=>$_POST["pais"],
    "usuario"=>$_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes="N/A";
    $despues=json_encode($datos);
    $tipo = "regiones";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $create = ModeloRegiones::update("regiones", $datos);
     $json = array(
    "status"=>200,
    "detalle"=> $create
    );
    echo json_encode($json, true);
    return;
   }

   /*=============================================
    /*======== SOLO UN  regiones   ===============
    =============================================*/
    public function show($id){

      $token = $this->validar_token();
      $antes="N/A";
      $despues=" id " . $id["regiones"];
      $tipo = "regiones";
      $funcion =  "Ver Registro";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $regiones = ModeloRegiones::show("regiones", $id["regiones"]);
      if(!empty($regiones)){
          $json = array(
          "status"=>200,
          "detalle"=>$regiones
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

    $id = $params["regiones"];
    $token = $this->validar_token();
    $antes="N/A";
    $despues="id " . $id;
    $tipo = "regiones";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $delete = ModeloRegiones::delete("regiones", $id);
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