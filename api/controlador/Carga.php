<?php 

require_once "ControladorBase.php";
require_once "modelo/carga.modelo.php";
require_once "Log.php";

class Carga extends ControladorBase{
    



      /*=============================================
	CREAR CAB
	=============================================*/

    public function createcab($datos){
           

     
        $datos = array( 
            "tipodeenvio"=>$_POST["tipodeenvio"],
            "tipodecarga"=>$_POST["tipodecarga"],
            "dus"=>$_POST["dus"],
            "numerodeguia"=>$_POST["numerodeguia"],
            "fechaemisionguia"=>$_POST["fechaemisionguia"],
            "referenciaexportador"=>$_POST["referenciaexportador"],
            "motonave"=>$_POST["motonave"],
            "codigopuertoembarque"=>$_POST["codigopuertoembarque"],
            "puertodeembarque"=>$_POST["puertodeembarque"],
            "codigopuertodestino"=>$_POST["codigopuertodestino"],
            "puertodestino"=>$_POST["puertodestino"],
            "patente"=>$_POST["patente"],
            "codigodeinspeccion"=>$_POST["codigodeinspeccion"],
            "descripcioninspeccion"=>$_POST["descripcioninspeccion"],
            "foliosag"=>$_POST["foliosag"],
            "nombredeplanta"=>$_POST["nombredeplanta"],
            "codigoconsignatario"=>$_POST["codigoconsignatario"],
            "nombreconsignatario"=>$_POST["nombreconsignatario"],
            "rutchofer"=>$_POST["rutchofer"],
            "nombrechofer"=>$_POST["nombrechofer"],
            "celularchofer"=>$_POST["celularchofer"],
            "vgm"=>$_POST["vgm"],
            "patentedecarro"=>$_POST["patentedecarro"],
            "tiposdepallet"=>$_POST["tiposdepallet"]

        );
      
       
                  
                
                

                 /*=============================================
                 Llevar datos al modelo
                 =============================================*/
                 $fecha = date('Y-m-d H:i:s');
                
                 
                 // REGISTRAR LOG
                 $token = $this->validar_token(); 
                 $antes="N/A";
                 $despues=json_encode($datos);
                 $tipo = "Areas";
                 $funcion =  "Nuevo";
                 $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                 
                 $create = ModeloCarga::createcab("carga", $datos);

            	
                

                 /*=============================================
                 Respuesta del modelo
                 =============================================*/
                 
                 $json = array(
                    "status"=>200,
                    "detalle"=> $create
               );  
               
              // echo json_encode($create["id"], true); 
   echo $create["id"];
               return; 

              
             
            
     }


      /*=============================================
	CREAR DET
	=============================================*/
    public function createdet($datos){
           

     
        $datos = array( 
            "cabecera"=>$_POST["cabecera"],
            "numerodeguia"=>$_POST["numerodeguia"],
            "numerodepallet"=>$_POST["numerodepallet"],
            "secuenciapallet"=>$_POST["secuenciapallet"],
            "codigodeespecie"=>$_POST["codigodeespecie"],
            "nombreespecie"=>$_POST["nombreespecie"],
            "codigovariedad"=>$_POST["codigovariedad"],
            "codigovariedad"=>$_POST["codigovariedad"],
            "nombrevariedad"=>$_POST["nombrevariedad"],
            "codigobasepallet"=>$_POST["codigobasepallet"],
             "descripcionbasepallet"=>$_POST["descripcionbasepallet"],
            "productor"=>$_POST["productor"],
            "etiquetas"=>$_POST["etiquetas"],
            "unidades"=>$_POST["unidades"],
            "calibre"=>$_POST["calibre"],
            "categoria"=>$_POST["categoria"],
            "kilosnetoscaja"=>$_POST["kilosnetoscaja"],
            "kilosbrutoscaja"=>$_POST["kilosbrutoscaja"],
            "fechaembalaje"=>$_POST["fechaembalaje"],
            "contenedor"=>$_POST["contenedor"],
            "sellocia"=>$_POST["sellocia"],
            "termografo"=>$_POST["termografo"],
            "palletchep"=>$_POST["palletchep"]

        );
      
       
           
                
                

                 /*=============================================
                 Llevar datos al modelo
                 =============================================*/
                 $fecha = date('Y-m-d H:i:s');
                
                 
                 // REGISTRAR LOG
                 $token = $this->validar_token(); 
                 $antes="N/A";
                 $despues=json_encode($datos);
                 $tipo = "Areas";
                 $funcion =  "Nuevo";
                 $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                 
                 $create = ModeloCarga::createdet("cargadet", $datos);

            	
                

                 /*=============================================
                 Respuesta del modelo
                 =============================================*/
                 
                 $json = array(
                    "status"=>200,
                    "detalle"=> $create
               );  
               
               echo json_encode($json, true); 

               return; 

              
             
            
     }

        /*============================================= 
    /*======== SOLO UN  acuerdocomercial   =============== 
    =============================================*/ 
    public function showcab($id){ 

      /*
        
        $token = $this->validar_token();
       
      
        $antes="N/A";
        $despues=" id " . $id["acuerdocomercial"];
        $tipo = "acuerdocomercial";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        */
        $carga = ModeloCarga::showcab("carga", $id["cargacab"]);
         
        
        
        if(!empty($carga)){
            $json = array(
            "status"=>200,
            "detalle"=>$carga 
            );
            echo json_encode($json, true);
            return;
        }else{
            $json = array(
            "status"=>404,
            "total_registros"=>0,
            "detalles"=>"No hay ningún  registrado"
            );
            echo json_encode($carga, true);
            return;
        }


        
    }

           /*============================================= 
    /*======== SOLO UN  acuerdocomercial   =============== 
    =============================================*/ 
    public function indexcab(){ 

      
        /*
          
          $token = $this->validar_token();
         
        
          $antes="N/A";
          $despues=" id " . $id["acuerdocomercial"];
          $tipo = "acuerdocomercial";
          $funcion =  "Ver Registro";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
          */
          $carga = ModeloCarga::indexcab("carga");
           
          
          
          if(!empty($carga)){
              $json = array(
              "status"=>200,
              "detalle"=>$carga 
              );
              echo json_encode($carga, true);
              return;
          }else{
              $json = array(
              "status"=>404,
              "total_registros"=>0,
              "detalles"=>"No hay ningún  registrado"
              );
              echo json_encode($carga, true);
              return;
          }
  
  
          
      }
    /*============================================= 
    /*======== SOLO UN  acuerdocomercial   =============== 
    =============================================*/ 
    public function showdet($id){ 

        /*
          
          $token = $this->validar_token();
         
        
          $antes="N/A";
          $despues=" id " . $id["acuerdocomercial"];
          $tipo = "acuerdocomercial";
          $funcion =  "Ver Registro";
          $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
          */
          $carga = ModeloCarga::showdet("carga", $id["cargadet"]);
           
          
          
          if(!empty($carga)){
              $json = array(
              "status"=>200,
              "detalle"=>$carga 
              );
              echo json_encode($json, true);
              return;
          }else{
              $json = array(
              "status"=>404,
              "total_registros"=>0,
              "detalles"=>"No hay ningún  registrado"
              );
              echo json_encode($carga, true);
              return;
          }
  
  
          
      }
}