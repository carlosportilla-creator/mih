<?php

require_once "conexion.php";

/**
 * Modelo para Control de Certificados Fitosanitarios
 *
 * Gestiona consultas del control de certificados fitosanitarios (SAG, SENASA, etc.)
 * basado en datos de vistos buenos DUS
 *
 * @package Modelos
 * @version 1.1
 */
class ModeloControlCertificado
{
  /**
   * Obtiene datos del control de certificados con filtros avanzados
   *
   * Consulta directa SQL que obtiene información completa de vistos buenos
   * fitosanitarios con datos de exportador, transporte, puertos y consignatarios.
   *
   * @param array $filtros Filtros adicionales (glosa, cliente, puerto, limite, offset, orden)
   * @return array Lista de registros de control de certificados
   */
  static public function obtenerControlCertificados($filtros = [])
  {
    // Construcción de condiciones WHERE dinámicas
    $whereConditions = ["vb.estado = 1"];
    $params = [];

    // Filtro por rango de fechas (Optimizado para usar índice directo sin función)
    if (!empty($filtros['fecha_inicio']) && !empty($filtros['fecha_fin'])) {
      $whereConditions[] = "d.fecha BETWEEN :fecha_inicio AND :fecha_fin";
      $params[":fecha_inicio"] = $filtros['fecha_inicio'] . " 00:00:00";
      $params[":fecha_fin"] = $filtros['fecha_fin'] . " 23:59:59";
    }

    // Filtro por glosa
    if (!empty($filtros['glosa'])) {
      $whereConditions[] = "vb.glosa LIKE :glosa";
      $params[":glosa"] = "%" . $filtros['glosa'] . "%";
    }

    // Filtro por cliente
    if (!empty($filtros['cliente'])) {
      $whereConditions[] = "de.nombre LIKE :cliente";
      $params[":cliente"] = "%" . $filtros['cliente'] . "%";
    }

    // Filtro por puerto de embarque
    if (!empty($filtros['puerto_embarque'])) {
      $whereConditions[] = "ddt.glosapuertoembarque51 LIKE :puerto_embarque";
      $params[":puerto_embarque"] = "%" . $filtros['puerto_embarque'] . "%";
    }

    // Filtro por puerto de llegada
    if (!empty($filtros['puerto_llegada'])) {
      $whereConditions[] = "ddt.glosapuertodesembarque51 LIKE :puerto_llegada";
      $params[":puerto_llegada"] = "%" . $filtros['puerto_llegada'] . "%";
    }

    // Configuración de ordenamiento flexible
    $orderBy = "vb.id DESC"; // Orden por defecto
    if (!empty($filtros['orden'])) {
      switch ($filtros['orden']) {
        case 'glosa':
          $orderBy = "vb.glosa ASC, vb.id DESC";
          break;
        case 'cliente':
          $orderBy = "de.nombre ASC, vb.id DESC";
          break;
        case 'serie':
          $orderBy = "vb.serie ASC, vb.id DESC";
          break;
      }
    }

    // Configuración de paginación
    $limitClause = "";
    if (!empty($filtros['limite'])) {
      $limitClause = "LIMIT " . (int)$filtros['limite'];
      if (!empty($filtros['offset'])) {
        $limitClause .= " OFFSET " . (int)$filtros['offset'];
      }
    }

    // Consulta SQL - Usa un LEFT JOIN pre-agregado para obtener solo la primera nave activa
    // Esto evita duplicados y previene la subquery correlacionada lenta en el SELECT
    $sql = "SELECT
                vb.id AS id,
                de.nombre AS cliente,
                CONCAT(COALESCE(en.aduanadespacho, ''), ' - ', COALESCE(en.aduanadv, '')) AS dus,
                dt.nombrenave,
                ddt.glosapuertoembarque51 AS puerto_embarque,
                ddt.glosapuertodesembarque51 AS puerto_llegada,
                dc.nombreconsignatario,
                vb.glosa,
                vb.serie
            FROM
                dus_vistosbuenos vb
            INNER JOIN
                dus d ON vb.instructivo = d.id
            INNER JOIN
                dus_exportador de ON vb.instructivo = de.instructivo
            INNER JOIN
                dus_encabezado en ON vb.instructivo = en.instructivo
            LEFT JOIN (
                SELECT dt_sub.instructivo, dt_sub.nombrenave
                FROM dus_documentos_de_transporte dt_sub
                INNER JOIN (
                    SELECT instructivo, MIN(id) as min_id
                    FROM dus_documentos_de_transporte
                    WHERE estado = 1
                    GROUP BY instructivo
                ) dt_min ON dt_sub.id = dt_min.min_id
            ) dt ON vb.instructivo = dt.instructivo
            LEFT JOIN
                dus_destino_y_transporte ddt ON vb.instructivo = ddt.instructivo
            LEFT JOIN
                dus_consignatario dc ON vb.instructivo = dc.instructivo
            WHERE " . implode(" AND ", $whereConditions) . "
            ORDER BY $orderBy
            $limitClause";

    // Ejecución de la consulta con parámetros bindeados
    $stmt = Conexion::conectar()->prepare($sql);

    // Binding de parámetros para prevenir SQL injection
    foreach ($params as $key => $value) {
      $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }

    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  /**
   * Obtiene resumen estadístico del control de certificados
   *
   * Genera estadísticas agrupadas por glosa (SAG, SENASA, SERNAPESCA, etc.)
   *
   * @param array $filtros Filtros opcionales (glosa, cliente, puerto)
   * @return object Resumen con conteos por glosa y totales
   */
  static public function obtenerResumenControl($filtros = [])
  {
    // Construcción de condiciones WHERE dinámicas
    $whereConditions = ["vb.estado = 1"];
    $params = [];

    // Filtro por rango de fechas (Optimizado para usar índice directo sin función)
    if (!empty($filtros['fecha_inicio']) && !empty($filtros['fecha_fin'])) {
      $whereConditions[] = "d.fecha BETWEEN :fecha_inicio AND :fecha_fin";
      $params[":fecha_inicio"] = $filtros['fecha_inicio'] . " 00:00:00";
      $params[":fecha_fin"] = $filtros['fecha_fin'] . " 23:59:59";
    }

    // Aplicar filtros
    if (!empty($filtros['glosa'])) {
      $whereConditions[] = "vb.glosa LIKE :glosa";
      $params[":glosa"] = "%" . $filtros['glosa'] . "%";
    }

    if (!empty($filtros['cliente'])) {
      $whereConditions[] = "de.nombre LIKE :cliente";
      $params[":cliente"] = "%" . $filtros['cliente'] . "%";
    }

    if (!empty($filtros['puerto_embarque'])) {
      $whereConditions[] = "ddt.glosapuertoembarque51 LIKE :puerto_embarque";
      $params[":puerto_embarque"] = "%" . $filtros['puerto_embarque'] . "%";
    }

    // Consulta de resumen optimizada con métricas avanzadas
    $sql = "SELECT
                COUNT(DISTINCT vb.id) as total_registros,
                COUNT(DISTINCT vb.glosa) as total_glosas,
                COUNT(DISTINCT de.nombre) as total_clientes,
                COUNT(DISTINCT ddt.glosapuertoembarque51) as total_puertos_embarque,
                COUNT(DISTINCT ddt.glosapuertodesembarque51) as total_puertos_llegada
            FROM dus_vistosbuenos vb
            INNER JOIN dus d ON vb.instructivo = d.id
            INNER JOIN dus_exportador de ON vb.instructivo = de.instructivo
            INNER JOIN dus_encabezado en ON vb.instructivo = en.instructivo
            LEFT JOIN dus_documentos_de_transporte dt ON vb.instructivo = dt.instructivo
            LEFT JOIN dus_destino_y_transporte ddt ON vb.instructivo = ddt.instructivo
            LEFT JOIN dus_consignatario dc ON vb.instructivo = dc.instructivo
            WHERE " . implode(" AND ", $whereConditions);

    $stmt = Conexion::conectar()->prepare($sql);

    // Binding de parámetros
    foreach ($params as $key => $value) {
      $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }

    $stmt->execute();
    $resumenBasico = $stmt->fetch(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;

    // Obtener conteo por glosa
    $sqlGlosas = "SELECT
                    vb.glosa,
                    COUNT(DISTINCT vb.id) as cantidad
                FROM dus_vistosbuenos vb
                INNER JOIN dus d ON vb.instructivo = d.id
                INNER JOIN dus_exportador de ON vb.instructivo = de.instructivo
                INNER JOIN dus_encabezado en ON vb.instructivo = en.instructivo
                LEFT JOIN dus_destino_y_transporte ddt ON vb.instructivo = ddt.instructivo
                WHERE " . implode(" AND ", $whereConditions) . "
                GROUP BY vb.glosa
                ORDER BY cantidad DESC";

    $stmtGlosas = Conexion::conectar()->prepare($sqlGlosas);
    foreach ($params as $key => $value) {
      $stmtGlosas->bindValue($key, $value, PDO::PARAM_STR);
    }
    $stmtGlosas->execute();
    $porGlosa = $stmtGlosas->fetchAll(PDO::FETCH_OBJ);
    $stmtGlosas->closeCursor();
    $stmtGlosas = null;

    // Combinar resultados
    if ($resumenBasico) {
      $resumenBasico->por_glosa = $porGlosa;
    }

    return $resumenBasico;
  }

  /**
   * Obtiene control de certificados filtrado por glosa específica
   *
   * @param string $glosa Glosa del visto bueno (SAG, SENASA, SERNAPESCA, etc.)
   * @param array $filtros Filtros adicionales (cliente, puerto, limite, offset)
   * @return array Registros filtrados por glosa
   */
  static public function obtenerPorGlosa($glosa, $filtros = [])
  {
    $filtros['glosa'] = $glosa;
    return self::obtenerControlCertificados($filtros);
  }

  /**
   * Obtiene control de certificados filtrado por cliente
   *
   * @param string $nombreCliente Nombre del cliente (búsqueda parcial)
   * @param array $filtros Filtros adicionales (glosa, puerto, limite, offset)
   * @return array Registros filtrados por cliente
   */
  static public function obtenerPorCliente($nombreCliente, $filtros = [])
  {
    $filtros['cliente'] = $nombreCliente;
    return self::obtenerControlCertificados($filtros);
  }

  /**
   * Obtiene control de certificados filtrado por puerto de embarque
   *
   * @param string $puerto Nombre del puerto de embarque
   * @param array $filtros Filtros adicionales (glosa, cliente, limite, offset)
   * @return array Registros filtrados por puerto de embarque
   */
  static public function obtenerPorPuertoEmbarque($puerto, $filtros = [])
  {
    $filtros['puerto_embarque'] = $puerto;
    return self::obtenerControlCertificados($filtros);
  }
}
