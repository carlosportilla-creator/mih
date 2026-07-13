<?php
require_once "ControladorBase.php";
require_once "modelo/tipoespecie.modelo.php";
require_once "Log.php";

class Tipoespecie extends ControladorBase{

   
  public function index(){

     $token = $this->validar_token();
     $antes="Listar Registros INDEX";
     $despues="N/A";
     $tipo = "tipoespecie";
     $funcion = "Listar Todo";
     $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);

     $tipoespecie =  ModeloTipoespecie::index("tipoespecie");

     $json = array(

       "status"=>200,
       "detalle"=>$tipoespecie

     );

     echo json_encode($tipoespecie, true);

     return;

  }

   public function indexselect(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Tipoespecie";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $tipoespecie =  ModeloTipoespecie::index("tipoespecie");

    $respuesta='  <option value="0">Seleccione</option>';

  

      foreach ($tipoespecie as $key => $value) {
  
            if ($value->estado > 0){
                $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';
            }

        

      }


      echo  $respuesta;

    return;

  }

   
  public function create($datos){


    $datos = array(
    "nombre"=>$_POST["nombre"],
    "usuario"=>$_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes="N/A";
    $despues=json_encode($datos);
    $tipo = "tipoespecie";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $create = ModeloTipoespecie::create("tipoespecie", $datos);
     $json = array(
    "status"=>200,
    "detalle"=> $create
    );
    echo json_encode($json, true);
    return;
}

 /*============================================= */
 /*======== UPDATE  tipoespecie     =================*/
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
  $tipo = "tipoespecie";
  $funcion =  "Actualizar";
  $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
  $create = ModeloTipoespecie::update("tipoespecie", $datos);
   $json = array(
  "status"=>200,
  "detalle"=> $create
  );
  echo json_encode($json, true);
  return;
 }

 /*=============================================
  /*======== SOLO UN  tipoespecie   ===============
  =============================================*/
  public function show($id){

    $token = $this->validar_token();
    $antes="N/A";
    $despues=" id " . $id["tipoespecie"];
    $tipo = "tipoespecie";
    $funcion =  "Ver Registro";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $tipoespecie = ModeloTipoespecie::show("tipoespecie", $id["tipoespecie"]);
    if(!empty($tipoespecie)){
        $json = array(
        "status"=>200,
        "detalle"=>$tipoespecie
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

  $id = $params["tipoespecie"];
  $token = $this->validar_token();
  $antes="N/A";
  $despues="id " . $id;
  $tipo = "tipoespecie";
  $funcion =  "Eliminar";
  $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
  $delete = ModeloTipoespecie::delete("tipoespecie", $id);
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

