<?php
require_once "conexion.php";

class ModeloSolicitudesservicio
{

        static public function create($tabla, $datos){


                $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(instructivo,booking,ot,motonave,cliente,categoria, subcategoria, item, monto, notas, usuario,id_cliente, estado) 
                VALUES (:instructivo,:booking,:ot,:motonave,:cliente,:categoria, :subcategoria, :item, :monto, :notas, :usuario,:idcliente, 1)");

                $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);
                $stmt->bindParam(":booking", $datos["booking"], PDO::PARAM_STR);
                $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_STR);
                $stmt->bindParam(":motonave", $datos["motonave"], PDO::PARAM_STR);
                $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_STR);
                $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_INT);
                $stmt->bindParam(":subcategoria", $datos["subcategoria"], PDO::PARAM_INT);
                $stmt->bindParam(":item", $datos["item"], PDO::PARAM_INT);
                $stmt->bindParam(":monto", $datos["monto"], PDO::PARAM_INT);
                $stmt->bindParam(":notas", $datos["notas"], PDO::PARAM_STR);
                $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);
                $stmt->bindParam(":idcliente", $datos["idcliente"], PDO::PARAM_STR);




                if ($stmt->execute()) {

                        $stmt2 = Conexion::conectar()->prepare("SELECT id FROM $tabla order by id desc limit 1 ");

                        $stmt2->execute();

                        return $stmt2->fetchAll(PDO::FETCH_CLASS);
                } else {

                        //	print_r(Conexion::conectar()->errorInfo());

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

                $stmt2->closeCursor();

                $stmt2 = null;
        }

        static public function update($tabla, $datos)
        {

                $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET instructivo = :instructivo, categoria = :categoria, subcategoria = :subcategoria, item = :item, monto = :monto, notas = :notas  WHERE id = :id");

                $stmt->bindParam(":instructivo", $datos['instructivo'], PDO::PARAM_INT);
                $stmt->bindParam(":categoria", $datos['categoria'], PDO::PARAM_INT);
                $stmt->bindParam(":subcategoria", $datos['subcategoria'], PDO::PARAM_INT);
                $stmt->bindParam(":item", $datos['item'], PDO::PARAM_INT);
                $stmt->bindParam(":monto", $datos['monto'], PDO::PARAM_INT);
                $stmt->bindParam(":notas", $datos['notas'], PDO::PARAM_STR);
                $stmt->bindParam(":id", $datos['id'], PDO::PARAM_INT);


                if ($stmt->execute()) {
                        return "ok";
                } else {
                        print_r(Conexion::conectar()->errorInfo());
                }
                $stmt->closeCursor();
                $stmt = null;
        }

        static public function show($tabla, $id)
        {

                $stmt = Conexion::conectar()->prepare("SELECT a.* FROM $tabla a WHERE a.id=:id AND a.estado > 0 ");


                $stmt->bindParam(":id", $id, PDO::PARAM_INT);

                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_CLASS);

                $stmt->closeCursor();

                $stmt = null;
        }

        static public function listar($tabla, $id)
        {

                $stmt = Conexion::conectar()->prepare("SELECT a.*, b.item as nombreitem 
                                                    FROM $tabla a, servicios_items b 
                                                    WHERE a.ot=:id 
                                                    AND a.estado > 0 
                                                    AND a.item = b.id");


                $stmt->bindParam(":id", $id, PDO::PARAM_INT);

                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_CLASS);

                $stmt->closeCursor();

                $stmt = null;
        }


        static public function listar2($tabla, $ot, $cliente)
        {

                $stmt = Conexion::conectar()->prepare("SELECT a.*, b.item as nombreitem 
                                                    FROM $tabla a, servicios_items b 
                                                    WHERE a.ot=:ot
                                                    AND a.id_cliente = :cliente 
                                                    AND a.estado > 0 
                                                    AND a.item = b.id");


                $stmt->bindParam(":ot", $ot, PDO::PARAM_INT);
                $stmt->bindParam(":cliente", $cliente, PDO::PARAM_INT);

                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_CLASS);

                $stmt->closeCursor();

                $stmt = null;
        }

        static public function obtpanelserv($tabla)
        {

                /*
              
            $stmt = Conexion::conectar()->prepare("SELECT a.id_cliente, a.cliente, a.ot, a.motonave
                                                        FROM solicitudesservicio a, dus_encabezado b 
                                                        where a.estado > 0
                                                        AND a.instructivo = b.instructivo
                                                        AND b.estado > 0
                                                        AND  b.aduanadespacho is not NULL
                                                        AND  b.fechaleg is not NULL
                                                        group by a.id_cliente, a.cliente, a.ot, a.motonave;");

          */

                // $stmt = Conexion::conectar()->prepare("SELECT ot, motonave, id_cliente, cliente FROM solicitudesservicio WHERE estado > 0 GROUP by ot, motonave, id_cliente, cliente;");
                $stmt = Conexion::conectar()->prepare("SELECT subconsulta.ot, 
                                                        subconsulta.motonave, 
                                                        subconsulta.id_cliente, 
                                                        subconsulta.cliente,
                                                        IFNULL(
                                                                (SELECT count(*) 
                                                                FROM solicitudesservicio aa
                                                                WHERE estado = 1
                                                                AND aa.ot = subconsulta.ot
                                                                AND aa.motonave = subconsulta.motonave
                                                                AND aa.id_cliente = subconsulta.id_cliente
                                                                GROUP by ot, motonave, id_cliente),
                                                                0
                                                        ) as cantidad
                                                        FROM (
                                                        SELECT ot, motonave, id_cliente, cliente 
                                                        FROM solicitudesservicio 
                                                        WHERE estado > 0 
                                                        GROUP BY ot, motonave, id_cliente, cliente
                                                        ) AS subconsulta;");

                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_CLASS);

                $stmt->closeCursor();

                $stmt = null;
        }

        /**
         * Realiza soft-delete de un ítem de solicitudes de servicio.
         * Establece estado = 0 para ocultar el registro sin eliminarlo físicamente.
         *
         * @param string $tabla Nombre de la tabla.
         * @param int $id ID del registro a eliminar.
         * @return string Resultado de la operación.
         */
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
}
