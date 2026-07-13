<?php

require_once "ControladorBase.php";
require_once "modelo/serviciossubcategoria.modelo.php";
require_once "Log.php";

class Serviciossubcategoria extends ControladorBase{

   /*=============================================
	 DESPLEGAR serviciossubcategoria
	 =============================================*/

   public function index(){

     $token = $this->validar_token();
     $antes="Listar Registros INDEX";
     $despues="N/A";
     $tipo = "serviciossubcategoria";
     $funcion = "Listar Todo";
     $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


     $serviciossubcategoria =  ModeloServiciossubcategoria::index("servicios_subcategorias");

     $json = array(

        "status"=>200,
        "detalle"=>$serviciossubcategoria

     );


     echo json_encode($serviciossubcategoria, true);

     return;

   }


  public function indexselect($id){
   
    $token = $this->validar_token();
    $antes="N/A";
    $despues=" id " . $id["serviciosobtsubcatsel"];
    $tipo = "servicios";
    $funcion =  "Ver Registro";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $servicios = ModeloServiciossubcategoria::indexselect("servicios_subcategorias", $id["serviciosobtsubcatsel"]);
    $respuesta='  <option value="0">Seleccione</option>';



    foreach ($servicios as $key => $value) {


      $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

    }



    echo  $respuesta;



  return;
 }

   /*============================================= */
   /*======== CREATE  serviciossubcategoria      =================*/
   /*==============================================*/
   public function create($datos){

             $datos = array(
            "nombre"=>$_POST["nombre"],
            "categoria"=>$_POST["categoria"],
            "usuario"=>$_POST["usuario"]
            );

            $token = $this->validar_token();
            $antes="N/A";
            $despues=json_encode($datos);
            $tipo = "serviciossubcategoria";
            $funcion =  "Nuevo";
            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
            $create = ModeloServiciossubcategoria::create("servicios_subcategorias", $datos);
            $json = array(
            "status"=>200,
            "detalle"=> $create
            );
            echo json_encode($json, true);
            
            return;
  }

   /*============================================= */
   /*======== UPDATE  serviciossubcategoria     =================*/
   /*==============================================*/
   public function update($datos){


    $datos = array(
      "nombre"=>$_POST["nombre"],
      "categoria"=>$_POST["categoria"],
    "estado"=>$_POST["estado"],
    "id"=>$_POST["id"],
    "usuario"=>$_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes="N/A";
    $despues=json_encode($datos);
    $tipo = "serviciossubcategoria";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $create = ModeloServiciossubcategoria::update("servicios_subcategorias", $datos);
     $json = array(
    "status"=>200,
    "detalle"=> $create
    );
    echo json_encode($json, true);
    return;
   }

   /*=============================================
    /*======== SOLO UN  serviciossubcategoria   ===============
    =============================================*/
    public function show($id){

      $token = $this->validar_token();
      $antes="N/A";
      $despues=" id " . $id["serviciossubcategoria"];
      $tipo = "serviciossubcategoria";
      $funcion =  "Ver Registro";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $serviciossubcategoria = ModeloServiciossubcategoria::show("servicios_subcategorias", $id["serviciossubcategoria"]);
      if(!empty($serviciossubcategoria)){
          $json = array(
          "status"=>200,
          "detalle"=>$serviciossubcategoria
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

    $id = $params["serviciossubcategoria"];
    $token = $this->validar_token();
    $antes="N/A";
    $despues="id " . $id;
    $tipo = "serviciossubcategoria";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $delete = ModeloServiciossubcategoria::delete("servicios_subcategorias", $id);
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