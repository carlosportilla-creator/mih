<?php
require_once "ControladorBase.php";
require_once "modelo/monedas.modelo.php";
require_once "Log.php";

class Monedas extends ControladorBase{

   /*=============================================
	 DESPLEGAR monedas
	 =============================================*/

   public function index(){
   
     $token = $this->validar_token();
     $antes="Listar Registros INDEX";
     $despues="N/A";
     $tipo = "monedas";
     $funcion = "Listar Todo";
     $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


     $monedas =  ModeloMonedas::index("monedas");

     $json = array(

        "status"=>200,
        "detalle"=>$monedas

     );


     echo json_encode($monedas, true);

     return;

   }

   public function indexselect(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Monedas";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $monedas =  ModeloMonedas::index("monedas");

    $respuesta='  <option value="0">Seleccione</option>';



      foreach ($monedas as $key => $value) {


        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

      }



      echo  $respuesta;



    return;

  }

   /*============================================= */
   /*======== CREATE  monedas      =================*/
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
      $tipo = "monedas";
      $funcion =  "Nuevo";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $create = ModeloMonedas::create("monedas", $datos);
       $json = array(
      "status"=>200,
      "detalle"=> $create
      );
      echo json_encode($json, true);
      return;
  }

   /*============================================= */
   /*======== UPDATE  monedas     =================*/
   /*==============================================*/
    public function update($params){

     parse_str(file_get_contents('php://input'), $inputData);

     $datos = array(
       "nombre"  => isset($inputData["nombre"]) ? $inputData["nombre"] : null,
       "codigo"  => isset($inputData["codigo"]) ? $inputData["codigo"] : null,
       "estado"  => isset($inputData["estado"]) ? $inputData["estado"] : 1,
       "id"      => isset($params["monedas"]) ? $params["monedas"] : null,
       "usuario" => isset($inputData["usuario"]) ? $inputData["usuario"] : null
     );

     $token = $this->validar_token();
     $antes="N/A";
     $despues=json_encode($datos);
     $tipo = "monedas";
     $funcion =  "Actualizar";
     $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
     $create = ModeloMonedas::update("monedas", $datos);
      $json = array(
     "status"=>200,
     "detalle"=> $create
     );
     echo json_encode($json, true);
     return;
    }

   /*=============================================
    /*======== SOLO UN  monedas   ===============
    =============================================*/
    public function show($id){

      $token = $this->validar_token();
      $antes="N/A";
      $despues=" id " . $id["monedas"];
      $tipo = "monedas";
      $funcion =  "Ver Registro";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $monedas = ModeloMonedas::show("monedas", $id["monedas"]);
      if(!empty($monedas)){
          $json = array(
          "status"=>200,
          "detalle"=>$monedas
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

    $id = $params["monedas"];
    $token = $this->validar_token();
    $antes="N/A";
    $despues="id " . $id;
    $tipo = "monedas";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $delete = ModeloMonedas::delete("monedas", $id);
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