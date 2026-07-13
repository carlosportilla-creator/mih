<?php  
require_once "ControladorBase.php";
require_once "modelo/customer.modelo.php";
require_once "Log.php"; 
  
class Customer extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  customer   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["customer"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "customer";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloCustomer::delete("clientes", $id);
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
    /*======== DELETE  customer   =============== 
    =============================================*/ 
public function deleteap($params){ 
  
        $id = $params["customerap"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "customer ap";
        $funcion =  "Eliminar ap";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloCustomer::deleteap("clientes_agente_puerto", $id);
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
    /*======== CREATE  customer   =============== 
    =============================================*/ 
    public function create($datos){ 
  

        $datos = array(
        "razon"=>$_POST["razon"],
        "rut"=>$_POST["rut"],
        "nombre"=>$_POST["nombre"],
        "giro"=>$_POST["giro"],
        "correo"=>$_POST["correo"],
        "fono"=>$_POST["fono"],
        "pais"=>$_POST["pais"],
        "region"=>$_POST["region"],
        "provincia"=>$_POST["provincia"],
        "comuna"=>$_POST["comuna"],
        "direccion"=>$_POST["direccion"],
        "usuario"=>$_POST["usuario"],
        "estado"=>$_POST["estado"]
        );

 
 
       /*
        razon 
        rut 
        nombre 
        giro 
        correo 
        fono 
        pais 
        region 
        provincia 
        comuna 
        estado 
        */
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
        $tipo = "customer";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloCustomer::create("clientes", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }

        /*======== CREATE  customer   =============== 
    =============================================*/ 
    public function createap($datos){ 
  

        $datos = array(
        "agente"=>$_POST["agente"],
        "cliente"=>$_POST["cliente"],
        "puerto"=>$_POST["puerto"],
        "usuario"=>$_POST["usuario"]
        );

         /*=============================================
          Validar que CLIENTE - AGENTE - PUERTO
         =============================================*/
       
        

         $detalle = ModeloCustomer::showap("clientes_agente_puerto",$_POST["cliente"]);
        

             foreach ($detalle as $key => $value) {
                     
                     if( $value->idagente == $datos["agente"] && $value->idcliente == $datos["cliente"]  && $value->idpuerto == $datos["puerto"]  ){

                         $json = array(

                             "status"=>404,
                             "detalle"=>"Datos ya han sido ingresados"

                         );

                         echo json_encode($json, true);	

                         return;

                     }

                    

              }
            
    

        $token = $this->validar_token(); 
        $antes="N/A";
        $despues=json_encode($datos);
        $tipo = "customer agente puerto";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloCustomer::createap("clientes_agente_puerto", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;


    }
  

            /*======== CREATE  customer   =============== 
    =============================================*/ 
    public function createaviso($datos){ 
  

        $datos = array(
        "agente"=>$_POST["agente"],
        "nombre"=>$_POST["nombre"],
        "correo"=>$_POST["correo"],
        "tipo"=>$_POST["tipo"],
        "usuario"=>$_POST["usuario"]
        );

         /*=============================================
          Validar que CLIENTE - AGENTE - PUERTO
         =============================================*/
       
        

         $detalle = ModeloCustomer::showap("clientes_avisos",$_POST["agente"]);
        

             foreach ($detalle as $key => $value) {
                     
                     if( $value->cliente  == $datos["agente"] && $value->nombre == $datos["nombre"]  && $value->correo == $datos["correo"]  ){

                         $json = array(

                             "status"=>404,
                             "detalle"=>"Datos ya han sido ingresados"

                         );

                         echo json_encode($json, true);	

                         return;

                     }

                    

              }
            
    

        $token = $this->validar_token(); 
        $antes="N/A";
        $despues=json_encode($datos);
        $tipo = "customer agente puerto";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloCustomer::createap("clientes_agente_puerto", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;


    }
    /*============================================= 
    /*======== ACTUALIZAR  customer   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["customer"];
        parse_str(file_get_contents('php://input'), $datos);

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
        $datos2 = array(
        "razonsocial"=>$datos["razon"],
        "rut"=>$datos["rut"],
        "estado"=>$datos["estado"],
        "id"=>$datos["id"],
        "nombre"=>$datos["nombre"],
        "giro"=>$datos["giro"],
        "correo"=>$datos["correo"],
        "fono"=>$datos["fono"],
        "pais"=>$datos["pais"],
        "region"=>$datos["region"],
        "provincia"=>$datos["provincia"],
         "comuna"=>$datos["comuna"],
         "direccion"=>$datos["direccion"]
        );



      //  echo json_encode($datos, true);
       // return; 
        $customer = ModeloCustomer::show("clientes", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($customer);
        $despues=json_encode($datos);
        $tipo = "customer";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloCustomer::update("clientes", $datos);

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
    /*======== SOLO UN  customer   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["customer"];
        $tipo = "customer";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $customer = ModeloCustomer::show("clientes", $id["customer"]);
        if(!empty($customer)){
            $json = array(
            "status"=>200,
            "detalle"=>$customer 
            );
            echo json_encode($customer, true);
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
    /*======== SOLO UN  customer   =============== 
    =============================================*/ 
    public function showap($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["customerap"];
        $tipo = "customer agente puerto";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $customer = ModeloCustomer::showap("clientes_agente_puerto", $id["customerap"]);
        if(!empty($customer)){
            $json = array(
            "status"=>200,
            "detalle"=>$customer 
            );
            echo json_encode($customer , true);
            return;
        }else{
            $json = array(
            "status"=>404,
            "total_registros"=>0,
            "detalles"=>"No hay ningún  registrado-" . $id["customerap"]
            );
            echo json_encode($json, true);
            return;
        }
    }
    /*============================================= 
    /*======== DESPLEGAR  customer   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "customer";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $customer = ModeloCustomer::index("clientes");
        if(!empty($customer)){
            $json = array(
            "status"=>200,
            "detalle"=>$customer 
            );
            echo json_encode($customer, true);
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
 
 
} 
