<?php

require_once "conexion.php";

class ModeloUsuarios{

    /*=============================================
	Mostrar todos los usuarios
	=============================================*/
	static public function validarurl($tabla, $url, $usuario){

	    echo "en mdl"; 
		$stmt = Conexion::conectar()->prepare("SELECT 1 as cantidad, c.crear, c.leer, c.actualizar, c.borrar
						  FROM usuarios a, roles b, paginasrol c, paginas d
						  where a.id = :id
						  and a.rol = b.id
						  and b.id = c.rol
						  and d.id = c.pagina
						  and urlpagina = :url 
						  ");
	 
		$stmt -> bindParam(":id", $usuario, PDO::PARAM_INT);
		$stmt -> bindParam(":url", $url, PDO::PARAM_STR);
	 
		$stmt -> execute();
	 
		return $stmt -> fetchAll();
	 
		$stmt -> close();
	 
		$stmt -= null;
	 
	 }
    static public function index($tabla){



		$stmt = Conexion::conectar()->prepare("SELECT a.id, a.nombre, a.usuario, a.rol, a.tipo, a.estado, a.fecha, a.fechamodificacion, b.nombre as nombrerol
												FROM $tabla a, roles b
												where a.estado = 1
												and a.rol = b.id
												");


		 $stmt -> execute();

		 return $stmt -> fetchAll(PDO::FETCH_CLASS);

	     $stmt -> close();

	     $stmt -= null;

    }


	  /*=============================================
	Creación de un usuario
	=============================================*/

	static public function create($tabla, $datos){


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre,usuario,pass,rol,tipo, estado) VALUES (:nombre, :correo,:pass,:rol,:tipo, 1)");



		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
		$stmt -> bindParam(":pass", $datos["pass1"], PDO::PARAM_STR);
		$stmt -> bindParam(":rol", $datos["rol"], PDO::PARAM_INT);
		$stmt -> bindParam(":tipo", $datos["tipo"], PDO::PARAM_INT);


		if($stmt -> execute()){

			$stmt2 = Conexion::conectar()->prepare("SELECT max(id) as id FROM $tabla ");


		    $stmt2 -> execute();

		    return $stmt2 -> fetchAll(PDO::FETCH_CLASS);

	        $stmt2 -> close();

	        $stmt2 -= null;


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
	Mostrar solo un usuario
	=============================================*/

	static public function show($tabla, $id){



        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id");


       $stmt -> bindParam(":id", $id, PDO::PARAM_INT);

       $stmt -> execute();

       return $stmt -> fetchAll(PDO::FETCH_CLASS);

       $stmt -> close();

       $stmt -= null;

   }


    /*=============================================
	Borrar USUARIO
	=============================================*/

	static public function delete($tabla, $id){

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");

		$stmt -> bindParam(":id", $id, PDO::PARAM_INT);

		if($stmt -> execute()){

			return "ok";

		}else{

			print_r(Conexion::conectar()->errorInfo());
		}

		$stmt-> close();

		$stmt = null;



	}


	 /*=============================================
	Actualizar USUARIO
	=============================================*/

	static public function update($tabla, $datos){


		$stmt = Conexion::conectar()->prepare("UPDATE $tabla
		                                        SET nombre = :nombre,
												    usuario = :usuario,
													rol = :rol,
													tipo = :tipo
												WHERE id = :id");


		$stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt -> bindParam(":usuario", $datos["correo"], PDO::PARAM_STR);
		$stmt -> bindParam(":rol", $datos["rol"], PDO::PARAM_STR);
		$stmt -> bindParam(":tipo", $datos["tipo"], PDO::PARAM_STR);
		$stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);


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
	Actualizar CONTRASEÑA USUARIO
	=============================================*/

	static public function updatepass($tabla, $datos){


		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  pass= :pass 
												WHERE id = :id");


		$stmt -> bindParam(":pass", $datos["pass"], PDO::PARAM_STR);
		$stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);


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
	Mostrar solo usuario agente
 	=============================================*/

	static public function showagente($tabla, $id){



        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE usuario=:id");


       $stmt -> bindParam(":id", $id, PDO::PARAM_INT);

       $stmt -> execute();

       return $stmt -> fetchAll(PDO::FETCH_CLASS);

       $stmt -> close();

       $stmt -= null;

   }


     /*=============================================
	Creación de un usuario
	=============================================*/

	static public function createagente($tabla, $usuario){


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(usuario, estado) VALUES (:usuario, 1)");



		$stmt -> bindParam(":usuario", $usuario, PDO::PARAM_INT);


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
	Actualizar USUARIO AGENTE
	=============================================*/

	static public function updateagente($tabla, $datos){


		$stmt = Conexion::conectar()->prepare("UPDATE $tabla
		                                        SET  codigo= :codigo,
													 rut = :rut,
													 razonsocial = :razon,
													 direccion = :direccion,
													 representante = :representante,
													 fono1 = :fono1,
													 fono2 = :fono2,
													 fax = :fax,
													 correo = :correo,
													 carnet = :carnet,
													 despacho = :despacho,
													 region = :region,
													 provincia = :provincia,
													 comuna = :comuna
												WHERE usuario = :id");


		$stmt -> bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
		$stmt -> bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
		$stmt -> bindParam(":razon", $datos["razon"], PDO::PARAM_STR);
		$stmt -> bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
		$stmt -> bindParam(":representante", $datos["representante"], PDO::PARAM_STR);
		$stmt -> bindParam(":fono1", $datos["fono1"], PDO::PARAM_STR);
		$stmt -> bindParam(":fono2", $datos["fono2"], PDO::PARAM_STR);
		$stmt -> bindParam(":fax", $datos["fax"], PDO::PARAM_STR);
		$stmt -> bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
		$stmt -> bindParam(":carnet", $datos["carnet"], PDO::PARAM_STR);
		$stmt -> bindParam(":despacho", $datos["despacho"], PDO::PARAM_STR);
		$stmt -> bindParam(":region", $datos["region"], PDO::PARAM_INT);
		$stmt -> bindParam(":provincia", $datos["provincia"], PDO::PARAM_INT);
		$stmt -> bindParam(":comuna", $datos["comuna"], PDO::PARAM_INT);
		$stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);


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
	Mostrar solo usuario EMPLEADO
 	=============================================*/

	 static public function showempleado($tabla, $id){



        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE usuario=:id");


       $stmt -> bindParam(":id", $id, PDO::PARAM_INT);

       $stmt -> execute();

       return $stmt -> fetchAll(PDO::FETCH_CLASS);

       $stmt -> close();

       $stmt -= null;

   }


    /*=============================================
	Creación de un empleado
	=============================================*/

	static public function createempleado($tabla, $usuario){


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(usuario, estado) VALUES (:usuario, 1)");



		$stmt -> bindParam(":usuario", $usuario, PDO::PARAM_INT);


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
	Actualizar USUARIO EMPLEADO
	=============================================*/

	static public function updateempleado($tabla, $datos){


		$stmt = Conexion::conectar()->prepare("UPDATE $tabla
		                                        SET  rut = :rut,
												fechaingreso  = :fechaIng,
												fechanacimiento = :fechaNac,
												apellidopaterno = :apePat,
												apellidomaterno = :apeMat,
												nombres  = :nombres,
												direccion = :direccion,
													 region = :region,
													 provincia  = :provincia,
													 comuna = :comuna,
													 fono1 = :fono1,
													 fono2 = :fono2,
													 area = :area,
													 cargo = :cargo,
													 email = :correo,
													 seccion = :seccion
												WHERE usuario = :id");



		$stmt -> bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
		$stmt -> bindParam(":fechaIng", $datos["fechaIng"], PDO::PARAM_STR);
		$stmt -> bindParam(":fechaNac", $datos["fechaNac"], PDO::PARAM_STR);
		$stmt -> bindParam(":apePat", $datos["apePat"], PDO::PARAM_STR);
		$stmt -> bindParam(":apeMat", $datos["apeMat"], PDO::PARAM_STR);
		$stmt -> bindParam(":nombres", $datos["nombres"], PDO::PARAM_STR);
		$stmt -> bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
		$stmt -> bindParam(":region", $datos["region"], PDO::PARAM_STR);
		$stmt -> bindParam(":provincia", $datos["provincia"], PDO::PARAM_STR);
		$stmt -> bindParam(":comuna", $datos["comuna"], PDO::PARAM_STR);
		$stmt -> bindParam(":fono1", $datos["fono1"], PDO::PARAM_STR);
		$stmt -> bindParam(":fono2", $datos["fono2"], PDO::PARAM_STR);
		$stmt -> bindParam(":area", $datos["area"], PDO::PARAM_INT);
		$stmt -> bindParam(":cargo", $datos["cargo"], PDO::PARAM_INT);
		$stmt -> bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
		$stmt -> bindParam(":seccion", $datos["seccion"], PDO::PARAM_STR);
		$stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);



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
	Actualizar USUARIO CLIENTE
	=============================================*/

	static public function updatecliente($tabla, $datos){



      //  echo $datos["rut"] ."-".$datos["rutInter"] ."-". $datos["comercial"] ."-".  $datos["razon"] ."-". $datos["nombres"] ."-".  $datos["idCli"]  ."-". $datos["brokerc"];

       // return;

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla
		                                        SET  rut = :rut,
												rutinter   = :rutInter,
												comercial = :comercial,
												razon = :razon,
												nombres = :nombres,
												idcliente  = :idCli,
												brokerc = :brokerc
												WHERE usuario = :id");



		$stmt -> bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
		$stmt -> bindParam(":rutInter", $datos["rutInter"], PDO::PARAM_STR);
		$stmt -> bindParam(":comercial", $datos["comercial"], PDO::PARAM_STR);
		$stmt -> bindParam(":razon", $datos["razon"], PDO::PARAM_STR);
		$stmt -> bindParam(":nombres", $datos["nombres"], PDO::PARAM_STR);
		$stmt -> bindParam(":idCli", $datos["idCli"], PDO::PARAM_STR);
		$stmt -> bindParam(":brokerc", $datos["brokerc"], PDO::PARAM_STR);
		$stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);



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
	Mostrar solo usuario CONSIGNATARIO
 	=============================================*/

	 static public function showconsignatario($tabla, $id){



        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE usuario=:id");


       $stmt -> bindParam(":id", $id, PDO::PARAM_INT);

       $stmt -> execute();

       return $stmt -> fetchAll(PDO::FETCH_CLASS);

       $stmt -> close();

       $stmt -= null;

   }



   /*=============================================
	Creación de un consginatario
	=============================================*/

	static public function createconsignatario($tabla, $usuario){


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(usuario, estado) VALUES (:usuario, 1)");



		$stmt -> bindParam(":usuario", $usuario, PDO::PARAM_INT);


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
	Actualizar USUARIO CONSIGNATARIO
	=============================================*/

	static public function updateconsignatario($tabla, $datos){



		//  echo $datos["rut"] ."-".$datos["rutInter"] ."-". $datos["comercial"] ."-".  $datos["razon"] ."-". $datos["nombres"] ."-".  $datos["idCli"]  ."-". $datos["brokerc"];

		 // return;

		  $stmt = Conexion::conectar()->prepare("UPDATE $tabla
												  SET  nombre = :nombre,
												  paisdestino   = :pais,
												  direccion = :direccion
												  WHERE usuario = :id");



		  $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		  $stmt -> bindParam(":pais", $datos["pais"], PDO::PARAM_INT);
		  $stmt -> bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
		  $stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);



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
	Mostrar solo usuario CLIENTES
 	=============================================*/

	 static public function showcliente($tabla, $id){



        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE usuario=:id");


       $stmt -> bindParam(":id", $id, PDO::PARAM_INT);

       $stmt -> execute();

       return $stmt -> fetchAll(PDO::FETCH_CLASS);

       $stmt -> close();

       $stmt -= null;

   }


    /*=============================================
	Creación de un CLIENTE
	=============================================*/

	static public function createcliente($tabla, $usuario){


		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(usuario, estado) VALUES (:usuario, 1)");



		$stmt -> bindParam(":usuario", $usuario, PDO::PARAM_INT);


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
	ENVIAR NUEVO PASS
	=============================================*/

	static public function createnp($tabla, $correo,$pass){

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET pass = :pass WHERE usuario = :correo");

		$stmt -> bindParam(":pass", $pass, PDO::PARAM_STR);
		$stmt -> bindParam(":correo", $correo, PDO::PARAM_STR);

		if($stmt -> execute()){

			return "ok";

		}else{

			print_r(Conexion::conectar()->errorInfo());
		}

		$stmt-> close();

		$stmt = null;



	}





}