<?php
require_once "conexion.php";

class ModeloAgentes
{

    /*============================================= 
    /*======== ELIMINAR UNO agentes   =============== 
    =============================================*/
    static public function delete($tabla, $id)
    {

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            return "ok";
        } else {
            print_r(Conexion::conectar()->errorInfo());
        }
        $stmt->closeCursor();
        $stmt = null;
    }

    /*============================================= 
    /*======== CREAR agentes   =============== 
    =============================================*/
    static public function create($tabla, $datos)
    {



        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("INSERT INTO $tabla( 
                        razonsocial,
                        rut,
                        direccion,
                        representante,
                        fono1,
                        correo,
                        region,
                        comuna,
                        usuario,estado
                        ) VALUES (:razonsocial,:rut,:direccion,:representante,:fono1,:correo,:region,:comuna,:usuario,1)");
        $stmt->bindParam(":razonsocial", $datos["razonsocial"], PDO::PARAM_STR);
        $stmt->bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
        $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
        $stmt->bindParam(":representante", $datos["representante"], PDO::PARAM_STR);
        $stmt->bindParam(":fono1", $datos["fono1"], PDO::PARAM_STR);
        $stmt->bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
        $stmt->bindParam(":region", $datos["region"], PDO::PARAM_STR);
        $stmt->bindParam(":comuna", $datos["comuna"], PDO::PARAM_STR);
        $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $id = $pdo->lastInsertId();
            $stmt->closeCursor();
            $stmt = null;
            
            $obj = new stdClass();
            $obj->id = $id;
            return [$obj];
        } else {
            $error3 = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            $json = array(
                "status" => 404,
                "detalle" => $error3
            );
            echo json_encode($json, true);
            return;
        }
    }

    static public function createcodigosdespacho($tabla, $datos)
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("INSERT INTO $tabla( 
            inicio,
            fin,
            total,
            usuario,agente,estado
            ) VALUES (:inicio,:fin,:total,:usuario,:agente,1)");

        $stmt->bindParam(":inicio", $datos["inicio"], PDO::PARAM_STR);
        $stmt->bindParam(":fin", $datos["fin"], PDO::PARAM_STR);
        $stmt->bindParam(":total", $datos["total"], PDO::PARAM_STR);
        $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
        $stmt->bindParam(":agente", $datos["agente"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $id = $pdo->lastInsertId();
            $stmt->closeCursor();
            $stmt = null;
            
            $obj = new stdClass();
            $obj->id = $id;
            return [$obj];
        } else {
            $error3 = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            $json = array(
                "status" => 404,
                "detalle" => $error3
            );
            echo json_encode($json, true);
            return;
        }
    }
    static public function createprecios($tabla, $datos)
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("INSERT INTO $tabla(agente, tipoespecie, tipoembarque, precio,viatransporte, tipooperacion, cliente, usuario, estado) 
                                                    VALUES (:agente,:tipoespecie,:tipoembarque,:precio,:viatransporte, :tipooperacion, :cliente, :usuario,1)");
        $stmt->bindParam(":agente", $datos["agente"], PDO::PARAM_INT);
        $stmt->bindParam(":tipoespecie", $datos["tipoespecie"], PDO::PARAM_INT);
        $stmt->bindParam(":tipoembarque", $datos["tipoembarque"], PDO::PARAM_STR);
        $stmt->bindParam(":precio", $datos["precio"], PDO::PARAM_STR);
        $stmt->bindParam(":viatransporte", $datos["viatransporte"], PDO::PARAM_INT);
        $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_INT);
        $stmt->bindParam(":tipooperacion", $datos["tipooperacion"], PDO::PARAM_INT);
        $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);


        if ($stmt->execute()) {
            $id = $pdo->lastInsertId();
            $stmt->closeCursor();
            $stmt = null;
            
            $obj = new stdClass();
            $obj->id = $id;
            return [$obj];
        } else {
            $error3 = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            $json = array(
                "status" => 404,
                "detalle" => $error3
            );
            echo json_encode($json, true);
            return;
        }
    }

    static public function createDetalle($tabla, $codigocarga, $nro)
    {

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(codigocarga,numero,instructivo,estado ) VALUES (:codigocarga,:nro,0,1)");

        $stmt->bindParam(":codigocarga", $codigocarga, PDO::PARAM_INT);
        $stmt->bindParam("nro", $nro, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return "ok";
        } else {
            return "error";
        }

        $stmt->closeCursor();
        $stmt = null;
    }

    static public function update($tabla, $datos)
    {


        $stmt = Conexion::conectar()->prepare("UPDATE $tabla 
                        SET   razonsocial = :razonsocial,
                        rut = :rut,
                        direccion = :direccion,
                        fono1 = :fono1,
                        correo = :correo,
                        region = :region,
                        comuna = :comuna
                        WHERE id = :id");
        $stmt->bindParam(":razonsocial", $datos["razonsocial"], PDO::PARAM_STR);
        $stmt->bindParam(":rut", $datos["rut"], PDO::PARAM_STR);
        $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
        $stmt->bindParam(":fono1", $datos["fono1"], PDO::PARAM_STR);
        $stmt->bindParam(":correo", $datos["correo"], PDO::PARAM_STR);
        $stmt->bindParam(":region", $datos["region"], PDO::PARAM_STR);
        $stmt->bindParam(":comuna", $datos["comuna"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
        if ($stmt->execute()) {
            return "ok";
        } else {
            $error3 = $stmt->execute();
            $json = array(
                "status" => 404,
                "detalle" => $error3
            );
            echo json_encode($json, true);
            return;
        }
        $stmt->closeCursor();
        $stmt = null;
    }

    /*============================================= 
    /*======== ACTUALIZAR agentes   =============== 
    =============================================*/
    static public function updatepass($tabla, $datos)
    {

        $stmt = Conexion::conectar()->prepare("UPDATE $tabla 
                            SET user = :user,
                                pass = :pass,
                                codigoagente = :codigo
                            WHERE id = :id");


        $stmt->bindParam(":user", $datos["user"], PDO::PARAM_STR);
        $stmt->bindParam(":pass", $datos["pass"], PDO::PARAM_STR);
        $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            return "ok";
        } else {
            $error3 = $stmt->execute();
            $json = array(
                "status" => 404,
                "detalle" => $error3
            );
            echo json_encode($json, true);
            return;
        }

        $stmt->closeCursor();
        $stmt = null;
    }

    /*============================================= 
    /*======== DESPLEGAR UNO agentes instructivo===== 
    =============================================*/
    static public function showinst($tabla, $datos)
    {

        $stmt = Conexion::conectar()->prepare("SELECT * FROM clientes_agente_puerto WHERE puerto=:puerto and cliente = :exportador and estado = 1 limit 1");
        $stmt->bindParam(":puerto", $datos["puerto"], PDO::PARAM_INT);
        $stmt->bindParam(":exportador", $datos["exportador"], PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
    }


    /*============================================= 
    /*======== DESPLEGAR UNO agentes   =============== 
    =============================================*/
    static public function show($tabla, $id)
    {

        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
    }

    /*============================================= 
    /*======== DESPLEGAR UN agente POR CODIGO ===== 
    =============================================*/
    static public function showByCodigo($tabla, $codigoagente)
    {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE codigoagente=:codigoagente AND estado = 1 LIMIT 1");
        $stmt->bindParam(":codigoagente", $codigoagente, PDO::PARAM_STR);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_OBJ);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    static public function showcodigos($tabla, $id)
    {

        $stmt = Conexion::conectar()->prepare("SELECT a.id as codigocarga, b.numero, b.instructivo, b.estado 
                                                FROM agentes_codigosdespacho a, agentes_codigosdespacho_detalle b 
                                                WHERE a.agente =:id
                                                AND   a.id = b.codigocarga");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
    }

    static public function showprecios($tabla, $id)
    {

        $stmt = Conexion::conectar()->prepare("SELECT a.*, b.nombre as nombretipoespecie, c.nombre as nombrevia, d.nombre as nombrecliente, f.nombre as nombretipo
                                                FROM agentes_precio a, tipoespecie b, viatransporte c, clientes d, tipooperacion f 
                                                WHERE a.agente =:id
                                                AND a.tipoespecie = b.id
                                                AND a.estado > 0
                                                AND a.viatransporte = c.id
                                                AND d.id = a.cliente
                                                AND a.tipooperacion = f.codigo");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
    }

    /**
     * Valida si ya existen códigos de despacho dentro del rango para un agente
     */
    static public function validarRangoDespacho($inicio, $fin, $agente)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT COUNT(d.id) as total
            FROM agentes_codigosdespacho_detalle d
            INNER JOIN agentes_codigosdespacho c ON d.codigocarga = c.id
            WHERE c.agente = :agente 
            AND d.numero BETWEEN :inicio AND :fin
        ");

        $stmt->bindParam(":agente", $agente, PDO::PARAM_INT);
        $stmt->bindParam(":inicio", $inicio, PDO::PARAM_INT);
        $stmt->bindParam(":fin", $fin, PDO::PARAM_INT);

        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $stmt->closeCursor();
        $stmt = null;

        return $resultado["total"];
    }

    /**
     * Elimina lógicamente (estado=0) un código de despacho individual si está libre
     */
    static public function deleteCodigoDespacho($id)
    {
        $stmt = Conexion::conectar()->prepare("
            UPDATE agentes_codigosdespacho_detalle
            SET estado = 0
            WHERE id = :id
            AND estado = 1
            AND instructivo = 0
        ");

        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $error = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            return $error;
        }
    }

    /*============================================= 
    /*======== DESPLEGAR  agentes   =============== 
    =============================================*/
    static public function index($tabla)
    {

        $stmt = Conexion::conectar()->prepare("SELECT  * FROM $tabla a where a.estado = 1 order by a.id asc ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
    }
}
