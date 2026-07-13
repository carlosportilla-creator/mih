<?php 
require_once "ControladorBase.php";
require_once "modelo/especies.modelo.php";
require_once "Log.php";

class Especies extends ControladorBase{

   /*=============================================
	 DESPLEGAR especies
	 =============================================*/

   public function index(){

     $token = $this->validar_token();
     $antes="Listar Registros INDEX";
     $despues="N/A";
     $tipo = "especies";
     $funcion = "Listar Todo";
     $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);

 
     $especies =  ModeloEspecies::index("especiesvariedades");

     $json = array(

        "status"=>200,
        "detalle"=>$especies

     );


     echo json_encode($especies, true);

     return;

   }

   public function indexselect(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Especies";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $especies =  ModeloEspecies::index("especiesvariedades");

    $respuesta='  <option value="0">Seleccione</option>';



      foreach ($especies as $key => $value) {


        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->descripcion.'</option>';

      }



      echo  $respuesta;



    return;

  }


   /*============================================= */
   /*======== CREATE  especies      =================*/
   /*==============================================*/
   public function create($datos){


      $datos = array(
      "tratamientovino"=>$_POST["tratamientovino"],
      "tipo"=>$_POST["tipo"],
      "carozo"=>$_POST["carozo"],
      "unidadmedida"=>$_POST["unidadmedida"],
      "nombrecientifico"=>$_POST["nombrecientifico"],
      "descripcioningles"=>$_POST["descripcioningles"],
      "descripcion"=>$_POST["descripcion"],
      "codigoarancel"=>$_POST["codigoarancel"],
      "nombre"=>$_POST["nombre"],
      "codigo"=>$_POST["codigo"],
      "usuario"=>$_POST["usuario"]
      );

      $token = $this->validar_token();
      $antes="N/A";
      $despues=json_encode($datos);
      $tipo = "especies";
      $funcion =  "Nuevo";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $create = ModeloEspecies::create("especiesvariedades", $datos);
       $json = array(
      "status"=>200,
      "detalle"=> $create
      );
      echo json_encode($json, true);
      return;
  }

   /*============================================= */
   /*======== UPDATE  especies     =================*/
   /*==============================================*/
   public function update($datos){


    $datos = array(
      "tratamientovino"=>$_POST["tratamientovino"],
      "tipo"=>$_POST["tipo"],
      "carozo"=>$_POST["carozo"],
      "unidadmedida"=>$_POST["unidadmedida"],
      "nombrecientifico"=>$_POST["nombrecientifico"],
      "descripcioningles"=>$_POST["descripcioningles"],
      "descripcion"=>$_POST["descripcion"],
      "codigoarancel"=>$_POST["codigoarancel"],
      "nombre"=>$_POST["nombre"],
      "codigo"=>$_POST["codigo"],
    "estado"=>$_POST["estado"],
    "id"=>$_POST["id"],
    "usuario"=>$_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes="N/A";
    $despues=json_encode($datos);
    $tipo = "especies";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $create = ModeloEspecies::update("especiesvariedades", $datos);
     $json = array(
    "status"=>200,
    "detalle"=> $create
    );
    echo json_encode($json, true);
    return;
   }

   /*=============================================
    /*======== SOLO UN  especies   ===============
    =============================================*/
    public function show($id){

      $token = $this->validar_token();
      $antes="N/A";
      $despues=" id " . $id["especies"];
      $tipo = "especies";
      $funcion =  "Ver Registro";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $especies = ModeloEspecies::show("especiesvariedades", $id["especies"]);
      if(!empty($especies)){
          $json = array(
          "status"=>200,
          "detalle"=>$especies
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

    $id = $params["especies"];
    $token = $this->validar_token();
    $antes="N/A";
    $despues="id " . $id;
    $tipo = "especies";
    $funcion =  "Eliminar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $delete = ModeloEspecies::delete("especiesvariedades", $id);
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

  // uso general
  public function indexselectcliente($id){ 
  
    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "especies";
    $funcion =  "Listar Todo";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $especies = ModeloEspecies::indexselectcliente("especies",$id["especiesselectcliente"]);
    
   

     $respuesta='  <option value="0">Seleccione</option>';



      foreach ($especies as $key => $value) {     

        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->descripcion.'</option>';

      }



      echo  $respuesta;



    return;


}
// uso dus 
public function indexselectcliente2($id){ 
  
    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "especies";
    $funcion =  "Listar Todo";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $especies = ModeloEspecies::indexselectcliente2("especies",$id["especiesselectcliente2"]);
    
   

     $respuesta='  <option value="0">Seleccione</option>';



      foreach ($especies as $key => $value) {     

        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->descripcion.'</option>';

      }



      echo  $respuesta;



    return;


}
}
?>