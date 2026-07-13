<?php 

require_once "conexion.php";

class ModeloPaginasRoles{

     

	  /*=============================================
	 Mostrar paginas aactivas  del rol
	=============================================*/

    static public function showpaginapermiso($tabla, $rol, $pagina){

       

		$stmt = Conexion::conectar()->prepare("SELECT a.rol, b.nombre, a.crear, a.leer, a.actualizar, a.borrar
												FROM paginasrol a, paginas b
												where a.pagina = b.id
												and b.urlpagina = :pagina
												and a.rol = :rol");
 
         $stmt -> bindParam(":pagina", $pagina, PDO::PARAM_STR);
		 $stmt -> bindParam(":rol", $rol, PDO::PARAM_INT);
		 $stmt -> execute();

		 return $stmt -> fetchAll(PDO::FETCH_CLASS);

	     $stmt -> close();

	     $stmt -= null;

    }

	 /*=============================================
	 Mostrar paginas aactivas  del rol
	=============================================*/

    static public function showpaginasactivasrol($tabla, $rol){

       

		$stmt = Conexion::conectar()->prepare("SELECT a.pagina, b.nombre, b.urlpagina, b.menu
												FROM paginasrol a, paginas b
												where a.rol = :rol
												and  (  a.crear = 1 or a.actualizar = 1 or a.borrar = 1 or a.leer = 1)
												and a.pagina = b.id
												and b.estado = 1 ");
 
         $stmt -> bindParam(":rol", $rol, PDO::PARAM_INT);
		 $stmt -> execute();

		 return $stmt -> fetchAll(PDO::FETCH_CLASS);

	     $stmt -> close();

	     $stmt -= null;

    }

     /*=============================================
	 Mostrar paginas  del rol
	=============================================*/

    static public function show($tabla, $id){

       

		$stmt = Conexion::conectar()->prepare("SELECT *
												FROM $tabla 
												where rol =:id and estado = 1
												 ");

         $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
		 $stmt -> execute();

		 return $stmt -> fetchAll(PDO::FETCH_CLASS);

	     $stmt -> close();

	     $stmt -= null;

    }
	
	/*=============================================
	Creación paginas roles
	=============================================*/

	static public function create($tabla, $datos){
     

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla (rol,pagina, crear, leer, actualizar, borrar, estado) 
                                                VALUES (:rol, :pagina, :auxcreate, :auxread, :auxwrite, :auxdelete,  1)");

		$stmt -> bindParam(":rol", $datos["rol"], PDO::PARAM_INT);
		$stmt -> bindParam(":pagina", $datos["pagina"], PDO::PARAM_INT);
		$stmt -> bindParam(":auxcreate", $datos["auxcreate"], PDO::PARAM_INT);
		$stmt -> bindParam(":auxread", $datos["auxread"], PDO::PARAM_INT);
        $stmt -> bindParam(":auxwrite", $datos["auxwrite"], PDO::PARAM_INT);
        $stmt -> bindParam(":auxdelete", $datos["auxdelete"], PDO::PARAM_INT);
		

		if($stmt -> execute()){

			return "ok";

		}else{

		//	print_r(Conexion::conectar()->errorInfo());

            $error3 = $stmt -> execute();
            $json = array(
                "status"=>404,
               "detalle"=>$error3

           ); 
           
           echo json_encode($json, true); 

           return;  
		}

		$stmt-> close();

		$stmt = null;

	}



	  /*=============================================
	Aactualizar 
	=============================================*/

	static public function update($tabla, $datos){
   
		$stmt1 = Conexion::conectar()->prepare("SELECT count(*) as cantidad	
												FROM paginasrol  
												WHERE rol = :rol 
												AND pagina = :pagina 
												and estado = 1 ");

		$stmt1 -> bindParam(":rol", $datos["rol"], PDO::PARAM_INT);
		$stmt1 -> bindParam(":pagina", $datos["pagina"], PDO::PARAM_INT);
		$stmt1 -> execute();

		 $aux = $stmt1 -> fetch();

		
		
        
		if ($aux["cantidad"] == "1"){


							$stmt = Conexion::conectar()->prepare("UPDATE $tabla 
							SET crear = :crear, leer = :leer, actualizar = :actualizar, borrar = :borrar
							WHERE rol = :rol AND pagina = :pagina");


								$stmt -> bindParam(":crear", $datos["auxcreate"], PDO::PARAM_INT);
								$stmt -> bindParam(":leer", $datos["auxread"], PDO::PARAM_INT);
								$stmt -> bindParam(":actualizar", $datos["auxwrite"], PDO::PARAM_INT);
								$stmt -> bindParam(":borrar", $datos["auxdelete"], PDO::PARAM_INT);
								$stmt -> bindParam(":rol", $datos["rol"], PDO::PARAM_INT);
								$stmt -> bindParam(":pagina", $datos["pagina"], PDO::PARAM_INT);


								if($stmt -> execute()){

								return "ok";

								}else{

								//	print_r(Conexion::conectar()->errorInfo());

								$error3 = $stmt -> execute();
								$json = array(
								"status"=>404,
								"detalle"=>$error3

								); 

								echo json_encode($json, true); 

								return;  
								}

		} else {


										$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla (rol,pagina, crear, leer, actualizar, borrar, estado) 
										VALUES (:rol, :pagina, :auxcreate, :auxread, :auxwrite, :auxdelete,  1)");

							$stmt -> bindParam(":rol", $datos["rol"], PDO::PARAM_INT);
							$stmt -> bindParam(":pagina", $datos["pagina"], PDO::PARAM_INT);
							$stmt -> bindParam(":auxcreate", $datos["auxcreate"], PDO::PARAM_INT);
							$stmt -> bindParam(":auxread", $datos["auxread"], PDO::PARAM_INT);
							$stmt -> bindParam(":auxwrite", $datos["auxwrite"], PDO::PARAM_INT);
							$stmt -> bindParam(":auxdelete", $datos["auxdelete"], PDO::PARAM_INT);


							if($stmt -> execute()){

							return "ok";

							}else{

							//	print_r(Conexion::conectar()->errorInfo());

							$error3 = $stmt -> execute();
							$json = array(
							"status"=>404,
							"detalle"=>$error3

							); 

							echo json_encode($json, true); 

							return;  
							}


		}

		

		$stmt-> close();
		$stmt = null;

		$stmt1-> close();
		$stmt1 = null;

		
	}
}