<?php 

require_once "ControladorBase.php";
require_once "modelo/paginasroles.modelo.php";
require_once "Log.php";


class PaginasRoles extends ControladorBase{

    

       /*=============================================
	  DESPLEGAR PAGINAS ROL
	=============================================*/
    public function show($id){
        
      
        $indice = $id["paginas-roles"];

        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes="N/A";
        $despues=" id " . $indice;
        $tipo = "Rol Detalle";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

        $paginasrol = ModeloPaginasRoles::show("paginasrol", $indice);

        if(!empty($paginasrol)){

            $json = array(

               "status"=>200,
               "detalle"=>$paginasrol

           );

           echo json_encode($paginasrol, true);
           return;

          }else{

                        $json = array(

                            "status"=>404,
                            "total_registros"=>0,
                            "detalles"=>"No hay ningún registros"
                            
                        );

                        echo json_encode($json, true);	

                        return;

         }

 
              


    }

    /*=============================================
	  DESPLEGAR PAGINAS ROL
	 =============================================*/
    
     public function index(){
   
       
        $json = array(

            "status"=>200,
            "detalle"=>"LLEGO PAGINAS ROLES"

        );

            
        echo json_encode($json, true);

        return;
      
    }  


       /*=============================================
	 CREAR PAGINAS ROL
	=============================================*/

    public function create(){
        
        $datos = array( 
            "rol"=>$_POST["rol"],
            "pagina"=>$_POST["pagina"],
            "auxcreate"=>$_POST["auxcreate"],
            "auxread"=>$_POST["auxread"],
            "auxwrite"=>$_POST["auxwrite"],
            "auxdelete"=>$_POST["auxdelete"]
        );
        
        // REGISTRAR LOG
        $token = $this->validar_token(); 
        $antes="N/A";
        $despues=json_encode($datos);
        $tipo = "Rel Detalle";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

        $create = ModeloPaginasRoles::create("paginasrol", $datos);

        /*=============================================
        Respuesta del modelo
        =============================================*/

        if($create == "ok"){

            $json = array(
                 "status"=>200,
                 "detalle"=>"Registro exitoso, su nave ha sido creada"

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

 
 

      /*=============================================
	Editar un det paginas ROL
	=============================================*/

	public function update($params){
        
        $datos = array();

        parse_str(file_get_contents('php://input'), $datos);
        
          // $rol = ModeloAreas::show("areas", $id);
          // REGISTRAR LOG
           $token = $this->validar_token(); 
           $antes= ""; //json_encode($area);
           $despues=json_encode($datos);
           $tipo = "Rol Detalle";
           $funcion =  "Actualizar";

           $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);

        $update = ModeloPaginasRoles::update("paginasrol", $datos);

        $json = array(
            "status"=>200,
            "detalle"=> $update 

       ); 
       
       echo json_encode($json, true); 

       return;    	

    }


    /*=============================================
	  DESPLEGAR PAGINAS ACTIVAS ROL
	=============================================*/
    
    public function showpaginasactivasrol($id){

        $indice = $id["paginas-rolact"];
         
     

        $paginasrol = ModeloPaginasRoles::showpaginasactivasrol("paginasrol", $indice); 
        if(!empty($paginasrol)){

            $json = array(

               "status"=>200,
               "detalle"=>$paginasrol

           );

           echo json_encode($paginasrol, true);
           return;

          }else{

                        $json = array(

                            "status"=>404,
                            "total_registros"=>0,
                            "detalles"=>"No hay ningún registros"
                            
                        );

                        echo json_encode($json, true);	

                        return;

         }

    }

    /*=============================================
	  DESPLEGAR PERMISOS PAGINAS 
	=============================================*/
    
    public function showpaginapermiso($id){


        $datos = array();

        parse_str(file_get_contents('php://input'), $datos);	


        $indice = $id["pagina-permiso"];
         

 
     
        $paginasrol = ModeloPaginasRoles::showpaginapermiso("paginasrol",$indice, $datos["pagina"] ); 
        
        if(!empty($paginasrol)){

            $json = array(

               "status"=>200,
               "detalle"=>$paginasrol

           );

           echo json_encode($paginasrol, true);
           return;

          }else{

                        $json = array(

                            "status"=>404,
                            "total_registros"=>0,
                            "detalles"=>"No hay ningún registros"
                            
                        );

                        echo json_encode($json, true);	

                        return;

         }

    }

}
