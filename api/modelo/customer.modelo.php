<?php  
require_once "conexion.php";
  
class ModeloCustomer {   
  
    /*============================================= 
    /*======== ELIMINAR UNO customer   =============== 
    =============================================*/ 
    static public function delete($tabla, $id){

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
        $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
        if($stmt -> execute()){
        return "ok";
        }else{
        print_r(Conexion::conectar()->errorInfo());
        }
        $stmt -> close();
        $stmt -= null;
    }
  

        /*============================================= 
    /*======== ELIMINAR UNO customer   =============== 
    =============================================*/ 
    static public function deleteap($tabla, $id){

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
        $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
        if($stmt -> execute()){
        return "ok";
        }else{
        print_r(Conexion::conectar()->errorInfo());
        }
        $stmt -> close();
        $stmt -= null;
    }
  

    /*============================================= 
    /*======== CREAR customer   =============== 
    =============================================*/ 
    static public function create($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla( 
                            razon,
                            rut,
                            nombre,
                            giro,
                            correo,
                            fono,
                            pais,
                            region,
                            provincia,
                            comuna,
                            usuario,
                            estado
                            ) VALUES (:razon,:rut,:nombre,:giro,:correo,:fono,:pais,:region,:provincia,:comuna,:usuario,:estado)");

        $stmt -> bindParam(":razon", $datos["razon"], PDO::PARAM_STR);
        $stmt -> bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":giro", $datos["giro"], PDO::PARAM_STR);
        $stmt -> bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
        $stmt -> bindParam(":fono", $datos["fono"], PDO::PARAM_STR);
        $stmt -> bindParam(":pais", $datos["pais"], PDO::PARAM_STR);
        $stmt -> bindParam(":region", $datos["region"], PDO::PARAM_STR);
        $stmt -> bindParam(":provincia", $datos["provincia"], PDO::PARAM_STR);
        $stmt -> bindParam(":comuna", $datos["comuna"], PDO::PARAM_STR);
        $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
        $stmt -> bindParam(":estado", $datos["estado"], PDO::PARAM_INT);

        if($stmt -> execute()){
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM clientes order by id desc limit 1 ");
            $stmt2 -> execute();
            return $stmt2 -> fetchAll(PDO::FETCH_CLASS);
        }else{
            $error3 = $stmt -> execute();
            $json = array(
            "status"=>404,
            "detalle"=>$error3
            );
             echo json_encode($json, true); 
            return; 
        }

        $stmt -> close();
        $stmt -= null;
        $stmt2 -> close();
        $stmt2 -= null;
    }

      /*============================================= 
    /*======== CREAR customer   =============== 
    =============================================*/ 
    static public function createap($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla( 
                            cliente,
                            agente,
                            puerto,
                             usuario,estado
                            ) VALUES (:cliente,:agente,:puerto,:usuario,1)");

        $stmt -> bindParam(":cliente", $datos["cliente"], PDO::PARAM_STR);
        $stmt -> bindParam(":agente", $datos["agente"], PDO::PARAM_STR);
        $stmt -> bindParam(":puerto", $datos["puerto"], PDO::PARAM_STR);
        
        $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if($stmt -> execute()){
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM clientes_agente_puerto order by id desc limit 1 ");
            $stmt2 -> execute();
            return $stmt2 -> fetchAll(PDO::FETCH_CLASS);
        }else{
            $error3 = $stmt -> execute();
            $json = array(
            "status"=>404,
            "detalle"=>$error3
            );
             echo json_encode($json, true); 
            return; 
        }

        $stmt -> close();
        $stmt -= null;
        $stmt2 -> close();
        $stmt2 -= null;
    }
  
    /*============================================= 
    /*======== ACTUALIZAR customer   =============== 
    =============================================*/ 
    static public function update($tabla, $datos){
 /*       
nombre
giro
correo
fono
pais
region
provincia
comuna
direccion
*/

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla 
                            SET   razon = :razonsocial,
                                  nombre = :nombre,
                                  rut = :rut,
                                  giro = :giro,
                                  correo = :correo,
                                  fono = :fono,
                                  pais = :pais,
                                  region = :region,
                                  provincia = :provincia,
                                  comuna = :comuna,
                                  direccion = :direccion,
                                  estado = :estado
                             WHERE id = :id");

        $stmt -> bindParam(":razonsocial", $datos["razonsocial"], PDO::PARAM_STR);
        $stmt -> bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
        $stmt -> bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt -> bindParam(":giro", $datos["giro"], PDO::PARAM_STR);
        $stmt -> bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
        $stmt -> bindParam(":fono", $datos["fono"], PDO::PARAM_STR);
        $stmt -> bindParam(":pais", $datos["pais"], PDO::PARAM_INT);
        $stmt -> bindParam(":region", $datos["region"], PDO::PARAM_INT);
        $stmt -> bindParam(":provincia", $datos["provincia"], PDO::PARAM_INT);
        $stmt -> bindParam(":comuna", $datos["comuna"], PDO::PARAM_INT);
        $stmt -> bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
        $stmt -> bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
        $stmt -> bindParam(":id", $datos["id"], PDO::PARAM_INT);

        if($stmt -> execute()){
            return "ok";
        }else{
            $error3 = $stmt -> execute();
            $json = array(
            "status"=>404 . $datos["razonsocial"] ."-". $datos["rut"] ."-". $datos["estado"]."-".$datos["id"] ,
            "detalle"=>$error3
            );
             echo json_encode($json, true); 
            return; 
        }

        $stmt -> close();
        $stmt -= null;
    }
  
    /*============================================= 
    /*======== DESPLEGAR UNO customer   =============== 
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
    /*======== DESPLEGAR UNO customer   =============== 
    =============================================*/ 
    static public function showap($tabla, $id){

        $stmt = Conexion::conectar()->prepare("SELECT a.id, a.cliente as idcliente, a.agente as idagente, c.codigo as idpuerto, b.razonsocial, c.nombre as puerto 
                                                FROM clientes_agente_puerto a, agents b, puertos c 
                                                where a.agente = b.codigoagente 
                                                and a.cliente=:id
                                                and a.puerto = c.codigo 
                                                and a.estado != 0");
        $stmt -> bindParam(":id", $id, PDO::PARAM_INT);
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }
  
    /*============================================= 
    /*======== DESPLEGAR  customer   =============== 
    =============================================*/ 
    static public function index($tabla){

        $stmt = Conexion::conectar()->prepare("SELECT  * FROM $tabla a where a.estado = 1 or a.estado =2 order by a.id asc ");
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS);
        $stmt -> close();
        $stmt -= null;
    }
 
 
} 
