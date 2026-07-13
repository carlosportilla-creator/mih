<?php

require_once "conexion.php";

/**
 * Modelo para Control Operativo Cargas DUS
 *
 * Gestiona consultas del Control Operativo de Cargas basado en datos DUS
 * Implementa la lógica de los procedimientos almacenados directamente
 *
 * @package Modelos
 * @version 1.0
 */
class ModeloControlOperativoCargas
{
  /**
   * Obtiene datos del Control Operativo Cargas con filtros básicos
   *
   * Consulta información consolidada de las tablas DUS relacionadas
   * filtrada por DUS ID e instructivo
   *
   * @param int|null $dusId ID del DUS
   * @param int|null $instructivo ID del instructivo
   * @return array Lista de registros del Control Operativo Cargas
   */
  static public function obtenerControlOperativoCargas($dusId = null, $instructivo = null)
  {
    $whereConditions = [
      "de.estado IS NOT NULL",
      "de.aduanadespacho IS NOT NULL",
      "de.aduanadv IS NOT NULL"
    ];
    $params = [];

    // Filtros opcionales
    if ($dusId !== null) {
      $whereConditions[] = "de.dus = :dus_id";
      $params[":dus_id"] = $dusId;
    }

    if ($instructivo !== null) {
      $whereConditions[] = "de.instructivo = :instructivo";
      $params[":instructivo"] = $instructivo;
    }

    // Consulta principal (basada en sp_control_operativo_carga)
    $sql = "SELECT
                -- Cliente (nombre del exportador)
                dex.nombre AS cliente,

                -- Código del despachador
                de.codigodespachador AS agente,

                -- Booking del exportador
                dex.booking AS booking,

                -- Referencia del exportador
                dex.referencia AS referencia,

                -- DUS concatenado: aduanadespacho + '-' + aduanadv
                CONCAT(
                    COALESCE(de.aduanadespacho, ''),
                    '-',
                    COALESCE(de.aduanadv, '')
                ) AS dus,

                -- Nombre del consignatario
                dc.nombreconsignatario AS consignatario,

                -- Siglas de contenedores concatenadas
                GROUP_CONCAT(DISTINCT dcon.sigla SEPARATOR ', ') AS contenedor,

                -- Nombres de especies concatenados
                GROUP_CONCAT(DISTINCT di.nombreespecie SEPARATOR ', ') AS especie,

                -- Fecha de legalización
                de.fechaleg AS fecha_legalizacion,

                -- Estado de legalización
                CASE
                    WHEN de.fechaleg IS NULL THEN 'AT'
                    WHEN de.fechaleg IS NOT NULL THEN 'LEG'
                END AS estado

            FROM dus_encabezado de

            LEFT JOIN dus_exportador dex ON (
                de.dus = dex.dus
                AND de.instructivo = dex.instructivo
            )

            LEFT JOIN dus_consignatario dc ON (
                de.dus = dc.dus
                AND de.instructivo = dc.instructivo
            )

            LEFT JOIN dus_contenedores dcon ON (
                de.instructivo = dcon.instructivo
                AND de.dus = (dcon.secuencia - 1)
            )

            LEFT JOIN dus_items di ON (
                de.dus = di.dus
                AND de.instructivo = di.instructivo
            )

            WHERE " . implode(" AND ", $whereConditions) . "

            GROUP BY
                de.dus,
                de.instructivo,
                dex.nombre,
                de.codigodespachador,
                dex.booking,
                dex.referencia,
                dc.nombreconsignatario,
                de.aduanadespacho,
                de.aduanadv,
                de.fechaleg

            ORDER BY
                de.dus DESC,
                de.instructivo DESC";

    $stmt = Conexion::conectar()->prepare($sql);

    // Binding de parámetros
    foreach ($params as $key => $value) {
      $stmt->bindValue($key, $value, PDO::PARAM_INT);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_OBJ);
  }

  /**
   * Obtiene Control Operativo Cargas filtrado por rango de fechas
   *
   * @param string|null $fechaDesde Fecha inicio (YYYY-MM-DD)
   * @param string|null $fechaHasta Fecha fin (YYYY-MM-DD)
   * @param string|null $codigoDespachador Código del despachador
   * @return array Lista de registros filtrados por fecha
   * @throws InvalidArgumentException Si las fechas tienen formato inválido
   */
  static public function obtenerPorFecha($fechaDesde = null, $fechaHasta = null, $codigoDespachador = null)
  {
    // Validación de fechas
    if ($fechaDesde && !self::validarFecha($fechaDesde)) {
      throw new InvalidArgumentException("Formato de fecha desde inválido. Use YYYY-MM-DD");
    }
    if ($fechaHasta && !self::validarFecha($fechaHasta)) {
      throw new InvalidArgumentException("Formato de fecha hasta inválido. Use YYYY-MM-DD");
    }

    $whereConditions = [
      "de.estado IS NOT NULL",
      "de.aduanadespacho IS NOT NULL",
      "de.aduanadv IS NOT NULL"
    ];
    $params = [];

    // Filtros por fecha
    if ($fechaDesde !== null) {
      $whereConditions[] = "de.id >= (
                SELECT MIN(id) FROM dus_encabezado
                WHERE DATE(aduanafecha) >= :fecha_desde
            )";
      $params[":fecha_desde"] = $fechaDesde;
    }

