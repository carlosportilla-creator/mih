<?php
require_once "ControladorBase.php";
require_once "modelo/controlembarque.modelo.php";
require_once "Log.php";

class Controlembarque extends ControladorBase{
     
     public function ftpdsp(){

      
         $controlembarque = ModeloControlembarque::ftpdsp("ftp_cab");

         if(!empty($controlembarque)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
            );
            echo json_encode($controlembarque, true);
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
     public function ftpdsptotshow($id){

        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["controlembarque"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        
        $controlembarque = ModeloControlembarque::ftpdspdetshow("ftp_total", $id["ftpdsptot"]);

        if(!empty($controlembarque)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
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

     public function ftpdspsagshow($id){

        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["controlembarque"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        
        $controlembarque = ModeloControlembarque::ftpdspdetshow("ftp_sag", $id["ftpdspsag"]);

        if(!empty($controlembarque)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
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

     public function ftpdspdetshow($id){

        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["controlembarque"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        
        $controlembarque = ModeloControlembarque::ftpdspdetshow("ftp_det", $id["ftpdspdet"]);

        if(!empty($controlembarque)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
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

     public function ftpdspcabshow($id){

        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["controlembarque"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        
        $controlembarque = ModeloControlembarque::ftpdspshow("ftp_cab", $id["ftpdspcab"]);

        if(!empty($controlembarque)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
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

     public function actcabproceso($id){

        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["controlembarque"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        
        $controlembarque = ModeloControlembarque::actcabproceso("ftp_total", $id["actcabproceso"]);

        if(!empty($controlembarque)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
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

     public function createencabezadoproceso($datos){


        $datos = array(
            "patentedecarro"=>$_POST["patentedecarro"],
            "patente"=>$_POST["patente"],
            "celularchofer"=>$_POST["celularchofer"],
            "rutchofer"=>$_POST["rutchofer"],
            "nombrechofer"=>$_POST["nombrechofer"],
            "totalkb"=>$_POST["totalkb"],
            "totalkn"=>$_POST["totalkn"],
            "cajas"=>$_POST["cajas"],
            "pallets"=>$_POST["pallets"],
            "horaguia"=>$_POST["horaguia"],
            "fechaguia"=>$_POST["fechaguia"],
            "guia"=>$_POST["guia"],
            "codigodeinspeccion"=>$_POST["codigodeinspeccion"],
            "descripcioninspeccion"=>$_POST["descripcioninspeccion"],
            "codigoconsignatario"=>$_POST["codigoconsignatario"],
            "nombreconsignatario"=>$_POST["nombreconsignatario"],
            "especie"=>$_POST["especie"],
            "nombredeplanta"=>$_POST["nombredeplanta"],
            "vgm"=>$_POST["vgm"],
            "foliosag"=>$_POST["foliosag"],
            "nroaocs"=>$_POST["nroaocs"],
            "selloasdasag"=>$_POST["selloasdasag"],
            "sellocia"=>$_POST["sellocia"],
            "contenedor"=>$_POST["contenedor"],
            "tipocarga"=>$_POST["tipocarga"],
            "condicion"=>$_POST["condicion"],
            "dus"=>$_POST["dus"],
            "variedadcodigo"=>$_POST["variedadcodigo"],
            "variedadnombre"=>$_POST["variedadnombre"],
            "usuario"=>$_POST["usuario"],
            "pallet1"=>$_POST["pallet1"],
            "pallet2"=>$_POST["pallet2"],
            "pallet3"=>$_POST["pallet3"],
            "termografo1"=>$_POST["termografo1"],
            "termografo2"=>$_POST["termografo2"],
            "termografo3"=>$_POST["termografo3"],
            "transmision"=>$_POST["transmision"],
            "declarado"=>$_POST["declarado"]
            );


    
  
        $token = $this->validar_token();





            $antes="N/A";
            $despues=json_encode($datos);
            $tipo = "controlembarque";
            $funcion =  "Nuevo";
            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
            $create = ModeloControlembarque::createencabezadoproceso("controlembarque_cab", $datos);
            $json = array(
            "status"=>200,
            "detalle"=> $create
            );
            echo json_encode($json, true);
            return;
     }
     public function homologacion($datos){

         $datos = array(
            "cliente"=>$_POST["cliente"],
            "codigo"=>$_POST["codigo"]
            );
     
         $homologacion = ModeloControlembarque::homologacion("clientes", $datos);

         if(!empty($homologacion)){
                $json = array(
                "status"=>200,
                "detalle"=>$homologacion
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
     public function validarHomologacion(){
         
         $arreglo[0][0] = "cliente";
         $arreglo[0][1] = $_POST["cliente"];
         $arreglo[1][0] = "codigo";
         $arreglo[1][1] = $_POST["codigo"];

          echo $this->makeHttpRequest('POST', "controlembarquehomologacion", $arreglo);
     }

     public function obtdus($datos){

             $datos = array(
                "dus"                 => $_POST['dus'],            
                "usuario"           => $_POST['usuario'] 
             );
            

             $obtdus = ModeloControlembarque::obtdus("dus_encabezado", $datos);
      
             $json = array(
                "status" => 200,
                "detalle" => $obtdus
             );

            echo json_encode($json, true);
            return;

    }

    /*=============================================
    /*======== DELETE  controlembarque   ===============
    =============================================*/
    public function delete($params){

        $id = $params["controlembarque"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "controlembarque";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloControlembarque::delete("controlembarque", $id);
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

     public function deletedetalle($params){

        $id = $params["controlembarquedetalle"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "controlembarque";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloControlembarque::deletedetalle("controlembarque_variedad", $id);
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

        /*=============================================
    /*======== DELETE  controlembarque   ===============
    =============================================*/
    public function deletedet($params){

        $id = $params["controlembarquedet"];

        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "controlembarque";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloControlembarque::delete("controlembarque_det", $id);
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


    /*=============================================
    /*======== CREATE  controlembarque   ===============
    =============================================*/
    public function create($datos){


                $datos = array(
                "referencia"=>$_POST["referencia"],
                "dus"=>$_POST["dus"],
                "guia"=>$_POST["guia"],
                "instructivo"=>$_POST["instructivo"],
                "usuario"=>$_POST["usuario"]
                );

                foreach ($datos as $key => $valueDatos) {

                    if(isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)){

                        $json = array(
                        "status"=>404,
                        "detalle"=>"Error en el campo ".$key
                        );
                        echo json_encode($json, true);
                        return;
                    }
                }

                $token = $this->validar_token();





                $antes="N/A";
                $despues=json_encode($datos);
                $tipo = "controlembarque";
                $funcion =  "Nuevo";
                $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                $create = ModeloControlembarque::create("controlembarque_cab", $datos);
                $json = array(
                "status"=>200,
                "detalle"=> $create
                );
                echo json_encode($json, true);
                return;
    }

     public function createvariedadet($datos){
            
            $datos = array(
                    "indice"=>$_POST["indice"],
                    "variedad"=>$_POST["variedad"],
                    "cajasdet"=>$_POST["cajasdet"],
                    "totalkndet"=>$_POST["totalkndet"],
                    "totalkbdet"=>$_POST["totalkbdet"],
                    "especie"=>$_POST["especie"],
                    "codigo"=>$_POST["codigo"],
                    "cabecera"=>$_POST["cabecera"],
                    "usuario"=>$_POST["usuario"]
                    );

                  
                    $token = $this->validar_token();

                    $antes="N/A";
                    $despues=json_encode($datos);
                    $tipo = "controlembarque variedad";
                    $funcion =  "Nuevo";
                    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                    $create = ModeloControlembarque::createvariedadet("controlembarque_variedad", $datos);
                    $json = array(
                    "status"=>200,
                    "detalle"=> $create
                    );
                    echo json_encode($json, true);
                    return;
    }

      public function updvariedadet($datos){

                $datos = array(
                "indice"=>$_POST["indice"],
                "variedad"=>$_POST["variedad"],
                "cajasdet"=>$_POST["cajasdet"],
                "totalkndet"=>$_POST["totalkndet"],
                "totalkbdet"=>$_POST["totalkbdet"],
                "codigo"=>$_POST["codigo"],
                "usuario"=>$_POST["usuario"]
                );

                
                $token = $this->validar_token();

                $antes="N/A";
                $despues=json_encode($datos);
                $tipo = "controlembarque_varidad";
                $funcion =  "ACT";
                $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                $create = ModeloControlembarque::updvariedadet("controlembarque_variedad", $datos);
                $json = array(
                "status"=>200,
                "detalle"=> $create
                );
                echo json_encode($json, true);
                return;
    }

    public function createdetalle($datos){


      $datos = array(
        "numerodeguia"=>$_POST["numerodeguia"],
        "numerodepallet"=>$_POST["numerodepallet"],
        "secuenciapallet"=>$_POST["secuenciapallet"],
        "codigodeespecie"=>$_POST["codigodeespecie"],
        "nombreespecie"=>$_POST["nombreespecie"],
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
        "cabecera"=>$_POST["cabecera"],
        "usuario"=>$_POST["usuario"]
        );



        $token = $this->validar_token();
        $antes="N/A";
        $despues=json_encode($datos);
        $tipo = "detalle";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create =  ModeloControlembarque::createdetalle("controlembarque_det", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true);
        return;


    }

    public function createencabezado($datos){


        $datos = array(
            "patentedecarro"=>$_POST["patentedecarro"],
            "patente"=>$_POST["patente"],
            "celularchofer"=>$_POST["celularchofer"],
            "rutchofer"=>$_POST["rutchofer"],
            "nombrechofer"=>$_POST["nombrechofer"],
            "totalkb"=>$_POST["totalkb"],
            "totalkn"=>$_POST["totalkn"],
            "cajas"=>$_POST["cajas"],
            "pallets"=>$_POST["pallets"],
            "horaguia"=>$_POST["horaguia"],
            "fechaguia"=>$_POST["fechaguia"],
            "guia"=>$_POST["guia"],
            "codigodeinspeccion"=>$_POST["codigodeinspeccion"],
            "descripcioninspeccion"=>$_POST["descripcioninspeccion"],
            "codigoconsignatario"=>$_POST["codigoconsignatario"],
            "nombreconsignatario"=>$_POST["nombreconsignatario"],
            "especie"=>$_POST["especie"],
            "nombredeplanta"=>$_POST["nombredeplanta"],
            "vgm"=>$_POST["vgm"],
            "foliosag"=>$_POST["foliosag"],
            "nroaocs"=>$_POST["nroaocs"],
            "selloasdasag"=>$_POST["selloasdasag"],
            "sellocia"=>$_POST["sellocia"],
            "contenedor"=>$_POST["contenedor"],
            "tipocarga"=>$_POST["tipocarga"],
            "condicion"=>$_POST["condicion"],
            "dus"=>$_POST["dus"],
            "variedadcodigo"=>$_POST["variedadcodigo"],
            "variedadnombre"=>$_POST["variedadnombre"],
            "usuario"=>$_POST["usuario"],
            "declarado"=>$_POST["declarado"]
            );


            /*
                foreach ($datos as $key => $valueDatos) {

                    if(isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)){

                        $json = array(
                        "status"=>404,
                        "detalle"=>"Error en el campo ".$key
                        );
                        echo json_encode($json, true);
                        return;
                    }
                }
                */

      $token = $this->validar_token();





      $antes="N/A";
      $despues=json_encode($datos);
      $tipo = "controlembarque";
      $funcion =  "Nuevo";
      $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
      $create = ModeloControlembarque::createencabezado("controlembarque_cab", $datos);
       $json = array(
      "status"=>200,
      "detalle"=> $create
      );
      echo json_encode($json, true);
      return;
    }
    public function updateencabezadodet($datos){

         $datos = array(
            "id"=>$_POST["id"],
            "aleatorio"=>$_POST["aleatorio"]
          );

          $token = $this->validar_token();

            $antes="N/A";
            $despues=json_encode($datos);
            $tipo = "controlembarque aleatorio por id";
            $funcion =  "act";
            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
            $create = ModeloControlembarque::updateencabezadodet("controlembarque_variedad", $datos);
            $json = array(
            "status"=>200,
            "detalle"=> $create
            );
            echo json_encode($json, true);
            return;

    }
    public function updateencabezado($datos){

        

        $datos = array(
            "patentedecarro"=>$_POST["patentedecarro"],
            "codigopuertoembarque"=>$_POST["codigopuertoembarque"],
            "puertodeembarque"=>$_POST["puertodeembarque"],
            "referencia"=>$_POST["referencia"],
            "patente"=>$_POST["patente"],
            "celularchofer"=>$_POST["celularchofer"],
            "rutchofer"=>$_POST["rutchofer"],
            "nombrechofer"=>$_POST["nombrechofer"],
            "totalkb"=>$_POST["totalkb"],
            "totalkn"=>$_POST["totalkn"],
            "cajas"=>$_POST["cajas"],
            "pallets"=>$_POST["pallets"],
            "horaguia"=>$_POST["horaguia"],
            "fechaguia"=>$_POST["fechaguia"],
            "guia"=>$_POST["guia"],
            "codigodeinspeccion"=>$_POST["codigodeinspeccion"],
            "descripcioninspeccion"=>$_POST["descripcioninspeccion"],
            "codigoconsignatario"=>$_POST["codigoconsignatario"],
            "nombreconsignatario"=>$_POST["nombreconsignatario"],
            "especie"=>$_POST["especie"],
            "nombredeplanta"=>$_POST["nombredeplanta"],
            "vgm"=>$_POST["vgm"],
            "foliosag"=>$_POST["foliosag"],
            "nroaocs"=>$_POST["nroaocs"],
            "selloasdasag"=>$_POST["selloasdasag"],
            "sellocia"=>$_POST["sellocia"],
            "contenedor"=>$_POST["contenedor"],
            "tipocarga"=>$_POST["tipocarga"],
            "condicion"=>$_POST["condicion"],
            "dus"=>$_POST["dus"],
            "estado"=>$_POST["estado"],
            "id"=>$_POST["id"],
            "variedad"=>$_POST["variedad"],
            "pallet1"=>$_POST["pallet1"],
            "pallet2"=>$_POST["pallet2"],
            "pallet3"=>$_POST["pallet3"],
            "termografo1"=>$_POST["termografo1"],
            "termografo2"=>$_POST["termografo2"],
            "termografo3"=>$_POST["termografo3"],
            "usuario"=>$_POST["usuario"]
          );



      foreach ($datos as $key => $valueDatos) {

         if(isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)){

             $json = array(
             "status"=>404,
             "detalle"=>"Error en el campo ".$key
             );
             echo json_encode($json, true);
             return;
         }
     }

     $token = $this->validar_token();





            $antes="N/A";
            $despues=json_encode($datos);
            $tipo = "controlembarque";
            $funcion =  "Nuevo";
            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
            $create = ModeloControlembarque::updateencabezado("controlembarque_cab", $datos);
            $json = array(
            "status"=>200,
            "detalle"=> $create
            );
            echo json_encode($json, true);
            return;
   }

    /*=============================================
    /*======== ACTUALIZAR  controlembarque   ===============
    =============================================*/
    public function update($params){



        echo "actualizando control de embarque";


        $id = $params["controlembarque"];
        parse_str(file_get_contents('php://input'), $datos);



        $datos = array(
        "foliosag"=>$datos["foliosag"],
        "guiadespacho"=>$datos["guiadespacho"],
        "descripcioninspeccion"=>$datos["descripcioninspeccion"],
        "tipocarga"=>$datos["tipocarga"],
        "patente"=>$datos["patente"],
        "fecha"=>$datos["fecha"],
        "hora"=>$datos["hora"],
        "pallets"=>$datos["pallets"],
        "totalkn"=>$datos["totalkn"],
         "cajas"=>$datos["cajas"],
        "totalkb"=>$datos["totalkb"],
        "contenedor"=>$datos["contenedor"],
        "sellocia"=>$datos["sellocia"],
        "sellousda"=>$datos["sellousda"],
        "noac"=>$datos["noac"],
        "id"=>$id
        );


        $controlembarque = ModeloControlembarque::show("controlembarque_cab", $id);
        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes=json_encode($controlembarque);
        $despues=json_encode($datos);
        $tipo = "controlembarque";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloControlembarque::update("controlembarque_cab", $datos);

        if($update == "ok"){

            $json = array(
            "status"=>200,
            "detalle"=>"Registro exitoso, ha sido actualizado"
            );
            echo json_encode($json, true);
            return;
        }


    }


        /*=============================================
    /*======== ACTUALIZAR  controlembarque   ===============
    =============================================*/
    public function updatedet($params){

        $id = $params["controlembarquedet"];
        parse_str(file_get_contents('php://input'), $datos);


        $datos = array(
        "codigovariedad"=>$datos["codigovariedad"],
        "codigoarancel"=>$datos["codigoarancel"],
        "numerodepallet"=>$datos["numerodepallet"],
        "secuenciapallet"=>$datos["secuenciapallet"],
        "codigobasepallet"=>$datos["codigobasepallet"],
        "descripcionbasepallet"=>$datos["descripcionbasepallet"],
        "unidades"=>$datos["unidades"],
        "calibre"=>$datos["calibre"],
        "categoria"=>$datos["categoria"],
        "kilosnc"=>$datos["kilosnc"],
        "kilosbc"=>$datos["kilosbc"],
        "contenedor"=>$datos["contenedor"],
        "sellocia"=>$datos["sellocia"],
        "contenedor"=>$datos["contenedor"],
        "noac"=>$datos["noac"],
        "termografo"=>$datos["termografo"],
        "usuario"=>$datos["usuario"],
        "id"=>$id
        );

            /*


            */
            //  $controlembarque = ModeloControlembarque::show("controlembarque_det", $id);
                // REGISTRAR LOG
                $token = $this->validar_token();
            // $antes=json_encode($controlembarque);
            // $despues=json_encode($datos);
            // $tipo = "controlembarque";
            // $funcion =  "Actualizar";
            // $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                $update = ModeloControlembarque::updatedet("controlembarque_det", $datos);

                if($update == "ok"){

                    $json = array(
                    "status"=>200,
                    "detalle"=>"Registro exitoso, ha sido actualizado"
                    );
                    echo json_encode($json, true);
                    return;
                }
    }
 

    public function updatecuadrar($datos){


                $datos = array(
                    "id"=>$_POST["id"],
                    "estado"=>$_POST["estado"],
                    "usuario"=>$_POST["usuario"]
                );
      
                $token = $this->validar_token();
                $antes="N/A";
                $despues=json_encode($datos);
                $tipo = "Act Cuadrar";
                $funcion =  "Actualizar";
                $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                $create = ModeloControlembarque::updatecuadrar("declaracioncarga", $datos);
                $json = array("status"=>200,"detalle"=> $create);
                echo json_encode($json, true);
                return;
     }




    /*=============================================
    /*======== SOLO UN  controlembarque   ===============
    =============================================*/
    public function show($id){

        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["controlembarque"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::show("controlembarque_cab", $id["controlembarque"]);

        if(!empty($controlembarque)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
            );
            echo json_encode($controlembarque, true);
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
    public function showprecab($id){
       

       
      $token = $this->validar_token();
              $antes="N/A";
              $despues=" id " . $id["controlembarquecabpre"];
              $tipo = "controlembarque";
              $funcion =  "Ver Registro";
              $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
              $controlembarque = ModeloControlembarque::showprecab("controlembarque_cab", $id["controlembarquecabpre"]);

              if(!empty($controlembarque)){
                  $json = array(
                  "status"=>200,
                  "detalle"=>$controlembarque
                  );
                  echo json_encode($json , true);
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

     public function showdetalle($id){
       

       
      $token = $this->validar_token();
              $antes="N/A";
              $despues=" id " . $id["controlembarquecabpre"];
              $tipo = "controlembarque";
              $funcion =  "Ver Registro";
              $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
              $controlembarque = ModeloControlembarque::showdetalle("controlembarque_variedad", $id["controlembarquedetalle"]);

              if(!empty($controlembarque)){
                  $json = array(
                  "status"=>200,
                  "detalle"=>$controlembarque
                  );
                  echo json_encode($json , true);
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
    public function showcab($id){

      $token = $this->validar_token();
              $antes="N/A";
              $despues=" id " . $id["controlembarquecabpre"];
              $tipo = "controlembarque";
              $funcion =  "Ver Registro";
              $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
              $controlembarque = ModeloControlembarque::showcab("controlembarque_cab", $id["controlembarquecab"]);

              if(!empty($controlembarque)){
                  $json = array(
                  "status"=>200,
                  "detalle"=>$controlembarque
                  );
                  echo json_encode($json , true);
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
    public function variedadesdus($params){

         $token = $this->validar_token();
                $antes="N/A";
                $despues=" id " . $id["controlembarquecabpre"];
                $tipo = "controlembarque";
                $funcion =  "Ver Registro";
                $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
                $controlembarque = ModeloControlembarque::showvariedadesdus("controlembarque_cab", $_POST["dus"]);
  
                if(!empty($controlembarque)){
                    $json = array(
                    "status"=>200,
                    "detalle"=>$controlembarque
                    );
                    echo json_encode($controlembarque , true);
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
    public function showdet($id){

              $token = $this->validar_token();
              $antes="N/A";
              $despues=" id " . $id["controlembarquedet"];
              $tipo = "controlembarque";
              $funcion =  "Ver Registro";
              $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
              $controlembarque = ModeloControlembarque::showdet("controlembarque_det", $id["controlembarquedet"]);

              if(!empty($controlembarque)){
                  $json = array(
                  "status"=>200,
                  "detalle"=>$controlembarque
                  );
                  echo json_encode($controlembarque, true);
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

    public function showdetupd($id){

        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["controlembarquedetupd"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showdetupd("controlembarque_det", $id["controlembarquedetupd"]);

        if(!empty($controlembarque)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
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


 
     public function showguias($id){

            $token = $this->validar_token();
            $antes="N/A";
            $despues=" id " . $id["controlembarqueguias"];
            $tipo = "controlembarque";
            $funcion =  "Ver Registro";
            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
            $controlembarque = ModeloControlembarque::showguias("controlembarque_cab", $id["controlembarqueguias"]);

            if(!empty($controlembarque)){
                $json = array(
                "status"=>200,
                "detalle"=>$controlembarque
                );
                echo json_encode($controlembarque, true);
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

      public function showguiassd($id){

        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["controlembarqueguiassd"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showguiassd("controlembarque_cab", $id["controlembarqueguiassd"]);

        if(!empty($controlembarque)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
            );
            echo json_encode($controlembarque, true);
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

   public function showdetallevariedad($id){


      $token = $this->validar_token();
      $antes="Listar Registros INDEX";
      $despues="N/A";
      $tipo = "Especies";
      $funcion = "Listar Todo";
      $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


        $resp =  ModeloControlembarque::showdetallevariedad("controlembarque_variedad", $id["obtdetallevariedad"]);
        echo json_encode($resp, true);
        return;
    }

   
    public function showespecies($id){

 
      $token = $this->validar_token();
      $antes="Listar Registros INDEX";
      $despues="N/A";
      $tipo = "Especies";
      $funcion = "Listar Todo";
      $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);


      $resp =  ModeloControlembarque::showespecies("dus_items", $id["obtcontrolembarqueespecies"]);

      $respuesta='  <option value="0">Seleccione</option>';

        foreach ($resp as $key => $value) {
                $respuesta = $respuesta . '<option value="'.$value->nombre.'"  >'.$value->nombre.'</option>';
        }



        echo  $respuesta;



      return;
    }

    public function showespecies2($id){

     
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Especies";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
  
  
        $resp =  ModeloControlembarque::showespecies2("dus_items", $id["obtctrvariedades"]);
        echo json_encode($resp, true);
        return;
 
     }

     public function showespeciesupd($id){

     
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Especies";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);
  
  
        $resp =  ModeloControlembarque::obtctrvariedadesupd("dus_items", $id["obtctrvariedadesupd"]);
        echo json_encode($resp, true);
        return;
 
     }

      
    public function showiddus($id){

      $token = $this->validar_token();
      $antes="Listar Registros INDEX";
      $despues="N/A";
      $tipo = "Especies";
      $funcion = "Listar Todo";
      $registroLog = Log::create($token,$tipo, $funcion, $antes, $despues);

      $controlembarque = ModeloControlembarque::showiddus("dus_encabezado", $id["obtcontrolembarqueiddus"]);

        if(!empty($controlembarque)){
          $json = array(
          "status"=>200,
          "detalle"=>$controlembarque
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

    /*=============================================
    /*======== SOLO UN  controlembarque   ===============
    =============================================*/
    public function showsdet($id){

        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["controldet"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showsdet("controlembarque_det", $id["controldet"]);
        if(!empty($controlembarque)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
            );
            echo json_encode($controlembarque, true);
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

            /*=============================================
    /*======== SOLO UN  controlembarque   ===============
    =============================================*/
    public function actcuadrado($id){

        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["actcuadrado"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);


         $controlembarque = ModeloControlembarque::showsdet2("controlembarque_det", $id["actcuadrado"]);



          //    var_dump($controlembarque);

         // echo "paso uno";

       foreach ($controlembarque as $row) {


                 // echo  $row["instructivo"] ."-". $row["referenciaexportador"] ."-". $row["codigovariedad"] ."-". $row["nombrevariedad"] ."-". $row["kilosnetoscaja"] ."-". $row["kilosbrutoscaja"];

                 //actualizar instrctivo
                 $actdet = ModeloControlembarque::actDetIns($row["referenciaexportador"],$row["codigovariedad"],$row["nombrevariedad"], $row["kilosnetoscaja"],$row["kilosbrutoscaja"] );


        }


        echo "sali";

    }
    /*=============================================
    /*======== DESPLEGAR  controlembarque   ===============
    =============================================*/
    public function indexcab(){

        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "controlembarque";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::index("controlembarque_cab");
        if(!empty($controlembarque)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
            );
            echo json_encode($controlembarque, true);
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

        /*=============================================
    /*======== DESPLEGAR  controlembarque   ===============
    =============================================*/
    public function indexreferencia(){

        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "controlembarque";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::indexreferencia("dus_exportador");
        if(!empty($controlembarque)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
            );
            echo json_encode($controlembarque, true);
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

    public function index(){

            $token = $this->validar_token();
            $antes="Listar Registros INDEX";
            $despues="N/A";
            $tipo = "controlembarque";
            $funcion =  "Listar Todo";
            $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
            $controlembarque = ModeloControlembarque::index("dus_encabezado");
            if(!empty($controlembarque)){
                $json = array(
                "status"=>200,
                "detalle"=>$controlembarque
                );
                echo json_encode($controlembarque, true);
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
 

   

  public function showdeclaracion($id){

    //   echo "en ctr" . $id["controlembarquedeclaracion"];//

    $token = $this->validar_token();
    $antes="N/A";
    $despues=" id " . $id["controldet"];
    $tipo = "controlembarque"; 
    $funcion =  "Ver Registro";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $controlembarque = ModeloControlembarque::showdeclaracion("controlembarque_det", $id["controlembarquedeclaracion"]);
    if(!empty($controlembarque)){
        $json = array(
        "status"=>200,
        "detalle"=>$controlembarque
        );
        echo json_encode($controlembarque, true);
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

  public function showdusdeclaracion($id){
   
   

    $token = $this->validar_token();
    $antes="N/A";
    $despues=" id " . $id["controldet"];
    $tipo = "controlembarque";
    $funcion =  "Ver Registro";
    $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
    $resp = ModeloControlembarque::showdusdeclaracion("controlembarque_det", $id["controlembarquedusdeclaracion"]);

      $respuesta='<option value="0">Seleccione</option>';



        foreach ($resp as $key => $value) {


          $respuesta = $respuesta . '<option value="'.$value->intructivo.'"  >'.$value->aduanadespacho.'-'. $value->aduanadv .'</option>';

        }



        echo  $respuesta;



      return; 


  }

}
