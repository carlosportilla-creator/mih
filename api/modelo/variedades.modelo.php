<?php
require_once "conexion.php";

class ModeloVariedades
{

    /*============================================= 
    /*======== ELIMINAR UNO variedades   =============== 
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
        $stmt = null;
    }

    /*============================================= 
    /*======== CREAR variedades   =============== 
    =============================================*/
    static public function create($tabla, $datos)
    {

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla( 
                            especie,
                            descripcion,
                            plu,
                            nombrecientifico,
                            arancel,
                            partida,
                            usuario,
                            estado
                            ) VALUES (:especie,:descripcion,:plu,:nombrecientifico,:arancel,:partida,:usuario,1)");

        $vacio = "";

        $stmt->bindParam(":especie", $datos["especie"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcion", strtoupper($datos["descripcion"]), PDO::PARAM_STR);
        $stmt->bindParam(":plu", $vacio, PDO::PARAM_STR);
        $stmt->bindParam(":nombrecientifico", $vacio, PDO::PARAM_STR);
        $stmt->bindParam(":arancel", $datos["arancel"], PDO::PARAM_STR);
        $stmt->bindParam(":partida", $vacio, PDO::PARAM_STR);
        $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM variedades order by id desc limit 1 ");
            $stmt2->execute();
            $resultado = $stmt2->fetchAll(PDO::FETCH_CLASS);
            $stmt2->closeCursor();
            $stmt2 = null;
            $stmt->closeCursor();
            $stmt = null;
            return $resultado;
        } else {
            $error = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            return $error;
        }
    }

    /*============================================= 
    /*======== ACTUALIZAR variedades   =============== 
    =============================================*/
    static public function update($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla 
                            SET   arancel = :arancel,
                                  descripcion = :descripcion,
                                  especie = :especie, 
                                  estado = :estado
                            WHERE id = :id");

        $stmt->bindParam(":arancel", $datos["arancel"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcion", strtoupper($datos["descripcion"]), PDO::PARAM_STR);
        $stmt->bindParam(":especie", $datos["especie"], PDO::PARAM_STR);
        $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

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
    /*======== DESPLEGAR UNO variedades   =============== 
    =============================================*/
    static public function show($tabla, $id)
    {

        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    static public function showselect($tabla, $id)
    {

        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE especie=:id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    static public function showselectcliente($tabla, $id)
    {

        $aux = $id["rut"] . "%";

        $stmt = Conexion::conectar()->prepare("SELECT c.descripcion, c.arancel
                                                from clientes a, clientes_variedades b, variedades c, especiesvariedades d
                                                where a.rut like :rut
                                                and a.id = b.cliente
                                                and c.id = b.variedad
                                                and c.especie = d.id
                                                and d.id = :especie
                                                AND a.estado = 1 AND b.estado=1
                                                order by d.descripcion;");
        $stmt->bindParam(":rut", $aux, PDO::PARAM_INT);
        $stmt->bindParam(":especie", $id["especie"], PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

        if (count($resultado) == 0) {
            $stmtFallback = Conexion::conectar()->prepare("SELECT c.descripcion, c.arancel
                                                    from variedades c, especiesvariedades d
                                                    where d.id = :especie
                                                    and c.especie = d.id
                                                    AND c.estado = 1
                                                    order by c.descripcion;");
            $stmtFallback->bindParam(":especie", $id["especie"], PDO::PARAM_INT);
            $stmtFallback->execute();
            $resultado = $stmtFallback->fetchAll(PDO::FETCH_CLASS);
            $stmtFallback->closeCursor();
            $stmtFallback = null;
        }

        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    static public function showselectclienteleg($tabla, $id)
    {

        $aux = $id["rut"] . "%";

        $stmt = Conexion::conectar()->prepare("SELECT c.descripcion, c.arancel
                                                from clientes a, clientes_variedades b, variedades c, especiesvariedades d
                                                where a.rut like :rut
                                               and a.id = b.cliente
                                                and c.id = b.variedad
                                                and d.id = :especie
                                                and c.especie = d.id
                                                AND a.estado = 1 AND b.estado=1
                                                order by d.descripcion;");
        $stmt->bindParam(":rut", $aux, PDO::PARAM_INT);
        $stmt->bindParam(":especie", $id["especie"], PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

        if (count($resultado) == 0) {
            $stmtFallback = Conexion::conectar()->prepare("SELECT c.descripcion, c.arancel
                                                    from variedades c, especiesvariedades d
                                                    where d.id = :especie
                                                    and c.especie = d.id
                                                    AND c.estado = 1
                                                    order by c.descripcion;");
            $stmtFallback->bindParam(":especie", $id["especie"], PDO::PARAM_INT);
            $stmtFallback->execute();
            $resultado = $stmtFallback->fetchAll(PDO::FETCH_CLASS);
            $stmtFallback->closeCursor();
            $stmtFallback = null;
        }

        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /*=============================================
	Mostrar variedadES ESPECIE
	=============================================*/

    static public function show2($tabla, $id)
    {

        $stmt = Conexion::conectar()->prepare("SELECT a.* 
												FROM variedades a, especiesvariedades b 
												WHERE a.especie = b.id
												and b.id = :id 
                                                and a.estado=1");


        $stmt->bindParam(":id", $id, PDO::PARAM_STR);

        $stmt->execute();

        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

        $stmt->closeCursor();

        $stmt = null;

        return $resultado;
    }

    /*============================================= 
    /*======== DESPLEGAR  variedades   =============== 
    =============================================*/
    static public function index($tabla)
    {

        $stmt = Conexion::conectar()->prepare("SELECT  a.*, b.descripcion as nombreespecie 
                                               FROM $tabla a, especiesvariedades b 
                                               where (a.estado = 1 or a.estado = 2)
                                               and a.especie = b.id 
                                               order by a.id asc ");
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }
}
