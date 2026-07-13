 <?php

 require_once "ControladorBase.php";
 
 require_once "modelo/solicitudesservicio.modelo.php";

 require_once "Log.php";
 
 class Solicitudesservicio extends ControladorBase{
 
     public function obtpanelserv($id){
           
             $token = $this->validar_token();
             $antes = "Listar Registros INDEX";
             $despues = "N/A";
             $tipo = "Panel Servicios";
             $funcion = "Listar Todo";
             $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


             $certificacion =  ModeloSolicitudesservicio::obtpanelserv("solicitudesservicio");

             $json = array("status" => 200,"detalle" => $certificacion);

             echo json_encode($certificacion, true);

             return;
     }

    public function listar($id){
              $token = $this->validar_token();
              $antes="N/A";
              $despues=" id " . $id["obtsoliservicio"];
              $tipo = "Solicitudes Servicio";
              $funcion =  "Ver Registro";
              $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

              $info = ModeloSolicitudesservicio::listar("solicitudesservicio", $id["obtsoliservicio"]);

              if(!empty($info)){

                  $json = array(

                      "status"=>200,
                      "detalle"=>$info

                  );

                  echo json_encode($info, true);
                  return;

                }else{

                              $json = array(

                                  "status"=>404,
                                  "total_registros"=>0,
                                  "detalles"=>"No hay ningún registro ". $id["obtsoliservicio"] . "<="

                              );

                              echo json_encode($json, true);

                              return;

                }
    }
    //LISTADO POR OT - CLIENTE
    public function listar2($datos){
             
             
              $ot = $_POST["ot"];
              $cliente = $_POST["cliente"];
            

              $token = $this->validar_token();
              $antes="N/A";
              $despues=" id " ;
              $tipo = "Solicitudes Servicio";
              $funcion =  "Ver Registro";
              $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

              $info = ModeloSolicitudesservicio::listar2("solicitudesservicio", $ot, $cliente);

              if(!empty($info)){

                  $json = array(

                      "status"=>200,
                      "detalle"=>$info

                  );

                  echo json_encode($info, true);
                  return;

                }else{

                              $json = array(

                                  "status"=>404,
                                  "total_registros"=>0,
                                  "detalles"=>"No hay ningún registro "

                              );

                              echo json_encode($json, true);

                              return;

                }
    }
    public function create($datos){
            
            
             $datos = array(
             "instructivo"=>$_POST["instructivo"],
             "booking"=>$_POST["booking"],
             "ot"=>$_POST["ot"],
             "motonave"=>$_POST["motonave"],
             "cliente"=>$_POST["cliente"],
             "categoria"=>$_POST["categoria"],
             "subcategoria"=>$_POST["subcategoria"],
             "item"=>$_POST["item"],
             "monto"=>$_POST["monto"],
             "notas"=>$_POST["notas"],
             "idcliente"=>$_POST["idcliente"],
             "usuario"=>$_POST["usuario"]
             );

         
            $token = $this->validar_token();
            $antes="N/A";
            $despues=json_encode($datos);
            $tipo = "solicitudesservicio";
            $funcion =  "Nuevo";
            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
            $create = ModeloSolicitudesservicio::create("solicitudesservicio", $datos);
           
            $json = array(
            "status"=>200,
            "detalle"=>$create
            );
            echo json_encode($json, true);
            
            return;
    
 
                

     }

      public function update($datos){
            
            
             $datos = array(
             "id"=>$_POST["id"],
             "instructivo"=>$_POST["instructivo"],
             "categoria"=>$_POST["categoria"],
             "subcategoria"=>$_POST["subcategoria"],
             "item"=>$_POST["item"],
             "monto"=>$_POST["monto"],
             "notas"=>$_POST["notas"],
             "usuario"=>$_POST["usuario"]
             );

         
            $token = $this->validar_token();
            $antes="N/A";
            $despues=json_encode($datos);
            $tipo = "solicitudesservicio";
            $funcion =  "Update";
            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
            $create = ModeloSolicitudesservicio::update("solicitudesservicio", $datos);
           
            $json = array(
            "status"=>200,
            "detalle"=>$create
            );
            echo json_encode($json, true);
            
            return;
    
 
                

     }
     public function delete($datos){
         $token = $this->validar_token();
         $antes="N/A";
         $despues=json_encode($datos);
         $tipo="solicitudesservicio";
         $funcion="Delete";
         $registroLog = Log::create($token,$tipo,$funcion,$antes,$despues);
         $id = isset($datos["solicitudesservicio"]) ? $datos["solicitudesservicio"] : ($datos["id"] ?? null);
         $result = ModeloSolicitudesservicio::delete("solicitudesservicio", $id);
         $json = array("status"=>200, "detalle"=>"ok");
         echo json_encode($json, true);
         return;
     }

      public function show($id){
             
                $token = $this->validar_token();
                $antes="N/A";
                $despues=" id " . $id["soliserviciodet"];
                $tipo = "Solicitudes Servicio";
                $funcion =  "Ver Registro";
                $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

                $info = ModeloSolicitudesservicio::show("solicitudesservicio", $id["soliserviciodet"]);

              if(!empty($info)){

                  $json = array(

                      "status"=>200,
                      "detalle"=>$info

                  );

                  echo json_encode($info, true);
                  return;

                }else{

                              $json = array(

                                  "status"=>404,
                                  "total_registros"=>0,
                                  "detalles"=>"No hay ningún usuario registrado ". $id["soliserviciodet"]

                              );

                              echo json_encode($json, true);

                              return;

                }





    
     }





        }