<?php 
require_once "ControladorBase.php";
require_once "modelo/serviciositem.modelo.php";
require_once "Log.php";

class Serviciositem extends ControladorBase{

   

   public function index(){
   
     $token = $this->validar_token();
     $antes="Listar Registros INDEX";
     $despues="N/A";
     $tipo = "serviciositem";
     $funcion = "Listar Todo";
     $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


     $serviciositem =  ModeloServiciositem::index("servicios_items");

     $json = array(

        "status"=>200,
        "detalle"=>$serviciositem

     );


     echo json_encode($serviciositem, true);
 
     return;

   }

   public function indexselect(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Serviciositem";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $serviciositem =  ModeloServiciositem::index("servicios_items");

    $respuesta='  <option value="0">Seleccione</option>';



      foreach ($serviciositem as $key => $value) {


        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

      }



      echo  $respuesta;



    return;

  }
   
   public function indexselectid($id){

      $token = $this->validar_token();
      $antes="Listar Registros INDEX ID";
      $despues="N/A";
      $tipo = "Serviciositem";
      $funcion = "Listar Todo";
      $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues); 
      $serviciositem =  ModeloServiciositem::indexid("servicios_items",$id["serviciositemselectsub"]);

      $respuesta='  <option value="0">Seleccione</option>';



      foreach ($serviciositem as $key => $value) {


        $respuesta = $respuesta . '<option value="'.$value->id.'" data-valor="'.$value->precio.'"   >'.$value->nombre.'</option>';

      }

      echo  $respuesta;

      return;

      /***/

      $serviciositem = ModeloServiciositem::show("servicios_items", $id["serviciositem"]);
      if(!empty($serviciositem)){
          $json = array(
          "status"=>200,
          "detalle"=>$serviciositem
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
   
   public function create($datos){


      $datos = array(
      "nombre"=>$_POST["nombre"],
      "categoria"=>$_POST["categoria"],
      "subcategoria"=>$_POST["subcategoria"],
      "precio"=>$_POST["precio"],
      "puerto"=>$_POST["puerto"],
      "moneda"=>$_POST["moneda"],
      "usuario"=>$_POST["usuario"]
      );
 
      $token = $this->validar_token();
      $antes="N/A";
      $despues=json_encode($datos);
      $tipo = "serviciositem";
      $funcion =  "Nuevo";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $create = ModeloServiciositem::create("servicios_items", $datos);
       $json = array(
      "status"=>200,
      "detalle"=> $create
      );
      echo json_encode($json, true);
      return;
  }

 
   public function update($datos){


    $datos = array(
           "nombre"=>$_POST["nombre"],
            "categoria"=>$_POST["categoria"],
            "subcategoria"=>$_POST["subcategoria"],
            "estado"=>$_POST["estado"],
            "id"=>$_POST["id"],
            "precio"=>$_POST["precio"],
            "puerto"=>$_POST["puerto"],
            "moneda"=>$_POST["moneda"],
           "usuario"=>$_POST["usuario"]
    );
 


    $token = $this->validar_token();
    $antes="N/A";
    $despues=json_encode($datos);
    $tipo = "serviciositem";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $create = ModeloServiciositem::update("servicios_items", $datos);
     $json = array(
    "status"=>200,
    "detalle"=> $create
    );
    echo json_encode($json, true);
  
    return;
   }

 
    public function show($id){

      $token = $this->validar_token();
      $antes="N/A";
      $despues=" id " . $id["serviciositem"];
      $tipo = "serviciositem";
      $funcion =  "Ver Registro";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $serviciositem = ModeloServiciositem::show("servicios_items", $id["serviciositem"]);
      if(!empty($serviciositem)){
          $json = array(
          "status"=>200,
          "detalle"=>$serviciositem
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

    $id = $params["serviciositem"];
    $token = $this->validar_token();
    $antes="N/A";
    $despues="id " . $id;
    $tipo = "serviciositem";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $delete = ModeloServiciositem::delete("servicios_items", $id);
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