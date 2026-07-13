<?php

require_once "ControladorBase.php";
require_once "modelo/servicios.modelo.php";
require_once "Log.php";

class Servicios extends ControladorBase{
   /*=============================================
	 DESPLEGAR SERVICIOS
	 =============================================*/

   public function indexitems(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Servicios Items";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $servicios =  ModeloServicios::indexitems("servicios_items");

    $json = array(

       "status"=>200,
       "detalle"=>$servicios

    );


    echo json_encode($servicios, true);

    return;

  }

  public function indexcategorias(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Servicios Categorias";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $servicios =  ModeloServicios::indexcategorias("servicios_categorias");

    $json = array(

       "status"=>200,
       "detalle"=>$servicios

    );


    echo json_encode($servicios, true);

    return;

  }

  public function indexcategoriasselect(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Servicios Categorias";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $servicios =  ModeloServicios::indexcategorias("servicios_categorias");


    $respuesta='  <option value="0">Seleccione</option>';



      foreach ($servicios as $key => $value) {


        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

      }



      echo  $respuesta;



    return;

  }

  public function indexsubcategorias(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Servicios Categorias";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $servicios =  ModeloServicios::indexsubcategorias("servicios_subcategorias");

    $json = array(

       "status"=>200,
       "detalle"=>$servicios

    );


    echo json_encode($servicios, true);

    return;

  }

   /*================================================ */
   /*======== CREATE  SERVICIOS CATEGORIA ==========*/
   /*================================================*/
   public function createcategoria($datos){


    $datos = array(
    "nombre"=>$_POST["nombre"],
    "usuario"=>$_POST["usuario"]
    );

    $token = $this->validar_token();
    $antes="N/A";
    $despues=json_encode($datos);
    $tipo = "Servicios Categoria";
    $funcion =  "Nuevo";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $create = ModeloServicios::createcategoria("servicios_categorias", $datos);
     $json = array(
    "status"=>200,
    "detalle"=> $create
    );
    echo json_encode($json, true);
    return;
}

public function createsubcategoria($datos){


  $datos = array(
  "categoria"=>$_POST["categoria"],
  "subcategoria"=>$_POST["subcategoria"],
  "usuario"=>$_POST["usuario"]
  );

  $token = $this->validar_token();
  $antes="N/A";
  $despues=json_encode($datos);
  $tipo = "Servicios Categoria";
  $funcion =  "Nuevo";
  $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
  $create = ModeloServicios::createcategoria("servicios_categorias", $datos);
   $json = array(
  "status"=>200,
  "detalle"=> $create
  );
  echo json_encode($json, true);
  return;
}
public function createitem($datos){


  $datos = array(
  "item"=>$_POST["item"],
  "precio"=>$_POST["precio"],
  "categoria"=>$_POST["categoria"],
  "subcategoria"=>$_POST["subcategoria"],
  "usuario"=>$_POST["usuario"]
  );

  $token = $this->validar_token();
  $antes="N/A";
  $despues=json_encode($datos);
  $tipo = "Servicios Categoria";
  $funcion =  "Nuevo";
  $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
  $create = ModeloServicios::createitem("servicios_items", $datos);
   $json = array(
  "status"=>200,
  "detalle"=> $create
  );
  echo json_encode($json, true);
  return;
}
  /** */


   public function indexselect(){

    $token = $this->validar_token();
    $antes="Listar Registros INDEX";
    $despues="N/A";
    $tipo = "Servicios";
    $funcion = "Listar Todo";
    $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


    $servicios =  ModeloServicios::index("servicios");

    $respuesta='  <option value="0">Seleccione</option>';



      foreach ($servicios as $key => $value) {


        $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

      }



      echo  $respuesta;



    return;

  }



   /*============================================= */
   /*======== UPDATE  SERVICIOS      =================*/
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
    $tipo = "Servicios";
    $funcion =  "Actualizar";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $create = ModeloServicios::update("servicios", $datos);
     $json = array(
    "status"=>200,
    "detalle"=> $create
    );
    echo json_encode($json, true);
    return;
   }

   /*=============================================
    /*======== SOLO UN   ===============
    =============================================*/
    public function show($id){

      $token = $this->validar_token();
      $antes="N/A";
      $despues=" id " . $id["servicios"];
      $tipo = "servicios";
      $funcion =  "Ver Registro";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $servicios = ModeloServicios::show("servicios", $id["servicios"]);
      if(!empty($servicios)){
          $json = array(
          "status"=>200,
          "detalle"=>$servicios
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
   public function showsubcatsel($id){


    $token = $this->validar_token();
    $antes="N/A";
    $despues=" id " . $id["serviciosobtsubcatsel"];
    $tipo = "servicios";
    $funcion =  "Ver Registro";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $servicios = ModeloServicios::showsubcategoriasselect("servicios_subcategorias", $id["serviciosobtsubcatsel"]);
    $respuesta='  <option value="0">Seleccione</option>';



    foreach ($servicios as $key => $value) {


      $respuesta = $respuesta . '<option value="'.$value->id.'"  >'.$value->nombre.'</option>';

    }



    echo  $respuesta;



  return;
 }

   public function delete($params){

            $id = $params["servicios"];
            $token = $this->validar_token();
            $antes="N/A";
            $despues="id " . $id;
            $tipo = "servicios";
            $funcion =  "Eliminar";
            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
            $delete = ModeloServicios::delete("servicios", $id);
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


        public function deleteitem($params){

          $id = $params["serviciositem"];
          $token = $this->validar_token();
          $antes="N/A";
          $despues="id " . $id;
          $tipo = "servicios item";
          $funcion =  "Eliminar";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
          $delete = ModeloServicios::delete("servicios_items", $id);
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
