<?php

require_once "conexion.php";

/**
 * Modelo para Control Contenedores DUS
 *
 * Gestiona consultas del Control de Contenedores basado en datos DUS
 * y el procedimiento almacenado sp_control_contenedores
 *
 * @package Modelos
 * @version 1.0
 */
class ModeloControlContenedores
{
  /**
   * Obtiene datos del Control Contenedores con filtros avanzados
   *
   * Esta función consulta los datos del Control de Contenedores DUS
   * directamente desde las tablas con múltiples opciones de filtrado
   * para facilitar la consulta desde el cliente.
   *
   * @param string|null $fechaInicio Fecha de inicio en formato YYYY-MM-DD
   * @param string|null $fechaFin Fecha de fin en formato YYYY-MM-DD
   * @param array $filtros Filtros adicionales (cliente, ot, despacho, agente, limite)
   * @return array Lista de registros del Control Contenedores
   * @throws InvalidArgumentException Si las fechas tienen formato inválido
   */
  static public function obtenerControlContenedores($fechaInicio = null, $fechaFin = null, $filtros = [])
  {
    // Rango predeterminado de 3 meses si no se especifican fechas
    if (!$fechaInicio && !$fechaFin) {
      $fechaFin = date('Y-m-d');
      $fechaInicio = date('Y-m-d', strtotime('-3 months'));
    }

    // Construcción de condiciones WHERE dinámicas
    $whereConditions = [
      "d.estado IN (1, 2)",
      "b.aduanadespacho IS NOT NULL",
      "b.aduanadespacho != ''",
      "b.aduanafecha IS NOT NULL"  // Incluye DUS en trámite (AT) y legalizados (LEG)
    ];
    $params = [];

    // Filtro de fechas
    if ($fechaInicio && $fechaFin) {
      $whereConditions[] = "DATE(d.fecha) BETWEEN :fecha_inicio AND :fecha_fin";
      $params[":fecha_inicio"] = $fechaInicio;
      $params[":fecha_fin"] = $fechaFin;
    }

    // Filtros adicionales opcionales
    if (!empty($filtros['cliente'])) {
      $whereConditions[] = "cl.nombre LIKE :cliente";
      $params[":cliente"] = "%" . $filtros['cliente'] . "%";
    }

    if (!empty($filtros['ot'])) {
      $whereConditions[] = "d.ot LIKE :ot";
      $params[":ot"] = "%" . $filtros['ot'] . "%";
    }

    if (!empty($filtros['despacho'])) {
      $whereConditions[] = "b.numerointernodedespacho LIKE :despacho";
      $params[":despacho"] = "%" . $filtros['despacho'] . "%";
    }

    if (!empty($filtros['agente'])) {
      $whereConditions[] = "b.codigodespachador = :agente";
      $params[":agente"] = $filtros['agente'];
    }


    // Consulta SQL principal (basada en sp_control_contenedores)
    $sql = "SELECT
                -- ID auto-incremental
                ROW_NUMBER() OVER (ORDER BY contenedor ASC, ot DESC) AS id,

                -- Datos únicos (sin duplicados)
                instructivo,
                ot,
                cliente,
                referencia,
                booking,
                despacho,
                agente,
                dus,
                contenedor,
                estado

            FROM (
                SELECT DISTINCT
                    -- ID del DUS (tabla dus) - Instructivo
                    d.id AS instructivo,

                    -- OT (tabla dus)
                    d.ot AS ot,

                    -- Cliente (dus_exportador)
                    cl.nombre AS cliente,
                    cl.referencia AS referencia,
                    cl.booking AS booking,

                    -- Número interno de despacho (dus_encabezado)
                    b.numerointernodedespacho AS despacho,

                    -- Código despachador (dus_encabezado)
                    b.codigodespachador AS agente,

                    -- DUS (dus_encabezado)
                    CONCAT(b.aduanadespacho, '-', b.aduanadv) AS dus,

                    -- Contenedor (dus_contenedores)
                    dc.sigla AS contenedor,

                    -- Estado del DUS/Instructivo
                    CASE
                        WHEN d.id IS NOT NULL AND b.fechaleg IS NULL THEN 'AT'
                        WHEN d.id IS NOT NULL AND b.fechaleg IS NOT NULL THEN 'LEG'
                        WHEN d.id IS NOT NULL AND b.numerointernodedespacho IS NULL THEN 'INSTRUCTIVO_SIN_ENCABEZADO'
                        WHEN d.id IS NULL THEN 'INSTRUCTIVO_NO_EXISTE'
                        ELSE 'ESTADO_DESCONOCIDO'
                    END AS estado

                FROM dus d
                INNER JOIN dus_encabezado b ON d.id = b.instructivo
                LEFT JOIN dus_exportador cl ON d.id = cl.instructivo
                LEFT JOIN dus_contenedores dc ON d.id = dc.instructivo

                WHERE " . implode(" AND ", $whereConditions) . "
            ) AS datos_unicos

            ORDER BY contenedor ASC, ot DESC";

    $stmt = Conexion::conectar()->prepare($sql);

    // Binding de parámetros
    foreach ($params as $key => $value) {
      $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_OBJ);
  }

