<?php
 require_once "conexion.php";

 class ModeloServicios {
     
     static public function index($tabla){
    
            $stmt = Conexion::conectar()->prepare("SELECT a.instructivo, a.booking, a.nombreexportador, b.ot 
                                                    FROM dus_exportador a, dus b 
                                                    WHERE a.instructivo = b.id 
                                                     ");
            $stmt -> execute();
            return $stmt -> fetchAll(PDO::FETCH_CLASS);
            $stmt -> close();

     }
     
       static public function indexitemsclientes($tabla, $id){

      $stmt = Conexion::conectar()->prepare("SELECT  a.id, a.estado, a.precio, a.item, b.nombre as nombrecategoria,
                                              c.nombre as nombresubcategoria,
                                              (select sum(precio)
                                                            from clientes_cierrenegocio zz
                                                            where zz.item = a.id
                                                            and zz.cliente = :id
                                                            and zz.estado = 1 ) as preciocliente
                                              FROM servicios_items a, servicios_categorias b, servicios_subcategorias c
                                              WHERE  a.categoria = b.id
                                              AND a.subcategoria = c.id;");



      $stmt -> bindParam(":id", $id, PDO::PARAM_INT);

      $stmt -> execute();
      return $stmt -> fetchAll(PDO::FETCH_CLASS);
      $stmt -> close();

    }

      static public function detalle($tabla,$datos){
    
             $stmt = Conexion::conectar()->prepare("SELECT a.*, b.nombre as nombrecategoria, c.nombre as nombresubcategoria, d.item as nombreitem, d.precio as precioitem
                                                    FROM $tabla a, servicios_categorias b, servicios_subcategorias c, servicios_items d
                                                    WHERE a.indice = :indice
                                                    AND   a.categoria = b.id
                                                    AND   a.subcategoria = c.id
                                                    AND   a.item = d.id 
                                                    AND a.estado > 0");

             $stmt -> bindParam(":indice", $datos["indice"], PDO::PARAM_INT);
             $stmt -> execute();
             return $stmt -> fetchAll(PDO::FETCH_CLASS);
             $stmt -> close();

     }

      static public function detalleOT($tabla,$datos){
             //llega ot
             $stmt = Conexion::conectar()->prepare("SELECT a.*, b.nombre as nombrecategoria, c.nombre as nombresubcategoria, d.item as nombreitem, d.precio as precioitem, g.nombre as nave, h.nombre as puertodeembarque, i.manifiesto
                                                    FROM $tabla a, servicios_categorias b, servicios_subcategorias c, servicios_items d, dus e, ot f, naves g, puertos h, ot_puertoembarque i
                                                    WHERE a.indice = e.id
                                                    AND   e.ot = :indice
                                                    AND   a.categoria = b.id
                                                    AND   a.subcategoria = c.id
                                                    AND   a.item = d.id
                                                    AND   e.ot = f.id
                                                    AND   f.nave = g.id
                                                    AND   f.puertoembarque = h.codigo
                                                    AND   f.id  = i.ot
                                                    AND   f.puertoembarque = i.puerto
                                                    AND i.estado = 1
                                                    AND   a.estado > 0");

             $stmt -> bindParam(":indice", $datos["indice"], PDO::PARAM_INT);
             $stmt -> execute();
             return $stmt -> fetchAll(PDO::FETCH_CLASS);
             $stmt -> close();

     }


     static public function create($tabla, $datos){

                $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(indice,categoria,subcategoria,item,precio,usuario,estado) VALUES (:indice,:categoria,:subcategoria,:item,:precio,:usuario, 1)");

                $stmt -> bindParam(":indice", $datos["indice"], PDO::PARAM_STR);
                $stmt -> bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
                $stmt -> bindParam(":subcategoria", $datos["subcategoria"], PDO::PARAM_STR);
                 $stmt -> bindParam(":item", $datos["item"], PDO::PARAM_INT);
                $stmt -> bindParam(":precio", $datos["valor"], PDO::PARAM_INT);
                $stmt -> bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);

         

                if($stmt -> execute()){

                $stmt2 = Conexion::conectar()->prepare("SELECT id FROM $tabla order by id desc limit 1 ");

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

                $stmt-> close();

                $stmt = null;

                $stmt2-> close();

                $stmt2 = null;

              
     }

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


 } 