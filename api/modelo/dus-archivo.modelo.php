<?php

require_once "conexion.php";

class ModeloDusArchivo
{
    /**
     * Obtiene la información de un archivo en la tabla dus_archivos.
     */
    static public function obtenerArchivo($id_dus, $tipo_archivo)
    {
        $stmt = Conexion::conectar()->prepare("SELECT id, id_dus, tipo_archivo, nombre_archivo, ruta, estado, fecha_creacion 
                                                FROM dus_archivos 
                                                WHERE id_dus = :id_dus 
                                                  AND tipo_archivo = :tipo_archivo 
                                                LIMIT 1");

        $stmt->bindParam(":id_dus", $id_dus, PDO::PARAM_INT);
        $stmt->bindParam(":tipo_archivo", $tipo_archivo, PDO::PARAM_STR);

        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_OBJ);

        $stmt->closeCursor();
        $stmt = null;

        return $resultado;
    }

    /**
     * Obtiene datos básicos del encabezado DUS.
     */
    static public function obtenerDatosDespacho($id_dus)
    {
        $stmt = Conexion::conectar()->prepare("SELECT codigodespachador, numerointernodedespacho, aduanadespacho 
                                                FROM dus_encabezado 
                                                WHERE instructivo = :id_dus");
        $stmt->bindParam(":id_dus", $id_dus, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_OBJ);
        $stmt->closeCursor();
        $stmt = null;
        return $resultado;
    }

    /**
     * Crea un nuevo registro de archivo en la base de datos.
     */
    static public function crearRegistro($id_dus, $agente, $interno, $aduana, $tipo, $ruta)
    {
        $nombre_archivo = basename($ruta);
        $stmt = Conexion::conectar()->prepare("INSERT INTO dus_archivos (id_dus, codigodespachador, numero_despacho, aduanadespacho, tipo_archivo, nombre_archivo, ruta, estado) 
                                                VALUES (:id_dus, :agente, :interno, :aduana, :tipo, :nombre_archivo, :ruta, 1)");

        $stmt->bindParam(":id_dus", $id_dus, PDO::PARAM_INT);
        $stmt->bindParam(":agente", $agente, PDO::PARAM_STR);
        $stmt->bindParam(":interno", $interno, PDO::PARAM_INT);
        $stmt->bindParam(":aduana", $aduana, PDO::PARAM_INT);
        $stmt->bindParam(":tipo", $tipo, PDO::PARAM_STR);
        $stmt->bindParam(":nombre_archivo", $nombre_archivo, PDO::PARAM_STR);
        $stmt->bindParam(":ruta", $ruta, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return "ok";
        } else {
            return "error";
        }
    }

    /**
     * Marca un archivo como subido (estado 2).
     */
    static public function marcarComoSubido($id)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE dus_archivos SET estado = 2 WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return "ok";
        } else {
            return "error";
        }
    }

    /**
     * Define la estructura base de la consulta (SELECT + JOINs)
     * para evitar duplicación de lógica y facilitar el mantenimiento.
     */
    private static function getBaseQuery()
    {
        return "SELECT a.id, e.instructivo as id_dus, a.tipo_archivo, a.ruta, a.estado as archivo_estado, a.fecha_creacion,
                       e.numerointernodedespacho, e.aduanadespacho, e.aduanadv, e.aduanafecha, e.codigodespachador as agente,
                       de.referencia, COALESCE(c.nombre, de.nombreexportador) as cliente, d.status as dus_estado,
                       p.fechaedt, p.horaedt
                FROM dus_encabezado e
                INNER JOIN dus d ON e.instructivo = d.id
                LEFT JOIN ot o ON d.ot = o.id
                LEFT JOIN (
                    SELECT ot, MAX(fechaedt) as fechaedt, MAX(horaedt) as horaedt
                    FROM ot_puertoembarque
                    WHERE estado = 1
                    GROUP BY ot
                ) p ON o.id = p.ot
                LEFT JOIN dus_exportador de ON e.instructivo = de.instructivo
                LEFT JOIN clientes c ON de.rutexportador = c.rut
                LEFT JOIN dus_archivos a ON e.instructivo = a.id_dus";
    }

    /**
     * Obtiene todos los archivos asociados a un DUS.
     * 
     * @param int $id_dus ID interno (instructivo)
     * @return array Lista de archivos
     */
    static public function obtenerArchivosPorDus($id_dus)
    {
        $sql = self::getBaseQuery() . " WHERE e.instructivo = :id_dus AND a.id IS NOT NULL";
        
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->bindParam(":id_dus", $id_dus, PDO::PARAM_INT);
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultados ? $resultados : [];
    }

    /**
     * Lista todos los archivos con filtros de fecha y estado.
     */
    static public function index($fechaInicio = null, $fechaFin = null, $estado = null)
    {
        // 1. Rango predeterminado de 6 meses
        if (!$fechaInicio && !$fechaFin) {
            $fechaFin = date('Y-m-d');
            $fechaInicio = date('Y-m-d', strtotime('-6 months'));
        }

        $whereConditions = [];
        $params = [];

        // 2. Filtros dinámicos
        if ($fechaInicio && $fechaFin) {
            $whereConditions[] = "p.fechaedt BETWEEN :fecha_inicio AND :fecha_fin";
            $params[":fecha_inicio"] = $fechaInicio;
            $params[":fecha_fin"] = $fechaFin;
        }

        if ($estado !== null && $estado !== "") {
            if ($estado == 1) {
                // Pendientes: estado = 1 o no hay archivo creado (a.estado IS NULL)
                $whereConditions[] = "(a.estado = 1 OR a.estado IS NULL)";
            } else {
                $whereConditions[] = "a.estado = :estado";
                $params[":estado"] = $estado;
            }
        }

        // Siempre filtrar por fecha de zarpe <= hoy (ya zarpado o zarpando hoy)
        $whereConditions[] = "p.fechaedt <= CURDATE()";
        $whereConditions[] = "d.status IN (2, 4)"; // Solo DUS activos o anulados

        // 3. Construcción del SQL
        $whereSql = !empty($whereConditions) ? " WHERE " . implode(" AND ", $whereConditions) : "";
        $sql = self::getBaseQuery() . $whereSql . " ORDER BY p.fechaedt DESC, e.instructivo DESC";

        $stmt = Conexion::conectar()->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }

        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
        return $resultados ? $resultados : [];
    }

    /**
     * Obtiene los archivos AT asociados a una declaracion de controlembarque
     */
    static public function obtenerAtPorDeclaracion($id_declaracion)
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT da.ruta, da.nombre_archivo, CONCAT(c.aduanadespacho, '-', c.aduanadv) as dus, c.id as id_dus
            FROM declaracioncarga a
            INNER JOIN dus b ON a.ot = b.ot
            INNER JOIN dus_encabezado c ON b.id = c.instructivo
            INNER JOIN dus_archivos da ON b.id = da.id_dus AND da.tipo_archivo = 'AT'
            WHERE a.id = :id_declaracion
            GROUP BY c.aduanadespacho, c.aduanadv, da.ruta, da.nombre_archivo, c.id
        ");

        $stmt->bindParam(":id_declaracion", $id_declaracion, PDO::PARAM_INT);
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt->closeCursor();
        $stmt = null;

        return $resultados;
    }
}
