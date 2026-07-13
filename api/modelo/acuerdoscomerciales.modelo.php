<?php
// DEPRECATED: Reemplazado por Arquitectura V2 (App\Models\AcuerdoComercial)
require_once "conexion.php";

class ModeloAcuerdoscomerciales
{

    /*=============================================
    /*======== ELIMINAR UNO acuerdoscomerciales   ===============
    =============================================*/
    /**
     * Elimina lógicamente un registro (estado = 0).
     * @param string $tabla Nombre de la tabla
     * @param int $id ID del registro a eliminar
     * @return string "ok" o "error"
     */
    static public function delete($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } else {
            $stmt->closeCursor();
            $stmt = null;
            return "error";
        }
    }

    /*====================================================
    /*======== CREAR acuerdoscomerciales   ===============
    ======================================================*/
    /**
     * Crea un nuevo registro en la base de datos.
     * @param string $tabla Nombre de la tabla
     * @param array $datos Array asociativo con los datos
     * @return array|void Retorna el registro creado o imprime error JSON
     */
    static public function create($tabla, $datos)
    {
        $link = Conexion::conectar();
        $stmt = $link->prepare("INSERT INTO $tabla(tipoacuerdo,pais,sigla,nombre,codigo,usuario,estado) VALUES (:tipoacuerdo,:pais,:sigla,:nombre,:codigo,:usuario, 1)");

        $stmt->bindParam(":tipoacuerdo", $datos["tipoacuerdo"], PDO::PARAM_STR);
        $stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_STR);
        $stmt->bindParam(":sigla", $datos["sigla"], PDO::PARAM_STR);
        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
        $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);

        if ($stmt->execute()) {
            // Optimización: Usar lastInsertId para evitar condiciones de carrera y mejorar rendimiento
            $id = $link->lastInsertId();
            $stmt2 = $link->prepare("SELECT * FROM $tabla WHERE id = :id");
            $stmt2->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt2->execute();
            $resultado = $stmt2->fetchAll(PDO::FETCH_CLASS);
            $stmt2->closeCursor();
            $stmt2 = null;
            $stmt->closeCursor();
            $stmt = null;
            return $resultado;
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

    /*=============================================
    /*======== ACTUALIZAR acuerdoscomerciales   ===============
    =============================================*/
    /**
     * Actualiza un registro existente.
     * @param string $tabla Nombre de la tabla
     * @param array $datos Array asociativo con los datos actualizados
     * @return string|void "ok" o imprime error JSON
     */
    static public function update($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET  tipoacuerdo=:tipoacuerdo, pais=:pais, sigla=:sigla, nombre=:nombre, codigo=:codigo,  estado =:estado  WHERE id = :id");

        $stmt->bindParam(":tipoacuerdo", $datos["tipoacuerdo"], PDO::PARAM_STR);
        $stmt->bindParam(":pais", $datos["pais"], PDO::PARAM_STR);
        $stmt->bindParam(":sigla", $datos["sigla"], PDO::PARAM_STR);
        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
        $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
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

    /*=============================================
    /*======== DESPLEGAR UNO acuerdoscomerciales   ===============
    =============================================*/
    /**
     * Busca un registro específico por ID.
     * @param string $tabla Nombre de la tabla
     * @param int $id ID del registro
     * @return array Registro encontrado
     */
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

    /**
     * Busca registros asociados a un país específico (activos).
     * @param string $tabla Nombre de la tabla
     * @param int $id ID del país
     * @return array Registros encontrados
     */
    static public function showpais($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE pais=:id and estado > 0");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /*=============================================
    /*======== DESPLEGAR  acuerdoscomerciales   ===============
    =============================================*/
    /**
     * Lista todos los registros, con opción de filtrado.
     * @param string $tabla Nombre de la tabla
     * @param array $filtros Array de filtros (ej: ['estado' => 1])
     * @return array Lista de registros
     */
    static public function index($tabla, $filtros = [])
    {
        $whereConditions = [];
        $params = [];

        // Filtrado Dinámico (Regla de Oro: Default Activos)
        if (isset($filtros['estado']) && $filtros['estado'] !== "") {
            $whereConditions[] = "a.estado = :estado";
            $params[":estado"] = (int)$filtros['estado'];
        } else {
            // Regla de Compatibilidad con Companiatransportadora:
            // "Si no hay filtro explícito (ej: 'Todos'), mostrar todo el histórico (Activos/Inactivos)."
            // El filtrado por defecto "Solo Activos" se maneja desde el Frontend (JS) llamando con estado="1".
            $whereConditions[] = "(a.estado = 1 OR a.estado = 0)";
        }

        $whereClause = "WHERE " . implode(" AND ", $whereConditions);

        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla a $whereClause order by a.id asc");

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_INT);
        }

        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }
}
