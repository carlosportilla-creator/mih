 <?php  
require_once "ControladorBase.php";
require_once "modelo/notadecobro.modelo.php";
require_once "Log.php"; 
 
 class Notadecobro extends ControladorBase{
     
     public function informe($datos){
         
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "Nota de Cobro";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

        $respuesta = ModeloNotadecobro::index("notadecobro");
        
        if(!empty($respuesta)){
            $json = array(
            "status"=>200,
            "detalle"=>$controlembarque
            );
            echo json_encode($respuesta, true);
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
     
     public function nuevonotacobro($datos){
        
         $datos = array(
             "ot"=>$_POST["ot"],
             "total"=>$_POST["total"],
             "usuario"=>$_POST["usuario"]
         );


        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $datos;
        $tipo = "nuevo Nota de CObro";
        $funcion =  "Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $liquidacion = ModeloNotadecobro::nuevonotacobro("notadecobro",$datos);
        if(!empty($facturacion)){
            $json = array(
            "status"=>200, 
            "detalle"=>$liquidacion 
            );
            echo json_encode($liquidacion, true);
            return;
        }else{
            $json = array(
            "status"=>404,
            "total_registros"=>0,
            "detalles"=>"No hay ningún  registrado"
            );
            echo json_encode($liquidacion, true);
            return;
        }
            
     }
     public function actservicionota($datos){
        
         $datos = array(
             "id"=>$_POST["id"],
             "nota"=>$_POST["nota"],
             "usuario"=>$_POST["usuario"]
         );


        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $datos;
        $tipo = "nuevo Nota de CObro";
        $funcion =  "Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $liquidacion = ModeloNotadecobro::actservicionota("notadecobro",$datos);
        if(!empty($facturacion)){
            $json = array(
            "status"=>200, 
            "detalle"=>$liquidacion 
            );
            echo json_encode($liquidacion, true);
            return;
        }else{
            $json = array(
            "status"=>404,
            "total_registros"=>0,
            "detalles"=>"No hay ningún  registrado"
            );
            echo json_encode($liquidacion, true);
            return;
        }
            
     }
     
     public function delete($params){

        $id = $params["notasdecobro"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "notasdecobro/";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloNotadecobro::delete("notadecobro", $id);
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