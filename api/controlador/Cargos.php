<?php  
require_once "ControladorBase.php";
require_once "modelo/cargos.modelo.php";
require_once "Log.php"; 
  
class Cargos extends ControladorBase{   
  
    /*============================================= 
    /*======== DELETE  cargos   =============== 
    =============================================*/ 
    public function delete($params){ 
  
        $id = $params["cargos"];
        $token = $this->validar_token();
        $antes="N/A";
        $despues="id " . $id;
        $tipo = "cargos";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $delete = ModeloCargos::delete("cargos", $id);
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
    /*======== CREATE  cargos   =============== 
    =============================================*/ 
    public function create($datos){ 
         
         
        $datos = array(
        "codigo"=>$_POST["codigo"],
        "nombre"=>$_POST["nombre"],
        "usuario"=>$_POST["usuario"]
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
        $tipo = "cargos";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $create = ModeloCargos::create("cargos", $datos);
         $json = array(
        "status"=>200,
        "detalle"=> $create
        );
        echo json_encode($json, true); 
        return;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR  cargos   =============== 
    =============================================*/ 
    public function update($params){ 
  
        $id = $params["cargos"];
        parse_str(file_get_contents('php://input'), $datos);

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

        $datos = array(
        "codigo"=>$datos["codigo"],
        "nombre"=>$datos["nombre"],
        "estado"=>$datos["estado"],
        "id"=>$id
        );
        $cargos = ModeloCargos::show("cargos", $id);
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes=json_encode($cargos);
        $despues=json_encode($datos);
        $tipo = "cargos";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloCargos::update("cargos", $datos);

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
    /*======== SOLO UN  cargos   =============== 
    =============================================*/ 
    public function show($id){ 
  
        $token = $this->validar_token();
        $antes="N/A";
        $despues=" id " . $id["cargos"];
        $tipo = "cargos";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $cargos = ModeloCargos::show("cargos", $id["cargos"]);
        if(!empty($cargos)){
            $json = array(
            "status"=>200,
            "detalle"=>$cargos 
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
    /*======== DESPLEGAR  cargos   =============== 
    =============================================*/ 
    public function index(){ 
  
        $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "cargos";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $cargos = ModeloCargos::index("cargos");
        
         echo json_encode($cargos, true); 
         return;
        
        /*
        if(!empty($cargos)){
            $json = array(
            "status"=>200,
            "detalle"=>$cargos 
            );
            echo json_encode($cargos, true);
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
        */
    }
 
     
       public function indexhtml(){ 
     
              
         $token = $this->validar_token();
        $antes="Listar Registros INDEX";
        $despues="N/A";
        $tipo = "cargos";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $cargos = ModeloCargos::index("cargos");

        /*  $respuesta=' <table class="table table-bordered small" style="width: 100%" id="table_id">
                        <thead>
                            <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>URL</th>
                            <th>Fecha</th>
                            <th>Opciones</th>
                            </tr>
                        </thead>
                        <tbody>';
*/
                       
          foreach ($cargos as $key => $value) {
            $detDepBorrar ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliPagina('. $value->id .')"><i class="mdi mdi-delete"></i> </button>';
            $detDepLeer ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnVerPagina('. $value->id .')"><i class="mdi mdi-eye"></i></button>';
            $detDepActualizar ='<button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnUpdatePagina('. $value->id.')"><i class="mdi mdi-grease-pencil"></i></button>';
             
            $respuesta = $respuesta . '<tr>
                                        <td>'.$value->id.'</td>
                                        <td>'.$value->nombre.'</td>
                                        <td>'.$value->url.'</td>
                                        <td>'.$value->fecha.'</td>
                                        <td><button class="btn btn-datatable btn-icon btn-transparent-dark" type="button" onclick="btnEliPagina('. $value->id .')"><i class="mdi mdi-delete"></i> </button></td>
                                        </tr>';
         
          }
           
          
    
        //  $respuesta = $respuesta . '</tbody></table>';
              
          echo  $respuesta;
  
          return;
        
      }  
        
} 
