<?php
require_once "conexion.php";

class ModeloLiquidacion
{

  /**
   * Evalúa centralizadamente si una operación debe ser forzada al cálculo por Pallet
   * basado en reglas de negocio escalables (Frusan, Puertos, Fallbacks).
   *
   * @param string $rutexportador
   * @param string $codigopuerto
   * @param string $tipocarga
   * @param float $tarifa_contenedor
   * @param float $tarifa_pallet
   * @param float $precio_agente_contenedor
   * @param float $pallets
   * @return bool True si debe usar lógica Pallet
   */
  static public function evaluarUsoLogicaPallet($rutexportador, $codigopuerto, $tipocarga, $tarifa_contenedor, $tarifa_pallet, $precio_agente_contenedor, $pallets)
  {
    $rut = isset($rutexportador) ? (string)$rutexportador : "";
    $esFrusan = (strpos($rut, '86381300') === 0);
    $puertoEspecial = ($codigopuerto == "906" || $codigopuerto == "904");

    $usarLogicaPallet = ($tipocarga == "1" || $esFrusan || ($puertoEspecial && $tarifa_pallet > 0 && floatval($pallets) > 0));

    if ($tipocarga == "2" && $tarifa_contenedor > 0 && !$esFrusan) {
      $usarLogicaPallet = false;
    }

    if (!$usarLogicaPallet && $tarifa_pallet > 0 && ($tarifa_contenedor - $precio_agente_contenedor < 0)) {
      $usarLogicaPallet = true;
    }

    return $usarLogicaPallet;
  }
  static public function show($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*, 
                                                b.tipocarga as tipofinal, d.nombre as broker, 
                                                b.manifiesto, e.codigopuertoembarque51, 
                                                e.glosapuertoembarque51, f.referencia, 
                                                f.nombre as nomcli  
                                                FROM controlembarque_cab a, declaracioncarga b, dus_encabezado c, broker d, dus_destino_y_transporte e, dus_exportador f 
                                                WHERE b.ot = :id
                                                AND a.declarado = b.id 
                                                AND a.estado in ( 1,2) 
                                                AND SUBSTRING_INDEX(a.dus, '-', 1) = c.aduanadespacho 
                                                AND c.broker = d.id
                                                AND e.instructivo = c.instructivo
                                                AND e.estado = 1
                                                AND f.instructivo = c.instructivo
                                                AND f.estado = 1
                                              ");
    $stmt->bindParam(":id", $datos["liquidacion"], PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  static public function index($tabla)
  {
    // Consulta optimizada utilizando LEFT JOIN pre-agregado y STRAIGHT_JOIN para forzar el orden de cruce eficiente
    $stmt = Conexion::conectar()->prepare("SELECT a.id, 
                                                  a.puertoembarque, 
                                                  a.nave, 
                                                  b.manifiesto, 
                                                  c.nombre as nombrecliente, 
                                                  b.ot, 
                                                  e.puerto, 
                                                  e.manifiesto,
                                                  e.fechaedt as fechazarpe,
                                                  e.horaedt as horazarpe, 
                                                  d.nombre as nombrepuerto, 
                                                  b.id as declaracion, 
                                                  f.nombre as nombrenave,
                                                  -- N/D si no existe declaracion
                                                  COALESCE(counts.resumen_estados, 'N/D') as cantidad
                                           FROM ot a
                                           JOIN declaracioncarga b ON a.id = b.ot
                                           JOIN clientes c ON b.cliente = c.id
                                           JOIN ot_puertoembarque e ON e.ot = a.id AND e.manifiesto = b.manifiesto AND e.estado = 1
                                           JOIN puertos d ON d.codigo = e.puerto
                                           JOIN naves f ON a.nave = f.id
                                           LEFT JOIN (
                                               SELECT 
                                                   bb.id as declaracion_id,
                                                   ff.nombre as exportador_nombre,
                                                   CONCAT(
                                                       SUM(CASE WHEN aa.estado = 2 THEN 1 ELSE 0 END), 
                                                       ' de ', 
                                                       COUNT(*)
                                                   ) AS resumen_estados
                                               FROM 
                                                   controlembarque_cab aa
                                                   STRAIGHT_JOIN declaracioncarga bb ON aa.declarado = bb.id
                                                   STRAIGHT_JOIN dus_encabezado cc ON cc.aduanadespacho = SUBSTRING_INDEX(aa.dus, '-', 1)
                                                   STRAIGHT_JOIN broker dd ON cc.broker = dd.id
                                                   STRAIGHT_JOIN dus_exportador ff ON ff.instructivo = cc.instructivo
                                                   STRAIGHT_JOIN dus_destino_y_transporte ee ON ee.instructivo = cc.instructivo
                                               WHERE 
                                                   aa.estado IN (1, 2)
                                                   AND ee.estado = 1
                                                   AND ff.estado = 1
                                               GROUP BY 
                                                   bb.id, ff.nombre
                                           ) counts ON counts.declaracion_id = b.id AND counts.exportador_nombre = c.nombre
                                           WHERE a.estado = 1 
                                           AND b.estado > 0
                                           ");
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  static public function obtliquidacionfinal($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.tipocarga as tipofinal, d.nombre as broker, c.broker as broker_id, e.nombreexportador, e.rutexportador, f.nombrenave, f.rutanumerodenave, h.fechaedt, e.booking, 
                                                e.referencia, c.numerointernodedespacho as despacho, i.factura, i.dolar, h.puerto, k.nombre as nombrepuerto
                                                FROM controlembarque_cab a, declaracioncarga b, dus_encabezado c, broker d, dus_exportador e, dus_documentos_de_transporte f, dus g, 
                                                ot_puertoembarque h, liquidado i, liquidado_detalle j, puertos k, dus_destino_y_transporte l 
                                               WHERE i.id = :id
                                                AND i.id = j.liquidado
                                                AND j.item = a.id
                                                AND a.estado = 2
                                                AND b.id = a.declarado
                                                AND b.ot = i.ot
                                                AND SUBSTRING_INDEX(a.dus, '-', 1) = c.aduanadespacho 
                                                AND c.broker = d.id
                                                AND c.instructivo = e.instructivo
                                                AND c.instructivo = f.instructivo
                                                AND f.estado = 1
                                                AND f.secuencia = 1
                                                AND c.instructivo = g.id
                                                AND g.ot = h.ot
                                                AND c.instructivo = l.instructivo
                                                AND l.estado = 1
                                                AND l.codigopuertoembarque51 = h.puerto
                                                AND h.estado = 1
                                                AND k.codigo = h.puerto");

    $stmt->bindParam(":id", $datos["liquidacion"], PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  static public function obtliquidacionfinalservicios($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT c.cliente, c.motonave, a.id as idliquidado, a.factura, a.dolar, d.item, e.referencia, e.rutexportador, c.monto, d.id, 'serv' as serv,
                                                      (SELECT g.broker FROM dus_encabezado g WHERE g.instructivo = e.instructivo AND g.estado > 0 LIMIT 1) as broker_id
                                                      FROM  liquidado a, liquidado_detalle b, solicitudesservicio c, servicios_items d, dus_exportador e 
                                                      WHERE a.id = :id
                                                      AND a.id = b.liquidado
                                                      AND b.item = c.id
                                                      AND c.item = d.id
                                                      AND c.instructivo = e.instructivo
                                                      AND e.estado = 1;");


    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }
  static public function indexfinal($tabla)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.id, a.puertoembarque, a.nave, b.manifiesto, c.nombre as nombrecliente, b.ot, e.puerto, e.manifiesto, d.nombre as nombrepuerto, b.id as declaracion, f.nombre as nombrenave 
                                             FROM ot a, declaracioncarga b, clientes c, ot_puertoembarque e, puertos d, naves f
                                             WHERE a.estado =1 
                                             AND a.id = b.ot 
                                             AND b.cliente = c.id
                                             AND b.estado = 3
                                             AND e.ot = a.id 
                                             AND e.manifiesto = b.manifiesto 
                                             AND e.estado = 1
                                             AND d.codigo = e.puerto
                                             AND a.nave = f.id

                                             ");

    /**
     *                                           // FROM ot a, declaracioncarga b, clientes c, ot_puertoembarque e, puertos d, naves f,liquidado g 
     * //                                             AND g.liquidacion = b.id 
     * // AND g.estado = 1
     */

    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }
  /**
   * Obtiene la lista de liquidaciones de tipo HONORARIOS filtrada por rango de fecha si se especifica.
   *
   * @param string $tabla Nombre de la tabla (Dus encabezado / Liquidado)
   * @param string|null $fechaInicio Fecha de inicio para el filtro (YYYY-MM-DD)
   * @param string|null $fechaFin Fecha de fin para el filtro (YYYY-MM-DD)
   * @return array Registros de liquidaciones correspondientes
   */
  static public function indexliquidado($tabla, $fechaInicio = null, $fechaFin = null)
  {
    // Consulta base para obtener las liquidaciones de tipo HONORARIOS (tipo = 1)
    $sql = "SELECT a.id, IFNULL(a.memo, 0) as memo, a.ot, a.factura, a.tipo, c.nombre as nombrenave, MIN(d.fechaedt) as fecha, 
                   MIN(cli.cliente_nombre) as cliente 
            FROM liquidado a
            INNER JOIN ot b ON a.ot = b.id
            INNER JOIN naves c ON b.nave = c.id
            LEFT JOIN ot_puertoembarque d ON d.ot = b.id AND d.estado = 1
            LEFT JOIN (
                SELECT aa.liquidado, MIN(cc.nombre) AS cliente_nombre
                FROM liquidado_detalle aa
                INNER JOIN dus_encabezado bb ON SUBSTRING_INDEX(aa.dus, '-', 1) = bb.aduanadespacho
                INNER JOIN dus_exportador cc ON bb.instructivo = cc.instructivo
                WHERE aa.estado = 1 AND bb.estado > 0 AND cc.estado > 0
                GROUP BY aa.liquidado
            ) cli ON a.id = cli.liquidado
            WHERE a.estado = 1 
            AND a.tipo = 1";

    // Agregar filtros de rango de fechas si se proveen ambos parámetros
    if ($fechaInicio !== null && $fechaFin !== null) {
      $sql .= " AND d.fechaedt >= :fecha_inicio AND d.fechaedt <= :fecha_fin";
    }

    $sql .= " GROUP BY a.id, a.ot, a.factura, a.tipo, c.nombre
              ORDER BY a.id DESC;";

    $stmt = Conexion::conectar()->prepare($sql);

    // Vincular parámetros de fechas si corresponde
    if ($fechaInicio !== null && $fechaFin !== null) {
      $stmt->bindParam(":fecha_inicio", $fechaInicio, PDO::PARAM_STR);
      $stmt->bindParam(":fecha_fin", $fechaFin, PDO::PARAM_STR);
    }

    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }




  //LIQUIDADO SERVICIOS
  static public function cantidadliquidado($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT  count(a.id) as cantidad  
                                                      FROM  liquidado a 
                                                      WHERE a.estado =1 
                                                      AND a.id = :id
                                                      AND  a.tipo = 2
                                                      ");

    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene la lista de liquidaciones de tipo SERVICIOS filtrada por rango de fecha si se especifica.
   *
   * @param string $tabla Nombre de la tabla
   * @param string|null $fechaInicio Fecha de inicio para el filtro (YYYY-MM-DD)
   * @param string|null $fechaFin Fecha de fin para el filtro (YYYY-MM-DD)
   * @return array Registros de liquidaciones correspondientes
   */
  static public function indexliquidado2($tabla, $fechaInicio = null, $fechaFin = null)
  {
    // Consulta para obtener las liquidaciones de tipo SERVICIOS (tipo = 2)
    $sql = "SELECT a.id, a.ot, a.factura, a.tipo, 
                   MIN(cl.nombre) AS nombre, 
                   f.nombre AS nombrenave, 
                   MIN(g.fechaedt) AS fechaedt
            FROM liquidado a
            INNER JOIN ot e ON a.ot = e.id
            INNER JOIN naves f ON e.nave = f.id
            LEFT JOIN ot_puertoembarque g ON e.id = g.ot AND g.estado = 1
            LEFT JOIN (
                SELECT ld.liquidado, MIN(c.id_cliente) AS id_cliente
                FROM liquidado_detalle ld
                INNER JOIN solicitudesservicio c ON ld.item = c.id
                GROUP BY ld.liquidado
            ) det ON a.id = det.liquidado
            LEFT JOIN clientes cl ON det.id_cliente = cl.id
            WHERE a.tipo = 2
            AND a.estado = 1";

    // Agregar filtros de rango de fechas si se proveen ambos parámetros
    if ($fechaInicio !== null && $fechaFin !== null) {
      $sql .= " AND g.fechaedt >= :fecha_inicio AND g.fechaedt <= :fecha_fin";
    }

    $sql .= " GROUP BY a.id, a.ot, a.factura, a.tipo, f.nombre
              ORDER BY a.id DESC;";

    $stmt = Conexion::conectar()->prepare($sql);

    // Vincular parámetros de fechas si corresponde
    if ($fechaInicio !== null && $fechaFin !== null) {
      $stmt->bindParam(":fecha_inicio", $fechaInicio, PDO::PARAM_STR);
      $stmt->bindParam(":fecha_fin", $fechaFin, PDO::PARAM_STR);
    }

    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }



  static public function showid($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.tipocarga as tipofinal, d.nombre as broker 
                                                FROM controlembarque_cab a, declaracioncarga b, dus_encabezado c, broker d 
                                                WHERE a.id = :id 
                                                AND a.estado = 1 
                                                AND a.declarado = b.id 
                                                AND SUBSTRING_INDEX(a.dus, '-', 1) = c.aduanadespacho 
                                                AND c.broker = d.id;
                                              ");
    $stmt->bindParam(":id", $datos["liquidacion"], PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene la tarifa de honorarios base del agente aduanero para una DUS específica.
   * 
   * Realiza un cruce optimizado utilizando ANSI Joins e incorpora un filtro por cliente,
   * priorizando la tarifa específica de la empresa sobre la tarifa genérica global ("Todos" - ID 25).
   *
   * @param string $tabla Nombre de la tabla
   * @param array $datos Parámetros de consulta: ['dus' => string, 'tipocarga' => int]
   * @return array Conjunto de resultados con la tarifa de precio del agente y nave
   */
  static public function showhonorario($tabla, $datos)
  {
    // NODO A: Preparación de la consulta con Joins explícitos y filtros de negocio
    $stmt = Conexion::conectar()->prepare("SELECT c.precio, f.nombre as nave
                                                FROM dus_encabezado a
                                                -- Cruce explícito con agentes para validar despachador
                                                JOIN agentes b ON a.codigodespachador = b.codigoagente
                                                -- Relación con DUS y Orden de Trabajo (OT)
                                                JOIN dus d ON a.instructivo = d.id
                                                JOIN ot e ON d.ot = e.id
                                                -- Vínculo opcional con Nave para obtener su nombre descriptivo
                                                LEFT JOIN naves f ON e.nave = f.id
                                                -- Mapeo de vía de transporte según el tipo de viaje de la OT
                                                JOIN viatransporte g ON e.tipoviaje = g.codigo
                                                -- Cruce con el tarifario de agentes que coincida en agente, especie y transporte
                                                JOIN agentes_precio c ON c.agente = b.id 
                                                                     AND (c.tipoespecie = a.tipoespecie OR c.tipoespecie = 1) 
                                                                     AND c.viatransporte = g.id
                                                -- Relación con el exportador de la DUS y su cliente correspondiente
                                                JOIN dus_exportador h ON h.instructivo = a.instructivo AND h.estado = 1
                                                LEFT JOIN clientes i ON h.nombre = i.nombre
                                                -- Filtros principales e inyección de tarifa por defecto (ID 25)
                                                WHERE a.aduanadespacho = SUBSTRING_INDEX(:dus, '-', 1)
                                                AND c.tipoembarque = :tipocarga
                                                AND c.estado = 1
                                                AND (c.cliente = i.id OR c.cliente = 25)
                                                -- Priorización: Tarifa de cliente específico primero, de lo contrario la general
                                                ORDER BY (c.cliente = COALESCE(i.id, 0)) DESC, (c.tipoespecie = a.tipoespecie) DESC
                                                LIMIT 1");

    // NODO B: Vinculación de parámetros y ejecución
    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_STR);
    $stmt->bindParam(":tipocarga", $datos["tipocarga"], PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  static public function showhonorarioitem($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("SELECT  a.id, a.estado, a.precio as preciolista, a.item, b.nombre as nombrecategoria, a.moneda, 
                                              c.nombre as nombresubcategoria,
                                              (select COALESCE(sum(precio), 0) 
                                                            from clientes_cierrenegocio zz
                                                            where zz.item = a.id
                                                            and zz.cliente = f.id
                                                            and zz.estado = 1 ) as preciocliente
                                              FROM servicios_items a, servicios_categorias b, servicios_subcategorias c, dus_encabezado d, dus_exportador e, clientes f, puertos g
                                              WHERE  a.categoria = b.id
                                              AND g.codigo = :puerto
                                              AND g.id = a.puerto
                                              AND a.subcategoria = c.id
                                              AND a.estado = 1
                                              AND d.aduanadespacho  =  SUBSTRING_INDEX(:dus, '-', 1)
                                              AND d.instructivo = e.instructivo 
                                              AND f.rut = e.rutexportador ");


    $stmt->bindParam(":puerto", $datos["puerto"], PDO::PARAM_INT);
    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }




  static public function nuevoliquidado($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(ot,tipo,factura, dolar, total, usuario, estado) VALUES (:liquidacion,:tipo, :factura, :dolar, 0, :usuario,1)");

    $stmt->bindParam(":liquidacion", $datos["id"], PDO::PARAM_INT);
    $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_INT);
    $stmt->bindParam(":factura", $datos["factura"], PDO::PARAM_INT);
    $stmt->bindParam(":dolar", $datos["dolar"], PDO::PARAM_INT);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM liquidado order by id desc limit 1 ");
      $stmt2->execute();
      return $stmt2->fetchAll(PDO::FETCH_CLASS);
    } else {
      throw new Exception(json_encode($stmt->errorInfo()));
    }

    $stmt->closeCursor();
    $stmt = null;
    $stmt2->closeCursor();
    $stmt2 = null;
  }

  static public function nuevoliquidadodetalle($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(liquidado, item, dus, puertoembarque, referencia, especie, tarifa, cajas, pallets, usuario,honorario, estado) 
                                                          VALUES (:liquidado, :item, :dus, :puertoembarque, :referencia, :especie, :tarifa, :cajas, :pallets, :usuario,:honorario,1)");

    $stmt->bindParam(":liquidado", $datos["liquidado"], PDO::PARAM_INT);
    $stmt->bindParam(":item", $datos["item"], PDO::PARAM_INT);
    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_STR);
    $stmt->bindParam(":puertoembarque", $datos["puertoembarque"], PDO::PARAM_STR);
    $stmt->bindParam(":referencia", $datos["referencia"], PDO::PARAM_STR);
    $stmt->bindParam(":especie", $datos["especie"], PDO::PARAM_STR);
    $stmt->bindParam(":tarifa", $datos["tarifa"], PDO::PARAM_INT);
    $stmt->bindParam(":cajas", $datos["cajas"], PDO::PARAM_INT);
    $stmt->bindParam(":pallets", $datos["pallets"], PDO::PARAM_INT);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
    $stmt->bindParam(":honorario", $datos["honorario"], PDO::PARAM_INT);


    if ($stmt->execute()) {

      if ($datos["dus"] == "1") {

        //LIQUIDACION SERVICIOS
        $stmt2 = Conexion::conectar()->prepare("UPDATE solicitudesservicio  SET estado = 2 WHERE id = :id ");
        $stmt2->bindParam(":id", $datos["item"], PDO::PARAM_INT);
        $stmt2->execute();
        return $stmt2->fetchAll(PDO::FETCH_CLASS);
      } else {

        //LIQUIDACION HONORARIOS


        $stmt2 = Conexion::conectar()->prepare("UPDATE controlembarque_cab  SET estado = 2 WHERE id = :id ");
        $stmt2->bindParam(":id", $datos["item"], PDO::PARAM_INT);
        $stmt2->execute();
        return $stmt2->fetchAll(PDO::FETCH_CLASS);
      }
    } else {
      throw new Exception(json_encode($stmt->errorInfo()));
    }

    $stmt->closeCursor();
    $stmt = null;
    $stmt2->closeCursor();
    $stmt2 = null;
  }

  /**
   * Obtiene de manera consolidada en una sola transacción el detalle de los embarques,
   * incorporando dinámicamente las tarifas específicas del cliente o las generales por defecto,
   * eliminando las llamadas repetitivas desde el cliente JS.
   *
   * @param string $tabla Nombre de la tabla
   * @param array $datos Parámetros del filtro: ['liquidacion' => ID de la OT]
   * @return array Detalle consolidado de los embarques
   */
  static public function obtdetalleConsolidado($tabla, $datos)
  {
    $stmt = Conexion::conectar()->prepare("SELECT 
                a.id,
                a.dus,
                a.guia,
                a.contenedor,
                a.especie,
                a.cajas,
                a.pallets,
                a.estado,
                b.tipocarga,
                b.manifiesto,
                b.id AS declaracion,
                b.ot AS id_ot,
                n.nombre AS nombrenave,
                d.nombre AS broker,
                e.codigopuertoembarque51,
                e.glosapuertoembarque51,
                f.nombre AS nomcli,
                f.nombreexportador,
                f.rutexportador,
                f.referencia,
                -- Captura del Honorario del Agente de Aduana (Contenedor y Pallet por separado)
                COALESCE(
                    (SELECT ag_p.precio 
                     FROM agentes_precio ag_p
                     JOIN agentes ag ON ag_p.agente = ag.id 
                     JOIN viatransporte vt ON ag_p.viatransporte = vt.id
                     WHERE ag.codigoagente = c.codigodespachador 
                       AND (ag_p.tipoespecie = c.tipoespecie OR ag_p.tipoespecie = 1) 
                       AND vt.codigo = o.tipoviaje
                       AND ag_p.tipoembarque = 2 -- CONTENEDOR
                       AND ag_p.estado = 1
                       AND (ag_p.cliente = cli.id OR ag_p.cliente = 25)
                     ORDER BY (ag_p.cliente = COALESCE(cli.id, 0)) DESC, (ag_p.tipoespecie = c.tipoespecie) DESC
                     LIMIT 1), 0
                ) AS precio_agente_contenedor,
                COALESCE(
                    (SELECT ag_p.precio 
                     FROM agentes_precio ag_p
                     JOIN agentes ag ON ag_p.agente = ag.id 
                     JOIN viatransporte vt ON ag_p.viatransporte = vt.id
                     WHERE ag.codigoagente = c.codigodespachador 
                       AND (ag_p.tipoespecie = c.tipoespecie OR ag_p.tipoespecie = 1) 
                       AND vt.codigo = o.tipoviaje
                       AND ag_p.tipoembarque = 1 -- PALLET
                       AND ag_p.estado = 1
                       AND (ag_p.cliente = cli.id OR ag_p.cliente = 25)
                     ORDER BY (ag_p.cliente = COALESCE(cli.id, 0)) DESC, (ag_p.tipoespecie = c.tipoespecie) DESC
                     LIMIT 1), 0
                ) AS precio_agente_pallet,
                -- Captura de tarifas de servicios (Contenedor / Pallet) priorizando el Cierre de Negocio
                COALESCE(
                    (SELECT (CASE WHEN zz.precio > 0 THEN zz.precio ELSE si.precio END)
                     FROM servicios_items si
                     LEFT JOIN clientes_cierrenegocio zz ON zz.item = si.id AND zz.cliente = cli.id AND zz.estado = 1
                     WHERE si.puerto = p.id 
                       AND si.estado = 1 
                       AND si.item LIKE '%CONTENEDOR%'
                     LIMIT 1), 0
                ) AS tarifa_contenedor,
                COALESCE(
                    (SELECT (CASE WHEN zz.precio > 0 THEN zz.precio ELSE si.precio END)
                     FROM servicios_items si
                     LEFT JOIN clientes_cierrenegocio zz ON zz.item = si.id AND zz.cliente = cli.id AND zz.estado = 1
                     WHERE si.puerto = p.id 
                       AND si.estado = 1 
                       AND si.item LIKE '%PALLET%'
                     LIMIT 1), 0
                ) AS tarifa_pallet
            FROM declaracioncarga b
            STRAIGHT_JOIN controlembarque_cab a    ON a.declarado = b.id
            STRAIGHT_JOIN ot o                     ON b.ot = o.id
            STRAIGHT_JOIN dus_encabezado c         ON c.aduanadespacho = SUBSTRING_INDEX(a.dus, '-', 1)
            STRAIGHT_JOIN broker d                 ON c.broker = d.id
            STRAIGHT_JOIN dus_destino_y_transporte e ON e.instructivo = c.instructivo AND e.estado = 1
            STRAIGHT_JOIN dus_exportador f         ON f.instructivo = c.instructivo AND f.estado = 1
            LEFT JOIN clientes cli                  ON f.nombre = cli.nombre
            LEFT JOIN puertos p                     ON e.codigopuertoembarque51 = p.codigo
            LEFT JOIN naves n                       ON o.nave = n.id
            WHERE b.id = :id_ot
            ORDER BY a.id ASC");

    $stmt->bindParam(":id_ot", $datos["liquidacion"], PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);

    // [SECURE] Inyectar cálculos financieros oficiales para uso como DTO en Frontend
    foreach ($result as &$item) {
      $precio_agente_contenedor = floatval($item->precio_agente_contenedor);
      $precio_agente_pallet = floatval($item->precio_agente_pallet);
      $tarifa_contenedor = floatval($item->tarifa_contenedor);
      $tarifa_pallet = floatval($item->tarifa_pallet);

      // Detección centralizada de lógica de negocio (Excepciones Frusan/Puertos)
      $rut = isset($item->rutexportador) ? $item->rutexportador : "";
      $puerto = isset($item->codigopuertoembarque51) ? $item->codigopuertoembarque51 : "";

      $usarLogicaPallet = self::evaluarUsoLogicaPallet(
        $rut,
        $puerto,
        $item->tipocarga,
        $tarifa_contenedor,
        $tarifa_pallet,
        $precio_agente_contenedor,
        $item->pallets
      );

      if ($usarLogicaPallet) {
        $volumenCalculo = floatval($item->pallets);
        $tarifaBase = $tarifa_pallet;
        $precio_agente = $precio_agente_pallet; // FORZAR AGENTE A PALLET
      } else {
        $volumenCalculo = 1; // Por defecto es contenedor (1 unidad)
        $tarifaBase = $tarifa_contenedor;
        $precio_agente = $precio_agente_contenedor;
      }

      $ventaTotal = $tarifaBase * $volumenCalculo;
      $costoTotal = $precio_agente * $volumenCalculo;

      $item->tarifa_oficial = $tarifaBase;
      $item->costo_oficial = $costoTotal;
      $item->honorario_oficial = $ventaTotal - $costoTotal;
    }

    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene la tarifa, costo y volumen real de un ítem de Control de Embarque (OT)
   * Previniendo manipulaciones financieras desde el Frontend.
   *
   * @param int $id_item ID del registro en controlembarque_cab
   * @return object|false Detalle con precios y cantidades reales
   */
  static public function obtenerTarifaSeguraPorItem($id_item)
  {
    $stmt = Conexion::conectar()->prepare("SELECT 
                a.id,
                a.cajas,
                a.pallets,
                f.rutexportador,
                f.nombre AS nomcli,
                f.nombreexportador,
                b.tipocarga,
                e.codigopuertoembarque51,
                -- Captura del Honorario del Agente de Aduana (Contenedor y Pallet por separado)
                COALESCE(
                    (SELECT ag_p.precio 
                     FROM agentes_precio ag_p
                     JOIN agentes ag ON ag_p.agente = ag.id 
                     JOIN viatransporte vt ON ag_p.viatransporte = vt.id
                     WHERE ag.codigoagente = c.codigodespachador 
                       AND (ag_p.tipoespecie = c.tipoespecie OR ag_p.tipoespecie = 1) 
                       AND vt.codigo = o.tipoviaje
                       AND ag_p.tipoembarque = 2 -- CONTENEDOR
                       AND ag_p.estado = 1
                       AND (ag_p.cliente = cli.id OR ag_p.cliente = 25)
                     ORDER BY (ag_p.cliente = COALESCE(cli.id, 0)) DESC, (ag_p.tipoespecie = c.tipoespecie) DESC
                     LIMIT 1), 0
                ) AS precio_agente_contenedor,
                COALESCE(
                    (SELECT ag_p.precio 
                     FROM agentes_precio ag_p
                     JOIN agentes ag ON ag_p.agente = ag.id 
                     JOIN viatransporte vt ON ag_p.viatransporte = vt.id
                     WHERE ag.codigoagente = c.codigodespachador 
                       AND (ag_p.tipoespecie = c.tipoespecie OR ag_p.tipoespecie = 1) 
                       AND vt.codigo = o.tipoviaje
                       AND ag_p.tipoembarque = 1 -- PALLET
                       AND ag_p.estado = 1
                       AND (ag_p.cliente = cli.id OR ag_p.cliente = 25)
                     ORDER BY (ag_p.cliente = COALESCE(cli.id, 0)) DESC, (ag_p.tipoespecie = c.tipoespecie) DESC
                     LIMIT 1), 0
                ) AS precio_agente_pallet,
                -- Captura de tarifas de servicios (Contenedor / Pallet) priorizando el Cierre de Negocio
                COALESCE(
                    (SELECT (CASE WHEN zz.precio > 0 THEN zz.precio ELSE si.precio END)
                     FROM servicios_items si
                     LEFT JOIN clientes_cierrenegocio zz ON zz.item = si.id AND zz.cliente = cli.id AND zz.estado = 1
                     WHERE si.puerto = p.id 
                       AND si.estado = 1 
                       AND si.item LIKE '%CONTENEDOR%'
                     LIMIT 1), 0
                ) AS tarifa_contenedor,
                COALESCE(
                    (SELECT (CASE WHEN zz.precio > 0 THEN zz.precio ELSE si.precio END)
                     FROM servicios_items si
                     LEFT JOIN clientes_cierrenegocio zz ON zz.item = si.id AND zz.cliente = cli.id AND zz.estado = 1
                     WHERE si.puerto = p.id 
                       AND si.estado = 1 
                       AND si.item LIKE '%PALLET%'
                     LIMIT 1), 0
                ) AS tarifa_pallet
            FROM declaracioncarga b
            STRAIGHT_JOIN controlembarque_cab a    ON a.declarado = b.id
            STRAIGHT_JOIN ot o                     ON b.ot = o.id
            STRAIGHT_JOIN dus_encabezado c         ON c.aduanadespacho = SUBSTRING_INDEX(a.dus, '-', 1)
            STRAIGHT_JOIN broker d                 ON c.broker = d.id
            STRAIGHT_JOIN dus_destino_y_transporte e ON e.instructivo = c.instructivo AND e.estado = 1
            STRAIGHT_JOIN dus_exportador f         ON f.instructivo = c.instructivo AND f.estado = 1
            LEFT JOIN clientes cli                  ON f.nombre = cli.nombre
            LEFT JOIN puertos p                     ON e.codigopuertoembarque51 = p.codigo
            LEFT JOIN naves n                       ON o.nave = n.id
            WHERE a.id = :id_item
            LIMIT 1");

    $stmt->bindParam(":id_item", $id_item, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_OBJ);
    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }

  /**
   * Obtiene de manera consolidada en una sola transacción el detalle de las liquidaciones finalizadas,
   * incorporando los datos grabados históricamente y las tarifas correspondientes.
   *
   * @param string $tabla Nombre de la tabla
   * @param array $datos Parámetros del filtro: ['liquidacion' => ID de la liquidación]
   * @return array Detalle histórico consolidado
   */
  static public function obtliquidacionfinalConsolidado($tabla, $datos)
  {
    $stmt = Conexion::conectar()->prepare("SELECT 
                a.id,
                a.dus,
                a.guia,
                a.contenedor,
                a.especie,
                a.cajas,
                a.pallets,
                a.estado,
                b.tipocarga,
                b.manifiesto,
                b.id AS declaracion,
                d.nombre AS broker,
                e.codigopuertoembarque51,
                e.glosapuertoembarque51,
                f.nombre AS nomcli,
                f.nombreexportador,
                f.rutexportador,
                f.referencia,
                -- Campos guardados históricamente en la liquidación final
                j.tarifa AS tarifa_liquidado,
                j.cajas AS cajas_liquidado,
                j.pallets AS pallets_liquidado,
                -- Captura del Honorario del Agente de Aduana
                COALESCE(
                    (SELECT ag_p.precio 
                     FROM agentes_precio ag_p
                     JOIN agentes ag ON ag_p.agente = ag.id 
                     JOIN viatransporte vt ON ag_p.viatransporte = vt.id
                     WHERE ag.codigoagente = c.codigodespachador 
                       AND (ag_p.tipoespecie = c.tipoespecie OR ag_p.tipoespecie = 1) 
                       AND vt.codigo = (CASE WHEN f.rutexportador LIKE '86381300%' THEN 1 ELSE o.tipoviaje END)
                       AND ag_p.tipoembarque = (CASE WHEN f.rutexportador LIKE '86381300%' THEN 1 ELSE b.tipocarga END)
                       AND ag_p.estado = 1
                       AND (ag_p.cliente = cli.id OR ag_p.cliente = 25)
                     ORDER BY (ag_p.cliente = COALESCE(cli.id, 0)) DESC, (ag_p.tipoespecie = c.tipoespecie) DESC
                     LIMIT 1), 0
                ) AS precio_agente,
                -- Captura de tarifas de servicios (Contenedor / Pallet)
                COALESCE(
                    (SELECT (CASE WHEN zz.precio > 0 THEN zz.precio ELSE si.precio END)
                     FROM servicios_items si
                     LEFT JOIN clientes_cierrenegocio zz ON zz.item = si.id AND zz.cliente = cli.id AND zz.estado = 1
                     WHERE si.puerto = p.id 
                       AND si.estado = 1 
                       AND si.item LIKE '%CONTENEDOR%'
                     LIMIT 1), 0
                ) AS tarifa_contenedor,
                COALESCE(
                    (SELECT (CASE WHEN zz.precio > 0 THEN zz.precio ELSE si.precio END)
                     FROM servicios_items si
                     LEFT JOIN clientes_cierrenegocio zz ON zz.item = si.id AND zz.cliente = cli.id AND zz.estado = 1
                     WHERE si.puerto = p.id 
                       AND si.estado = 1 
                       AND si.item LIKE '%PALLET%'
                     LIMIT 1), 0
                ) AS tarifa_pallet
            FROM liquidado i
            STRAIGHT_JOIN liquidado_detalle j      ON i.id = j.liquidado
            STRAIGHT_JOIN controlembarque_cab a    ON j.item = a.id
            STRAIGHT_JOIN declaracioncarga b          ON a.declarado = b.id
            STRAIGHT_JOIN ot o                     ON b.ot = o.id
            STRAIGHT_JOIN dus_encabezado c         ON c.aduanadespacho = SUBSTRING_INDEX(a.dus, '-', 1)
            STRAIGHT_JOIN broker d                 ON c.broker = d.id
            STRAIGHT_JOIN dus_destino_y_transporte e ON e.instructivo = c.instructivo AND e.estado = 1
            STRAIGHT_JOIN dus_exportador f         ON f.instructivo = c.instructivo AND f.estado = 1
            LEFT JOIN clientes cli                  ON f.nombre = cli.nombre
            LEFT JOIN puertos p                     ON e.codigopuertoembarque51 = p.codigo
            WHERE i.id = :id
            ORDER BY a.id ASC");

    $stmt->bindParam(":id", $datos["liquidacion"], PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_CLASS);

    // [SECURE] Inyectar valores ya liquidados como oficiales para mantener el contrato DTO con el Frontend
    foreach ($result as &$item) {
      $item->tarifa_oficial = $item->tarifa_liquidado;
      // El costo_oficial se deduce matemáticamente: Costo = Tarifa (Venta) - Honorario (Margen)
      $item->costo_oficial = floatval($item->tarifa_liquidado) - floatval($item->honorario_liquidado);
      $item->honorario_oficial = $item->honorario_liquidado;

      // Pasamos también el precio_agente base por si el JS lo requiere,
      // Forzando la lógica si fuese Frusan o Puerto Especial para compatibilidad total visual.
      $rut = isset($item->rutexportador) ? $item->rutexportador : "";
      $puerto = isset($item->codigopuertoembarque51) ? $item->codigopuertoembarque51 : "";

      $tarifa_contenedor = floatval($item->tarifa_contenedor);
      $tarifa_pallet = floatval($item->tarifa_pallet);
      $precio_agente_contenedor = floatval($item->precio_agente_contenedor);
      $precio_agente_pallet = floatval($item->precio_agente_pallet);

      $usarLogicaPallet = self::evaluarUsoLogicaPallet(
        $rut,
        $puerto,
        $item->tipocarga,
        $tarifa_contenedor,
        $tarifa_pallet,
        $precio_agente_contenedor,
        $item->pallets
      );

      $item->precio_agente = $usarLogicaPallet ? $precio_agente_pallet : $precio_agente_contenedor;
    }

    $stmt->closeCursor();
    $stmt = null;
    return $result;
  }
}