    if ($fechaHasta !== null) {
      $whereConditions[] = "de.id <= (
                SELECT MAX(id) FROM dus_encabezado
                WHERE DATE(aduanafecha) <= :fecha_hasta
            )";
      $params[":fecha_hasta"] = $fechaHasta;
    }

    // Filtro por código despachador
    if ($codigoDespachador !== null) {
      $whereConditions[] = "de.codigodespachador = :codigo_despachador";
      $params[":codigo_despachador"] = $codigoDespachador;
    }

    // Consulta (basada en sp_control_operativo_carga_por_fecha)
    $sql = "SELECT
                dex.nombre AS cliente,
                de.codigodespachador AS agente,
                dex.booking AS booking,
                dex.referencia AS referencia,
                CONCAT(
                    COALESCE(de.aduanadespacho, ''),
                    '-',
                    COALESCE(de.aduanadv, '')
                ) AS dus,
                dc.nombreconsignatario AS consignatario,
                GROUP_CONCAT(DISTINCT dcon.sigla SEPARATOR ', ') AS contenedor,
                GROUP_CONCAT(DISTINCT di.nombreespecie SEPARATOR ', ') AS especie,
                de.fechaleg AS fecha_legalizacion,
                CASE
                    WHEN de.fechaleg IS NULL THEN 'AT'
                    WHEN de.fechaleg IS NOT NULL THEN 'LEG'
                END AS estado

            FROM dus_encabezado de

            LEFT JOIN dus_exportador dex ON (
                de.dus = dex.dus
                AND de.instructivo = dex.instructivo
            )

            LEFT JOIN dus_consignatario dc ON (
                de.dus = dc.dus
                AND de.instructivo = dc.instructivo
            )

            LEFT JOIN dus_contenedores dcon ON (
                de.instructivo = dcon.instructivo
                AND de.dus = (dcon.secuencia - 1)
            )

            WHERE " . implode(" AND ", $whereConditions) . "

            GROUP BY
                de.dus,
                de.instructivo,
                dex.nombre,
                de.codigodespachador,
                dex.booking,
                dex.referencia,
                dc.nombreconsignatario,
                de.aduanadespacho,
                de.aduanadv,
                de.fechaleg

            ORDER BY
                de.dus DESC,
                de.instructivo DESC";

    $stmt = Conexion::conectar()->prepare($sql);

    // Binding de parámetros
    foreach ($params as $key => $value) {
      $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_OBJ);
  }

  /**
   * Obtiene resumen estadístico del Control Operativo Cargas
   *
   * @param string|null $cliente Nombre del cliente (exportador)
   * @return object Resumen con conteos y estadísticas
   */
  static public function obtenerResumen($cliente = null)
  {
    $whereConditions = ["de.fechaleg IS NOT NULL"];
    $params = [];

    // Filtro por cliente
    if ($cliente !== null) {
      $whereConditions[] = "dex.nombre = :cliente";
      $params[":cliente"] = $cliente;
    }

    // Consulta de resumen (basada en sp_control_operativo_carga_resumen)
    $sql = "SELECT
                COUNT(DISTINCT de.dus) AS total_dus,
                COUNT(DISTINCT dex.booking) AS total_bookings,
                COUNT(DISTINCT dex.nombre) AS total_clientes,
                COUNT(DISTINCT dc.nombreconsignatario) AS total_consignatarios,
                COUNT(DISTINCT dcon.sigla) AS total_contenedores,
                COUNT(DISTINCT di.nombreespecie) AS total_especies,

                -- Estadísticas por estado de legalización
                SUM(CASE WHEN de.fechaleg IS NULL THEN 1 ELSE 0 END) AS dus_at,
                SUM(CASE WHEN de.fechaleg IS NOT NULL THEN 1 ELSE 0 END) AS dus_leg

            FROM dus_encabezado de

            LEFT JOIN dus_exportador dex ON (
                de.dus = dex.dus
                AND de.instructivo = dex.instructivo
            )

            LEFT JOIN dus_consignatario dc ON (
                de.dus = dc.dus
                AND de.instructivo = dc.instructivo
            )

            LEFT JOIN dus_contenedores dcon ON (
                de.instructivo = dcon.instructivo
            )

            LEFT JOIN dus_items di ON (
                de.dus = di.dus
                AND de.instructivo = di.instructivo
            )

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
   * Valida el formato de fecha YYYY-MM-DD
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
