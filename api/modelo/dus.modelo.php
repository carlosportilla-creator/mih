<?php

require_once "conexion.php";

class ModeloDus
{

  static public function roleoUnico($datos)
  {
    $id = $datos["id"];
    $ot_destino = $datos["ot_destino"];

    $db = Conexion::conectar();

    try {
      // 0. Obtener datos ORIGEN antes del cambio (Agregado a.dus para evitar consulta redundante)
      $stmt = $db->prepare("SELECT a.ot as ot_origen, a.dus, c.nombre as nave_origen, d.manifiesto as manifiesto_origen, 
                                   e.nombre as cliente
                            FROM dus a
                            LEFT JOIN ot b ON b.id = a.ot
                            LEFT JOIN naves c ON c.id = b.nave
                            LEFT JOIN ot_puertoembarque d ON d.ot = b.id
                            LEFT JOIN dus_exportador e ON e.instructivo = a.id
                            WHERE a.id = :id
                            LIMIT 1");
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);
      $stmt->execute();
      $origen = $stmt->fetch(PDO::FETCH_ASSOC);
      $stmt->closeCursor();
      $stmt = null;

      // 1. Obtener datos de la nueva OT (DESTINO) - Aplicado INNER JOIN
      $stmt2 = $db->prepare("SELECT c.nombre as nave_destino, d.manifiesto as manifiesto_destino, d.puerto as puerto_destino 
                            FROM ot b
                            INNER JOIN naves c ON c.id = b.nave
                            INNER JOIN ot_puertoembarque d ON d.ot = b.id
                            WHERE b.id = :ot_destino
                            LIMIT 1");
      $stmt2->bindParam(":ot_destino", $ot_destino, PDO::PARAM_INT);
      $stmt2->execute();
      $nuevaOT = $stmt2->fetch(PDO::FETCH_ASSOC);
      $stmt2->closeCursor();
      $stmt2 = null;

      if (!$nuevaOT) {
        throw new Exception("La OT destino no existe o no tiene información de transporte (Nave/Manifiesto) configurada.");
      }

      // Validaciones del procedimiento traídas al modelo
      if (!$origen) {
        throw new Exception("El instructivo no existe o no está activo.");
      }

      if ($origen["ot_origen"] == $ot_destino) {
        throw new Exception("La OT destino no puede ser igual a la OT origen.");
      }

      // Extraer el Nro de DUS desde la consulta origen
      $nroDus = $origen['dus'] ?? null;

      $db->beginTransaction();

      // 3. Actualizar OT en tabla dus
      $stmt3 = $db->prepare("UPDATE dus SET ot = :ot_destino WHERE id = :id AND estado = 1");
      $stmt3->bindParam(":ot_destino", $ot_destino, PDO::PARAM_INT);
      $stmt3->bindParam(":id", $id, PDO::PARAM_INT);

      if (!$stmt3->execute()) {
        throw new Exception("Error al ejecutar la actualización en la tabla dus.");
      }
      $stmt3->closeCursor();
      $stmt3 = null;

      // 4. Actualizar tabla dus_documentos_de_transporte
      $stmtDoc = $db->prepare("UPDATE dus_documentos_de_transporte 
                                SET nombrenave = :nave, 
                                    rutanumerodenave = :manifiesto 
                                WHERE instructivo = :id AND estado = 1");
      $stmtDoc->bindParam(":nave", $nuevaOT["nave_destino"], PDO::PARAM_STR);
      $stmtDoc->bindParam(":manifiesto", $nuevaOT["manifiesto_destino"], PDO::PARAM_STR);
      $stmtDoc->bindParam(":id", $id, PDO::PARAM_INT);
      $stmtDoc->execute();
      $stmtDoc->closeCursor();
      $stmtDoc = null;

      // 4.5. Actualizar tabla dus_destino_y_transporte (Puerto de Embarque)
      $stmtDestino = $db->prepare("UPDATE dus_destino_y_transporte 
                                   SET codigopuertoembarque51 = :puerto 
                                   WHERE instructivo = :id AND estado = 1");
      $stmtDestino->bindParam(":puerto", $nuevaOT["puerto_destino"], PDO::PARAM_INT);
      $stmtDestino->bindParam(":id", $id, PDO::PARAM_INT);
      $stmtDestino->execute();
      $stmtDestino->closeCursor();
      $stmtDestino = null;

      // 5. Actualizar tabla controlembarque_cab (si aplica)
      if (!empty($nroDus)) {
        $stmtCE = $db->prepare("UPDATE controlembarque_cab 
                                 SET motonave = :nave 
                                 WHERE dus = :dus AND estado = 1");
        $stmtCE->bindParam(":nave", $nuevaOT["nave_destino"], PDO::PARAM_STR);
        $stmtCE->bindParam(":dus", $nroDus, PDO::PARAM_STR);
        $stmtCE->execute();
        $stmtCE->closeCursor();
        $stmtCE = null;
      }

      // 6. Actualizar tabla solicitudesdepago
      $stmtSP = $db->prepare("UPDATE solicitudesdepago 
                               SET ot = :ot_destino, 
                                   motonave = :nave 
                               WHERE instructivo = :id AND estado != 0");
      $stmtSP->bindParam(":ot_destino", $ot_destino, PDO::PARAM_INT);
      $stmtSP->bindParam(":nave", $nuevaOT["nave_destino"], PDO::PARAM_STR);
      $stmtSP->bindParam(":id", $id, PDO::PARAM_INT);
      $stmtSP->execute();
      $stmtSP->closeCursor();
      $stmtSP = null;

      $db->commit();

      return array(
        "resultado" => "ok",
        "origen" => $origen,
        "destino" => array_merge($nuevaOT, ["ot_destino" => $ot_destino])
      );
    } catch (\Throwable $e) {
      if ($db->inTransaction()) {
        $db->rollBack();
      }
      return "Error al realizar el roleo: " . $e->getMessage();
    }
  }

  /**
   * Registra una operación aduanera en la tabla de logs correspondiente.
   * Utiliza la función lastInsertId para evitar problemas de concurrencia y fugas de memoria.
   *
   * @param string $tabla Nombre de la tabla de destino (ej. log_aduana)
   * @param int $instructivo ID del instructivo de embarque asociado
   * @param string $aduana Código o nombre de la aduana
   * @param string $tipo Tipo de mensaje o archivo (XML, etc)
   * @param string $xml Contenido XML o payload registrado
   * @return array|void Arreglo de objetos simulando FETCH_CLASS con el ID insertado, o salida JSON en caso de error
   */
  static public function registroaduana($tabla, $instructivo, $aduana, $tipo, $xml)
  {
    $db = Conexion::conectar();

    // 1. Preparar la inserción de los datos en el log de aduanas
    $stmt = $db->prepare("INSERT INTO $tabla(instructivo, tipo, aduana, xml, usuario, estado) 
                          VALUES (:instructivo, :tipo, :aduana, :xml, 0, 1)");

    $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);
    $stmt->bindParam(":tipo", $tipo, PDO::PARAM_STR);
    $stmt->bindParam(":aduana", $aduana, PDO::PARAM_STR);
    $stmt->bindParam(":xml", $xml, PDO::PARAM_STR);

    // 2. Ejecutar la inserción y capturar el ID de forma segura
    if ($stmt->execute()) {
      // Uso de lastInsertId() para garantizar integridad en inserciones concurrentes (Race Conditions)
      $idGenerado = $db->lastInsertId();

      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      // 3. Empaquetar el ID en un objeto stdClass para mantener la retrocompatibilidad estricta
      $obj = new stdClass();
      $obj->id = $idGenerado;

      return array($obj);
    } else {
      // 4. Capturar el error y limpiar la memoria
      $error3 = $stmt->errorInfo();

      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      // NOTA: MVC Anti-patrón. El modelo no debería imprimir JSON directamente, 
      // pero se mantiene por estricta retrocompatibilidad con el controlador legacy.
      $json = array(
        "status" => 404,
        "detalle" => $error3
      );

      echo json_encode($json, true);
      return;
    }
  }


  /**
   * Obtiene la lista de DUS en estado de ser legalizados (status 1 o 2).
   * Filtra registros de los últimos 6 meses que no posean fecha de legalización (fechaleg IS NULL).
   * 
   * @param string $tabla Parámetro obsoleto (código muerto), mantenido por retrocompatibilidad con el controlador.
   * @return array Arreglo de objetos (FETCH_CLASS) con la información de despacho, o array vacío si falla.
   */
  static public function showlegalizacion($tabla)
  {
    // 1. Instanciar y proteger la conexión a base de datos en una variable
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta. Se mantiene DISTINCT para aplanar posibles relaciones 1:N en las tablas secundarias.
      $stmt = $db->prepare("SELECT DISTINCT a.id,
                                  b.fechaleg,  
                                  b.numerointernodedespacho,
                                  b.aduanadespacho,
                                  b.aduanadv,
                                  b.codigodespachador,
                                  b.aduanafecha,
                                  COALESCE(b.prorroga_activa, 0) as prorroga_activa,
                                  b.fechaprorroga,
                                  a.fecha,
                                  a.fechamodificacion,
                                  a.status,
                                  c.nombre as nombre
                            FROM dus AS a
                            INNER JOIN dus_encabezado AS b ON a.id = b.instructivo
                            LEFT JOIN dus_exportador AS c ON a.id = c.instructivo
                            INNER JOIN ot_puertoembarque AS d ON a.ot = d.ot
                            INNER JOIN dus_destino_y_transporte AS e ON a.id = e.instructivo
                            INNER JOIN dus_documentos_de_transporte AS f ON a.id = f.instructivo
                            WHERE a.estado IN (1, 2) 
                              AND d.estado = 1 
                              AND e.estado = 1 
                              AND f.estado = 1
                              AND b.fechaleg IS NULL
                              AND a.fecha >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                            ORDER BY a.id DESC");

      // 3. Ejecutar y volcar los resultados en arreglo de objetos
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

      // 4. Liberar memoria rigurosamente (Regla MVC)
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Manejo seguro de errores. Si la BD falla, se retorna arreglo vacío para evitar Fatals en foreach del Frontend
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showlegalizacion - " . $e->getMessage());
      return [];
    }
  }

  /*=============================================
	Mostrar solo
	=============================================*/

  /**
   * Obtiene un registro único activo desde una tabla específica filtrando por el ID de DUS.
   * IMPORTANTE: En tablas legacy, la columna `dus` normalmente se refiere a `instructivo`,
   * revisar modelo relacional ante dudas.
   *
   * @param string $tabla Nombre de la tabla a consultar
   * @param int|string $id Identificador del DUS
   * @return object|bool Registro en formato objeto (FETCH_OBJ) o false en caso de error/no encontrar resultados
   */
  static public function show($tabla, $id)
  {
    // 1. Proteger la conexión en una variable dedicada
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT * FROM $tabla WHERE dus = :id AND estado = 1");
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);

      // 3. Ejecutar y retornar como objeto
      $stmt->execute();
      $resultado = $stmt->fetch(PDO::FETCH_OBJ);

      // 4. Liberar memoria rigurosamente
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Prevención de errores fatales en caso de fallo de BD o tabla inexistente
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::show (Tabla: $tabla) - " . $e->getMessage());
      return false;
    }
  }

  /**
   * Recupera un registro único de la tabla especificada filtrado por ID técnico (id).
   * 
   * @param string $tabla Nombre de la tabla (ej: 'dus')
   * @param int $id ID técnico del registro
   * @return object|bool Objeto con los datos del registro o false si no se encuentra/falla
   */
  static public function showDus($tabla, $id)
  {
    // 1. Instanciar y proteger la conexión a base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT * FROM $tabla WHERE id = :id AND estado = 1");
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);

      // 3. Ejecutar y retornar como objeto
      $stmt->execute();
      $resultado = $stmt->fetch(PDO::FETCH_OBJ);

      // 4. Liberar memoria rigurosamente
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Manejo de excepciones para evitar caídas
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showDus (Tabla: $tabla) - " . $e->getMessage());
      return false;
    }
  }

  /**
   * Obtiene los correos electrónicos y tipos de aviso configurados para un cliente (RUT).
   * 
   * @param string $tabla Parámetro obsoleto (código muerto). Mantenido por retrocompatibilidad.
   * @param string $rut RUT del cliente a consultar
   * @return array Arreglo de objetos con 'correo' y 'aviso', o arreglo vacío si falla
   */
  static public function showCorreo($tabla, $rut)
  {
    // 1. Instanciar y proteger la conexión a base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT b.correo, b.aviso
                            FROM clientes a
                            INNER JOIN clientes_avisos b ON a.id = b.cliente
                            WHERE a.rut = :rut
                            AND b.estado = 1;");

      $stmt->bindParam(":rut", $rut, PDO::PARAM_STR);

      // 3. Ejecutar y retornar como arreglo de objetos
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_OBJ);

      // 4. Liberar memoria rigurosamente
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Manejo de excepciones para evitar caídas
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showCorreo (Tabla: $tabla) - " . $e->getMessage());
      return []; // Se retorna array vacío para no quebrar iteraciones foreach en el frontend
    }
  }

  /**
   * Obtiene la información base de la tabla maestra 'dus' por su ID.
   * 
   * @param int $id Identificador principal del DUS
   * @return array|bool Arreglo asociativo con los datos del DUS o false si no existe/ocurre un error
   */
  static public function showDusBase($id)
  {
    // 1. Instanciar y proteger la conexión a base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT * FROM dus WHERE id = :id");
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);

      // 3. Ejecutar y obtener el resultado como arreglo asociativo
      $stmt->execute();
      $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

      // 4. Liberar memoria rigurosamente
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Manejo seguro de excepciones
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showDusBase (ID: $id) - " . $e->getMessage());
      return false;
    }
  }

  /**
   * Muestra un registro de una tabla secundaria asociado a un instructivo (DUS),
   * trayendo además la OT y el status del DUS principal.
   * 
   * @param string $tabla Nombre de la tabla secundaria
   * @param int $instructivo ID del instructivo maestro
   * @return object|bool Objeto con la información unida, o false si no existe/ocurre error
   */
  static public function showIns($tabla, $instructivo)
  {
    // 1. Instanciar y proteger la conexión a base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT a.*, b.ot AS ot, b.status AS status 
                            FROM $tabla a 
                            INNER JOIN dus b ON a.instructivo = b.id 
                            WHERE a.instructivo = :instructivo AND a.estado > 0");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);

      // 3. Ejecutar y obtener el resultado
      $stmt->execute();
      $resultado = $stmt->fetch(PDO::FETCH_OBJ);

      // 4. Liberar memoria rigurosamente
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Manejo seguro de excepciones
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showIns (Tabla: $tabla) - " . $e->getMessage());
      return false;
    }
  }

  /**
   * Obtiene la lista de observaciones/comentarios asociados a un instructivo,
   * incluyendo el nombre del usuario que realizó la observación.
   * 
   * @param string $tabla Nombre de la tabla de observaciones (ej. 'dus_observaciones')
   * @param int $instructivo ID del instructivo maestro
   * @return array Arreglo de objetos (FETCH_CLASS) con las observaciones, o array vacío si falla
   */
  static public function showobservaciones($tabla, $instructivo)
  {
    // 1. Instanciar y proteger la conexión a base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT a.id, a.fecha, a.comentario, b.nombre
                            FROM $tabla a
                            INNER JOIN usuarios b ON a.usuario = b.id
                            WHERE a.instructivo = :instructivo
                            AND a.estado > 0");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);

      // 3. Ejecutar y volcar los resultados
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

      // 4. Liberar memoria rigurosamente
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Manejo de excepciones para evitar caídas
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showobservaciones (Tabla: $tabla) - " . $e->getMessage());
      return []; // Se retorna array vacío para iteraciones seguras en el frontend
    }
  }


  /**
   * Obtiene la nave y el manifiesto asociados a un instructivo (DUS),
   * realizando cruces con las tablas de órdenes de transporte (OT).
   * 
   * @param string $tabla Parámetro obsoleto (código muerto).
   * @param int $instructivo ID del DUS / Instructivo maestro.
   * @return object|bool Objeto con nombrenave y manifiesto, o false si falla/no existe.
   */
  static public function showInsDoc($tabla, $instructivo)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT c.nombre AS nombrenave, d.manifiesto
                            FROM dus a
                            INNER JOIN ot b ON a.ot = b.id
                            INNER JOIN naves c ON b.nave = c.id
                            INNER JOIN ot_puertoembarque d ON b.id = d.ot
                            WHERE a.id = :instructivo");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);

      // 3. Ejecutar y volcar
      $stmt->execute();
      $resultado = $stmt->fetch(PDO::FETCH_OBJ);

      // 4. Liberar memoria rigurosamente
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Manejo seguro de excepciones
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showInsDoc - " . $e->getMessage());
      return false;
    }
  }


  /**
   * Obtiene los detalles/observaciones asociados a un instructivo, 
   * anexando la OT del DUS principal.
   * 
   * @param string $tabla Tabla secundaria a consultar.
   * @param int $instructivo ID del DUS maestro.
   * @return array Arreglo de objetos (FETCH_OBJ), o arreglo vacío si falla.
   */
  static public function showInsDetobs($tabla, $instructivo)
  {
    // 1. Instanciar y proteger conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT a.*, b.ot AS ot 
                            FROM $tabla a 
                            INNER JOIN dus b ON a.instructivo = b.id 
                            WHERE a.instructivo = :instructivo AND a.estado > 0");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);

      // 3. Ejecutar y volcar
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_OBJ);

      // 4. Liberar memoria
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Manejo de excepciones retornando array vacío para evitar foreach rotos
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showInsDetobs (Tabla: $tabla) - " . $e->getMessage());
      return [];
    }
  }



  /**
   * Obtiene la información del agente despachador y asigna el primer código de despacho disponible.
   * 
   * @param string $tabla Parámetro obsoleto (código muerto). Mantenido por retrocompatibilidad de la API.
   * @param int $codigo El ID del instructivo (nótese que el parámetro se llama $codigo pero representa al instructivo).
   * @return object|bool Objeto con datos del agente y número de despacho, o false si no encuentra datos / ocurre un error.
   */
  static public function showcodigodespachador($tabla, $codigo)
  {
    // 1. Instanciar y almacenar la conexión en una variable para evitar desconexiones prematuras
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta estructurada para extraer credenciales y códigos de despacho asignados al instructivo
      $stmt = $db->prepare("SELECT a.instructivo, a.codigodespachador, b.razonsocial, b.user, b.pass, c.id, d.id as idnumero, d.numero, d.estado
                            FROM dus_encabezado a
                            INNER JOIN agentes b ON a.codigodespachador = b.codigoagente
                            INNER JOIN agentes_codigosdespacho c ON b.id = c.agente
                            INNER JOIN agentes_codigosdespacho_detalle d ON c.id = d.codigocarga
                            WHERE a.instructivo = :instructivo
                            AND d.numero = a.numerointernodedespacho 
                            ORDER BY d.id DESC LIMIT 1");

      $stmt->bindParam(":instructivo", $codigo, PDO::PARAM_INT);

      // 3. Ejecutar y retornar como objeto
      $stmt->execute();
      $resultado = $stmt->fetch(PDO::FETCH_OBJ);

      // 4. Liberar memoria explícitamente y sanear el pool de PDO
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Manejo de excepciones para evitar caídas fatales (White Screen of Death)
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showcodigodespachador - " . $e->getMessage());
      return false; // Retorna false conforme a lo esperado por fetch() cuando falla
    }
  }

  /**
   * Consulta el detalle de códigos de despacho buscando uno específico asociado a un instructivo en estado = 2.
   * 
   * @param string $tabla Parámetro obsoleto (código muerto).
   * @param int $codigo ID del instructivo.
   * @return object|bool Objeto con los datos del código, o false si falla/no existe.
   */
  static public function showcodigo($tabla, $codigo)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT *
                            FROM agentes_codigosdespacho_detalle a
                            WHERE a.instructivo = :instructivo
                            AND a.estado = 2;");

      $stmt->bindParam(":instructivo", $codigo, PDO::PARAM_INT);

      // 3. Ejecutar y volcar
      $stmt->execute();
      $resultado = $stmt->fetch(PDO::FETCH_OBJ);

      // 4. Liberar memoria rigurosamente
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Manejo seguro de excepciones
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showcodigo - " . $e->getMessage());
      return false;
    }
  }

  /**
   * Actualiza el estado y la asociación de un código de despacho a un instructivo.
   * 
   * @param string $tabla Nombre de la tabla a actualizar.
   * @param int $id El número (numero) del código de despacho.
   * @param int $instructivo El ID del instructivo a vincular.
   * @param int $estado El nuevo estado (ej. 2 para asignado).
   * @return string|void Retorna "ok" en éxito. Imprime JSON (retrocompatibilidad) y finaliza en error.
   */
  static public function actcodigodespachado($tabla, $id, $instructivo, $estado)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar actualización previniendo contaminación cruzada
      $stmt = $db->prepare("UPDATE $tabla d
                            INNER JOIN agentes_codigosdespacho c ON c.id = d.codigocarga
                            INNER JOIN agentes b ON b.id = c.agente
                            INNER JOIN dus_encabezado a ON a.codigodespachador = b.codigoagente
                            SET d.estado = :estado, d.instructivo = :instructivo1
                            WHERE d.numero = :id
                            AND a.instructivo = :instructivo2");
      $stmt->bindParam(":estado", $estado, PDO::PARAM_INT);
      $stmt->bindParam(":instructivo1", $instructivo, PDO::PARAM_INT);
      $stmt->bindParam(":instructivo2", $instructivo, PDO::PARAM_INT);
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);

      // 3. Ejecutar bloque de validación
      if ($stmt->execute()) {
        $stmt->closeCursor();
        $stmt = null;
        $db = null;
        return "ok";
      } else {
        // CORRECCIÓN CRÍTICA: Cambiado $stmt->execute() por $stmt->errorInfo() para evitar doble ejecución
        $error3 = $stmt->errorInfo();

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        $json = array(
          "status" => 404,
          "detalle" => $error3
        );

        echo json_encode($json, true);
        return;
      }
    } catch (\Throwable $e) {
      // 4. Manejo de excepciones para evitar caídas
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::actcodigodespachado (Tabla: $tabla) - " . $e->getMessage());

      $json = array(
        "status" => 500,
        "detalle" => ["Excepción en base de datos", $e->getMessage()]
      );
      echo json_encode($json, true);
      return;
    }
  }

  /**
   * Obtiene un registro único de una tabla relacionada al DUS usando el ID del instructivo.
   * Realiza un JOIN con la tabla 'dus' para asegurar la integridad y obtener la OT.
   * 
   * @param string $tabla Tabla relacionada (ej: 'dus_exportador', 'dus_encabezado')
   * @param int $instructivo ID del instructivo (interno)
   * @return object|bool Objeto con los datos del registro o false en caso de error/no existir
   */
  static public function showInsT($tabla, $instructivo)
  {
    $db = Conexion::conectar();

    try {
      $stmt = $db->prepare("SELECT a.*, b.ot 
                            FROM $tabla a 
                            INNER JOIN dus b ON a.instructivo = b.id 
                            WHERE a.instructivo = :instructivo AND a.estado >= 1");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);

      $stmt->execute();
      $resultado = $stmt->fetch(PDO::FETCH_OBJ);

      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showInsT (Tabla: $tabla) - " . $e->getMessage());
      return false;
    }
  }
  /**
   * Obtiene un registro único de antecedentes financieros (dus_antecedentes_financieros),
   * anexando la orden de transporte (OT) y el Valor FOB Total.
   * 
   * @param string $tabla Parámetro obsoleto (código muerto).
   * @param int $instructivo ID del instructivo (interno)
   * @return object|bool Objeto con antecedentes financieros y fob total, o false si no existe/falla
   */
  static public function showInsTAF($tabla, $instructivo)
  {
    $db = Conexion::conectar();

    try {
      $stmt = $db->prepare("SELECT a.*, b.ot, c.valorfobtotal AS valft
                            FROM dus_antecedentes_financieros a
                            INNER JOIN dus b ON a.instructivo = b.id
                            INNER JOIN dus_totales c ON a.instructivo = c.instructivo
                            WHERE a.instructivo = :instructivo
                            AND a.estado >= 1
                            AND c.estado = 1");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);

      $stmt->execute();
      $resultado = $stmt->fetch(PDO::FETCH_OBJ);

      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showInsTAF - " . $e->getMessage());
      return false;
    }
  }

  /**
   * Obtiene colección de registros activos asociados a un instructivo.
   * 
   * @param string $tabla Tabla a consultar
   * @param int $instructivo ID del instructivo
   * @return array Arreglo de registros (FETCH_OBJ)
   */
  static public function showsIns($tabla, $instructivo)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta
      if ($tabla === 'dus_contenedores') {
        $stmt = $db->prepare("SELECT a.*, b.ot,
                                     (SELECT GROUP_CONCAT(DISTINCT c.guia SEPARATOR ', ')
                                      FROM controlembarque_cab c
                                      WHERE c.declarado = a.instructivo
                                      AND REPLACE(REPLACE(UPPER(c.contenedor), ' ', ''), '-', '') = REPLACE(REPLACE(UPPER(a.sigla), ' ', ''), '-', '')) as nroguia
                              FROM $tabla a 
                              INNER JOIN dus b ON a.instructivo = b.id 
                              WHERE a.instructivo = :instructivo AND a.estado = 1");
      } else {
        $stmt = $db->prepare("SELECT a.*, b.ot 
                              FROM $tabla a 
                              INNER JOIN dus b ON a.instructivo = b.id 
                              WHERE a.instructivo = :instructivo AND a.estado = 1");
      }

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);

      // 3. Ejecutar y retornar resultados
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_OBJ);

      // 4. Liberar recursos y sanear memoria
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Capturar error silenciosamente retornando array vacío
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showsIns (Tabla: $tabla) - " . $e->getMessage());
      return [];
    }
  }

  /**
   * Obtiene colección de registros ordenados por secuencia.
   * 
   * @param string $tabla Tabla a consultar
   * @param int $instructivo ID del instructivo
   * @return array Arreglo de registros (FETCH_OBJ)
   */
  static public function showsInsVB($tabla, $instructivo)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta con orden explícito
      $stmt = $db->prepare("SELECT a.*, b.ot 
                            FROM $tabla a 
                            INNER JOIN dus b ON a.instructivo = b.id
                            WHERE a.instructivo = :instructivo 
                            AND a.estado = 1
                            ORDER BY a.secuencia");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);

      // 3. Ejecutar y retornar resultados
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_OBJ);

      // 4. Liberar recursos de PDO
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Capturar error silenciosamente retornando array vacío
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showsInsVB (Tabla: $tabla) - " . $e->getMessage());
      return [];
    }
  }

  /**
   * Obtiene los ítems de un instructivo, cruzando con la tabla maestra DUS
   * y la tabla de unidades de medida para extraer el nombre y descripción de la UDM.
   * 
   * @param string $tabla Tabla de ítems (ej. 'dus_items')
   * @param int $instructivo ID del instructivo maestro
   * @return array Arreglo de objetos (FETCH_OBJ) con los ítems, o vacío en caso de error
   */
  static public function showsInsItem($tabla, $instructivo)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT a.*, b.ot, c.nombre AS nombreudm, c.descripcion AS descripcionudm 
                            FROM $tabla a
                            INNER JOIN dus b ON a.instructivo = b.id
                            INNER JOIN unidadmedida c ON a.codigoaranceludm = c.codigo
                            WHERE a.instructivo = :instructivo 
                            AND a.estado = 1
                            AND c.estado = 1");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);

      // 3. Ejecutar y volcar
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_OBJ);

      // 4. Liberar memoria rigurosamente
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Manejo de excepciones para evitar caídas
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showsInsItem (Tabla: $tabla) - " . $e->getMessage());
      return [];
    }
  }
  /**
   * Obtiene colección de registros activos relacionados a un ID de DUS.
   * 
   * @param string $tabla Tabla a consultar
   * @param int $id ID del DUS
   * @return array Colección de objetos (FETCH_CLASS)
   */
  static public function shows($tabla, $id)
  {
    // 1. Instanciar y proteger la conexión a base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT * FROM $tabla WHERE dus = :id AND estado = 1");
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);

      // 3. Ejecutar y retornar resultados
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

      // 4. Liberar recursos y sanear memoria
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Capturar error silenciosamente retornando array vacío
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::shows (Tabla: $tabla) - " . $e->getMessage());
      return [];
    }
  }



  /**
   * Obtiene colección de DUS y sus datos de aduana cruzados por ID de orden de transporte.
   * 
   * @param string $tabla Parámetro obsoleto
   * @param int $id ID de la Orden de Transporte (OT)
   * @return array Arreglo de objetos (FETCH_CLASS)
   */
  static public function showtdus3($tabla, $id)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta con sus respectivos JOINs a tablas secundarias
      $stmt = $db->prepare("SELECT a.id,
                                   b.numerointernodedespacho,
                                   b.aduanadespacho,
                                   b.aduanadv,
                                   a.fecha,
                                   a.fechamodificacion,
                                   c.nombreexportador AS nombre
                            FROM dus AS a
                            LEFT JOIN dus_encabezado AS b ON a.id = b.instructivo
                            LEFT JOIN dus_exportador AS c ON a.id = c.instructivo
                            LEFT JOIN ot AS d ON a.ot = d.id
                            LEFT JOIN ot_puertoembarque AS e ON d.id = e.ot
                            WHERE e.ot = :id
                            AND e.estado = 1
                            AND (a.estado = 1 OR a.estado = 2)");

      $stmt->bindParam(":id", $id, PDO::PARAM_INT);

      // 3. Ejecutar y retornar resultados
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

      // 4. Liberar recursos de PDO
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Capturar error silenciosamente retornando array vacío
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showtdus3 (OT: $id) - " . $e->getMessage());
      return [];
    }
  }

  /**
   * Obtiene colección de DUS y datos de embarque cruzados por manifiesto.
   * 
   * @param string $tabla Parámetro obsoleto
   * @param int|string $id Número o ID del manifiesto
   * @return array Arreglo de objetos (FETCH_CLASS)
   */
  static public function dusmanifiesto($tabla, $id)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta con JOINs para extraer puerto y nave
      $stmt = $db->prepare("SELECT a.id,
                                   MAX(b.numerointernodedespacho) AS numerointernodedespacho,
                                   MAX(b.aduanadespacho) AS aduanadespacho,
                                   MAX(b.aduanadv) AS aduanadv,
                                   a.fecha,
                                   a.fechamodificacion,
                                   MAX(e.glosapuertoembarque51) AS puerto,
                                   GROUP_CONCAT(DISTINCT f.nombrenave SEPARATOR ' / ') AS nombrenave,
                                   a.status,
                                   MAX(c.nombre) AS nombre
                            FROM dus AS a
                            LEFT JOIN dus_encabezado AS b ON a.id = b.instructivo
                            LEFT JOIN dus_exportador AS c ON a.id = c.instructivo
                            LEFT JOIN dus_destino_y_transporte AS e ON a.id = e.instructivo
                            LEFT JOIN ot_puertoembarque AS d ON a.ot = d.ot AND e.codigopuertoembarque51 = d.puerto
                            LEFT JOIN dus_documentos_de_transporte AS f ON a.id = f.instructivo
                            WHERE d.manifiesto = :id 
                            AND (a.estado = 1 OR a.estado = 2) 
                            AND d.estado = 1 
                            AND e.estado = 1 
                            AND f.estado = 1
                            GROUP BY a.id");

      $stmt->bindParam(":id", $id, PDO::PARAM_INT);

      // 3. Ejecutar y retornar resultados
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

      // 4. Liberar recursos de PDO
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Capturar error silenciosamente retornando array vacío
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::dusmanifiesto (Manifiesto: $id) - " . $e->getMessage());
      return [];
    }
  }


  /**
   * Obtiene colección de ítems activos asociados a un instructivo.
   * 
   * @param string $tabla Tabla a consultar (ej. 'dus_items')
   * @param int $id Parámetro obsoleto (no se usa en la consulta)
   * @param int $instructivo ID del instructivo
   * @return array Arreglo de objetos (FETCH_CLASS)
   */
  static public function showsitem($tabla, $id, $instructivo)
  {
    // 1. Instanciar y proteger la conexión a base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT * FROM $tabla WHERE instructivo = :instructivo AND estado = 1");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);

      // 3. Ejecutar y retornar resultados
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

      // 4. Liberar recursos y sanear memoria
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Capturar error silenciosamente retornando array vacío
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showsitem (Tabla: $tabla) - " . $e->getMessage());
      return [];
    }
  }
  /**
   * Obtiene colección de observaciones activas asociadas a un ítem específico (variedad).
   * 
   * @param string $tabla Tabla a consultar
   * @param string $variedad Código de la variedad / ítem
   * @param int $instructivo ID del instructivo
   * @return array Arreglo de objetos (FETCH_CLASS)
   */
  static public function showsitemobs($tabla, $variedad, $instructivo)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT * FROM $tabla WHERE instructivo = :instructivo AND variedad = :variedad AND estado = 1");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);
      $stmt->bindParam(":variedad", $variedad, PDO::PARAM_STR);

      // 3. Ejecutar y retornar resultados
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

      // 4. Liberar recursos de PDO
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Capturar error silenciosamente retornando array vacío
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showsitemobs (Tabla: $tabla) - " . $e->getMessage());
      return [];
    }
  }

  /**
   * Obtiene colección de observaciones particionadas y agrupadas lógicamente.
   * 
   * @param string $tabla Parámetro obsoleto (usa dus_item_Observaciones directo)
   * @param string $variedad Código de la variedad / ítem
   * @param int $instructivo ID del instructivo
   * @return array Arreglo de objetos (FETCH_CLASS)
   */
  static public function showsitemobs2($tabla, $variedad, $instructivo)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta con funciones de ventana (ROW_NUMBER)
      $stmt = $db->prepare("SELECT id, variedad, codigoobservacion, valorobservacion, glosaobservacion, 
                                   ROW_NUMBER() OVER (PARTITION BY codigoobservacion ORDER BY id ASC) AS numero_grupo 
                            FROM dus_item_Observaciones 
                            WHERE instructivo = :instructivo
                            AND variedad = :variedad 
                            AND estado = 1 
                            ORDER BY numero_grupo ASC, id ASC");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);
      $stmt->bindParam(":variedad", $variedad, PDO::PARAM_STR);

      // 3. Ejecutar y retornar resultados
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

      // 4. Liberar recursos de PDO
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Capturar error silenciosamente retornando array vacío
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showsitemobs2 - " . $e->getMessage());
      return [];
    }
  }
  /**
   * Obtiene colección de observaciones asociadas a un ID de ítem específico.
   * 
   * @param string $tabla Tabla a consultar
   * @param string|int $iditem ID interno del ítem
   * @param int $instructivo ID del instructivo
   * @return array Arreglo de objetos (FETCH_CLASS)
   */
  static public function showsitemobs3($tabla, $iditem, $instructivo)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT * FROM $tabla 
                            WHERE instructivo = :instructivo 
                            AND iditem = :iditem 
                            AND estado = 1");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);
      $stmt->bindParam(":iditem", $iditem, PDO::PARAM_STR);

      // 3. Ejecutar y retornar resultados
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

      // 4. Liberar recursos de PDO
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Capturar error silenciosamente retornando array vacío
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showsitemobs3 (Tabla: $tabla) - " . $e->getMessage());
      return [];
    }
  }
  /**
   * Obtiene un registro único de una tabla relacionada a un instructivo.
   * 
   * @param string $tabla Tabla a consultar
   * @param int $id Parámetro obsoleto (no se usa)
   * @param int $instructivo ID del instructivo
   * @return object|bool Objeto (FETCH_OBJ) o false en caso de error
   */
  static public function showlista($tabla, $id, $instructivo)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT * FROM $tabla WHERE instructivo = :instructivo AND estado = 1");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);

      // 3. Ejecutar y capturar a variable (para evitar retorno prematuro)
      $stmt->execute();
      $resultado = $stmt->fetch(PDO::FETCH_OBJ);

      // 4. Liberar recursos de PDO ANTES de retornar
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Capturar error retornando false
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showlista (Tabla: $tabla) - " . $e->getMessage());
      return false;
    }
  }


  /**
   * Obtiene un registro único de atributos relacionados a un ítem y un instructivo.
   * 
   * @param string $tabla Tabla a consultar
   * @param int $id ID del ítem
   * @param int $instructivo ID del instructivo
   * @return object|bool Objeto (FETCH_OBJ) o false en caso de error
   */
  static public function showlistaatrib($tabla, $id, $instructivo)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT * FROM $tabla WHERE instructivo = :instructivo AND item = :item AND estado = 1");

      $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);
      $stmt->bindParam(":item", $id, PDO::PARAM_INT);

      // 3. Ejecutar y capturar a variable (para evitar retorno prematuro)
      $stmt->execute();
      $resultado = $stmt->fetch(PDO::FETCH_OBJ);

      // 4. Liberar recursos de PDO ANTES de retornar
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Capturar error retornando false
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::showlistaatrib (Tabla: $tabla) - " . $e->getMessage());
      return false;
    }
  }


  /**
   * Obtiene todos los registros activos de una tabla.
   * 
   * @param string $tabla Nombre de la tabla
   * @return array Colección de objetos (FETCH_CLASS)
   */
  static public function index($tabla)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta
      $stmt = $db->prepare("SELECT * FROM $tabla a WHERE a.estado = 1 ORDER BY a.id ASC");

      // 3. Ejecutar y retornar resultados
      $stmt->execute();
      $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

      // 4. Liberar recursos de PDO
      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      return $resultado;
    } catch (\Throwable $e) {
      // 5. Capturar error silenciosamente retornando array vacío
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Error en ModeloDus::index (Tabla: $tabla) - " . $e->getMessage());
      return [];
    }
  }


  /**
   * Crea un nuevo registro de DUS.
   * 
   * @param string $tabla Tabla destino (ej. 'dus')
   * @param array $datos Datos a insertar ('interno', 'ot', 'usuario')
   * @return array|void Arreglo con objeto que contiene el 'id' generado, o emite JSON en caso de error
   */
  static public function create($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla (interno, ot, usuario, estado, status) VALUES (:interno, :ot, :usuario, 1, 1)");

      $stmt->bindParam(":interno", $datos["interno"], PDO::PARAM_INT);
      $stmt->bindParam(":ot", $datos["ot"], PDO::PARAM_INT);
      $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

      // 3. Ejecutar inserción
      if ($stmt->execute()) {
        // 4a. Éxito: Obtener ID generado nativamente y emular estructura original
        $lastId = $db->lastInsertId();
        $resultado_if = [(object) ['id' => $lastId]];

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en inserción: extraer info del error (sin ejecutar doble vez)
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al crear el registro."
        );

        echo json_encode($json, true);

        // Limpieza de PDO previendo error de referencias indefinidas
        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::create DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave y prevenir detención del frontend
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear el registro."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::create (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }
  /**
   * Crea el encabezado de un DUS.
   * 
   * @param string $tabla Tabla destino (ej. 'dus_encabezado')
   * @param array $datos Arreglo asociativo con los datos del encabezado
   * @return array|void Arreglo con objeto que contiene el 'id' generado, o emite JSON en caso de error
   */
  static public function createencabezado($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla (dus, instructivo, tipoenvio, codigodespachador, codigooficinaaduana, codigotipooperacion, indicadocumentoparcialdus, numerointernodedespacho, tipoespecie, broker, estado)
                            VALUES (:numeroDus, :instructivo, :TipoEnvio, :CodigoDespachador, :CodigoOficinaAduana, :CodigoTipoOperacion, :IndicaDocumentoParcialDus, :numerointernodepacho, :tipoespecie, :broker, 1)");

      $stmt->bindParam(":numeroDus", $datos["numeroDus"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $stmt->bindParam(":TipoEnvio", $datos["TipoEnvio"], PDO::PARAM_STR);
      $stmt->bindParam(":CodigoDespachador", $datos["CodigoDespachador"], PDO::PARAM_STR);
      $stmt->bindParam(":CodigoOficinaAduana", $datos["CodigoOficinaAduana"], PDO::PARAM_INT);
      $stmt->bindParam(":CodigoTipoOperacion", $datos["CodigoTipoOperacion"], PDO::PARAM_INT);
      $stmt->bindParam(":IndicaDocumentoParcialDus", $datos["IndicaDocumentoParcialDus"], PDO::PARAM_STR);
      $stmt->bindParam(":numerointernodepacho", $datos["numerointernodepacho"], PDO::PARAM_INT);
      $stmt->bindParam(":tipoespecie", $datos["tipoespecie"], PDO::PARAM_INT);
      $stmt->bindParam(":broker", $datos["broker"], PDO::PARAM_INT);

      // 3. Ejecutar inserción
      if ($stmt->execute()) {
        // 4a. Éxito: Obtener ID generado nativamente y emular estructura original
        $lastId = $db->lastInsertId();
        $resultado_if = [(object) ['id' => $lastId]];

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en inserción: extraer info del error (sin ejecutar doble vez)
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al crear el encabezado."
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::createencabezado DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave y prevenir detención del frontend
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear el encabezado."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::createencabezado (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Crea un registro de temperatura asociado a un instructivo.
   * 
   * @param string $tabla Tabla destino
   * @param array $datos Arreglo con la información (debe contener 'instructivo')
   * @return array|void Arreglo con objeto que contiene el 'id' generado, o emite JSON en caso de error
   */
  static public function createtemperatura($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla (instructivo, estado) VALUES (:instructivo, 1)");

      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);

      // 3. Ejecutar inserción
      if ($stmt->execute()) {
        // 4a. Éxito: Obtener ID generado nativamente y emular estructura original
        $lastId = $db->lastInsertId();
        $resultado_if = [(object) ['id' => $lastId]];

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en inserción: extraer info del error (sin ejecutar doble vez)
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al crear el registro de temperatura."
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::createtemperatura DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave y prevenir detención del frontend
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear temperatura."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::createtemperatura (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Actualiza los datos de un encabezado DUS.
   * 
   * @param string $tabla Tabla destino (ej. 'dus_encabezado')
   * @param array $datos Arreglo asociativo con los nuevos datos
   * @return array|void Arreglo con objeto del último ID (comportamiento heredado), o emite JSON
   */
  static public function actencabezado($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de actualización
      $stmt = $db->prepare("UPDATE $tabla
                            SET tipoenvio = :TipoEnvio,
                                codigooficinaaduana = IF(estado < 2, :CodigoOficinaAduana, codigooficinaaduana),
                                codigotipooperacion = IF(estado < 2, :CodigoTipoOperacion, codigotipooperacion),
                                indicadocumentoparcialdus = :IndicaDocumentoParcialDus,
                                numerointernodedespacho = :numerointernodepacho,
                                numeroparcial = :numeroparcial,
                                totalparcial = :totalparcial,
                                porcentaje = :porcentaje,
                                codigodespachador = :CodigoDespachador,
                                sps = :sps,
                                status_proceso = :status_proceso,
                                tipoespecie = :tipoespecie,
                                broker = :broker
                            WHERE instructivo = :instructivo");

      $stmt->bindParam(":TipoEnvio", $datos["TipoEnvio"], PDO::PARAM_STR);
      $stmt->bindParam(":CodigoOficinaAduana", $datos["CodigoOficinaAduana"], PDO::PARAM_STR);
      $stmt->bindParam(":CodigoTipoOperacion", $datos["CodigoTipoOperacion"], PDO::PARAM_INT);
      $stmt->bindParam(":IndicaDocumentoParcialDus", $datos["IndicaDocumentoParcialDus"], PDO::PARAM_STR);
      $stmt->bindParam(":numerointernodepacho", $datos["numerointernodepacho"], PDO::PARAM_STR);
      $stmt->bindParam(":numeroparcial", $datos["numeroparcial"], PDO::PARAM_STR);
      $stmt->bindParam(":totalparcial", $datos["totalparcial"], PDO::PARAM_STR);
      $stmt->bindParam(":porcentaje", $datos["porcentaje"], PDO::PARAM_STR);
      $stmt->bindParam(":CodigoDespachador", $datos["CodigoDespachador"], PDO::PARAM_STR);
      $stmt->bindParam(":sps", $datos["sps"], PDO::PARAM_INT);
      $stmt->bindParam(":status_proceso", $datos["status_proceso"], PDO::PARAM_INT);
      $stmt->bindParam(":tipoespecie", $datos["tipoespecie"], PDO::PARAM_INT);
      $stmt->bindParam(":broker", $datos["broker"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);

      // 3. Ejecutar actualización
      if ($stmt->execute()) {
        // 4a. Éxito: Mantener retrocompatibilidad del frontend consultando el último ID
        $stmt2 = $db->prepare("SELECT id FROM dus_encabezado ORDER BY id DESC LIMIT 1");
        $stmt2->execute();
        $resultado_if = $stmt2->fetchAll(PDO::FETCH_CLASS);

        $stmt2->closeCursor();
        $stmt2 = null;

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en actualización: extraer error (sin ejecutar doble vez)
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al actualizar el encabezado."
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::actencabezado DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al actualizar encabezado."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::actencabezado (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }
  /**
   * Actualiza el encabezado DUS a estado Legalizado (status_proceso = 20).
   * 
   * @param string $tabla Tabla destino (ej. 'dus_encabezado')
   * @param array $datos Arreglo asociativo con los datos de legalización
   * @return array|void Arreglo con objeto del último ID (comportamiento heredado), o emite JSON
   */
  static public function actencabezadoleg($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de actualización (status_proceso 20 = legalizado)
      $stmt = $db->prepare("UPDATE $tabla
                            SET fechaleg = :fechaleg,
                                textoleg = :textoleg,
                                status_proceso = 20
                            WHERE instructivo = :instructivo");

      $stmt->bindParam(":fechaleg", $datos["fechaleg"], PDO::PARAM_STR);
      $stmt->bindParam(":textoleg", $datos["textoleg"], PDO::PARAM_STR);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);

      // 3. Ejecutar actualización
      if ($stmt->execute()) {
        // 4a. Éxito: Mantener retrocompatibilidad del frontend consultando el último ID
        $stmt2 = $db->prepare("SELECT id FROM dus_encabezado ORDER BY id DESC LIMIT 1");
        $stmt2->execute();
        $resultado_if = $stmt2->fetchAll(PDO::FETCH_CLASS);

        $stmt2->closeCursor();
        $stmt2 = null;

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en actualización: extraer error (sin ejecutar doble vez)
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al actualizar la legalización del encabezado."
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::actencabezadoleg DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al legalizar encabezado."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::actencabezadoleg (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }
  /**
   * Crea un documento de transporte asociado a un DUS.
   * Dependiendo de los datos, deduce información de la OT o la inserta explícitamente.
   * 
   * @param string $tabla Parámetro obsoleto (usa 'dus_documentos_de_transporte')
   * @param array $datos Arreglo con la información
   * @return array|void Arreglo con objeto del 'id' generado, o emite JSON en caso de error
   */
  static public function createdocumentot($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de inserción o actualización (dos modalidades)
      if (isset($datos["ot"]) && isset($datos["puerto"])) {
        $checkStmt = $db->prepare("SELECT id FROM dus_documentos_de_transporte WHERE instructivo = :instructivo AND secuencia = 1 LIMIT 1");
        $checkStmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);
        $checkStmt->execute();
        $row = $checkStmt->fetch(PDO::FETCH_ASSOC);
        $checkStmt->closeCursor();

        if ($row) {
          $stmt = $db->prepare("UPDATE dus_documentos_de_transporte 
                                SET nombrenave = (SELECT IF(aa.nave = 1, CONCAT('T', DATE_FORMAT(aa.fecha, '%Y%m%d')), bb.nombre)
                                                  FROM ot aa JOIN naves bb ON bb.id = aa.nave
                                                  WHERE aa.id = :ot1 AND aa.estado = 1 LIMIT 1),
                                    rutanumerodenave = (SELECT cc.manifiesto
                                                        FROM ot_puertoembarque cc
                                                        WHERE cc.ot = :ot2 AND cc.puerto = :puerto AND cc.estado = 1 LIMIT 1),
                                    estado = 1 
                                WHERE id = :id");
          $stmt->bindParam(":id", $row['id'], PDO::PARAM_INT);
          $lastId = $row['id'];
        } else {
          $stmt = $db->prepare("INSERT INTO dus_documentos_de_transporte (instructivo, secuencia, nombrenave, rutanumerodenave, estado)
                                VALUES (
                                    :instructivo, 1,
                                    (SELECT IF(aa.nave = 1, CONCAT('T', DATE_FORMAT(aa.fecha, '%Y%m%d')), bb.nombre)
                                     FROM ot aa JOIN naves bb ON bb.id = aa.nave
                                     WHERE aa.id = :ot1 AND aa.estado = 1 LIMIT 1),
                                    (SELECT cc.manifiesto
                                     FROM ot_puertoembarque cc
                                     WHERE cc.ot = :ot2 AND cc.puerto = :puerto AND cc.estado = 1 LIMIT 1),
                                    1
                                )");
          $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);
          $lastId = null;
        }
        $stmt->bindParam(":ot1", $datos["ot"], PDO::PARAM_INT);
        $stmt->bindParam(":ot2", $datos["ot"], PDO::PARAM_INT);
        $stmt->bindParam(":puerto", $datos["puerto"], PDO::PARAM_INT);

      } else {
        $secuencia = in_array($datos["secuencia"], ["", "null", "undefined"], true) ? 1 : $datos["secuencia"];
        $nombrenave = in_array($datos["nombrenave"], ["", "null", "undefined"], true) ? null : $datos["nombrenave"];
        $rutaNave = in_array($datos["rutanave"], ["", "null", "undefined"], true) ? null : $datos["rutanave"];
        $numerodocumeot = in_array($datos["numerodocumeot"], ["", "null", "undefined"], true) ? null : $datos["numerodocumeot"];
        $fechaDoc = in_array($datos["fechadocumento"], ["", "null", "undefined"], true) ? null : $datos["fechadocumento"];

        $checkStmt = $db->prepare("SELECT id FROM dus_documentos_de_transporte WHERE instructivo = :instructivo AND secuencia = :secuencia LIMIT 1");
        $checkStmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);
        $checkStmt->bindParam(":secuencia", $secuencia, PDO::PARAM_INT);
        $checkStmt->execute();
        $row = $checkStmt->fetch(PDO::FETCH_ASSOC);
        $checkStmt->closeCursor();

        if ($row) {
          $stmt = $db->prepare("UPDATE dus_documentos_de_transporte 
                                SET nombrenave = :nombrenave, rutanumerodenave = :rutanave, numerodocumento = :numerodocumeot, fecha = :fecha, estado = 1 
                                WHERE id = :id");
          $stmt->bindParam(":id", $row['id'], PDO::PARAM_INT);
          $lastId = $row['id'];
        } else {
          $stmt = $db->prepare("INSERT INTO dus_documentos_de_transporte (instructivo, secuencia, nombrenave, rutanumerodenave, numerodocumento, fecha, estado)
                                VALUES (:instructivo, :secuencia, :nombrenave, :rutanave, :numerodocumeot, :fecha, 1)");
          $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);
          $stmt->bindParam(":secuencia", $secuencia, PDO::PARAM_INT);
          $lastId = null;
        }

        $stmt->bindParam(":nombrenave", $nombrenave, PDO::PARAM_STR);
        $stmt->bindParam(":rutanave", $rutaNave, PDO::PARAM_STR);
        $stmt->bindParam(":numerodocumeot", $numerodocumeot, PDO::PARAM_STR);
        $stmt->bindParam(":fecha", $fechaDoc, PDO::PARAM_STR);
      }

      // 3. Ejecutar inserción o actualización
      if ($stmt->execute()) {
        if ($lastId === null) {
            $lastId = $db->lastInsertId();
        }
        $resultado_if = [(object) ['id' => $lastId]];

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en inserción o actualización: extraer error limpio
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error DB creadoct: " . implode(" - ", $errorInfo)
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::createdocumentot DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear documento de transporte."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::createdocumentot - " . $e->getMessage());
      return;
    }
  }

  /**
   * Crea un documento de transporte para el proceso de legalización.
   * 
   * @param string $tabla Parámetro obsoleto (usa 'dus_documentos_de_transporte')
   * @param array $datos Arreglo con la información
   * @return array|void Arreglo con objeto del 'id' generado, o emite JSON en caso de error
   */
  static public function createdocumentoleg($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      $secuencia = in_array($datos["secuencia"], ["", "null", "undefined"], true) ? 1 : $datos["secuencia"];
      $nombrenave = in_array($datos["nombrenave"], ["", "null", "undefined"], true) ? null : $datos["nombrenave"];
      $rutaNave = in_array($datos["rutanave"], ["", "null", "undefined"], true) ? null : $datos["rutanave"];
      $numerodocumeot = in_array($datos["numerodocumeot"], ["", "null", "undefined"], true) ? null : $datos["numerodocumeot"];
      $fechaDoc = in_array($datos["fechadocumento"], ["", "null", "undefined"], true) ? null : $datos["fechadocumento"];

      $checkStmt = $db->prepare("SELECT id FROM dus_documentos_de_transporte WHERE instructivo = :instructivo AND secuencia = :secuencia LIMIT 1");
      $checkStmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);
      $checkStmt->bindParam(":secuencia", $secuencia, PDO::PARAM_INT);
      $checkStmt->execute();
      $row = $checkStmt->fetch(PDO::FETCH_ASSOC);
      $checkStmt->closeCursor();

      if ($row) {
        $stmt = $db->prepare("UPDATE dus_documentos_de_transporte 
                              SET nombrenave = :nombrenave, rutanumerodenave = :rutanave, numerodocumento = :numerodocumeot, fecha = :fecha, estado = 1 
                              WHERE id = :id");
        $stmt->bindParam(":id", $row['id'], PDO::PARAM_INT);
        $lastId = $row['id'];
      } else {
        $stmt = $db->prepare("INSERT INTO dus_documentos_de_transporte (instructivo, secuencia, nombrenave, rutanumerodenave, numerodocumento, fecha, estado)
                              VALUES (:instructivo, :secuencia, :nombrenave, :rutanave, :numerodocumeot, :fecha, 1)");
        $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);
        $stmt->bindParam(":secuencia", $secuencia, PDO::PARAM_INT);
        $lastId = null;
      }

      $stmt->bindParam(":nombrenave", $nombrenave, PDO::PARAM_STR);
      $stmt->bindParam(":rutanave", $rutaNave, PDO::PARAM_STR);
      $stmt->bindParam(":numerodocumeot", $numerodocumeot, PDO::PARAM_STR);
      $stmt->bindParam(":fecha", $fechaDoc, PDO::PARAM_STR);

      // 3. Ejecutar inserción o actualización
      if ($stmt->execute()) {
        if ($lastId === null) {
            $lastId = $db->lastInsertId();
        }
        // 4a. Éxito: Obtener ID nativo
        $resultado_if = [(object) ['id' => $lastId]];

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en inserción o actualización: extraer error limpio
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error DB creadoct leg: " . implode(" - ", $errorInfo)
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::createdocumentoleg DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear documento de transporte (legalización): " . $e->getMessage()
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::createdocumentoleg - " . $e->getMessage());
      return;
    }
  }

  /**
   * Crea un contenedor asociado a un DUS.
   * 
   * @param string $tabla Tabla destino
   * @param array $datos Arreglo con la información del contenedor
   * @return array|void Arreglo con objeto del 'id' generado, o emite JSON en caso de error
   */
  static public function createcontenedor($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla (instructivo, secuencia, sigla, estado)
                            VALUES (:instructivo, :secuencia, :sigla, 1)");

      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);
      $stmt->bindParam(":secuencia", $datos["secuencia"], PDO::PARAM_INT);
      $stmt->bindParam(":sigla", $datos["sigla"], PDO::PARAM_STR);

      // 3. Ejecutar inserción
      if ($stmt->execute()) {
        // 4a. Éxito: Obtener ID nativo
        $lastId = $db->lastInsertId();
        
        // 5. Si existe old_sigla, actualizar también en controlembarque_cab para sincronizar de vuelta
        if (!empty($datos["old_sigla"]) && $datos["old_sigla"] !== $datos["sigla"]) {
          $oldSiglaLimpia = preg_replace('/[\s-]/', '', strtoupper($datos["old_sigla"]));
          $stmtSync = $db->prepare("UPDATE controlembarque_cab 
                                    SET contenedor = :new_sigla 
                                    WHERE declarado = :instructivo 
                                    AND REPLACE(REPLACE(UPPER(contenedor), ' ', ''), '-', '') = :old_sigla_limpia");
          $stmtSync->bindParam(":new_sigla", $datos["sigla"], PDO::PARAM_STR);
          $stmtSync->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);
          $stmtSync->bindParam(":old_sigla_limpia", $oldSiglaLimpia, PDO::PARAM_STR);
          $stmtSync->execute();
        }

        $resultado_if = [(object) ['id' => $lastId]];

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en inserción: extraer error limpio
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al crear el contenedor."
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::createcontenedor DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear contenedor."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::createcontenedor (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Crea un registro de exportador asociado a un DUS.
   * 
   * @param string $tabla Tabla destino
   * @param array $datos Arreglo con la información del exportador
   * @return array|void Arreglo con objeto del 'id' generado, o emite JSON en caso de error
   */
  static public function createexportador($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla (dus, referencia, instructivo, codigotipodocumentoidentificacion, rutexportador, nombreexportador, apellidoexportador, comunaexportador, direccionexportador, booking, nombre, idagente, codagente, nombreagente, porcentajeexportador, emailexportador, estado)
                            VALUES (:numeroDus, :referencia, :instructivo, :CodigoTipoDocumentoIdentificacion, :RutExportador, :NombreExportador, :ApellidoExportador, :comuna, :direccion, :booking, :nombre, :idagente, :CodigoDespachador, :dusAgentenombre, :porcentaje, :correo, 1)");

      $stmt->bindParam(":numeroDus", $datos["numeroDus"], PDO::PARAM_INT);
      $stmt->bindParam(":referencia", $datos["referencia"], PDO::PARAM_STR);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $stmt->bindParam(":CodigoTipoDocumentoIdentificacion", $datos["CodigoTipoDocumentoIdentificacion"], PDO::PARAM_INT);
      $stmt->bindParam(":RutExportador", $datos["RutExportador"], PDO::PARAM_STR);
      $stmt->bindParam(":NombreExportador", $datos["NombreExportador"], PDO::PARAM_STR);
      $stmt->bindParam(":ApellidoExportador", $datos["ApellidoExportador"], PDO::PARAM_STR);
      $stmt->bindParam(":comuna", $datos["comuna"], PDO::PARAM_INT);
      $stmt->bindParam(":booking", $datos["booking"], PDO::PARAM_STR);
      $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
      $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
      $stmt->bindParam(":idagente", $datos["idagente"], PDO::PARAM_INT);
      $stmt->bindParam(":CodigoDespachador", $datos["CodigoDespachador"], PDO::PARAM_STR);
      $stmt->bindParam(":dusAgentenombre", $datos["dusAgentenombre"], PDO::PARAM_STR);

      // Corregir error de Strict Standards: bindParam exige pase por referencia, no una función
      $porc = isset($datos["porcentaje"]) ? round((float)$datos["porcentaje"], 1) : 0;
      $stmt->bindParam(":porcentaje", $porc, PDO::PARAM_STR);

      $stmt->bindParam(":correo", $datos["correo"], PDO::PARAM_STR);

      // 3. Ejecutar inserción
      if ($stmt->execute()) {
        // 4a. Éxito: Obtener ID nativo
        $lastId = $db->lastInsertId();
        $resultado_if = [(object) ['id' => $lastId]];

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en inserción: extraer error limpio
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al crear el exportador."
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::createexportador DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear exportador."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::createexportador (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Actualiza un registro de exportador asociado a un DUS.
   * 
   * @param string $tabla Tabla destino (ej. 'dus_exportador')
   * @param array $datos Arreglo con la información del exportador a actualizar
   * @return string|void Retorna 'ok' en caso de éxito, o emite JSON en caso de error
   */
  static public function actexportador($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de actualización
      $stmt = $db->prepare("UPDATE $tabla f
                            INNER JOIN dus_encabezado e ON f.instructivo = e.instructivo
                            SET f.codigotipodocumentoidentificacion = :CodigoTipoDocumentoIdentificacion,
                                f.rutexportador = :RutExportador,
                                f.nombreexportador = :NombreExportador,
                                f.apellidoexportador = :ApellidoExportador,
                                f.comunaexportador = :comuna,
                                f.nombre = :nombre,
                                f.booking = :booking,
                                f.codagente = :codigoAgente,
                                f.nombreagente = :descripcionAgente,
                                f.idagente = :idAgente,
                                f.referencia = :referencia
                            WHERE f.instructivo = :instructivo");

      $stmt->bindParam(":CodigoTipoDocumentoIdentificacion", $datos["CodigoTipoDocumentoIdentificacion"], PDO::PARAM_INT);
      $stmt->bindParam(":RutExportador", $datos["RutExportador"], PDO::PARAM_STR);
      $stmt->bindParam(":NombreExportador", $datos["NombreExportador"], PDO::PARAM_STR);
      $stmt->bindParam(":ApellidoExportador", $datos["ApellidoExportador"], PDO::PARAM_STR);
      $stmt->bindParam(":comuna", $datos["comuna"], PDO::PARAM_INT);
      $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
      $stmt->bindParam(":booking", $datos["booking"], PDO::PARAM_STR);
      $stmt->bindParam(":codigoAgente", $datos["codigoAgente"], PDO::PARAM_STR);
      $stmt->bindParam(":descripcionAgente", $datos["descripcionAgente"], PDO::PARAM_STR);
      $stmt->bindParam(":idAgente", $datos["idAgente"], PDO::PARAM_INT);
      $stmt->bindParam(":referencia", $datos["referencia"], PDO::PARAM_STR);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);

      // 3. Ejecutar actualización
      if ($stmt->execute()) {
        // 4a. Éxito: Retornar string (comportamiento legacy)
        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return "ok";
      } else {
        // 4b. Falla en actualización: extraer error limpio sin reejecutar
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al actualizar el exportador."
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::actexportador DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al actualizar exportador."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::actexportador (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }



  /**
   * Crea un consignatario asociado a un DUS.
   * 
   * @param string $tabla Tabla destino (ej. 'dus_consignatario')
   * @param array $datos Arreglo con la información del consignatario
   * @return array|void Arreglo con objeto del 'id' generado, o emite JSON en caso de error
   */
  static public function createconsignatario($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla (dus, instructivo, nombreconsignatario, estado)
                            VALUES (:numeroDus, :instructivo, :NombreConsignatario, 1)");

      $stmt->bindParam(":numeroDus", $datos["numeroDus"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $stmt->bindParam(":NombreConsignatario", $datos["NombreConsignatario"], PDO::PARAM_STR);

      // 3. Ejecutar inserción
      if ($stmt->execute()) {
        // 4a. Éxito: Obtener ID nativo
        $lastId = $db->lastInsertId();
        $resultado_if = [(object) ['id' => $lastId]];

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en inserción: extraer error limpio sin reejecutar
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al crear el consignatario."
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::createconsignatario DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear consignatario."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::createconsignatario (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Actualiza o inserta un consignatario asociado a un DUS.
   * 
   * @param string $tabla Tabla destino (ej. 'dus_consignatario')
   * @param array $datos Arreglo con la información
   * @return string|array Retorna 'ok' en caso de éxito, o emite JSON/array en caso de error
   */
  static public function actconsignatario($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión única
    $db = Conexion::conectar();

    try {
      // 2. Verificar existencia del registro
      $check = $db->prepare("SELECT instructivo FROM $tabla WHERE instructivo = :instructivo LIMIT 1");
      $check->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $check->execute();
      $exists = $check->rowCount() > 0;

      $check->closeCursor();
      $check = null;

      if ($exists) {
        // 3a. Actualizar registro existente
        $stmt = $db->prepare("UPDATE $tabla
                              SET nombreconsignatario = :NombreConsignatario
                              WHERE instructivo = :instructivo");
        $stmt->bindParam(":NombreConsignatario", $datos["NombreConsignatario"], PDO::PARAM_STR);
        $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      } else {
        // 3b. Insertar nuevo registro
        $stmt = $db->prepare("INSERT INTO $tabla (dus, instructivo, nombreconsignatario, estado)
                              VALUES (:numeroDus, :instructivo, :NombreConsignatario, 1)");
        $stmt->bindParam(":numeroDus", $datos["numeroDus"], PDO::PARAM_INT);
        $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
        $stmt->bindParam(":NombreConsignatario", $datos["NombreConsignatario"], PDO::PARAM_STR);
      }

      // 4. Ejecutar operación (Insert/Update)
      if ($stmt->execute()) {
        // 5a. Éxito
        $stmt->closeCursor();
        $stmt = null;
        $db = null;
        return "ok";
      } else {
        // 5b. Falla: Retornar info de error (comportamiento legacy)
        $errorInfo = $stmt->errorInfo();
        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::actconsignatario DB: " . print_r($errorInfo, true));
        return $errorInfo;
      }
    } catch (\Throwable $e) {
      // 6. Capturar excepción grave
      if (isset($check) && $check !== null) {
        $check->closeCursor();
        $check = null;
      }
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al actualizar consignatario."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::actconsignatario (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }


  /**
   * Crea un registro de destino y transporte asociado a un DUS.
   * 
   * @param string $tabla Tabla destino
   * @param array $datos Arreglo con la información de destino/transporte
   * @return array|void Arreglo con objeto del 'id' generado, o emite JSON en caso de error
   */
  static public function createdestinotransporte($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla(dus, instructivo, codigopuertoembarque51, regionorigen, glosaPuertoEmbarque51, tipoCarga, viaTransporte,
                            codigoPuertoDeDesembarque51, glosaPuertoDesembarque51, codigoPaisDestino51, glosaPaisDestino51, codigoPaisAdquisicion51, nombreCompaniaTransportadora,
                            codigopaiscompaniatransportadora51, rutcompaniatransportadora, emisordocumentotransporte, rutemisordocumentotransporte, estado)
                            VALUES (:numeroDus, :instructivo, :puertoembarque, :dusRegion, :GlosaPuertoEmbarque51, :dusTipoCarga, :dusViaTransporte,
                                    :CodigoPuertoDeDesembarque51, :GlosaPuertoDesembarque51, :CodigoPaisDestino51, :GlosaPaisDestino51, :CodigoPaisAdquisicion51, :NombreCompaniaTransportadora,
                                    :CodigoPaisCompaniaTransportadora51, :RUTCompaniaTransportadora, :EmisorDocumentoTransporte, :RUTEmisorDocumentoTransporte, 1)");

      $stmt->bindParam(":numeroDus", $datos["numeroDus"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $stmt->bindParam(":puertoembarque", $datos["puertoembarque"], PDO::PARAM_INT);
      $stmt->bindParam(":dusRegion", $datos["dusRegion"], PDO::PARAM_INT);
      $stmt->bindParam(":GlosaPuertoEmbarque51", $datos["GlosaPuertoEmbarque51"], PDO::PARAM_STR);
      $stmt->bindParam(":dusTipoCarga", $datos["dusTipoCarga"], PDO::PARAM_STR);
      $stmt->bindParam(":dusViaTransporte", $datos["dusViaTransporte"], PDO::PARAM_INT);
      $stmt->bindParam(":CodigoPuertoDeDesembarque51", $datos["CodigoPuertoDeDesembarque51"], PDO::PARAM_INT);
      $stmt->bindParam(":GlosaPuertoDesembarque51", $datos["GlosaPuertoDesembarque51"], PDO::PARAM_STR);
      $stmt->bindParam(":CodigoPaisDestino51", $datos["CodigoPaisDestino51"], PDO::PARAM_INT);
      $stmt->bindParam(":GlosaPaisDestino51", $datos["GlosaPaisDestino51"], PDO::PARAM_STR);
      $stmt->bindParam(":CodigoPaisAdquisicion51", $datos["CodigoPaisAdquisicion51"], PDO::PARAM_INT);
      $stmt->bindParam(":NombreCompaniaTransportadora", $datos["NombreCompaniaTransportadora"], PDO::PARAM_STR);
      $stmt->bindParam(":CodigoPaisCompaniaTransportadora51", $datos["CodigoPaisCompaniaTransportadora51"], PDO::PARAM_INT);
      $stmt->bindParam(":RUTCompaniaTransportadora", $datos["RUTCompaniaTransportadora"], PDO::PARAM_STR);
      $stmt->bindParam(":EmisorDocumentoTransporte", $datos["EmisorDocumentoTransporte"], PDO::PARAM_STR);
      $stmt->bindParam(":RUTEmisorDocumentoTransporte", $datos["RUTEmisorDocumentoTransporte"], PDO::PARAM_STR);

      // 3. Ejecutar inserción
      if ($stmt->execute()) {
        // 4a. Éxito: Obtener ID nativo
        $lastId = $db->lastInsertId();
        $resultado_if = [(object) ['id' => $lastId]];

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en inserción: extraer error limpio sin reejecutar
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al crear destino transporte."
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::createdestinotransporte DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear destino transporte."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::createdestinotransporte (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Crea un ítem asociado a un DUS.
   * 
   * @param string $tabla Tabla destino (ej. 'dus_items')
   * @param array $datos Arreglo con la información del ítem
   * @return array|void Arreglo con objeto del 'id' generado, o emite JSON en caso de error
   */
  static public function createitem($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión única
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de inserción del ítem
      $stmt = $db->prepare("INSERT INTO $tabla(dus, instructivo, secuencialitem, codigoarancel, codigoaranceludm, cantidaddemercancias, fobunitario, fobus, pesonetoitem, pesobrutoitem, nombreespecie, nombrevariedad, descriptor, fobcaja, kiloneto, kilobruto, bultoitem, leg, estado)
                            VALUES (:numeroDus, :instructivo, :secuencia, :codigoarancel, :codigoaranceludm, :cantidaddemercancias, :fobunitario, :fobus, :pesoneto, :pesobrutoitem, :nombreespecie, :nombrevariedad, :descriptor, :fobcaja, :kiloneto, :kilobruto, :bultoitem, :leg, 1)");

      $stmt->bindParam(":numeroDus", $datos["numeroDus"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $stmt->bindParam(":secuencia", $datos["secuencia"], PDO::PARAM_INT);
      $stmt->bindParam(":codigoarancel", $datos["codigoarancel"], PDO::PARAM_STR);
      $stmt->bindParam(":codigoaranceludm", $datos["codigoaranceludm"], PDO::PARAM_STR);

      // Corregir error de Strict Standards: bindParam exige pase por referencia
      $cantMercancias = isset($datos["cantidaddemercancias"]) ? round((float)$datos["cantidaddemercancias"], 4) : 0;
      $fobUnitario = isset($datos["fobunitario"]) ? round((float)$datos["fobunitario"], 6) : 0;
      $fobUs = isset($datos["fobus"]) ? round((float)$datos["fobus"], 2) : 0;
      $pesoNeto = isset($datos["pesoneto"]) ? round((float)$datos["pesoneto"], 4) : 0;
      $pesoBruto = isset($datos["pesobrutoitem"]) ? round((float)$datos["pesobrutoitem"], 2) : 0;

      $stmt->bindParam(":cantidaddemercancias", $cantMercancias, PDO::PARAM_STR);
      $stmt->bindParam(":fobunitario", $fobUnitario, PDO::PARAM_STR);
      $stmt->bindParam(":fobus", $fobUs, PDO::PARAM_STR);
      $stmt->bindParam(":pesoneto", $pesoNeto, PDO::PARAM_STR);
      $stmt->bindParam(":pesobrutoitem", $pesoBruto, PDO::PARAM_STR);

      $stmt->bindParam(":nombreespecie", $datos["especie"], PDO::PARAM_STR);
      $stmt->bindParam(":nombrevariedad", $datos["variedad"], PDO::PARAM_STR);
      $stmt->bindParam(":fobcaja", $datos["fobcaja"], PDO::PARAM_STR);
      $stmt->bindParam(":descriptor", $datos["descriptor"], PDO::PARAM_STR);
      $stmt->bindParam(":kiloneto", $datos["kn"], PDO::PARAM_STR);
      $stmt->bindParam(":kilobruto", $datos["kb"], PDO::PARAM_STR);
      $stmt->bindParam(":bultoitem", $datos["bultoitem"], PDO::PARAM_STR);
      $stmt->bindParam(":leg", $datos["leg"], PDO::PARAM_INT);

      // 3. Ejecutar inserción principal
      if ($stmt->execute()) {
        // 4a. Éxito: Capturar ID insertado de forma segura inmediatamente
        $lastIdItem = $db->lastInsertId();

        // 4b. Insertar atributo de producto asociado (descriptor)
        $aux = "SIN-CODIGO      ; " . $datos["especie"] . "; " . $datos["nombre"] . "-F; " . $datos["variedad"];
        $stmt2 = $db->prepare("INSERT INTO dus_item_listadeatributoproducto (instructivo, item, secuenciaatributo, nombreatributo, valoratributo, estado)
                               VALUES (:instructivo, :secuencia, 1, 'nombre', :valor, 1)");
        $stmt2->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
        $stmt2->bindParam(":secuencia", $datos["secuencia"], PDO::PARAM_INT);
        $stmt2->bindParam(":valor", $aux, PDO::PARAM_STR);
        $stmt2->execute();

        $stmt2->closeCursor();
        $stmt2 = null;

        $resultado_if = [(object) ['id' => $lastIdItem]];

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4c. Falla en inserción: extraer error limpio
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al crear el ítem."
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::createitem DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave
      if (isset($stmt2) && $stmt2 !== null) {
        $stmt2->closeCursor();
        $stmt2 = null;
      }
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear ítem."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::createitem (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }


  /**
   * Crea 3 observaciones base (item 1, 2 y 3) para un ítem de DUS.
   * 
   * @param string $tabla Tabla destino
   * @param array $datos Arreglo con la información
   * @return void Emite JSON de error si falla, de lo contrario no retorna nada (comportamiento legacy)
   */
  static public function createobsitem($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Iniciar transacción para asegurar atomicidad de las 3 observaciones
      $db->beginTransaction();

      $query = "INSERT INTO $tabla (instructivo, item, iditem, codigoobservacion, valorobservacion, glosaobservacion, variedad, usuario, estado)
                VALUES (:instructivo, :itemnum, :iditem, :obs, :valor, :glosa, :variedad, :usuario, 1)";
      $stmt = $db->prepare($query);

      // Enlazar parámetros comunes de forma incondicional
      $stmt->bindValue(":instructivo", $datos["instructivo"], PDO::PARAM_STR);
      $stmt->bindValue(":iditem", $datos["iditem"], PDO::PARAM_INT);
      $stmt->bindValue(":variedad", $datos["variedad"], PDO::PARAM_STR);
      $stmt->bindValue(":usuario", $datos["usuario"], PDO::PARAM_INT);

      // Ítem 1
      if (isset($datos["obs1"]) && $datos["obs1"] !== "undefined") {
        $obs1 = (trim($datos["obs1"]) === "" || trim($datos["obs1"]) === "null") ? 0 : $datos["obs1"];
        error_log("obs1: " . $obs1);
        $stmt->bindValue(":itemnum", 1, PDO::PARAM_INT);
        $stmt->bindValue(":obs", $obs1, PDO::PARAM_INT);
        $stmt->bindValue(":valor", $datos["valor1"], PDO::PARAM_STR);
        $stmt->bindValue(":glosa", $datos["glosa1"], PDO::PARAM_STR);
        $stmt->execute();
      }

      // Ítem 2
      if (isset($datos["obs2"]) && $datos["obs2"] !== "undefined") {
        $obs2 = (trim($datos["obs2"]) === "" || trim($datos["obs2"]) === "null") ? 0 : $datos["obs2"];
        error_log("obs2: " . $obs2);
        $stmt->bindValue(":itemnum", 2, PDO::PARAM_INT);
        $stmt->bindValue(":obs", $obs2, PDO::PARAM_INT);
        $stmt->bindValue(":valor", $datos["valor2"], PDO::PARAM_STR);
        $stmt->bindValue(":glosa", $datos["glosa2"], PDO::PARAM_STR);
        $stmt->execute();
      }

      // Ítem 3
      if (isset($datos["obs3"]) && $datos["obs3"] !== "undefined") {
        $obs3 = (trim($datos["obs3"]) === "" || trim($datos["obs3"]) === "null") ? 0 : $datos["obs3"];
        error_log("obs3: " . $obs3);
        $stmt->bindValue(":itemnum", 3, PDO::PARAM_INT);
        $stmt->bindValue(":obs", $obs3, PDO::PARAM_INT);
        $stmt->bindValue(":valor", $datos["valor3"], PDO::PARAM_STR);
        $stmt->bindValue(":glosa", $datos["glosa3"], PDO::PARAM_STR);
        $stmt->execute();
      }

      // 3. Confirmar transacción
      $db->commit();

      $stmt->closeCursor();
      $stmt = null;
      $db = null;

      // Éxito: El método original no retornaba nada, se mantiene compatibilidad.
      return;
    } catch (\Throwable $e) {
      // 4. Capturar excepción grave, revertir transacción y limpiar
      if (isset($db) && $db !== null && $db->inTransaction()) {
        $db->rollBack();
      }
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear observaciones base: " . $e->getMessage()
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::createobsitem (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }


  /**
   * Crea una observación general para el DUS.
   * 
   * @param string $tabla Tabla destino (ej. 'dus_observaciones')
   * @param array $datos Arreglo con la información de la observación
   * @return array|void Arreglo con la fila insertada como objeto, o emite JSON en caso de error
   */
  static public function createobservaciones($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla (instructivo, comentario, usuario, fecha, estado)
                            VALUES (:instructivo, :comentarios, :usuario, :fecha, 1)");

      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $stmt->bindParam(":comentarios", $datos["comentarios"], PDO::PARAM_STR);
      $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
      $stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);

      // 3. Ejecutar inserción
      if ($stmt->execute()) {
        // 4a. Éxito: Obtener ID insertado
        $lastId = $db->lastInsertId();

        // 5. Recuperar fila completa sin race condition
        $stmt2 = $db->prepare("SELECT * FROM $tabla WHERE id = :id LIMIT 1");
        $stmt2->bindParam(":id", $lastId, PDO::PARAM_INT);
        $stmt2->execute();
        $resultado_if = $stmt2->fetchAll(PDO::FETCH_CLASS);

        $stmt2->closeCursor();
        $stmt2 = null;

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en inserción: extraer error limpio
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al crear la observación."
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::createobservaciones DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 6. Capturar excepción grave
      if (isset($stmt2) && $stmt2 !== null) {
        $stmt2->closeCursor();
        $stmt2 = null;
      }
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear observación."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::createobservaciones (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Crea un registro de bulto asociado a un DUS.
   * 
   * @param string $tabla Tabla destino (ej. 'dus_bulto')
   * @param array $datos Arreglo con la información del bulto
   * @return array|void Arreglo con objeto del 'id' generado, o emite JSON en caso de error
   */
  static public function createbulto($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión
    $db = Conexion::conectar();

    try {
      // 2. Preparar consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla(dus, instructivo, secuencialbulto, codigobulto51, cantidadbultos, subcontinente, nombre, bultoembalaje, bultoembalajecod, bultocantidad, bultodsc, estado)
                            VALUES (:numeroDus, :instructivo, :secuencia, :codigobulto51, :cantidadbultos, :subcontinente, :nombre, :bultoembalaje, :bultoembalajecod, :bultocantidad, :bultodsc, 1)");

      $stmt->bindParam(":numeroDus", $datos["numeroDus"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $stmt->bindParam(":secuencia", $datos["secuencia"], PDO::PARAM_INT);
      $codigoBulto51 = in_array($datos["codigobulto51"], ["", "null", "undefined"], true) ? null : $datos["codigobulto51"];
      $stmt->bindParam(":codigobulto51", $codigoBulto51, PDO::PARAM_INT);

      $cantidadBultos = in_array($datos["cantidadbultos"], ["", "null", "undefined"], true) ? null : $datos["cantidadbultos"];
      $stmt->bindParam(":cantidadbultos", $cantidadBultos, PDO::PARAM_INT);

      $subcontinente = in_array($datos["subcontinente"], ["", "null", "undefined"], true) ? null : $datos["subcontinente"];
      $stmt->bindParam(":subcontinente", $subcontinente, PDO::PARAM_STR);

      $nombre = in_array($datos["nombre"], ["", "null", "undefined"], true) ? null : $datos["nombre"];
      $stmt->bindParam(":nombre", $nombre, PDO::PARAM_STR);

      $bultoEmbalaje = in_array($datos["bultoembalaje"], ["", "null", "undefined"], true) ? null : $datos["bultoembalaje"];
      $stmt->bindParam(":bultoembalaje", $bultoEmbalaje, PDO::PARAM_STR);

      $bultoEmbalajeCod = in_array($datos["bultoembalajecod"], ["", "null", "undefined"], true) ? null : $datos["bultoembalajecod"];
      $stmt->bindParam(":bultoembalajecod", $bultoEmbalajeCod, PDO::PARAM_INT);

      $bultoCantidad = in_array($datos["bultocantidad"], ["", "null", "undefined"], true) ? null : $datos["bultocantidad"];
      $stmt->bindParam(":bultocantidad", $bultoCantidad, PDO::PARAM_INT);

      $bultoDsc = in_array($datos["bultodsc"], ["", "null", "undefined"], true) ? null : $datos["bultodsc"];
      $stmt->bindParam(":bultodsc", $bultoDsc, PDO::PARAM_STR);

      // 3. Ejecutar inserción
      if ($stmt->execute()) {
        // 4a. Éxito: Obtener ID nativo
        $lastId = $db->lastInsertId();
        $resultado_if = [(object) ['id' => $lastId]];

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        // 4b. Falla en inserción: extraer error limpio
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 404,
          "detalle" => "Error al crear el bulto."
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        error_log("Error ModeloDus::createbulto DB: " . print_r($errorInfo, true));
        return;
      }
    } catch (\Throwable $e) {
      // 5. Capturar excepción grave
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      $json = array(
        "status" => 500,
        "detalle" => "Excepción del servidor al crear bulto."
      );
      echo json_encode($json, true);

      error_log("Excepción en ModeloDus::createbulto (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Crea un nuevo registro de totales para un instructivo.
   * 
   * @param string $tabla Tabla de totales (ej. 'dus_totales')
   * @param array $datos Arreglo asociativo con los datos del total
   * @return array|void Arreglo con el ID insertado, o vacío en caso de error
   */
  static public function createtotal($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla(dus, instructivo, totalitems, totalbultos, pesototaldeclaracion, obsgenerales, estado)
                            VALUES (:numeroDus, :instructivo, :totalitems, :totalbultos, :pesototal, :obs, 1)");

      // 3. Vincular los parámetros de forma segura
      $stmt->bindParam(":numeroDus", $datos["numeroDus"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $stmt->bindParam(":totalitems", $datos["totalitems"], PDO::PARAM_INT);
      $stmt->bindParam(":totalbultos", $datos["totalbultos"], PDO::PARAM_INT);

      // Se mantiene la lógica de redondeo original, ajustando el tipo PDO a STR para no perder decimales
      $pesototal = round((float)$datos["pesototal"], 2);
      $stmt->bindParam(":pesototal", $pesototal, PDO::PARAM_STR);

      $stmt->bindParam(":obs", $datos["obs"], PDO::PARAM_STR);

      // 4. Ejecutar y retornar usando el ID nativo
      if ($stmt->execute()) {
        $resultado_if = array(
          (object) array('id' => $db->lastInsertId())
        );

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        $json = array(
          "status" => 404,
          "detalle" => $datos
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return;
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::createtotal (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Crea un nuevo visto bueno (certificado) para un instructivo.
   * 
   * @param string $tabla Tabla de vistos buenos (ej. 'dus_vistosbuenos')
   * @param array $datos Arreglo asociativo con los datos del visto bueno
   * @return array|void Arreglo con el ID insertado, o vacío en caso de error
   */
  static public function createvb($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla(dus, instructivo, secuencia, codigo, resolucion, glosa, serie, fechavb, seleccionado, estado)
                            VALUES (:numeroDus, :instructivo, :secuenciavistobueno, :codigovistobueno, :resolucionvistobueno, :glosavistobueno, :serievistobueno, :fechavistobueno, :seleccionado, 1)");

      // 3. Vincular los parámetros de forma segura
      $stmt->bindParam(":numeroDus", $datos["numeroDus"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $stmt->bindParam(":secuenciavistobueno", $datos["secuenciavistobueno"], PDO::PARAM_INT);
      $codigoVb = in_array($datos["codigovistobueno"], ["", "null", "undefined"], true) ? null : $datos["codigovistobueno"];
      $stmt->bindParam(":codigovistobueno", $codigoVb, PDO::PARAM_INT);
      $stmt->bindParam(":resolucionvistobueno", $datos["resolucionvistobueno"], PDO::PARAM_STR);
      $stmt->bindParam(":glosavistobueno", $datos["glosavistobueno"], PDO::PARAM_STR);
      $stmt->bindParam(":serievistobueno", $datos["serievistobueno"], PDO::PARAM_STR);
      $fechaVb = in_array($datos["fechavistobueno"], ["", "null", "undefined"], true) ? null : $datos["fechavistobueno"];
      $stmt->bindParam(":fechavistobueno", $fechaVb, PDO::PARAM_STR);
      $seleccionado = in_array($datos["seleccionado"], ["", "null", "undefined"], true) ? 0 : $datos["seleccionado"];
      $stmt->bindParam(":seleccionado", $seleccionado, PDO::PARAM_INT);

      // 4. Ejecutar y retornar usando el ID nativo
      if ($stmt->execute()) {
        $resultado_if = array(
          (object) array('id' => $db->lastInsertId())
        );

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        $json = array(
          "status" => 404,
          "detalle" => $datos
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return;
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::createvb (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Actualiza un visto bueno para un instructivo.
   * 
   * @param string $tabla Tabla de vistos buenos (ej. 'dus_vistosbuenos')
   * @param array $datos Arreglo asociativo con los datos del visto bueno a actualizar
   * @return string|void Retorna "ok" si tiene éxito, o vacío en caso de error
   */
  static public function actvistobueno($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta de actualización
      $stmt = $db->prepare("UPDATE $tabla
                            SET secuencia = :secuenciavistobueno,
                                codigo = :codigovistobueno,
                                resolucion = :resolucionvistobueno,
                                glosa = :glosavistobueno,
                                serie = :serievistobueno,
                                fechavb = :fechavistobueno,
                                seleccionado = :seleccionado,
                                estado = 1
                            WHERE instructivo = :instructivo");

      // 3. Vincular los parámetros de forma segura
      $stmt->bindParam(":secuenciavistobueno", $datos["secuenciavistobueno"], PDO::PARAM_INT);
      $stmt->bindParam(":codigovistobueno", $datos["codigovistobueno"], PDO::PARAM_STR);
      $stmt->bindParam(":resolucionvistobueno", $datos["resolucionvistobueno"], PDO::PARAM_STR);
      $stmt->bindParam(":glosavistobueno", $datos["glosavistobueno"], PDO::PARAM_STR);
      $stmt->bindParam(":serievistobueno", $datos["serievistobueno"], PDO::PARAM_STR);
      $stmt->bindParam(":fechavistobueno", $datos["fecha"], PDO::PARAM_STR);
      $stmt->bindParam(":seleccionado", $datos["seleccionado"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);

      // 4. Ejecutar la consulta
      if ($stmt->execute()) {
        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return "ok";
      } else {
        $json = array(
          "status" => 404,
          "detalle" => $stmt->errorInfo()
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return;
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::actvistobueno (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Actualiza los datos de destino y transporte para un instructivo.
   * 
   * @param string $tabla Tabla de destino transporte (ej. 'dus_destinotransporte')
   * @param array $datos Arreglo asociativo con los datos a actualizar
   * @return string|void Retorna "ok" si tiene éxito, o vacío en caso de error
   */
  static public function actdestinotransporte($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta de actualización
      // Modificado el 24-06-2026: Lógica de negocio trasladada al Controlador (Dus.php) para cumplir patrón MVC.
      $stmt = $db->prepare("UPDATE $tabla f
                            SET f.codigopuertoembarque51 = :puertoembarque,
                                f.regionorigen = :dusRegion,
                                f.glosaPuertoEmbarque51 = :GlosaPuertoEmbarque51,
                                f.tipoCarga = :dusTipoCarga,
                                f.viaTransporte = :dusViaTransporte,
                                f.codigoPuertoDeDesembarque51 = :CodigoPuertoDeDesembarque51,
                                f.glosaPuertoDesembarque51 = :GlosaPuertoDesembarque51,
                                f.codigoPaisDestino51 = :CodigoPaisDestino51,
                                f.glosaPaisDestino51 = :GlosaPaisDestino51,
                                f.codigoPaisAdquisicion51 = :CodigoPaisAdquisicion51,
                                f.nombreCompaniaTransportadora = :NombreCompaniaTransportadora,
                                f.codigopaiscompaniatransportadora51 = :CodigoPaisCompaniaTransportadora51,
                                f.rutcompaniatransportadora = :RUTCompaniaTransportadora,
                                f.emisordocumentotransporte = :EmisorDocumentoTransporte,
                                f.rutemisordocumentotransporte = :RUTEmisorDocumentoTransporte,
                                f.idpuertodedesembarque51 = :iddusPuertoDestino
                            WHERE f.instructivo = :instructivo");

      // 3. Vincular los parámetros de forma segura
      $stmt->bindParam(":puertoembarque", $datos["puertoembarque"], PDO::PARAM_INT);
      $stmt->bindParam(":dusRegion", $datos["dusRegion"], PDO::PARAM_INT);
      $stmt->bindParam(":GlosaPuertoEmbarque51", $datos["GlosaPuertoEmbarque51"], PDO::PARAM_STR);
      $stmt->bindParam(":dusTipoCarga", $datos["dusTipoCarga"], PDO::PARAM_STR);
      $stmt->bindParam(":dusViaTransporte", $datos["dusViaTransporte"], PDO::PARAM_INT);
      $stmt->bindParam(":CodigoPuertoDeDesembarque51", $datos["CodigoPuertoDeDesembarque51"], PDO::PARAM_INT);
      $stmt->bindParam(":GlosaPuertoDesembarque51", $datos["GlosaPuertoDesembarque51"], PDO::PARAM_STR);
      $stmt->bindParam(":CodigoPaisDestino51", $datos["CodigoPaisDestino51"], PDO::PARAM_INT);
      $stmt->bindParam(":GlosaPaisDestino51", $datos["GlosaPaisDestino51"], PDO::PARAM_STR);
      $stmt->bindParam(":CodigoPaisAdquisicion51", $datos["CodigoPaisAdquisicion51"], PDO::PARAM_INT);
      $stmt->bindParam(":NombreCompaniaTransportadora", $datos["NombreCompaniaTransportadora"], PDO::PARAM_STR);
      $stmt->bindParam(":CodigoPaisCompaniaTransportadora51", $datos["CodigoPaisCompaniaTransportadora51"], PDO::PARAM_INT);
      $stmt->bindParam(":RUTCompaniaTransportadora", $datos["RUTCompaniaTransportadora"], PDO::PARAM_STR);
      $stmt->bindParam(":EmisorDocumentoTransporte", $datos["EmisorDocumentoTransporte"], PDO::PARAM_STR);
      $stmt->bindParam(":RUTEmisorDocumentoTransporte", $datos["RUTEmisorDocumentoTransporte"], PDO::PARAM_STR);
      $stmt->bindParam(":iddusPuertoDestino", $datos["iddusPuertoDestino"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);

      // 4. Ejecutar la consulta
      if ($stmt->execute()) {
        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return "ok";
      } else {
        $json = array(
          "status" => 404,
          "detalle" => $stmt->errorInfo()
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return;
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::actdestinotransporte (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }


  /**
   * Crea un nuevo registro de antecedentes financieros para un instructivo.
   * 
   * @param string $tabla Tabla de antecedentes financieros (ej. 'dus_financieros')
   * @param array $datos Arreglo asociativo con los datos financieros
   * @return array|void Arreglo con el ID insertado, o vacío en caso de error
   */
  static public function createantecedentesfinancieros($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla(dus, instructivo, codigomoneda51, modalidadventa, clausulaventatransaccion51,
                                               codigoformapago, valorclausulaventa, comisionesenelexterior, valortotalfob, estado)
                            VALUES (:dus, :instructivo, :dusMoneda, :ModalidadVenta, :ClausulaVentaTransaccion51,
                                    :CodigoFormaPago, :ValorClausulaVenta, :ComisionesEnElExterior, 0, 1)");

      // 3. Vincular los parámetros de forma segura
      $stmt->bindParam(":dus", $datos["numeroDus"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $stmt->bindParam(":dusMoneda", $datos["dusMoneda"], PDO::PARAM_INT);
      $stmt->bindParam(":ModalidadVenta", $datos["ModalidadVenta"], PDO::PARAM_INT);
      $stmt->bindParam(":ClausulaVentaTransaccion51", $datos["ClausulaVentaTransaccion51"], PDO::PARAM_INT);
      $stmt->bindParam(":CodigoFormaPago", $datos["CodigoFormaPago"], PDO::PARAM_INT);

      // Se mantiene el redondeo original, asegurando PDO::PARAM_STR para valores de tipo flotante
      $valorClausulaVenta = round((float)$datos["ValorClausulaVenta"], 2);
      $comisionesExterior = round((float)$datos["ComisionesEnElExterior"], 2);

      $stmt->bindParam(":ValorClausulaVenta", $valorClausulaVenta, PDO::PARAM_STR);
      $stmt->bindParam(":ComisionesEnElExterior", $comisionesExterior, PDO::PARAM_STR);

      // 4. Ejecutar y retornar usando el ID nativo
      if ($stmt->execute()) {
        $resultado_if = array(
          (object) array('id' => $db->lastInsertId())
        );

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        $json = array(
          "status" => 404,
          "detalle" => $stmt->errorInfo()
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return;
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::createantecedentesfinancieros (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Crea un registro de declarados para un instructivo.
   * 
   * @param string $tabla Tabla de declarados (ej. 'dus_declarados')
   * @param array $datos Arreglo asociativo con los datos
   * @return array|void Arreglo con el ID insertado, o vacío en caso de error
   */
  static public function createdeclarados($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta de inserción
      $stmt = $db->prepare("INSERT INTO $tabla(instructivo, tipo, cantidad, estado)
                            VALUES (:instructivo, 0, 0, 1)");

      // 3. Vincular los parámetros de forma segura
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);

      // 4. Ejecutar y retornar usando el ID nativo
      if ($stmt->execute()) {
        $resultado_if = array(
          (object) array('id' => $db->lastInsertId())
        );

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return $resultado_if;
      } else {
        $json = array(
          "status" => 404,
          "detalle" => $stmt->errorInfo()
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return;
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::createdeclarados (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Actualiza el registro de declarados de un instructivo.
   * 
   * @param string $tabla Tabla de declarados
   * @param array $datos Arreglo asociativo con los datos a actualizar
   * @return string|void Retorna "ok" si tiene éxito, o vacío en caso de error
   */
  static public function actdeclarados($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta de actualización
      $stmt = $db->prepare("UPDATE $tabla
                            SET tipo = :tipo,
                                cantidad = :cantidad
                            WHERE instructivo = :instructivo");

      // 3. Vincular los parámetros de forma segura
      $stmt->bindParam(":tipo", $datos["tipo"], PDO::PARAM_INT);
      $stmt->bindParam(":cantidad", $datos["cantidad"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);

      // 4. Ejecutar la consulta
      if ($stmt->execute()) {
        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return "ok";
      } else {
        $json = array(
          "status" => 404,
          "detalle" => $stmt->errorInfo()
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return;
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::actdeclarados (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Actualiza los documentos asociados a un instructivo.
   * 
   * @param string $tabla Tabla de documentos
   * @param array $datos Arreglo asociativo con los datos a actualizar
   * @return string|void Retorna "ok" si tiene éxito, o vacío en caso de error
   */
  static public function actdocumentos($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta de actualización
      $stmt = $db->prepare("UPDATE $tabla
                            SET numerodocumento = :numerodocumeot,
                                fecha = :fechadocumento,
                                estado = 1
                            WHERE instructivo = :instructivo");

      // 3. Vincular los parámetros (se mantiene typo original del key :numerodocumeot)
      $stmt->bindParam(":numerodocumeot", $datos["numerodocumeot"], PDO::PARAM_INT);
      $stmt->bindParam(":fechadocumento", $datos["fechadocumento"], PDO::PARAM_STR);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);

      // 4. Ejecutar la consulta
      if ($stmt->execute()) {
        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return "ok";
      } else {
        $json = array(
          "status" => 404,
          "detalle" => $stmt->errorInfo()
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return;
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::actdocumentos (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Actualiza los antecedentes financieros de un instructivo.
   * 
   * @param string $tabla Tabla de antecedentes financieros (ej. 'dus_financieros')
   * @param array $datos Arreglo asociativo con los datos a actualizar
   * @return string|void Retorna "ok" si tiene éxito, o vacío en caso de error
   */
  static public function actantecedentesfinancieros($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta de actualización
      $stmt = $db->prepare("UPDATE $tabla f
                            INNER JOIN dus_encabezado e ON f.instructivo = e.instructivo
                            SET f.codigomoneda51 = :dusMoneda,
                                f.modalidadventa = :ModalidadVenta,
                                f.clausulaventatransaccion51 = :ClausulaVentaTransaccion51,
                                f.codigoformapago = :CodigoFormaPago,
                                f.valorclausulaventa = :ValorClausulaVenta,
                                f.comisionesenelexterior = :ComisionesEnElExterior,
                                f.valortotalfob = :ValorTotalFOB,
                                f.fechapago = :fechapago,
                                f.ValorLiquidoRetorno = :valorliquidoretorno,
                                f.OtrosGastosDeducibles = :otrosClausulaVenta,
                                f.regsusp = :regsusp,
                                f.ValorFlete = :flete,
                                f.valorseguro = :seguro,
                                f.MontoTotalCif = :totalcif,
                                f.otros = :otros
                            WHERE f.instructivo = :instructivo");

      // 3. Vincular los parámetros de forma segura
      $stmt->bindParam(":dusMoneda", $datos["dusMoneda"], PDO::PARAM_INT);
      $stmt->bindParam(":ModalidadVenta", $datos["ModalidadVenta"], PDO::PARAM_INT);
      $stmt->bindParam(":ClausulaVentaTransaccion51", $datos["ClausulaVentaTransaccion51"], PDO::PARAM_INT);
      $stmt->bindParam(":CodigoFormaPago", $datos["CodigoFormaPago"], PDO::PARAM_STR);

      // Se mantiene el redondeo original, asegurando PDO::PARAM_STR para valores de tipo flotante
      $valorClausulaVenta = round((float)$datos["ValorClausulaVenta"], 2);
      $stmt->bindParam(":ValorClausulaVenta", $valorClausulaVenta, PDO::PARAM_STR);

      $comisionesEnElExterior = round((float)$datos["ComisionesEnElExterior"], 2);
      $stmt->bindParam(":ComisionesEnElExterior", $comisionesEnElExterior, PDO::PARAM_STR);

      $valorTotalFOB = round((float)$datos["ValorTotalFOB"], 2);
      $stmt->bindParam(":ValorTotalFOB", $valorTotalFOB, PDO::PARAM_STR);

      $stmt->bindParam(":fechapago", $datos["fechapago"], PDO::PARAM_STR);

      $valorLiquidoRetorno = round((float)$datos["valorliquidoretorno"], 2);
      $stmt->bindParam(":valorliquidoretorno", $valorLiquidoRetorno, PDO::PARAM_STR);

      $otrosClausulaVenta = round((float)$datos["otrosClausulaVenta"], 2);
      $stmt->bindParam(":otrosClausulaVenta", $otrosClausulaVenta, PDO::PARAM_STR);

      $stmt->bindParam(":regsusp", $datos["regsusp"], PDO::PARAM_INT);

      $flete = round((float)$datos["flete"], 2);
      $stmt->bindParam(":flete", $flete, PDO::PARAM_STR);

      $seguro = round((float)$datos["seguro"], 2);
      $stmt->bindParam(":seguro", $seguro, PDO::PARAM_STR);

      $totalcif = round((float)$datos["totalcif"], 2);
      $stmt->bindParam(":totalcif", $totalcif, PDO::PARAM_STR);

      $otros = round((float)$datos["otros"], 2);
      $stmt->bindParam(":otros", $otros, PDO::PARAM_STR);

      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);

      // 4. Ejecutar la consulta
      if ($stmt->execute()) {
        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return "ok";
      } else {
        $json = array(
          "status" => 404,
          "detalle" => $stmt->errorInfo()
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return;
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::actantecedentesfinancieros (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Actualiza los totales de un instructivo.
   * 
   * @param string $tabla Tabla de totales
   * @param array $datos Arreglo asociativo con los datos a actualizar
   * @return string|void Retorna "ok" si tiene éxito, o vacío en caso de error
   */
  static public function actdustotales($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta de actualización
      $stmt = $db->prepare("UPDATE $tabla
                            SET totalitems = :totalitems,
                                totalbultos = :totalbultos,
                                pesototaldeclaracion = :pesototal,
                                valorfobtotal = :valorfobtotal,
                                segurototal = :segurototal,
                                flete = :fletetotal,
                                valorciftotal = :valorciftotal,
                                obsgenerales = :obsgenerales
                            WHERE instructivo = :instructivo");

      // 3. Vincular los parámetros de forma segura
      $stmt->bindParam(":totalitems", $datos["totalitems"], PDO::PARAM_STR);
      $stmt->bindParam(":totalbultos", $datos["totalbultos"], PDO::PARAM_STR);

      // Asegurar que los flotantes no pierdan decimales
      $pesototal = round((float)$datos["pesototal"], 2);
      $stmt->bindParam(":pesototal", $pesototal, PDO::PARAM_STR);

      $valorfobtotal = round((float)$datos["valorfobtotal"], 2);
      $stmt->bindParam(":valorfobtotal", $valorfobtotal, PDO::PARAM_STR);

      $segurototal = round((float)$datos["segurototal"], 2);
      $stmt->bindParam(":segurototal", $segurototal, PDO::PARAM_STR);

      $fletetotal = round((float)$datos["fletetotal"], 2);
      $stmt->bindParam(":fletetotal", $fletetotal, PDO::PARAM_STR);

      $valorciftotal = round((float)$datos["valorciftotal"], 2);
      $stmt->bindParam(":valorciftotal", $valorciftotal, PDO::PARAM_STR);

      $stmt->bindParam(":obsgenerales", $datos["obsgenerales"], PDO::PARAM_STR);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);

      // 4. Ejecutar la consulta
      if ($stmt->execute()) {
        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return "ok";
      } else {
        $json = array(
          "status" => 404,
          "detalle" => $stmt->errorInfo()
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return;
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::actdustotales (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Actualiza el código de despacho interno.
   * 
   * @param string $tabla Tabla de despacho
   * @param array $datos Arreglo asociativo con los datos a actualizar
   * @return string|void Retorna "ok" si tiene éxito, o vacío en caso de error
   */
  static public function actcoddesp($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      $db->beginTransaction();

      // 2. Preparar la consulta de actualización principal
      $stmt = $db->prepare("UPDATE $tabla 
                            SET numerointernodedespacho = :numero
                            WHERE instructivo = :instructivo");

      // 3. Vincular los parámetros de forma segura
      $stmt->bindParam(":numero", $datos["numero"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);

      // 4. Ejecutar la consulta
      if (!$stmt->execute()) {
        $db->rollBack();
        $json = array(
          "status" => 404,
          "detalle" => $stmt->errorInfo()
        );
        echo json_encode($json, true);
        $stmt->closeCursor();
        $stmt = null;
        $db = null;
        return;
      }
      $stmt->closeCursor();

      // 5. Bloquear atómicamente el número en la piscina del agente
      $stmt2 = $db->prepare("UPDATE agentes_codigosdespacho_detalle d
                             INNER JOIN agentes_codigosdespacho c ON c.id = d.codigocarga
                             INNER JOIN agentes b ON b.id = c.agente
                             INNER JOIN dus_encabezado a ON a.codigodespachador = b.codigoagente
                             SET d.estado = 2, d.instructivo = :instructivo1
                             WHERE d.numero = :numero
                             AND a.instructivo = :instructivo2
                             AND d.estado = 1");
      
      $stmt2->bindParam(":numero", $datos["numero"], PDO::PARAM_INT);
      $stmt2->bindParam(":instructivo1", $datos["instructivo"], PDO::PARAM_INT);
      $stmt2->bindParam(":instructivo2", $datos["instructivo"], PDO::PARAM_INT);
      
      if (!$stmt2->execute() || $stmt2->rowCount() === 0) {
        $db->rollBack();
        $json = array(
          "status" => 409,
          "detalle" => "Conflict: The DUS number is no longer available."
        );
        echo json_encode($json, true);
        $stmt2->closeCursor();
        $stmt2 = null;
        $db = null;
        return;
      }
      $stmt2->closeCursor();

      $db->commit();
      $stmt = null;
      $stmt2 = null;
      $db = null;

      return "ok";

    } catch (\Throwable $e) {
      if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
      }
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      if (isset($stmt2) && $stmt2 !== null) {
        $stmt2->closeCursor();
        $stmt2 = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::actcoddesp (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Actualiza la información de temperatura de un instructivo.
   * 
   * @param string $tabla Tabla de temperaturas
   * @param array $datos Arreglo asociativo con los datos a actualizar
   * @return string|void Retorna "ok" si tiene éxito, o vacío en caso de error
   */
  static public function actdustemperatura($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta de actualización
      $stmt = $db->prepare("UPDATE $tabla
                            SET humedad = :humedad,
                                co2 = :co2,
                                o2 = :o2,
                                tipoatmosfera = :atmosfera,
                                frio = :frio,
                                gcelsius = :gcelsius,
                                ventilacion = :ventilacion,
                                opcventilacion = :opcventilacion
                            WHERE instructivo = :instructivo");

      // 3. Vincular los parámetros de forma segura
      $stmt->bindParam(":humedad", $datos["humedad"], PDO::PARAM_INT);
      $stmt->bindParam(":co2", $datos["co2"], PDO::PARAM_INT);
      $stmt->bindParam(":o2", $datos["o2"], PDO::PARAM_INT);
      $stmt->bindParam(":atmosfera", $datos["atmosfera"], PDO::PARAM_INT);
      $stmt->bindParam(":frio", $datos["frio"], PDO::PARAM_INT);
      $stmt->bindParam(":gcelsius", $datos["gcelsius"], PDO::PARAM_INT);
      $stmt->bindParam(":ventilacion", $datos["ventilacion"], PDO::PARAM_INT);
      $stmt->bindParam(":opcventilacion", $datos["opcventilacion"], PDO::PARAM_INT);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);

      // 4. Ejecutar la consulta
      if ($stmt->execute()) {
        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return "ok";
      } else {
        $json = array(
          "status" => 404,
          "detalle" => $stmt->errorInfo()
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return;
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::actdustemperatura (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Actualiza el estado del instructivo y los datos de aceptación aduanera.
   * 
   * @param string $tabla Nombre de la tabla (no utilizado internamente, se usa dus_encabezado y dus)
   * @param array $datos Arreglo asociativo con los datos de aduana y el instructivo
   * @return string "ok" si tiene éxito, "error" si falla
   */
  static public function update($tabla, $datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta de actualización en dus_encabezado
      $stmt = $db->prepare("UPDATE dus_encabezado
                            SET estado = 2,
                                status_proceso = 2,
                                aduanadespacho = :ident,
                                aduanadv = :dvd,
                                aduanaenc = :encriptado,
                                aduanafecha = :fecha
                            WHERE instructivo = :instructivo");

      // 3. Vincular los parámetros de forma segura
      $stmt->bindParam(":ident", $datos["ident"], PDO::PARAM_STR);
      $stmt->bindParam(":dvd", $datos["dvd"], PDO::PARAM_STR);
      $stmt->bindParam(":encriptado", $datos["encriptado"], PDO::PARAM_STR);
      $stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);
      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);

      // 4. Ejecutar la consulta principal
      if ($stmt->execute()) {
        $stmt->closeCursor();

        // 5. Actualizar estado en tabla dus
        $stmt_dus = $db->prepare("UPDATE dus SET status = 2 WHERE id = :instructivo");
        $stmt_dus->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
        $stmt_dus->execute();
        $stmt_dus->closeCursor();
        $stmt_dus = null;

        // 6. Liberar conexión
        $stmt = null;
        $db = null;

        // 7. Preparar almacenamiento físico y registro de archivos (Método heredado)
        self::prepararAlmacenamiento($datos["interno"], $datos["ident"]);

        return "ok";
      } else {
        $errorInfo = $stmt->errorInfo();
        $json = array(
          "status" => 400,
          "detalle" => "Error al actualizar dus_encabezado: " . ($errorInfo[2] ?? "Error desconocido")
        );

        echo json_encode($json, true);

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return "error";
      }
    } catch (\Throwable $e) {
      if (isset($stmt_dus) && $stmt_dus !== null) {
        $stmt_dus->closeCursor();
        $stmt_dus = null;
      }
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::update (Tabla: $tabla) - " . $e->getMessage());
      return "error";
    }
  }

  /**
   * Actualización manual de la aceptación de un DUS.
   * Se utiliza cuando los datos se obtienen de forma externa o manual.
   * Actualiza numerointernodedespacho, datos de aduana y cambia estado a 2 (ACTIVO).
   * 
   * @param array $datos Arreglo con: interno (instructivo), numero_interno, ident, dvd, encriptado, fecha
   * @return array|string Retorna arreglo con status "ok" o string "error"
   */
  static public function manualUpdateAceptacion($datos)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 0. Búsqueda inteligente del código encriptado más cercano por fecha
      // Esto permite que el sistema "herede" un token de encriptación válido de Aduana
      $stmt_enc = $db->prepare("SELECT aduanaenc 
                                FROM dus_encabezado 
                                WHERE aduanaenc IS NOT NULL AND aduanaenc != '' 
                                ORDER BY ABS(DATEDIFF(aduanafecha, :fecha)) ASC 
                                LIMIT 1");
      $stmt_enc->bindValue(":fecha", $datos["fecha"], PDO::PARAM_STR);
      $stmt_enc->execute();
      $encriptado_encontrado = $stmt_enc->fetchColumn();
      $stmt_enc->closeCursor();
      $stmt_enc = null;

      if (!$encriptado_encontrado) {
        $encriptado_encontrado = "";
        error_log("manualUpdateAceptacion: No se encontró ningún código encriptado previo en la BD.");
      } else {
        error_log("manualUpdateAceptacion: Se encontró código encriptado por proximidad de fecha: " . substr($encriptado_encontrado, 0, 10) . "...");
      }

      $stmt_check = $db->prepare("SELECT COUNT(*) FROM dus_encabezado WHERE instructivo = :instructivo");
      $stmt_check->bindValue(":instructivo", $datos["interno"], PDO::PARAM_INT);
      $stmt_check->execute();
      $exists = $stmt_check->fetchColumn();
      $stmt_check->closeCursor();
      $stmt_check = null;

      $db->beginTransaction();

      if ($exists == 0) {
        $stmt = $db->prepare("INSERT INTO dus_encabezado (instructivo, estado, status_proceso, numerointernodedespacho, aduanadespacho, aduanadv, aduanaenc, aduanafecha) 
                              VALUES (:instructivo, 2, 2, :numero_interno, :ident, :dvd, :encriptado, :fecha)");
        error_log("manualUpdateAceptacion: Record NOT found in dus_encabezado, using INSERT for instructivo: " . $datos["interno"]);
      } else {
        $stmt = $db->prepare("UPDATE dus_encabezado
                              SET estado = 2,
                                  status_proceso = 2,
                                  numerointernodedespacho = :numero_interno,
                                  aduanadespacho = :ident,
                                  aduanadv = :dvd,
                                  aduanaenc = :encriptado,
                                  aduanafecha = :fecha
                              WHERE instructivo = :instructivo");
        error_log("manualUpdateAceptacion: Record found in dus_encabezado, using UPDATE for instructivo: " . $datos["interno"]);
      }

      $stmt->bindValue(":numero_interno", $datos["numero_interno"], PDO::PARAM_STR);
      $stmt->bindValue(":ident", $datos["ident"], PDO::PARAM_STR);
      $stmt->bindValue(":dvd", $datos["dvd"], PDO::PARAM_STR);
      $stmt->bindValue(":encriptado", $encriptado_encontrado, PDO::PARAM_STR);
      $stmt->bindValue(":fecha", $datos["fecha"], PDO::PARAM_STR);
      $stmt->bindValue(":instructivo", $datos["interno"], PDO::PARAM_INT);

      if (!$stmt->execute()) {
        $errorInfo = $stmt->errorInfo();
        error_log("manualUpdateAceptacion: Error executing dus_encabezado update/insert: " . ($errorInfo[2] ?? "Unknown error"));
        throw new \Exception("Error al actualizar dus_encabezado");
      }

      $affected1 = $stmt->rowCount();
      error_log("manualUpdateAceptacion: dus_encabezado affected rows: " . $affected1);
      $stmt->closeCursor();
      $stmt = null;

      // 2. Actualizar tabla dus (status = 2 para indicar que está activo/aceptado)
      $stmt_dus = $db->prepare("UPDATE dus SET status = 2 WHERE id = :instructivo");
      $stmt_dus->bindValue(":instructivo", $datos["interno"], PDO::PARAM_INT);

      if (!$stmt_dus->execute()) {
        $errorInfo = $stmt_dus->errorInfo();
        error_log("manualUpdateAceptacion: Error executing dus update: " . ($errorInfo[2] ?? "Unknown error"));
        throw new \Exception("Error al actualizar tabla dus");
      }

      $affected2 = $stmt_dus->rowCount();
      error_log("manualUpdateAceptacion: dus affected rows: " . $affected2);
      $stmt_dus->closeCursor();
      $stmt_dus = null;

      $db->commit();
      error_log("manualUpdateAceptacion: Transaction committed successfully for instructivo: " . $datos["interno"]);

      $db = null;

      return array(
        "status" => "ok",
        "affected_enc" => $affected1,
        "affected_dus" => $affected2,
        "debug_datos" => $datos
      );
    } catch (\Throwable $th) {
      if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
      }

      // Limpieza de cursores en caso de excepción
      if (isset($stmt_enc) && $stmt_enc !== null) {
        $stmt_enc->closeCursor();
        $stmt_enc = null;
      }
      if (isset($stmt_check) && $stmt_check !== null) {
        $stmt_check->closeCursor();
        $stmt_check = null;
      }
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      if (isset($stmt_dus) && $stmt_dus !== null) {
        $stmt_dus->closeCursor();
        $stmt_dus = null;
      }

      $db = null;
      error_log("manualUpdateAceptacion FATAL ERROR: " . $th->getMessage());
      return "error: " . $th->getMessage();
    }
  }


  /**
   * Realiza un borrado lógico (estado = 0) sobre un registro por su ID.
   * 
   * @param string $tabla Nombre de la tabla
   * @param int $id ID del registro a borrar lógicamente
   * @return string|void Retorna "ok" si tiene éxito, o vacío en caso de error
   */
  static public function delete($tabla, $id)
  {
    // 1. Instanciar y proteger la conexión a la base de datos
    $db = Conexion::conectar();

    try {
      // 2. Preparar la consulta
      $stmt = $db->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);

      // 3. Ejecutar y retornar
      if ($stmt->execute()) {
        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return "ok";
      } else {
        $errorInfo = $stmt->errorInfo();
        error_log("ModeloDus::delete (Tabla: $tabla) - Error: " . ($errorInfo[2] ?? "Desconocido"));

        $stmt->closeCursor();
        $stmt = null;
        $db = null;

        return;
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::delete (Tabla: $tabla) - " . $e->getMessage());
      return;
    }
  }

  /**
   * Elimina (cambia estado a 0) los registros relacionados con un instructivo DUS.
   *
   * Esta función se ejecuta al inicio del proceso de guardado de la legalización para limpiar
   * los registros existentes antes de intentar reinsertarlos o actualizarlos.
   * 
   * @param string $tabla Nombre de la tabla principal (no utilizada internamente)
   * @param int $id ID del instructivo
   * @return string "ok" si se ejecuta correctamente
   */
  static public function deleteitem($tabla, $id)
  {
    $db = Conexion::conectar();

    $tablas = [
      'dus_contenedores',
      /*
       * Descomentado en 2026-05-20:
       * El frontend ahora llama correctamente a actDocTrans() en el instructivo de embarque 
       * (y a actDoc() en legalización), reinsertando la línea actualizada. Por lo tanto,
       * la línea antigua debe pasar a estado = 0 para evitar duplicados.
       */
      'dus_documentos_de_transporte',
      'dus_items',
      'dus_item_listadeatributoproducto',
      'dus_item_Observaciones',
      'dus_bultos',
      'dus_vistosbuenos'
    ];

    try {
      foreach ($tablas as $t) {
        $stmt = $db->prepare("UPDATE $t SET estado = 0 WHERE instructivo = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        if (!$stmt->execute()) {
          $errorInfo = $stmt->errorInfo();
          error_log("ModeloDus::deleteitem - Error actualizando $t: " . ($errorInfo[2] ?? "Desconocido"));
        }
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      return "ok";
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::deleteitem - " . $e->getMessage());
      return "ok"; // Se preserva el comportamiento legacy de retornar ok aunque falle un item
    }
  }

  /**
   * Elimina (cambia estado a 0) los registros relacionados con un instructivo DUS (versión INS).
   * 
   * Función similar a deleteitem, utilizada para limpiar registros asociados a un instructivo
   * antes de realizar actualizaciones o reinserciones.
   * 
   * @param string $tabla Nombre de la tabla principal
   * @param int $id ID del instructivo
   * @return string "ok" si se ejecuta correctamente.
   */
  static public function deleteitemins($tabla, $id)
  {
    $db = Conexion::conectar();

    $tablas = [
      'dus_contenedores',
      'dus_items',
      'dus_item_listadeatributoproducto',
      'dus_item_Observaciones',
      'dus_bultos',
      'dus_vistosbuenos'
    ];

    try {
      foreach ($tablas as $t) {
        $stmt = $db->prepare("UPDATE $t SET estado = 0 WHERE instructivo = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        if (!$stmt->execute()) {
          $errorInfo = $stmt->errorInfo();
          error_log("ModeloDus::deleteitemins - Error actualizando $t: " . ($errorInfo[2] ?? "Desconocido"));
        }
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      return "ok";
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;

      error_log("Excepción en ModeloDus::deleteitemins - " . $e->getMessage());
      return "ok";
    }
  }

  /**
   * Anula un instructivo realizando un cambio de estado lógico (soft delete).
   *
   * @param int $id ID del instructivo
   * @param int $estado Estado de auditoría para la tabla de anulados
   * @param int $resolucion Número de resolución de aduana (0 por defecto)
   * @param string $motivo Texto explicando la razón de la anulación
   * @return string "ok", "resolucion_duplicada", "condicion_no_cumplida" o "error_db_..."
   */
  static public function anularInstructivo($id, $estado, $resolucion = 0, $motivo = "")
  {
    $conexion = Conexion::conectar();
    $conexion->beginTransaction();

    try {
      // 1. Validar que la resolución sea única
      if ($resolucion > 0) {
        $stmt_check = $conexion->prepare("SELECT id FROM dus_anulados WHERE resolucion = :resolucion");
        $stmt_check->bindParam(":resolucion", $resolucion, PDO::PARAM_INT);
        $stmt_check->execute();
        if ($stmt_check->rowCount() > 0) {
          $conexion->rollBack();
          $stmt_check->closeCursor();
          $stmt_check = null;
          $conexion = null;
          return "resolucion_duplicada";
        }
        $stmt_check->closeCursor();
        $stmt_check = null;
      }

      // 3. CAMBIO FINAL DE ESTATUS (Última palabra)
      $sql_dus = "UPDATE dus SET status = 4 WHERE id = :id";
      $stmt_dus = $conexion->prepare($sql_dus);
      $stmt_dus->bindParam(":id", $id, PDO::PARAM_INT);
      $stmt_dus->execute();
      $stmt_dus->closeCursor();
      $stmt_dus = null;

      // 4. Verificar estado final (fresco)
      $stmt_verif = $conexion->prepare("SELECT status FROM dus WHERE id = :id");
      $stmt_verif->bindParam(":id", $id, PDO::PARAM_INT);
      $stmt_verif->execute();
      $res_v = $stmt_verif->fetch();
      $stmt_verif->closeCursor();
      $stmt_verif = null;

      if ($res_v && $res_v["status"] == 4) {
        // Asegurar Trazabilidad
        $stmt_audit = $conexion->prepare("SELECT id FROM dus_anulados WHERE instructivo = :id");
        $stmt_audit->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt_audit->execute();
        $rowCountAudit = $stmt_audit->rowCount();
        $stmt_audit->closeCursor();
        $stmt_audit = null;

        if ($rowCountAudit == 0) {
          $sql_anulado = "INSERT INTO dus_anulados (instructivo, resolucion, estado, motivo) VALUES (:instructivo, :resolucion, :estado, :motivo)";
          $stmt_anulado = $conexion->prepare($sql_anulado);
          $stmt_anulado->bindParam(":instructivo", $id, PDO::PARAM_INT);
          $stmt_anulado->bindParam(":resolucion", $resolucion, PDO::PARAM_INT);
          $stmt_anulado->bindParam(":estado", $estado, PDO::PARAM_INT);
          $stmt_anulado->bindParam(":motivo", $motivo, PDO::PARAM_STR);
          $stmt_anulado->execute();
          $stmt_anulado->closeCursor();
          $stmt_anulado = null;
        }

        $conexion->commit();
        $conexion = null;
        return "ok";
      } else {
        $conexion->rollBack();
        $conexion = null;
        return "condicion_no_cumplida";
      }
    } catch (\Throwable $e) {
      if (isset($conexion) && $conexion->inTransaction()) {
        $conexion->rollBack();
      }
      if (isset($stmt_check) && $stmt_check !== null) {
        $stmt_check->closeCursor();
        $stmt_check = null;
      }
      if (isset($stmt_dus) && $stmt_dus !== null) {
        $stmt_dus->closeCursor();
        $stmt_dus = null;
      }
      if (isset($stmt_verif) && $stmt_verif !== null) {
        $stmt_verif->closeCursor();
        $stmt_verif = null;
      }
      if (isset($stmt_audit) && $stmt_audit !== null) {
        $stmt_audit->closeCursor();
        $stmt_audit = null;
      }
      if (isset($stmt_anulado) && $stmt_anulado !== null) {
        $stmt_anulado->closeCursor();
        $stmt_anulado = null;
      }
      $conexion = null;
      error_log("Excepción en ModeloDus::anularInstructivo - " . $e->getMessage());
      return "error_db_" . $e->getMessage();
    }
  }

  /**
   * Prepara la estructura de directorios y registra los archivos físicos esperados para un instructivo.
   *
   * @param int $id_dus ID del instructivo
   * @param string $numero_dus Número de aceptación DUS o identificador aduanero
   * @return void
   */
  public static function prepararAlmacenamiento($id_dus, $numero_dus)
  {
    $db = Conexion::conectar();
    try {
      $stmt_enc = $db->prepare("SELECT codigodespachador, aduanadespacho, numerointernodedespacho FROM dus_encabezado WHERE instructivo = :id_dus LIMIT 1");
      $stmt_enc->bindParam(":id_dus", $id_dus, PDO::PARAM_INT);
      $stmt_enc->execute();
      $enc = $stmt_enc->fetch(PDO::FETCH_OBJ);
      $stmt_enc->closeCursor();
      $stmt_enc = null;

      $codigodespachador = $enc ? $enc->codigodespachador : 'N/A';
      $aduanadespacho = $enc ? $enc->aduanadespacho : $numero_dus;
      $numerointerno = $enc ? $enc->numerointernodedespacho : 'N/A';

      $ruta_base = $_SERVER['DOCUMENT_ROOT'] . "/DocDus/";
      if (empty($_SERVER['DOCUMENT_ROOT'])) {
        $ruta_base = __DIR__ . "/../DocDus/";
      }

      $carpeta_agente = $ruta_base . $codigodespachador . "/";
      $carpeta_interno = $carpeta_agente . $numerointerno . "/";

      if (!file_exists($carpeta_interno)) {
        mkdir($carpeta_interno, 0755, true);
      }

      $archivos = [
        ['tipo' => 'LEG',       'nombre' => "Leg_" . $aduanadespacho . ".pdf"],
        ['tipo' => 'FULL-SET',  'nombre' => $aduanadespacho . ".pdf"]
      ];

      foreach ($archivos as $archivo) {
        $ruta_relativa = "DocDus/" . $codigodespachador . "/" . $numerointerno . "/" . $archivo['nombre'];

        // 1. Usamos INSERT IGNORE para evitar errores de duplicidad si el proceso se repite (ej. polling en DUS 202)
        $stmt = $db->prepare("INSERT IGNORE INTO dus_archivos (id_dus, codigodespachador, numero_despacho, aduanadespacho, nombre_archivo, tipo_archivo, ruta, estado) 
                                                VALUES (:id_dus, :codigodespachador, :numero_despacho, :aduanadespacho, :nombre_archivo, :tipo_archivo, :ruta, 1)");

        $stmt->bindParam(":id_dus", $id_dus, PDO::PARAM_INT);
        $stmt->bindParam(":codigodespachador", $codigodespachador, PDO::PARAM_STR);
        $stmt->bindParam(":numero_despacho", $numerointerno, PDO::PARAM_STR);
        $stmt->bindParam(":aduanadespacho", $aduanadespacho, PDO::PARAM_STR);
        $stmt->bindParam(":nombre_archivo", $archivo['nombre'], PDO::PARAM_STR);
        $stmt->bindParam(":tipo_archivo", $archivo['tipo'], PDO::PARAM_STR);
        $stmt->bindParam(":ruta", $ruta_relativa, PDO::PARAM_STR);
        $stmt->execute();
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;
    } catch (\Throwable $e) {
      if (isset($stmt_enc) && $stmt_enc !== null) {
        $stmt_enc->closeCursor();
        $stmt_enc = null;
      }
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;
      error_log("Excepción en ModeloDus::prepararAlmacenamiento - " . $e->getMessage());
    }
  }

  /**
   * Obtiene la información de trazabilidad sobre la anulación de un instructivo.
   *
   * @param int $id ID del instructivo
   * @return array|bool Arreglo asociativo con el registro de anulación, o falso si falla/no existe
   */
  public static function showAnulacion($id)
  {
    $db = Conexion::conectar();
    try {
      $stmt = $db->prepare("SELECT * FROM dus_anulados WHERE instructivo = :id ORDER BY id DESC LIMIT 1");
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);
      $stmt->execute();
      $result = $stmt->fetch(PDO::FETCH_ASSOC);
      $stmt->closeCursor();
      $stmt = null;
      $db = null;
      return $result;
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;
      error_log("Excepción en ModeloDus::showAnulacion - " . $e->getMessage());
      return false;
    }
  }

  /**
   * Actualiza (o inserta) un documento de transporte inline (UX Lateral)
   *
   * @param array $datos
   * @return string|bool
   */
  public static function actualizarDocTransporteInline($datos)
  {
    $db = Conexion::conectar();
    try {
      // Validar si existe la secuencia para ese instructivo
      $checkStmt = $db->prepare("SELECT id FROM dus_documentos_de_transporte WHERE instructivo = :instructivo AND secuencia = :secuencia LIMIT 1");
      $checkStmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $checkStmt->bindParam(":secuencia", $datos["secuencia"], PDO::PARAM_INT);
      $checkStmt->execute();
      $exists = $checkStmt->fetch();
      $checkStmt->closeCursor();
      $checkStmt = null;

      if ($exists) {
        $stmt = $db->prepare("UPDATE dus_documentos_de_transporte 
                              SET nombrenave = :nombrenave, rutanumerodenave = :rutanumerodenave, numerodocumento = :numerodocumento, fecha = :fecha
                              WHERE instructivo = :instructivo AND secuencia = :secuencia");
      } else {
        $stmt = $db->prepare("INSERT INTO dus_documentos_de_transporte (instructivo, secuencia, nombrenave, rutanumerodenave, numerodocumento, fecha, estado) 
                              VALUES (:instructivo, :secuencia, :nombrenave, :rutanumerodenave, :numerodocumento, :fecha, 1)");
      }

      $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_INT);
      $stmt->bindParam(":secuencia", $datos["secuencia"], PDO::PARAM_INT);
      $stmt->bindParam(":nombrenave", $datos["nombrenave"], PDO::PARAM_STR);
      $stmt->bindParam(":rutanumerodenave", $datos["rutanumerodenave"], PDO::PARAM_STR);
      $stmt->bindParam(":numerodocumento", $datos["numerodocumento"], PDO::PARAM_STR);
      $stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);

      if ($stmt->execute()) {
        $stmt->closeCursor();
        $stmt = null;
        $db = null;
        return "ok";
      } else {
        $err = $stmt->errorInfo();
        $stmt->closeCursor();
        $stmt = null;
        $db = null;
        error_log("Error sql actualizarDocTransporteInline: " . print_r($err, true));
        return "error";
      }
    } catch (\Throwable $e) {
      if (isset($stmt) && $stmt !== null) {
        $stmt->closeCursor();
        $stmt = null;
      }
      $db = null;
      error_log("Excepción en ModeloDus::actualizarDocTransporteInline - " . $e->getMessage());
      return "error";
    }
  }
}
