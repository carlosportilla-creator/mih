<?php

require_once "conexion.php";

/**
 * Modelo para Libro Circunstanciado DUS
 *
 * Gestiona consultas del Libro Circunstanciado basado en datos DUS
 *
 * @package Modelos
 * @version 1.0
 */
class ModeloLibroCircunstanciado
{
  /**
   * Obtiene datos del Libro Circunstanciado con filtros avanzados
   *
   * Esta función consulta los datos del Libro Circunstanciado DUS con múltiples
   * opciones de filtrado y ordenamiento para facilitar la consulta desde el cliente.
   *
   * @param string|null $fechaInicio Fecha de inicio en formato YYYY-MM-DD
   * @param string|null $fechaFin Fecha de fin en formato YYYY-MM-DD
   * @param array $filtros Filtros adicionales (estado, despachador, cliente, orden, limite, offset)
   * @return array Lista de registros del Libro Circunstanciado
   * @throws InvalidArgumentException Si las fechas tienen formato inválido
   */
  static public function obtenerLibroCircunstanciado($fechaInicio = null, $fechaFin = null, $filtros = [])
  {
    // Validación de formato de fechas
    if ($fechaInicio && !self::validarFecha($fechaInicio)) {
      throw new InvalidArgumentException("Formato de fecha inicio inválido. Use YYYY-MM-DD");
    }
    if ($fechaFin && !self::validarFecha($fechaFin)) {
      throw new InvalidArgumentException("Formato de fecha fin inválido. Use YYYY-MM-DD");
    }

    // Construcción de condiciones WHERE dinámicas
    $whereConditions = [];
    $params = [];

    // Filtro de rango de fechas (solo para números con DUS)
    if ($fechaInicio && $fechaFin) {
      $whereConditions[] = "(acdd.instructivo = 0 OR (acdd.instructivo > 0 AND d.fecha IS NOT NULL AND DATE(d.fecha) BETWEEN :fecha_inicio AND :fecha_fin))";
      $params[":fecha_inicio"] = $fechaInicio;
      $params[":fecha_fin"] = $fechaFin;
    }

    // Filtros adicionales opcionales
    if (!empty($filtros['estado'])) {
      if ($filtros['estado'] === 'DISPONIBLE') {
        // DISPONIBLE incluye legalmente disponibles (0) y aquellos con instructivo asignado pero inexistente (Error implícito -> Disponible)
        $whereConditions[] = "(acdd.instructivo = 0 OR d.id IS NULL)";
      } elseif ($filtros['estado'] === 'AT') {
        $whereConditions[] = "acdd.instructivo > 0 AND d.id IS NOT NULL AND d.status != 4 AND b.fechaleg IS NULL";
      } elseif ($filtros['estado'] === 'LEG') {
        $whereConditions[] = "acdd.instructivo > 0 AND d.id IS NOT NULL AND d.status != 4 AND b.fechaleg IS NOT NULL";
      } elseif ($filtros['estado'] === 'ANULADO') {
        $whereConditions[] = "acdd.instructivo > 0 AND d.id IS NOT NULL AND d.status = 4";
      } else {
        // Fallback genérico simplificado
        $whereConditions[] = "CASE 
            WHEN acdd.instructivo = 0 THEN 'DISPONIBLE' 
            WHEN acdd.instructivo > 0 AND d.id IS NOT NULL AND d.status = 4 THEN 'ANULADO'
            WHEN acdd.instructivo > 0 AND d.id IS NOT NULL AND b.fechaleg IS NULL THEN 'AT' 
            WHEN acdd.instructivo > 0 AND d.id IS NOT NULL AND b.fechaleg IS NOT NULL THEN 'LEG' 
            ELSE 'DISPONIBLE' 
        END = :estado";
        $params[":estado"] = $filtros['estado'];
      }
    }

    if (!empty($filtros['despachador'])) {
      $whereConditions[] = "(b.codigodespachador = :despachador OR ag.codigoagente = :despachador)";
      $params[":despachador"] = $filtros['despachador'];
    }

    if (!empty($filtros['cliente'])) {
      $whereConditions[] = "(cl.nombre LIKE :cliente OR (acdd.instructivo = 0 AND :cliente_disponible = 'SIN ASIGNAR'))";
      $params[":cliente"] = "%" . $filtros['cliente'] . "%";
      $params[":cliente_disponible"] = $filtros['cliente'];
    }

    // Configuración de ordenamiento flexible
    $orderBy = "acdd.numero DESC, ag.codigoagente ASC"; // Orden por defecto
    if (!empty($filtros['orden'])) {
      switch ($filtros['orden']) {
        case 'fecha':
          $orderBy = "d.fecha DESC NULLS LAST, acdd.numero DESC";
          break;
        case 'cliente':
          $orderBy = "cl.nombre ASC NULLS LAST, acdd.numero DESC";
          break;
        case 'estado':
          $orderBy = "CASE WHEN acdd.instructivo = 0 THEN 'DISPONIBLE' WHEN b.fechaleg IS NULL THEN 'AT' ELSE 'LEG' END ASC, acdd.numero DESC";
          break;
        case 'agente':
          $orderBy = "ag.codigoagente ASC, acdd.numero DESC";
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

    // Consulta SQL que parte desde agentes_codigosdespacho_detalle para ver TODOS los números
    // IMPORTANTE: Sin filtro de estado para ver disponibles Y asignados
    $sql = "SELECT
                -- Datos básicos del número de despacho
                COALESCE(cl.nombre, 'SIN ASIGNAR') as NombreCliente,
                COALESCE(b.codigodespachador, ag.codigoagente) as CodDespachador,
                acdd.numero as NumeroAceptacion,
                CONCAT(COALESCE(b.aduanadespacho, ''), CASE WHEN b.aduanadv IS NOT NULL THEN CONCAT('-', b.aduanadv) ELSE '' END) as DUS,
                COALESCE(b.codigotipooperacion, 0) as CodTipoOperacion,
                CASE 
                    WHEN b.prorroga_activa = 1 AND b.aduanafecha IS NOT NULL THEN DATE_ADD(b.aduanafecha, INTERVAL 25 DAY)
                    ELSE COALESCE(b.aduanafecha, '')
                END as FechaAceptacion,
                COALESCE(b.fechaleg, '') as FechaLegalizacion,

                -- Estado del número de despacho
                CASE
                    WHEN acdd.instructivo = 0 THEN 'DISPONIBLE'
                    WHEN acdd.instructivo > 0 AND d.id IS NOT NULL AND d.status = 4 THEN 'ANULADO'
                    WHEN acdd.instructivo > 0 AND d.id IS NOT NULL AND b.fechaleg IS NULL THEN 'AT'
                    WHEN acdd.instructivo > 0 AND d.id IS NOT NULL AND b.fechaleg IS NOT NULL THEN 'LEG'
                    WHEN acdd.instructivo > 0 AND d.id IS NOT NULL AND b.numerointernodedespacho IS NULL THEN 'INSTRUCTIVO_SIN_ENCABEZADO'
                    WHEN acdd.instructivo > 0 AND d.id IS NULL THEN 'INSTRUCTIVO_NO_EXISTE'
                    ELSE 'ESTADO_DESCONOCIDO'
                END as Estado,
                
                -- Datos Adicionales (Zarpe y Referencia)
                p.fechaedt as FechaZarpe,
                cl.referencia as Referencia,

                -- Días para legalizar (solo para DUS)
                CASE
                    WHEN b.aduanafecha IS NOT NULL AND b.fechaleg IS NULL
                    THEN DATEDIFF(NOW(), b.aduanafecha)
                    ELSE NULL
                END as DiasParaLegalizar,

                -- Plazo Legal (25 días desde Aceptación, o 50 si hay prórroga)
                CASE
                    WHEN b.aduanafecha IS NOT NULL AND b.fechaleg IS NULL AND b.prorroga_activa = 1
                    THEN (50 - DATEDIFF(NOW(), b.aduanafecha))
                    WHEN b.aduanafecha IS NOT NULL AND b.fechaleg IS NULL
                    THEN (25 - DATEDIFF(NOW(), b.aduanafecha))
                    ELSE NULL
                END as DiasPorVencer,
                
                -- Campos de prorroga
                COALESCE(b.prorroga_activa, 0) as prorroga_activa,
                b.fechaprorroga,

                -- Datos del agente (siempre disponible)
                ag.codigoagente as CodigoAgente,
                ag.razonsocial as NombreAgente,

                -- Datos del instructivo/DUS (si existe)
                d.id as InstructivoID,
                d.ot as OT,
                d.fecha as FechaInstructivo,
                d.id,

                -- Campos adicionales
                NULL as FechaProvisionFondos,
                NULL as MontoProvisionFondos,
                NULL as FechaPagoTributos,
                NULL as ObservacionesRelevantes
            FROM agentes_codigosdespacho_detalle acdd
            INNER JOIN agentes_codigosdespacho ac ON acdd.codigocarga = ac.id
            INNER JOIN agentes ag ON ac.agente = ag.id
            LEFT JOIN dus d ON acdd.instructivo = d.id
            LEFT JOIN dus_encabezado b ON d.id = b.instructivo
            LEFT JOIN dus_exportador cl ON d.id = cl.instructivo
            LEFT JOIN (
                SELECT ot, MIN(fechaedt) as fechaedt 
                FROM ot_puertoembarque 
                WHERE estado = 1 
                GROUP BY ot
            ) p ON d.ot = p.ot
            WHERE 1=1" .
      (!empty($whereConditions) ? " AND " . implode(" AND ", $whereConditions) : "") . "
            -- Ordenamiento personalizado: Primero los que tienen Plazo positivo (por vencer), luego el resto
            ORDER BY 
                CASE 
                    WHEN b.prorroga_activa = 1 AND (50 - DATEDIFF(NOW(), b.aduanafecha)) > 0 AND b.fechaleg IS NULL THEN 0
                    WHEN (25 - DATEDIFF(NOW(), b.aduanafecha)) > 0 AND b.fechaleg IS NULL THEN 0 
                    ELSE 1 
                END ASC,
                CASE WHEN b.prorroga_activa = 1 THEN (50 - DATEDIFF(NOW(), b.aduanafecha)) ELSE (25 - DATEDIFF(NOW(), b.aduanafecha)) END ASC, 
                $orderBy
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
   * Valida el formato de fecha YYYY-MM-DD
   *
   * Función auxiliar para validar que las fechas tengan el formato correcto
   * antes de ejecutar las consultas SQL.
   *
   * @param string $fecha Fecha a validar
   * @return bool true si la fecha es válida, false en caso contrario
   */
  private static function validarFecha($fecha)
  {
    // Patrón regex para formato YYYY-MM-DD
    $patron = "/^\d{4}-\d{2}-\d{2}$/";
    if (!preg_match($patron, $fecha)) {
      return false;
    }

    // Validación adicional con DateTime
    $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);
    return $fechaObj && $fechaObj->format('Y-m-d') === $fecha;
  }

  /**
   * Obtiene resumen estadístico del Libro Circunstanciado
   *
   * @param string|null $fechaInicio Fecha inicio (YYYY-MM-DD)
   * @param string|null $fechaFin Fecha fin (YYYY-MM-DD)
   * @param array $filtros Filtros adicionales (estado, despachador)
   * @return object Resumen con conteos y fechas
   */
  static public function obtenerResumenLibro($fechaInicio = null, $fechaFin = null, $filtros = [])
  {
    // Validación de fechas
    if ($fechaInicio && !self::validarFecha($fechaInicio)) {
      throw new InvalidArgumentException("Formato de fecha inicio inválido");
    }
    if ($fechaFin && !self::validarFecha($fechaFin)) {
      throw new InvalidArgumentException("Formato de fecha fin inválido");
    }

    // Construcción de condiciones WHERE dinámicas
    $whereConditions = [
      "a.estado IN (1, 2)",
      "b.aduanadespacho IS NOT NULL",
      "b.aduanadespacho != ''"
    ];
    if (isset($filtros['estado']) && $filtros['estado'] === 'ANULADO') {
      $whereConditions[] = "a.status = 4";
    } else {
      $whereConditions[] = "a.status != 4";
    }
    $params = [];

    // Filtro de fechas
    if ($fechaInicio && $fechaFin) {
      $whereConditions[] = "DATE(a.fecha) BETWEEN :fecha_inicio AND :fecha_fin";
      $params[":fecha_inicio"] = $fechaInicio;
      $params[":fecha_fin"] = $fechaFin;
    }

    // Filtros adicionales
    if (!empty($filtros['estado'])) {
      if ($filtros['estado'] === 'AT') {
        $whereConditions[] = "b.fechaleg IS NULL";
      } elseif ($filtros['estado'] === 'LEG') {
        $whereConditions[] = "b.fechaleg IS NOT NULL";
      } elseif ($filtros['estado'] === 'ANULADO') {
        // Ya filtrado en whereConditions
      } else {
        $whereConditions[] = "CASE WHEN b.fechaleg IS NULL THEN 'AT' ELSE 'LEG' END = :estado";
        $params[":estado"] = $filtros['estado'];
      }
    }

    if (!empty($filtros['despachador'])) {
      $whereConditions[] = "b.codigodespachador = :despachador";
      $params[":despachador"] = $filtros['despachador'];
    }

    // Consulta de resumen optimizada con métricas avanzadas
    $sql = "SELECT
                    COUNT(*) as total_registros,
                    COUNT(CASE WHEN b.fechaleg IS NULL THEN 1 END) as total_at,
                    COUNT(CASE WHEN b.fechaleg IS NULL AND p.fechaedt <= CURDATE() THEN 1 END) as total_at_zarpados,
                    COUNT(CASE WHEN b.fechaleg IS NOT NULL THEN 1 END) as total_leg,
                    COUNT(DISTINCT cl.nombre) as total_clientes,
                    COUNT(DISTINCT b.codigodespachador) as total_despachadores,
                    MIN(b.aduanafecha) as fecha_primera,
                    MAX(b.aduanafecha) as fecha_ultima,
                    ROUND(AVG(CASE WHEN b.fechaleg IS NOT NULL THEN 1 ELSE 0 END) * 100, 2) as porcentaje_legalizados,
                    ROUND(AVG(DATEDIFF(COALESCE(b.fechaleg, NOW()), b.aduanafecha)), 1) as promedio_dias_legalizacion
                FROM dus a
                INNER JOIN dus_encabezado b ON a.id = b.instructivo
                LEFT JOIN dus_exportador cl ON a.id = cl.instructivo
                LEFT JOIN (
                    SELECT ot, MIN(fechaedt) as fechaedt 
                    FROM ot_puertoembarque 
                    WHERE estado = 1 
                    GROUP BY ot
                ) p ON a.ot = p.ot
                WHERE " . implode(" AND ", $whereConditions);

    $stmt = Conexion::conectar()->prepare($sql);

    // Binding de parámetros
    foreach ($params as $key => $value) {
      $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }

    $stmt->execute();
    $resultado = $stmt->fetch(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  /**
   * Obtiene Libro Circunstanciado filtrado por cliente
   *
   * @param string $nombreCliente Nombre del cliente (búsqueda parcial)
   * @param string|null $fechaInicio Fecha inicio (YYYY-MM-DD)
   * @param string|null $fechaFin Fecha fin (YYYY-MM-DD)
   * @param array $filtros Filtros adicionales (estado, orden, limite, offset)
   * @return array Registros del cliente especificado
   */
  static public function obtenerPorCliente($nombreCliente, $fechaInicio = null, $fechaFin = null, $filtros = [])
  {
    // Validación de fechas
    if ($fechaInicio && !self::validarFecha($fechaInicio)) {
      throw new InvalidArgumentException("Formato de fecha inicio inválido");
    }
    if ($fechaFin && !self::validarFecha($fechaFin)) {
      throw new InvalidArgumentException("Formato de fecha fin inválido");
    }

    // Construcción de condiciones WHERE dinámicas
    $whereConditions = [
      "a.estado IN (1, 2)",
      "b.aduanadespacho IS NOT NULL",
      "b.aduanadespacho != ''",
      "cl.nombre LIKE :nombre_cliente"
    ];
    $params = [":nombre_cliente" => $nombreCliente];

    // Filtro de fechas
    if ($fechaInicio && $fechaFin) {
      $whereConditions[] = "DATE(a.fecha) BETWEEN :fecha_inicio AND :fecha_fin";
      $params[":fecha_inicio"] = $fechaInicio;
      $params[":fecha_fin"] = $fechaFin;
    }

    // Filtros adicionales
    if (!empty($filtros['estado'])) {
      if ($filtros['estado'] === 'AT') {
        $whereConditions[] = "a.status != 4 AND b.fechaleg IS NULL";
      } elseif ($filtros['estado'] === 'LEG') {
        $whereConditions[] = "a.status != 4 AND b.fechaleg IS NOT NULL";
      } elseif ($filtros['estado'] === 'ANULADO') {
        $whereConditions[] = "a.status = 4";
      } else {
        $whereConditions[] = "CASE WHEN a.status = 4 THEN 'ANULADO' WHEN b.fechaleg IS NULL THEN 'AT' ELSE 'LEG' END = :estado";
        $params[":estado"] = $filtros['estado'];
      }
    }

    // Ordenamiento configurable
    $orderBy = "b.numerointernodedespacho DESC, cl.nombre ASC";
    if (!empty($filtros['orden'])) {
      switch ($filtros['orden']) {
        case 'fecha':
          $orderBy = "b.aduanafecha DESC, cl.nombre ASC";
          break;
        case 'estado':
          $orderBy = "CASE WHEN a.status = 4 THEN 'ANULADO' WHEN b.fechaleg IS NULL THEN 'AT' ELSE 'LEG' END ASC, b.numerointernodedespacho DESC";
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

    // Consulta optimizada con filtro de cliente
    $sql = "SELECT
                    cl.nombre as NombreCliente,
                    b.codigodespachador as CodDespachador,
                    b.numerointernodedespacho as NumeroAceptacion,
                    CONCAT(b.aduanadespacho, '-', b.aduanadv) as DUS,
                    b.codigotipooperacion as CodTipoOperacion,
                    b.aduanafecha as FechaAceptacion,
                    b.fechaleg as FechaLegalizacion,
                    CASE
                        WHEN a.status = 4 THEN 'ANULADO'
                        WHEN b.fechaleg IS NULL THEN 'AT'
                        WHEN b.fechaleg IS NOT NULL THEN 'LEG'
                    END as Estado,
                    DATEDIFF(COALESCE(b.fechaleg, NOW()), b.aduanafecha) as DiasParaLegalizar,
                    NULL as FechaProvisionFondos,
                    NULL as MontoProvisionFondos,
                    NULL as FechaPagoTributos,
                    NULL as ObservacionesRelevantes
                FROM dus a
                INNER JOIN dus_encabezado b ON a.id = b.instructivo
                INNER JOIN dus_exportador cl ON a.id = cl.instructivo
                WHERE " . implode(" AND ", $whereConditions) . "
                ORDER BY $orderBy
                $limitClause";

    $stmt = Conexion::conectar()->prepare($sql);

    // Binding especial para búsqueda parcial de cliente
    foreach ($params as $key => $value) {
      if ($key === ":nombre_cliente") {
        $stmt->bindValue($key, "%$value%", PDO::PARAM_STR);
      } else {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
      }
    }

    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  /**
   * Activa la prórroga de un DUS
   * 
   * @param int $id ID del instructivo
   * @return bool True si se actualizo correctamente
   */
  static public function activarProrroga($id)
  {
    $db = Conexion::conectar();
    
    // Validar que exista y esté en trámite (sin legalizar)
    $stmtVal = $db->prepare("SELECT fechaleg, prorroga_activa FROM dus_encabezado WHERE instructivo = :id");
    $stmtVal->bindParam(":id", $id, PDO::PARAM_INT);
    $stmtVal->execute();
    $dus = $stmtVal->fetch(PDO::FETCH_ASSOC);
    $stmtVal->closeCursor();
    $stmtVal = null;

    if (!$dus || $dus['fechaleg'] !== null || $dus['prorroga_activa'] == 1) {
      return false; // Ya está legalizado o ya tiene prórroga o no existe
    }

    $stmt = $db->prepare("UPDATE dus_encabezado SET prorroga_activa = 1, fechaprorroga = NOW() WHERE instructivo = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $resultado = $stmt->execute();
    $stmt->closeCursor();
    $stmt = null;
    $db = null;
    return $resultado;
  }

}
