  

<?php

require_once "ControladorBase.php";
require_once "modelo/servicioscategoria.modelo.php";
require_once "Log.php";

class Servicioscategoria extends ControladorBase{

     public function index(){

        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "servicioscategoria";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


        $servicioscategoria =  ModeloServicioscategoria::index("servicios_categorias");

        $json = array(

            "status"=>200,
            "detalle"=>$servicioscategoria

        );


        echo json_encode($servicioscategoria, true);

        return;

     }

     public function indexselect(){

        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Servicioscategoria";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
    
    
        $servicioscategoria =  ModeloServicioscategoria::index("servicios_categorias");
    
        $respuesta='  <option value="0">Seleccione</option>';
    
    
    
          foreach ($servicioscategoria as $key => $value) {
    
    
            $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';
    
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
          $tipo = "servicioscategoria";
          $funcion =  "Nuevo";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
          $create = ModeloServicioscategoria::create("servicios_categorias", $datos);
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
        "estado"=>$_POST["estado"],
        "id"=>$_POST["id"],
        "usuario"=>$_POST["usuario"]
        );
    
        $token = $this->validar_token();
        $antes="N/A";
        $despues=json_encode($datos);
        $tipo = "servicioscategoria";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloServicioscategoria::update("servicios_categorias", $datos);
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
          $despues=" id " . $id["servicioscategoria"];
          $tipo = "servicioscategoria";
          $funcion =  "Ver Registro";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
          $servicioscategoria = ModeloServicioscategoria::show("servicios_categorias", $id["servicioscategoria"]);
          if(!empty($servicioscategoria)){
              $json = array(
              "status"=>200,
              "detalle"=>$servicioscategoria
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
    
        $id = $params["servicioscategoria"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "servicioscategoria";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloServicioscategoria::delete("servicios_categorias", $id);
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