  /**
   * Obtiene resumen estadístico del Control Contenedores
   *
   * @param string|null $fechaInicio Fecha inicio (YYYY-MM-DD)
   * @param string|null $fechaFin Fecha fin (YYYY-MM-DD)
   * @param array $filtros Filtros adicionales (cliente, agente)
   * @return object Resumen con conteos y estadísticas
   */
  static public function obtenerResumenControl($fechaInicio = null, $fechaFin = null, $filtros = [])
  {
    // Rango predeterminado de 3 meses si no se especifican fechas
    if (!$fechaInicio && !$fechaFin) {
      $fechaFin = date('Y-m-d');
      $fechaInicio = date('Y-m-d', strtotime('-3 months'));
    }

    // Construcción de condiciones WHERE dinámicas
    $whereConditions = [
      "d.estado IN (1, 2)",
      "b.aduanadespacho IS NOT NULL",
      "b.aduanadespacho != ''",
      "b.aduanafecha IS NOT NULL"  // Incluye DUS en trámite (AT) y legalizados (LEG)
    ];
    $params = [];

    // Filtro de fechas
    if ($fechaInicio && $fechaFin) {
      $whereConditions[] = "DATE(d.fecha) BETWEEN :fecha_inicio AND :fecha_fin";
      $params[":fecha_inicio"] = $fechaInicio;
      $params[":fecha_fin"] = $fechaFin;
    }

    // Filtros adicionales
    if (!empty($filtros['cliente'])) {
      $whereConditions[] = "cl.nombre LIKE :cliente";
      $params[":cliente"] = "%" . $filtros['cliente'] . "%";
    }

    if (!empty($filtros['agente'])) {
      $whereConditions[] = "b.codigodespachador = :agente";
      $params[":agente"] = $filtros['agente'];
    }

    // Consulta de resumen optimizada para contenedores
    $sql = "SELECT
                    COUNT(*) as total_registros,
                    COUNT(DISTINCT dc.sigla) as total_contenedores,
                    COUNT(DISTINCT cl.nombre) as total_clientes,
                    COUNT(DISTINCT b.codigodespachador) as total_agentes,
                    COUNT(DISTINCT CONCAT(b.aduanadespacho, '-', b.aduanadv)) as total_dus,
                    MIN(b.fechaleg) as fecha_primera_legalizacion,
                    MAX(b.fechaleg) as fecha_ultima_legalizacion,
                    ROUND(AVG(DATEDIFF(b.fechaleg, b.aduanafecha)), 1) as promedio_dias_legalizacion
                FROM dus d
                INNER JOIN dus_encabezado b ON d.id = b.instructivo
                LEFT JOIN dus_exportador cl ON d.id = cl.instructivo
                LEFT JOIN dus_contenedores dc ON d.id = dc.instructivo
                WHERE " . implode(" AND ", $whereConditions);

    $stmt = Conexion::conectar()->prepare($sql);

    // Binding de parámetros
    foreach ($params as $key => $value) {
      $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_OBJ);
  }

  /**
   * Obtiene Control Contenedores filtrado por cliente específico
   *
   * @param string $nombreCliente Nombre del cliente (búsqueda parcial)
   * @param string|null $fechaInicio Fecha inicio (YYYY-MM-DD)
   * @param string|null $fechaFin Fecha fin (YYYY-MM-DD)
   * @param array $filtros Filtros adicionales (ot, agente, limite)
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

    // Agregar cliente a los filtros
    $filtros['cliente'] = $nombreCliente;

    // Usar el método principal con el filtro de cliente
    return self::obtenerControlContenedores($fechaInicio, $fechaFin, $filtros);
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
}
