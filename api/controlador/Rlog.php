<?php 

require_once "ControladorBase.php";
require_once "modelo/rlog.modelo.php";
require_once "Log.php";

class Rlog extends ControladorBase{ 
   
  
      /*=============================================
	 DESPLEGAR 
	 =============================================*/
    
      public function index(){
   
          $token = $this->validar_token(); 
          $antes="Listar Registros INDEX";
          $despues="N/A";
          $tipo = "Respaldo Log";
          $funcion = "Listar Todo";
          $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
  
          
          $regiones =  ModeloRlog::index("logrespaldo");
            
          $json = array(
  
              "status"=>200,
              "detalle"=>$regiones
  
          );
  
              
          echo json_encode($regiones, true);
  
          return;
        
      }  
  

      /*=============================================
	CREAR REGISTRO LOG
	=============================================*/

     public function create($datos){
     
       
     
     // REGISTRAR LOG
     $token = $this->validar_token(); 
     $antes="N/A";
     $despues="N/A";
     $tipo = "Respaldo Log";
     $funcion =  "Registrar";
     $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);       
     
     $create = ModeloRlog::create("logrespaldo", $_POST["usuario"]);

     $estado = ModeloRlog::updateEstado("log","1", "2");

     $detalle = ModeloRlog::indexdet("log");
     

    
     $fh = fopen("log/prueba.txt", 'w') or die("Se produjo un error al crear el archivo");
     
  
       $adet = "ID|NOMBRE|USUARIO|FECHA|HORA|IP|TIPO|FUNCION|ANTES|DESPUES|ESTADO";
       fwrite($fh, $adet . PHP_EOL);
     

          $array = json_decode($detalle, true);

          foreach ($detalle as $value) {

               $adet = $value["id"] ."|". $value["nombre"] . "|" . $value["usuario"] 
               . "|" . $value["fecha"]  . "|" . $value["hora"]  . "|" . $value["ip"]
               . "|" . $value["tipo"]  . "|" . $value["funcion"]  . "|" . $value["antes"]
               . "|" . $value["despues"]  . "|" . $value["estado"];
               fwrite($fh, $adet . PHP_EOL);

          }
     
  
      
          fclose($fh);
     
   
      //    $estado = ModeloRlog::updateEstado("log","2", "3");
   
                

                 /*=============================================
                 Respuesta del modelo
                 =============================================*/

                 if($create == "ok"){

                     $json = array(
                          "status"=>200,
                          "detalle"=>"Registro exitoso, su region ha sido creada"

                     ); 
                     
                     echo json_encode($json, true); 

                     return;    	

                     }else{

                     $json = array(
                         "status"=>200,
                        "detalle"=>"error al registrar"

                    ); 
                    
                    echo json_encode($json, true); 

                    return;  
                 }

                
                
            
     }

 
   

  

}