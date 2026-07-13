<?php
require_once "conexion.php";

class ModeloControlembarque
{
  static public function createencabezadoftp($tabla, $datos) {
        $conexion = Conexion::conectar();
        
        // 1. Verificamos si la guía ya existe para este cliente
        $stmtCheck = $conexion->prepare("SELECT id FROM $tabla WHERE numero_guia = :numero_guia AND cliente = :cliente");
        $stmtCheck->bindParam(":numero_guia", $datos["numero_guia"], PDO::PARAM_STR);
        $stmtCheck->bindParam(":cliente", $datos["cliente"], PDO::PARAM_STR);
        $stmtCheck->execute();
        $existe = $stmtCheck->fetch(PDO::FETCH_ASSOC);
        $stmtCheck->closeCursor();

        if ($existe) {
            $id_cab = $existe['id'];

            // Limpiar históricos para evitar duplicidad de pallets
            $conexion->prepare("DELETE FROM ftp_det WHERE id_cab = $id_cab")->execute();
            $conexion->prepare("DELETE FROM ftp_sag WHERE id_cab = $id_cab")->execute();
            $conexion->prepare("DELETE FROM ftp_total WHERE id_cab = $id_cab")->execute();

            $sql = "UPDATE $tabla SET 
                        tipo_envio = :tipo_envio, 
                        tipo_carga = :tipo_carga, 
                        dus = :dus, 
                        fecha_emision_guia = :fecha_emision_guia, 
                        referencia_exportador = :referencia_exportador, 
                        moto_nave = :moto_nave, 
                        codigo_puerto_embarque = :codigo_puerto_embarque, 
                        puerto_embarque = :puerto_embarque, 
                        codigo_puerto_destino = :codigo_puerto_destino, 
                        puerto_destino = :puerto_destino, 
                        patente = :patente, 
                        codigo_inspeccion = :codigo_inspeccion, 
                        descripcion_inspeccion = :descripcion_inspeccion, 
                        folio_sag = :folio_sag, 
                        nombre_planta = :nombre_planta, 
                        codigo_consignatario = :codigo_consignatario, 
                        nombre_consignatario = :nombre_consignatario, 
                        rut_chofer = :rut_chofer, 
                        nombre_chofer = :nombre_chofer, 
                        celular_chofer = :celular_chofer, 
                        vgm = :vgm, 
                        patente_carro = :patente_carro,
                        archivo = :archivo, 
                        fecha = NOW()
                    WHERE id = :id";
            
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(":id", $id_cab, PDO::PARAM_INT);
        } else {
            $sql = "INSERT INTO $tabla (
                        cliente, tipo_envio, tipo_carga, dus, numero_guia, fecha_emision_guia, 
                        referencia_exportador, moto_nave, codigo_puerto_embarque, puerto_embarque, 
                        codigo_puerto_destino, puerto_destino, patente, codigo_inspeccion, 
                        descripcion_inspeccion, folio_sag, nombre_planta, codigo_consignatario, 
                        nombre_consignatario, rut_chofer, nombre_chofer, celular_chofer, vgm, 
                        patente_carro, archivo, estado
                    ) VALUES (
                        :cliente, :tipo_envio, :tipo_carga, :dus, :numero_guia, :fecha_emision_guia, 
                        :referencia_exportador, :moto_nave, :codigo_puerto_embarque, :puerto_embarque, 
                        :codigo_puerto_destino, :puerto_destino, :patente, :codigo_inspeccion, 
                        :descripcion_inspeccion, :folio_sag, :nombre_planta, :codigo_consignatario, 
                        :nombre_consignatario, :rut_chofer, :nombre_chofer, :celular_chofer, :vgm, 
                        :patente_carro, :archivo, 1
                    )";
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_STR);
            $stmt->bindParam(":numero_guia", $datos["numero_guia"], PDO::PARAM_STR);
        }

        // BINDEO COMPARTIDO
        $stmt->bindParam(":tipo_envio", $datos["tipo_envio"], PDO::PARAM_STR);
        $stmt->bindParam(":tipo_carga", $datos["tipo_carga"], PDO::PARAM_STR);
        $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_STR);
        $stmt->bindParam(":fecha_emision_guia", $datos["fecha_emision"], PDO::PARAM_STR);
        $stmt->bindParam(":referencia_exportador", $datos["ref_exportador"], PDO::PARAM_STR);
        $stmt->bindParam(":moto_nave", $datos["moto_nave"], PDO::PARAM_STR);
        $stmt->bindParam(":codigo_puerto_embarque", $datos["cod_puerto_emb"], PDO::PARAM_STR);
        $stmt->bindParam(":puerto_embarque", $datos["puerto_emb"], PDO::PARAM_STR);
        $stmt->bindParam(":codigo_puerto_destino", $datos["cod_puerto_dest"], PDO::PARAM_STR);
        $stmt->bindParam(":puerto_destino", $datos["puerto_dest"], PDO::PARAM_STR);
        $stmt->bindParam(":patente", $datos["patente"], PDO::PARAM_STR);
        $stmt->bindParam(":codigo_inspeccion", $datos["cod_inspeccion"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcion_inspeccion", $datos["desc_inspeccion"], PDO::PARAM_STR);
        $stmt->bindParam(":folio_sag", $datos["folio_sag"], PDO::PARAM_STR);
        $stmt->bindParam(":nombre_planta", $datos["nombre_planta"], PDO::PARAM_STR);
        $stmt->bindParam(":codigo_consignatario", $datos["cod_consignatario"], PDO::PARAM_STR);
        $stmt->bindParam(":nombre_consignatario", $datos["nombre_consignatario"], PDO::PARAM_STR);
        $stmt->bindParam(":rut_chofer", $datos["rut_chofer"], PDO::PARAM_STR);
        $stmt->bindParam(":nombre_chofer", $datos["nombre_chofer"], PDO::PARAM_STR);
        $stmt->bindParam(":celular_chofer", $datos["celular_chofer"], PDO::PARAM_STR);
        $stmt->bindParam(":vgm", $datos["vgm"], PDO::PARAM_STR);
        $stmt->bindParam(":patente_carro", $datos["patente_carro"], PDO::PARAM_STR);
        $stmt->bindParam(":archivo", $datos["archivo"], PDO::PARAM_STR);

        if ($stmt->execute()) {
            if (!$existe) {
                $id_cab = $conexion->lastInsertId();
            }
            $stmt->closeCursor();
            $stmt = null;
            
            $obj = new stdClass();
            $obj->id = $id_cab;
            return array($obj);
        } else {
            $err = $stmt->errorInfo();
            $stmt->closeCursor();
            $stmt = null;
            return "error";
        }
  }
  
  static public function ftpdet($tabla, $datos) {
                        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(
                      id_cab,
                      numero_guia,
                      numero_pallet,
                      secuencia_pallet,
                      codigo_especie,
                      nombre_especie,
                      codigo_variedad,
                      nombre_variedad,
                      codigo_base_pallet,
                      descripcion_base_pallet,
                      productor,
                      etiquetas,
                      unidades,
                      calibre,
                      categoria,
                      kilos_netos_caja,
                      kilos_brutos_caja,
                      fecha_embalaje,
                      contenedor,
                      sello_cia,
                      termografo,
                      fecha_registro
                  ) VALUES (
                      :id_cab,
                      :numero_guia,
                      :numero_pallet,
                      :secuencia_pallet,
                      :codigo_especie,
                      :nombre_especie,
                      :codigo_variedad,
                      :nombre_variedad,
                      :codigo_base_pallet,
                      :descripcion_base_pallet,
                      :productor,
                      :etiquetas,
                      :unidades,
                      :calibre,
                      :categoria,
                      :kilos_netos_caja,
                      :kilos_brutos_caja,
                      :fecha_embalaje,
                      :contenedor,
                      :sello_cia,
                      :termografo,
                      :fecha_registro
                  )");

                  // 2. Vinculamos los parámetros usando las claves del array $datos que preparamos en el controlador
                  $stmt->bindParam(":id_cab", $datos["id_cab"], PDO::PARAM_INT);
                  $stmt->bindParam(":numero_guia", $datos["numero_guia"], PDO::PARAM_STR);
                  $stmt->bindParam(":numero_pallet", $datos["numero_pallet"], PDO::PARAM_STR);
                  $stmt->bindParam(":secuencia_pallet", $datos["secuencia_pallet"], PDO::PARAM_INT);
                  $stmt->bindParam(":codigo_especie", $datos["codigo_especie"], PDO::PARAM_STR);
                  $stmt->bindParam(":nombre_especie", $datos["nombre_especie"], PDO::PARAM_STR);
                  $stmt->bindParam(":codigo_variedad", $datos["codigo_variedad"], PDO::PARAM_STR);
                  $stmt->bindParam(":nombre_variedad", $datos["nombre_variedad"], PDO::PARAM_STR);
                  $stmt->bindParam(":codigo_base_pallet", $datos["codigo_base_pallet"], PDO::PARAM_STR);
                  $stmt->bindParam(":descripcion_base_pallet", $datos["descripcion_base_pallet"], PDO::PARAM_STR);
                  $stmt->bindParam(":productor", $datos["productor"], PDO::PARAM_STR);
                  $stmt->bindParam(":etiquetas", $datos["etiquetas"], PDO::PARAM_STR);
                  $stmt->bindParam(":unidades", $datos["unidades"], PDO::PARAM_STR);
                  $stmt->bindParam(":calibre", $datos["calibre"], PDO::PARAM_STR);
                  $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
                  $stmt->bindParam(":kilos_netos_caja", $datos["kilos_netos_caja"], PDO::PARAM_STR);
                  $stmt->bindParam(":kilos_brutos_caja", $datos["kilos_brutos_caja"], PDO::PARAM_STR);
                  $stmt->bindParam(":fecha_embalaje", $datos["fecha_embalaje"], PDO::PARAM_STR);
                  $stmt->bindParam(":contenedor", $datos["contenedor"], PDO::PARAM_STR);
                  $stmt->bindParam(":sello_cia", $datos["sello_cia"], PDO::PARAM_STR);
                  $stmt->bindParam(":termografo", $datos["termografo"], PDO::PARAM_STR);
                  $stmt->bindParam(":fecha_registro", $datos["fecha_registro"], PDO::PARAM_STR);


                  // 3. Ejecución y manejo de errores (Copiado exactamente de tu ejemplo)
                  if ($stmt->execute()) {
                      return "ok";
                  } else {
                      // Nota: Re-ejecutar el statement aquí puede no ser la mejor forma de capturar el error,
                      // pero lo mantengo para ser fiel a tu ejemplo.
                      // Lo ideal sería usar $stmt->errorInfo() si falla la primera ejecución.
                      $error3 = $stmt->execute();
                      $json = array(
                          "status" => 404,
                          "detalle" => $error3
                      );
                      echo json_encode($json, true);
                      return;
                  }

                  // 4. Limpieza (Copiado exactamente de tu ejemplo)
                  $stmt->closeCursor();
                  $stmt = null;
  }
  
  static public function ftpdet_masivo($tabla, $lote_datos) {
        $conexion = Conexion::conectar();
        
        try {
            $conexion->beginTransaction();
            
            $stmt = $conexion->prepare("INSERT INTO $tabla(
                id_cab, numero_guia, numero_pallet, secuencia_pallet, codigo_especie,
                nombre_especie, codigo_variedad, nombre_variedad, codigo_base_pallet,
                descripcion_base_pallet, productor, etiquetas, unidades, calibre,
                categoria, kilos_netos_caja, kilos_brutos_caja, fecha_embalaje,
                contenedor, sello_cia, termografo, fecha_registro
            ) VALUES (
                :id_cab, :numero_guia, :numero_pallet, :secuencia_pallet, :codigo_especie,
                :nombre_especie, :codigo_variedad, :nombre_variedad, :codigo_base_pallet,
                :descripcion_base_pallet, :productor, :etiquetas, :unidades, :calibre,
                :categoria, :kilos_netos_caja, :kilos_brutos_caja, :fecha_embalaje,
                :contenedor, :sello_cia, :termografo, :fecha_registro
            )");

            foreach ($lote_datos as $datos) {
                $stmt->bindParam(":id_cab", $datos["id_cab"], PDO::PARAM_INT);
                $stmt->bindParam(":numero_guia", $datos["numero_guia"], PDO::PARAM_STR);
                $stmt->bindParam(":numero_pallet", $datos["numero_pallet"], PDO::PARAM_STR);
                $stmt->bindParam(":secuencia_pallet", $datos["secuencia_pallet"], PDO::PARAM_INT);
                $stmt->bindParam(":codigo_especie", $datos["codigo_especie"], PDO::PARAM_STR);
                $stmt->bindParam(":nombre_especie", $datos["nombre_especie"], PDO::PARAM_STR);
                $stmt->bindParam(":codigo_variedad", $datos["codigo_variedad"], PDO::PARAM_STR);
                $stmt->bindParam(":nombre_variedad", $datos["nombre_variedad"], PDO::PARAM_STR);
                $stmt->bindParam(":codigo_base_pallet", $datos["codigo_base_pallet"], PDO::PARAM_STR);
                $stmt->bindParam(":descripcion_base_pallet", $datos["descripcion_base_pallet"], PDO::PARAM_STR);
                $stmt->bindParam(":productor", $datos["productor"], PDO::PARAM_STR);
                $stmt->bindParam(":etiquetas", $datos["etiquetas"], PDO::PARAM_STR);
                $stmt->bindParam(":unidades", $datos["unidades"], PDO::PARAM_STR);
                $stmt->bindParam(":calibre", $datos["calibre"], PDO::PARAM_STR);
                $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
                $stmt->bindParam(":kilos_netos_caja", $datos["kilos_netos_caja"], PDO::PARAM_STR);
                $stmt->bindParam(":kilos_brutos_caja", $datos["kilos_brutos_caja"], PDO::PARAM_STR);
                $stmt->bindParam(":fecha_embalaje", $datos["fecha_embalaje"], PDO::PARAM_STR);
                $stmt->bindParam(":contenedor", $datos["contenedor"], PDO::PARAM_STR);
                $stmt->bindParam(":sello_cia", $datos["sello_cia"], PDO::PARAM_STR);
                $stmt->bindParam(":termografo", $datos["termografo"], PDO::PARAM_STR);
                $stmt->bindParam(":fecha_registro", $datos["fecha_registro"], PDO::PARAM_STR);
                $stmt->execute();
            }

            $conexion->commit();
            $stmt->closeCursor();
            $stmt = null;
            return "ok";
        } catch (Exception $e) {
            $conexion->rollBack();
            return "error: " . $e->getMessage();
        }
  }
  
  static public function ftpsag($tabla, $datos) {

                    // 1. Preparamos la sentencia SQL con los nuevos campos
                    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(
                        id_cab,
                        folio_origen,
                        codigo_fda_planta,
                        patente_camion,
                        codigo_reg_prov_comuna,
                        nombre_comuna,
                        guia,
                        codigo_especie,
                        nombre_especie,
                        cantidad,
                        total_kilos_netos,
                        tratamiento,
                        codigo_planta,
                        glosa_planta
                    ) VALUES (
                        :id_cab,
                        :folio_origen,
                        :codigo_fda_planta,
                        :patente_camion,
                        :codigo_reg_prov_comuna,
                        :nombre_comuna,
                        :guia,
                        :codigo_especie,
                        :nombre_especie,
                        :cantidad,
                        :total_kilos_netos,
                        :tratamiento,
                        :codigo_planta,
                        :glosa_planta
                    )");

                    // 2. Vinculamos los parámetros usando las claves del nuevo array $datos
                    $stmt->bindParam(":id_cab",                 $datos["id_cab"], PDO::PARAM_INT);
                    $stmt->bindParam(":folio_origen",           $datos["folio_origen"], PDO::PARAM_STR);
                    $stmt->bindParam(":codigo_fda_planta",      $datos["codigo_fda_planta"], PDO::PARAM_STR);
                    $stmt->bindParam(":patente_camion",         $datos["patente_camion"], PDO::PARAM_STR);
                    $stmt->bindParam(":codigo_reg_prov_comuna", $datos["codigo_reg_prov_comuna"], PDO::PARAM_STR);
                    $stmt->bindParam(":nombre_comuna",          $datos["nombre_comuna"], PDO::PARAM_STR);
                    $stmt->bindParam(":guia",                   $datos["guia"], PDO::PARAM_STR);
                    $stmt->bindParam(":codigo_especie",         $datos["codigo_especie"], PDO::PARAM_STR);
                    $stmt->bindParam(":nombre_especie",         $datos["nombre_especie"], PDO::PARAM_STR);
                    $stmt->bindParam(":cantidad",               $datos["cantidad"], PDO::PARAM_STR);
                    $stmt->bindParam(":total_kilos_netos",      $datos["total_kilos_netos"], PDO::PARAM_STR);
                    $stmt->bindParam(":tratamiento",            $datos["tratamiento"], PDO::PARAM_STR);
                    $stmt->bindParam(":codigo_planta",          $datos["codigo_planta"], PDO::PARAM_STR);
                    $stmt->bindParam(":glosa_planta",           $datos["glosa_planta"], PDO::PARAM_STR);


                    // 3. Ejecución y manejo de errores (Idéntico a tu estructura original)
                    if ($stmt->execute()) {
                        return "ok";
                    } else {
                        // Se mantiene la lógica original solicitada
                        $error3 = $stmt->execute(); 
                        $json = array(
                            "status" => 404,
                            "detalle" => $error3
                        );
                        echo json_encode($json, true);
                        return;
                    }

                    // 4. Limpieza
                    $stmt->close();
                    $stmt = null;
  }

  static public function ftptotales($tabla, $datos) {

                    // 1. Preparamos la sentencia SQL con los nuevos campos
                    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(
                        id_cab,
                        guias,
                        pallets,
                        cajas
                    ) VALUES (
                        :id_cab,
                        :guias,
                        :pallets,
                        :cajas
                    )");

                    // 2. Vinculamos los parámetros usando las claves del nuevo array $datos
                    $stmt->bindParam(":id_cab",    $datos["id_cab"], PDO::PARAM_INT);
                    $stmt->bindParam(":guias",     $datos["guias"], PDO::PARAM_STR);
                    $stmt->bindParam(":pallets",   $datos["pallets"], PDO::PARAM_STR);
                    $stmt->bindParam(":cajas",     $datos["cajas"], PDO::PARAM_STR);
                   
                    // 3. Ejecución y manejo de errores (Idéntico a tu estructura original)
                    if ($stmt->execute()) {
                        return "ok";
                    } else {
                        // Se mantiene la lógica original solicitada
                        $error3 = $stmt->execute(); 
                        $json = array(
                            "status" => 404,
                            "detalle" => $error3
                        );
                        echo json_encode($json, true);
                        return;
                    }

                    // 4. Limpieza
                    $stmt->close();
                    $stmt = null;
  }



  public static function ftpdsp($tabla, $fechaInicio = null, $fechaFin = null)
  {
    $sql = "SELECT a.*, b.aduanadespacho, b.aduanadv 
            FROM ftp_cab a 
            LEFT JOIN dus_encabezado b ON b.aduanadespacho = SUBSTRING_INDEX(a.dus, '-', 1) 
            WHERE a.estado > 0";
    
    if ($fechaInicio && $fechaFin) {
        $sql .= " AND DATE(a.fecha) BETWEEN :fechaInicio AND :fechaFin";
    }

    $sql .= " ORDER BY a.estado ASC, a.fecha DESC";

    $stmt = Conexion::conectar()->prepare($sql);

    if ($fechaInicio && $fechaFin) {
        $stmt->bindParam(":fechaInicio", $fechaInicio, PDO::PARAM_STR);
        $stmt->bindParam(":fechaFin", $fechaFin, PDO::PARAM_STR);
    }

    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  public static function ftpdspdetshow($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id_cab=:id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }


  /**
   * Muestra la cabecera FTP y su cliente homologado.
   * 
   * @param string $tabla
   * @param int $id
   * @return array
   */
  public static function ftpdspshow($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT a.*, (SELECT c.id FROM clientes c WHERE c.nombre = a.cliente OR c.razon = a.cliente OR a.cliente LIKE CONCAT('%', c.nombre, '%') LIMIT 1) as id_cliente FROM $tabla a WHERE a.id=:id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  /**
   * Actualiza el estado de la cabecera del proceso FTP a procesado (estado = 2).
   * 
   * @param string $tabla
   * @param int $id
   * @return string
   */
  public static function actcabproceso($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("UPDATE ftp_cab SET estado = 2 WHERE id = :id");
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

  public static function createencabezadoproceso($tabla, $datos){

         // Asignamos la conexión a una variable para asegurar que el ID que recuperamos 
    // sea el mismo de esta ejecución y para poder usarlo en el copiado.
    $link = Conexion::conectar();

    $stmt = $link->prepare("INSERT INTO $tabla(declarado,patentedecarro,patente,celularchofer,rutchofer,nombrechofer,totalkb,totalkn,cajas,pallets,horaguia,fechaguia,guia,codigodeinspeccion,descripcioninspeccion,codigoconsignatario,nombreconsignatario,especie,nombredeplanta,vgm,foliosag,nroaocs,selloasdasag,sellocia,contenedor,tipocarga,condicion,dus,
                                                arancelvariedad,variedad,usuario,pallet1,pallet2,pallet3,termografo1,termografo2,termografo3,transmision,estado)
                                                VALUES (:declarado,:patentedecarro,:patente,:celularchofer,:rutchofer,:nombrechofer,:totalkb,:totalkn,:cajas,:pallets,:horaguia,:fechaguia,:guia,:codigodeinspeccion,:descripcioninspeccion,:codigoconsignatario,
                                                :nombreconsignatario,:especie,:nombredeplanta,:vgm,:foliosag,:nroaocs,:selloasdasag,:sellocia,:contenedor,:tipocarga,:condicion,:dus,:variedadcodigo,:variedadnombre,:usuario,
                                                :pallet1, :pallet2, :pallet3, :termografo1, :termografo2, :termografo3, :transmision, 1)");

    $stmt->bindParam(":declarado", $datos["declarado"], PDO::PARAM_INT);
    $stmt->bindParam(":patentedecarro", $datos["patentedecarro"], PDO::PARAM_STR);
    $stmt->bindParam(":patente", $datos["patente"], PDO::PARAM_STR);
    $stmt->bindParam(":celularchofer", $datos["celularchofer"], PDO::PARAM_STR);
    $stmt->bindParam(":rutchofer", $datos["rutchofer"], PDO::PARAM_STR);
    $stmt->bindParam(":nombrechofer", $datos["nombrechofer"], PDO::PARAM_STR);
    $stmt->bindParam(":totalkb", $datos["totalkb"], PDO::PARAM_STR);
    $stmt->bindParam(":totalkn", $datos["totalkn"], PDO::PARAM_STR);
    $stmt->bindParam(":cajas", $datos["cajas"], PDO::PARAM_STR);
    $stmt->bindParam(":pallets", $datos["pallets"], PDO::PARAM_STR);
    $stmt->bindParam(":horaguia", $datos["horaguia"], PDO::PARAM_STR);
    $stmt->bindParam(":fechaguia", $datos["fechaguia"], PDO::PARAM_STR);
    $stmt->bindParam(":guia", $datos["guia"], PDO::PARAM_STR);
    $stmt->bindParam(":codigodeinspeccion", $datos["codigodeinspeccion"], PDO::PARAM_STR);
    $stmt->bindParam(":descripcioninspeccion", $datos["descripcioninspeccion"], PDO::PARAM_STR);
    $stmt->bindParam(":codigoconsignatario", $datos["codigoconsignatario"], PDO::PARAM_STR);
    $stmt->bindParam(":nombreconsignatario", $datos["nombreconsignatario"], PDO::PARAM_STR);
    $stmt->bindParam(":especie", $datos["especie"], PDO::PARAM_STR);
    $stmt->bindParam(":nombredeplanta", $datos["nombredeplanta"], PDO::PARAM_STR);
    $stmt->bindParam(":vgm", $datos["vgm"], PDO::PARAM_STR);
    $stmt->bindParam(":foliosag", $datos["foliosag"], PDO::PARAM_STR);
    $stmt->bindParam(":nroaocs", $datos["nroaocs"], PDO::PARAM_STR);
    $stmt->bindParam(":selloasdasag", $datos["selloasdasag"], PDO::PARAM_STR);
    $stmt->bindParam(":sellocia", $datos["sellocia"], PDO::PARAM_STR);
    $stmt->bindParam(":contenedor", $datos["contenedor"], PDO::PARAM_STR);
    $stmt->bindParam(":tipocarga", $datos["tipocarga"], PDO::PARAM_STR);
    $stmt->bindParam(":condicion", $datos["condicion"], PDO::PARAM_STR);
    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_STR);
    $stmt->bindParam(":variedadcodigo", $datos["variedadcodigo"], PDO::PARAM_STR);
    $stmt->bindParam(":variedadnombre", $datos["variedadnombre"], PDO::PARAM_STR);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);
    $stmt->bindParam(":pallet1", $datos["pallet1"], PDO::PARAM_STR);
    $stmt->bindParam(":pallet2", $datos["pallet2"], PDO::PARAM_STR);
    $stmt->bindParam(":pallet3", $datos["pallet3"], PDO::PARAM_STR);
    $stmt->bindParam(":termografo1", $datos["termografo1"], PDO::PARAM_STR);
    $stmt->bindParam(":termografo2", $datos["termografo2"], PDO::PARAM_STR);
    $stmt->bindParam(":termografo3", $datos["termografo3"], PDO::PARAM_STR);
    $stmt->bindParam(":transmision", $datos["transmision"], PDO::PARAM_STR);

    if ($stmt->execute()) {

            // OBTENEMOS EL ID ASIGNADO (Usamos lastInsertId que es más seguro y directo)
            $idGenerado = $link->lastInsertId();
            if ( $idGenerado != 0){
                  
                   
                    // Filtrando por el valor de "transmision" y asignando el nuevo ID generado a id_cab
                    $stmtDetalle = $link->prepare("INSERT INTO controlembarque_det 
                        (id_cab, numero_guia, numero_pallet, secuencia_pallet, codigo_especie, nombre_especie, codigo_variedad, nombre_variedad, codigo_base_pallet, descripcion_base_pallet, productor, etiquetas, unidades, calibre, categoria, kilos_netos_caja, kilos_brutos_caja, fecha_embalaje, contenedor, sello_cia, termografo, fecha_registro)
                        SELECT 
                        :id_nuevo, numero_guia, numero_pallet, secuencia_pallet, codigo_especie, nombre_especie, codigo_variedad, nombre_variedad, codigo_base_pallet, descripcion_base_pallet, productor, etiquetas, unidades, calibre, categoria, kilos_netos_caja, kilos_brutos_caja, fecha_embalaje, contenedor, sello_cia, termografo, fecha_registro
                        FROM ftp_det 
                        WHERE id_cab = :id_transmision");

                    $stmtDetalle->bindParam(":id_nuevo", $idGenerado, PDO::PARAM_INT);
                    $stmtDetalle->bindParam(":id_transmision", $datos["transmision"], PDO::PARAM_STR);
                    $stmtDetalle->execute();

                    // Mantenemos tu lógica de retornar el resultado del ID
                    $stmt2 = $link->prepare("SELECT id FROM $tabla WHERE id = :id_generado");
                    $stmt2->bindParam(":id_generado", $idGenerado, PDO::PARAM_INT);
                    $stmt2->execute();
                    $resultado = $stmt2->fetchAll(PDO::FETCH_CLASS);

                    $stmt->closeCursor();
                    $stmt = null;
                    $stmt2->closeCursor();
                    $stmt2 = null;
                    $stmtDetalle->closeCursor();
                    $stmtDetalle = null;

                    return $resultado;
          } else { return "OK";}
      

    } else {
        // Registramos el error de base de datos para diagnosticar por qué falla
        $errorInfo = $stmt->errorInfo();
        error_log("Error PDO en createencabezadoproceso: " . print_r($errorInfo, true));
        return false;
    }
  }


  
  /**
   * Valida la homologación del consignatario para un cliente.
   * 
   * @param string $tabla
   * @param array $datos
   * @return array
   */
  public static function homologacionConsignatario($tabla, $datos)
  {
    $stmt = Conexion::conectar()->prepare("SELECT c.id, c.nombre, b.id as id_relacion
                                             FROM clientes a, clientes_consignatarios b, consignatarios c 
                                             WHERE a.nombre = :cliente
                                             AND a.id = b.cliente
                                             AND b.codigo = :codigo
                                             AND b.estado > 0
                                             AND b.idconsignatario = c.id;");
    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_STR);
    $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  /**
   * Valida la homologación de la especie para un cliente.
   * 
   * @param string $tabla
   * @param array $datos
   * @return array
   */
  public static function homologacionEspecie($tabla, $datos)
  {
    $stmt = Conexion::conectar()->prepare("SELECT e.id, e.codigoarancel, e.descripcion 
                                             FROM clientes a, clientes_variedades b, especiesvariedades e, variedades v 
                                             WHERE a.nombre = :cliente
                                             AND a.id = b.cliente
                                             AND b.homologacion_especie = :codigo
                                             AND b.estado > 0
                                             AND b.variedad = v.id
                                             AND v.especie = e.id;");
    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_STR);
    $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  /**
   * Valida la homologación general (variedad/arancel) de un cliente.
   * Cuenta con lógica especial para FRUSAN (validación contra tabla clientes_variedades).
   * 
   * @param string $tabla
   * @param array $datos
   * @return array
   */
  public static function homologacion($tabla, $datos)
  {
      if (strpos(strtoupper($datos["cliente"]), 'FRUSAN') !== false) {
          // Lógica Exclusiva para FRUSAN: Valida estricto contra tabla homologación clientes_variedades
          // El código de validación es la concatenación de homologacion_especie y homologacion
          $stmt = Conexion::conectar()->prepare("SELECT c.arancel
                                                  FROM clientes a, clientes_variedades b, variedades c 
                                                  where a.nombre = :cliente
                                                  AND a.id = b.cliente
                                                  AND CONCAT(IFNULL(b.homologacion_especie,''), IFNULL(b.homologacion,'')) = :codigo
                                                  AND b.estado > 0
                                                  AND b.variedad = c.id;");

          $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_STR);
          $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
          $stmt->execute();
          $result = $stmt->fetchAll(PDO::FETCH_CLASS);
          $stmt->closeCursor();
          $stmt = null;
          return $result;
      } else {
          // Lógica para todos los demás clientes: Valida directamente si existe en los catálogos maestos
          // usando el código concatenado que nos manda el frontend (e.codigo + c.codigo)
          $stmt = Conexion::conectar()->prepare("SELECT c.arancel 
                                                  FROM variedades c
                                                  JOIN especiesvariedades e ON c.especie = e.id
                                                  WHERE CONCAT(e.codigo, c.codigo) = :codigo
                                                  AND c.estado > 0");
          $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
          $stmt->execute();
          $result = $stmt->fetchAll(PDO::FETCH_CLASS);
          $stmt->closeCursor();
          $stmt = null;
          return $result;
      }
  }

  public static function obtdus($tabla, $datos)
  {
   
                                                $stmt = Conexion::conectar()->prepare("SELECT a.*, 
                                                b.ot, 
                                                c.manifiesto,
                                                e.nombreexportador,
                                                d.id as declaracion, 
                                                d.unidades,
                                                d.cliente,
                                                f.nombre,
                                                (SELECT COUNT(*) FROM controlembarque_cab aa where aa.declarado = d.id)  as cantidaddeclarado
                                                FROM dus_encabezado a, dus b, ot_puertoembarque c, declaracioncarga d, dus_exportador e, clientes f, dus_destino_y_transporte g 
                                                WHERE a.aduanadespacho = SUBSTRING_INDEX(:dus, '-', 1) 
                                                AND a.instructivo = b.id 
                                                AND b.ot = c.ot 
                                                AND c.estado = 1 
                                                AND c.manifiesto =d.manifiesto
                                                AND e.instructivo = b.id 
                                                AND e.estado = 1
                                                AND e.rutexportador = f.rut
                                                AND d.cliente = f.id
                                                AND g.instructivo =  b.id 
                                                AND g.estado = 1
                                                AND g.codigopuertoembarque51 = c.puerto");

                                               

    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }


   public static function eliminarcarga($tabla, $datos)
  {
   
          $stmt = Conexion::conectar()->prepare("DELETE FROM  controlembarque_cab  WHERE dus = :dus and guia = :guia");

                                               

    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_STR);
    $stmt->bindParam(":guia", $datos["guia"], PDO::PARAM_STR);
   
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }
  /*=============================================
  /*======== ELIMINAR UNO controlembarque   ===============
    =============================================*/
  public static function delete($tabla, $id) {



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

    public static function deleteftp($tabla, $id) {

     return "ok";
 /*
    $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla  WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    if ($stmt->execute()) { return "ok"; } else {
      print_r(Conexion::conectar()->errorInfo());
    }
    $stmt->closeCursor();
    $stmt = null;
    */
  }

  public static function deletedetalle($tabla, $id)
  {



    $stmt = Conexion::conectar()->prepare("DELETE FROM  $tabla  WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    if ($stmt->execute()) {
      return "ok";
    } else {
      print_r(Conexion::conectar()->errorInfo());
    }
    $stmt->closeCursor();
    $stmt = null;
  }

  /*=============================================
    /*======== CREAR controlembarque   ===============
    =============================================*/
  public static function create($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(
                             referenciaexportador,
                             dus,
                             numerodeguia,
                             instructivo,
                             usuario,
                             estado
                            ) VALUES (:referencia,:dus,:guia,:instructivo,:usuario,1)");

    $stmt->bindParam(":referencia", $datos["referencia"], PDO::PARAM_STR);
    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_STR);
    $stmt->bindParam(":guia", $datos["guia"], PDO::PARAM_STR);
    $stmt->bindParam(":instructivo", $datos["instructivo"], PDO::PARAM_STR);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM $tabla order by id desc limit 1 ");
      $stmt2->execute();
      $resultado = $stmt2->fetchAll(PDO::FETCH_CLASS);
      $stmt->closeCursor();
      $stmt = null;
      $stmt2->closeCursor();
      $stmt2 = null;
      return $resultado;
    } else {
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

  public static function createvariedadet($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(
                             control,especie,variedad,codigo,cajas,kilosn, kilosb, usuario,cabecera, estado
                            ) VALUES (:indice,:especie,:variedad,:codigo,:cajasdet,:totalkndet,:totalkbdet,:usuario, :cabecera,1)");

    $stmt->bindParam(":indice", $datos["indice"], PDO::PARAM_STR);
    $stmt->bindParam(":especie", $datos["especie"], PDO::PARAM_STR);
    $stmt->bindParam(":variedad", $datos["variedad"], PDO::PARAM_STR);
    $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
    $stmt->bindParam(":cajasdet", $datos["cajasdet"], PDO::PARAM_INT);
    $stmt->bindParam(":totalkndet", $datos["totalkndet"], PDO::PARAM_STR);
    $stmt->bindParam(":totalkbdet", $datos["totalkbdet"], PDO::PARAM_STR);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);
    $stmt->bindParam(":cabecera", $datos["cabecera"], PDO::PARAM_INT);


    if ($stmt->execute()) {
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM controlembarque_variedad order by id desc limit 1 ");
      $stmt2->execute();
      return $stmt2->fetchAll(PDO::FETCH_CLASS);
    } else {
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


  public static function updvariedadet($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET variedad = :variedad,codigo=:codigo,cajas=:cajasdet,kilosb= :totalkbdet, kilosn= :totalkndet WHERE id = :indice");


    $stmt->bindParam(":variedad", $datos["variedad"], PDO::PARAM_STR);
    $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
    $stmt->bindParam(":cajasdet", $datos["cajasdet"], PDO::PARAM_INT);
    $stmt->bindParam(":totalkbdet", $datos["totalkbdet"], PDO::PARAM_STR);
    $stmt->bindParam(":totalkndet", $datos["totalkndet"], PDO::PARAM_STR);
    $stmt->bindParam(":indice", $datos["indice"], PDO::PARAM_INT);


    if ($stmt->execute()) {
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM controlembarque_variedad order by id desc limit 1 ");
      $stmt2->execute();
      return $stmt2->fetchAll(PDO::FETCH_CLASS);
    } else {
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

  public static function createdetalle($tabla, $datos)
  {



    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(cabecera,numerodeguia,numerodepallet,secuenciapallet,codigodeespecie,nombreespecie,codigovariedad,
                                                                                        nombrevariedad,codigobasepallet,descripcionbasepallet,productor,etiquetas,unidades,calibre,categoria,
                                                                                        kilosnetoscaja,kilosbrutoscaja,fechaembalaje,contenedor,sellocia,termografo,usuario,estado)
                                                                      VALUES (:cabecera,:numerodeguia,:numerodepallet,:secuenciapallet,:codigodeespecie,:nombreespecie,:codigovariedad,
                                                                                                :nombrevariedad,:codigobasepallet,:descripcionbasepallet,:productor,:etiquetas,:unidades,:calibre,
                                                                                                :categoria,:kilosnetoscaja,:kilosbrutoscaja,:fechaembalaje,:contenedor,:sellocia,:termografo,:usuario, 1)");



    $stmt->bindParam(":cabecera", $datos["cabecera"], PDO::PARAM_STR);
    $stmt->bindParam(":numerodeguia", $datos["numerodeguia"], PDO::PARAM_STR);
    $stmt->bindParam(":numerodepallet", $datos["numerodepallet"], PDO::PARAM_STR);
    $stmt->bindParam(":secuenciapallet", $datos["secuenciapallet"], PDO::PARAM_STR);
    $stmt->bindParam(":codigodeespecie", $datos["codigodeespecie"], PDO::PARAM_STR);
    $stmt->bindParam(":nombreespecie", $datos["nombreespecie"], PDO::PARAM_STR);
    $stmt->bindParam(":codigovariedad", $datos["codigovariedad"], PDO::PARAM_STR);
    $stmt->bindParam(":nombrevariedad", $datos["nombrevariedad"], PDO::PARAM_STR);
    $stmt->bindParam(":codigobasepallet", $datos["codigobasepallet"], PDO::PARAM_STR);
    $stmt->bindParam(":descripcionbasepallet", $datos["descripcionbasepallet"], PDO::PARAM_STR);
    $stmt->bindParam(":productor", $datos["productor"], PDO::PARAM_STR);
    $stmt->bindParam(":etiquetas", $datos["etiquetas"], PDO::PARAM_STR);
    $stmt->bindParam(":unidades", $datos["unidades"], PDO::PARAM_STR);
    $stmt->bindParam(":calibre", $datos["calibre"], PDO::PARAM_STR);
    $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
    $stmt->bindParam(":kilosnetoscaja", $datos["kilosnetoscaja"], PDO::PARAM_STR);
    $stmt->bindParam(":kilosbrutoscaja", $datos["kilosbrutoscaja"], PDO::PARAM_STR);
    $stmt->bindParam(":fechaembalaje", $datos["fechaembalaje"], PDO::PARAM_STR);
    $stmt->bindParam(":contenedor", $datos["contenedor"], PDO::PARAM_STR);
    $stmt->bindParam(":sellocia", $datos["sellocia"], PDO::PARAM_STR);
    $stmt->bindParam(":termografo", $datos["termografo"], PDO::PARAM_STR);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);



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

  public static function createencabezado($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(declarado,patentedecarro,patente,celularchofer,rutchofer,nombrechofer,totalkb,totalkn,cajas,pallets,horaguia,fechaguia,guia,codigodeinspeccion,descripcioninspeccion,codigoconsignatario,nombreconsignatario,especie,nombredeplanta,vgm,foliosag,nroaocs,selloasdasag,sellocia,contenedor,tipocarga,condicion,dus,arancelvariedad,variedad,usuario,estado)
                                          VALUES (:declarado,:patentedecarro,:patente,:celularchofer,:rutchofer,:nombrechofer,:totalkb,:totalkn,:cajas,:pallets,:horaguia,:fechaguia,:guia,:codigodeinspeccion,:descripcioninspeccion,:codigoconsignatario,:nombreconsignatario,:especie,:nombredeplanta,:vgm,:foliosag,:nroaocs,:selloasdasag,:sellocia,:contenedor,:tipocarga,:condicion,:dus,:variedadcodigo,:variedadnombre,:usuario, 1)");


    $stmt->bindParam(":declarado", $datos["declarado"], PDO::PARAM_INT);
    $stmt->bindParam(":patentedecarro", $datos["patentedecarro"], PDO::PARAM_STR);
    $stmt->bindParam(":patente", $datos["patente"], PDO::PARAM_STR);
    $stmt->bindParam(":celularchofer", $datos["celularchofer"], PDO::PARAM_STR);
    $stmt->bindParam(":rutchofer", $datos["rutchofer"], PDO::PARAM_STR);
    $stmt->bindParam(":nombrechofer", $datos["nombrechofer"], PDO::PARAM_STR);
    $stmt->bindParam(":totalkb", $datos["totalkb"], PDO::PARAM_STR);
    $stmt->bindParam(":totalkn", $datos["totalkn"], PDO::PARAM_STR);
    $stmt->bindParam(":cajas", $datos["cajas"], PDO::PARAM_STR);
    $stmt->bindParam(":pallets", $datos["pallets"], PDO::PARAM_STR);
    $stmt->bindParam(":horaguia", $datos["horaguia"], PDO::PARAM_STR);
    $stmt->bindParam(":fechaguia", $datos["fechaguia"], PDO::PARAM_STR);
    $stmt->bindParam(":guia", $datos["guia"], PDO::PARAM_STR);
    $stmt->bindParam(":codigodeinspeccion", $datos["codigodeinspeccion"], PDO::PARAM_STR);
    $stmt->bindParam(":descripcioninspeccion", $datos["descripcioninspeccion"], PDO::PARAM_STR);
    $stmt->bindParam(":codigoconsignatario", $datos["codigoconsignatario"], PDO::PARAM_STR);
    $stmt->bindParam(":nombreconsignatario", $datos["nombreconsignatario"], PDO::PARAM_STR);
    $stmt->bindParam(":especie", $datos["especie"], PDO::PARAM_STR);
    $stmt->bindParam(":nombredeplanta", $datos["nombredeplanta"], PDO::PARAM_STR);
    $stmt->bindParam(":vgm", $datos["vgm"], PDO::PARAM_STR);
    $stmt->bindParam(":foliosag", $datos["foliosag"], PDO::PARAM_STR);
    $stmt->bindParam(":nroaocs", $datos["nroaocs"], PDO::PARAM_STR);
    $stmt->bindParam(":selloasdasag", $datos["selloasdasag"], PDO::PARAM_STR);
    $stmt->bindParam(":sellocia", $datos["sellocia"], PDO::PARAM_STR);
    $stmt->bindParam(":contenedor", $datos["contenedor"], PDO::PARAM_STR);
    $stmt->bindParam(":tipocarga", $datos["tipocarga"], PDO::PARAM_STR);
    $stmt->bindParam(":condicion", $datos["condicion"], PDO::PARAM_STR);
    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_STR);
    $stmt->bindParam(":variedadcodigo", $datos["variedadcodigo"], PDO::PARAM_STR);
    $stmt->bindParam(":variedadnombre", $datos["variedadnombre"], PDO::PARAM_STR);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_STR);

    if ($stmt->execute()) {
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM $tabla order by id desc limit 1 ");
      $stmt2->execute();
      $resultado = $stmt2->fetchAll(PDO::FETCH_CLASS);
      $stmt->closeCursor();
      $stmt = null;
      $stmt2->closeCursor();
      $stmt2 = null;
      return $resultado;
    } else {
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

  public static function syncContenedorDus($instructivo_or_dus, $contenedor)
  {
    error_log("==== SYNC_CONTENEDOR_DUS ====");
    error_log("INPUT instructivo_or_dus: " . print_r($instructivo_or_dus, true));
    error_log("INPUT contenedor: " . print_r($contenedor, true));

    if (empty($contenedor) || $contenedor == "S/I" || empty($instructivo_or_dus)) {
      error_log("SYNC_ABORTED: empty input");
      return;
    }

    $siglaLimpia = preg_replace('/[\s]/', '', strtoupper($contenedor));
    $instructivo = $instructivo_or_dus;

    // Si no es un número entero simple (es el texto del DUS, ej. "1234567-8")
    if (!is_numeric($instructivo) || strpos($instructivo, '-') !== false) {
      $dusParts = explode('-', $instructivo);
      $dusNum = $dusParts[0];
      $stmtDus = Conexion::conectar()->prepare("SELECT instructivo FROM dus_encabezado WHERE aduanadespacho = :dus");
      $stmtDus->bindParam(":dus", $dusNum, PDO::PARAM_STR);
      $stmtDus->execute();
      $resDus = $stmtDus->fetch();
      $stmtDus->closeCursor();
      $stmtDus = null;
      if ($resDus && $resDus["instructivo"]) {
        $instructivo = $resDus["instructivo"];
      } else {
        return; // No se encontró el correlativo de instructivo
      }
    }

    $instructivo = (int) $instructivo;
    if ($instructivo <= 0) return;

    // Verificamos si este contenedor ya está vinculado a este instructivo
    $stmtCheck = Conexion::conectar()->prepare("SELECT id FROM dus_contenedores WHERE instructivo = :instructivo AND sigla = :sigla");
    $stmtCheck->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);
    $stmtCheck->bindParam(":sigla", $siglaLimpia, PDO::PARAM_STR);
    $stmtCheck->execute();
    $exists = $stmtCheck->fetch();
    $stmtCheck->closeCursor();
    $stmtCheck = null;

    if (!$exists) {
      // Obtenemos la siguiente secuencia
      $stmtSeq = Conexion::conectar()->prepare("SELECT MAX(secuencia) AS max_seq FROM dus_contenedores WHERE instructivo = :instructivo");
      $stmtSeq->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);
      $stmtSeq->execute();
      $seqResult = $stmtSeq->fetch();
      $nextSeq = ($seqResult && $seqResult["max_seq"]) ? $seqResult["max_seq"] + 1 : 1;
      $stmtSeq->closeCursor();
      $stmtSeq = null;

      // Insertamos en dus_contenedores
      $stmtIns = Conexion::conectar()->prepare("INSERT INTO dus_contenedores(instructivo, secuencia, sigla, estado) VALUES (:instructivo, :secuencia, :sigla, 1)");
      $stmtIns->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);
      $stmtIns->bindParam(":secuencia", $nextSeq, PDO::PARAM_INT);
      $stmtIns->bindParam(":sigla", $siglaLimpia, PDO::PARAM_STR);
      $stmtIns->execute();
      $stmtIns->closeCursor();
      $stmtIns = null;
    }
  }

  /**
   * Sincroniza las etiquetas (MARCA) desde el detalle del control de embarque
   * hacia la tabla dus_bultos (campo nombre).
   */
  public static function syncEtiquetasDusBultos($instructivo)
  {
    if (empty($instructivo) || !is_numeric($instructivo) || $instructivo <= 0) {
      return;
    }

    // 1. Obtener etiquetas únicas del control de embarque
    $stmt = Conexion::conectar()->prepare("
      SELECT DISTINCT d.etiquetas 
      FROM controlembarque_det d
      JOIN controlembarque_cab c ON c.id = d.id_cab
      JOIN dus_encabezado e ON SUBSTRING_INDEX(c.dus, '-', 1) = e.aduanadespacho
      WHERE e.instructivo = :instructivo 
        AND d.etiquetas IS NOT NULL 
        AND d.etiquetas != ''
    ");
    $stmt->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    $stmt = null;

    if (!$resultados || count($resultados) === 0) {
      return; // No hay etiquetas para sincronizar
    }

    $marcas = array();
    foreach ($resultados as $row) {
      $marcas[] = trim($row["etiquetas"]);
    }
    // Unir etiquetas únicas por coma
    $marcasUnidas = implode(", ", array_unique($marcas));

    // Validar límite del campo nombre (varchar 65)
    if (strlen($marcasUnidas) > 65) {
        $marcasUnidas = substr($marcasUnidas, 0, 62) . "...";
    }

    // 2. Actualizar dus_bultos
    $stmtUpd = Conexion::conectar()->prepare("
      UPDATE dus_bultos 
      SET nombre = :marcas 
      WHERE instructivo = :instructivo
    ");
    $stmtUpd->bindParam(":marcas", $marcasUnidas, PDO::PARAM_STR);
    $stmtUpd->bindParam(":instructivo", $instructivo, PDO::PARAM_INT);
    $stmtUpd->execute();
    $stmtUpd->closeCursor();
    $stmtUpd = null;
  }

  public static function updateencabezado($tabla, $datos)
  {



    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET codigopuertoembarque =:codigopuertoembarque, puertodeembarque =:puertodeembarque,  referenciaexportador = :referencia, patentedecarro=:patentedecarro, patente=:patente, celularchofer=:celularchofer, rutchofer=:rutchofer,
                                                                    nombrechofer=:nombrechofer, totalkb=:totalkb, totalkn=:totalkn, cajas=:cajas, pallets=:pallets, horaguia=:horaguia,
                                                                    fechaguia=:fechaguia, guia=:guia, codigodeinspeccion=:codigodeinspeccion, descripcioninspeccion=:descripcioninspeccion,
                                                                    codigoconsignatario=:codigoconsignatario, nombreconsignatario=:nombreconsignatario, especie=:especie, nombredeplanta=:nombredeplanta,
                                                                    vgm=:vgm, foliosag=:foliosag, nroaocs=:nroaocs, selloasdasag=:selloasdasag, sellocia=:sellocia, contenedor=:contenedor, tipocarga=:tipocarga,
                                                                    condicion=:condicion, dus=:dus,  estado =:estado, variedad =:variedad, pallet1 =:pallet1, pallet2 =:pallet2, pallet3 =:pallet3,
                                                                    termografo1 =:termografo1, termografo2 =:termografo2, termografo3 =:termografo3 WHERE id = :id");


    $stmt->bindParam(":codigopuertoembarque", $datos["codigopuertoembarque"], PDO::PARAM_STR);
    $stmt->bindParam(":puertodeembarque", $datos["puertodeembarque"], PDO::PARAM_STR);
    $stmt->bindParam(":referencia", $datos["referencia"], PDO::PARAM_STR);
    $stmt->bindParam(":patentedecarro", $datos["patentedecarro"], PDO::PARAM_STR);
    $stmt->bindParam(":patente", $datos["patente"], PDO::PARAM_STR);
    $stmt->bindParam(":celularchofer", $datos["celularchofer"], PDO::PARAM_STR);
    $stmt->bindParam(":rutchofer", $datos["rutchofer"], PDO::PARAM_STR);
    $stmt->bindParam(":nombrechofer", $datos["nombrechofer"], PDO::PARAM_STR);
    $stmt->bindParam(":totalkb", $datos["totalkb"], PDO::PARAM_STR);
    $stmt->bindParam(":totalkn", $datos["totalkn"], PDO::PARAM_STR);
    $stmt->bindParam(":cajas", $datos["cajas"], PDO::PARAM_STR);
    $stmt->bindParam(":pallets", $datos["pallets"], PDO::PARAM_STR);
    $stmt->bindParam(":horaguia", $datos["horaguia"], PDO::PARAM_STR);
    $stmt->bindParam(":fechaguia", $datos["fechaguia"], PDO::PARAM_STR);
    $stmt->bindParam(":guia", $datos["guia"], PDO::PARAM_STR);
    $stmt->bindParam(":codigodeinspeccion", $datos["codigodeinspeccion"], PDO::PARAM_STR);
    $stmt->bindParam(":descripcioninspeccion", $datos["descripcioninspeccion"], PDO::PARAM_STR);
    $stmt->bindParam(":codigoconsignatario", $datos["codigoconsignatario"], PDO::PARAM_STR);
    $stmt->bindParam(":nombreconsignatario", $datos["nombreconsignatario"], PDO::PARAM_STR);
    $stmt->bindParam(":especie", $datos["especie"], PDO::PARAM_STR);
    $stmt->bindParam(":nombredeplanta", $datos["nombredeplanta"], PDO::PARAM_STR);
    $stmt->bindParam(":vgm", $datos["vgm"], PDO::PARAM_STR);
    $stmt->bindParam(":foliosag", $datos["foliosag"], PDO::PARAM_STR);
    $stmt->bindParam(":nroaocs", $datos["nroaocs"], PDO::PARAM_STR);
    $stmt->bindParam(":selloasdasag", $datos["selloasdasag"], PDO::PARAM_STR);
    $stmt->bindParam(":sellocia", $datos["sellocia"], PDO::PARAM_STR);
    $stmt->bindParam(":contenedor", $datos["contenedor"], PDO::PARAM_STR);
    $stmt->bindParam(":tipocarga", $datos["tipocarga"], PDO::PARAM_STR);
    $stmt->bindParam(":condicion", $datos["condicion"], PDO::PARAM_STR);
    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_STR);
    $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
    $stmt->bindParam(":variedad", $datos["variedad"], PDO::PARAM_STR);
    $stmt->bindParam(":pallet1", $datos["pallet1"], PDO::PARAM_STR);
    $stmt->bindParam(":pallet2", $datos["pallet2"], PDO::PARAM_STR);
    $stmt->bindParam(":pallet3", $datos["pallet3"], PDO::PARAM_STR);
    $stmt->bindParam(":termografo1", $datos["termografo1"], PDO::PARAM_STR);
    $stmt->bindParam(":termografo2", $datos["termografo2"], PDO::PARAM_STR);
    $stmt->bindParam(":termografo3", $datos["termografo3"], PDO::PARAM_STR);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);


    if ($stmt->execute()) {
      $stmt->closeCursor();
      $stmt = null;
      return array((object)array("id" => $datos["id"]));
    } else {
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

  public static function updateencabezadodet($tabla, $datos)
  {



    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET cabecera =:id WHERE cabecera = :aleatorio");


    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
    $stmt->bindParam(":aleatorio", $datos["aleatorio"], PDO::PARAM_INT);


    if ($stmt->execute()) {
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM controlembarque_variedad order by id desc limit 1 ");
      $stmt2->execute();
      $resultado = $stmt2->fetchAll(PDO::FETCH_CLASS);
      $stmt2->closeCursor();
      $stmt2 = null;
      return $resultado;
    } else {
      $error3 = $stmt->execute();
      $json = array(
        "status" => 404,
        "detalle" => $error3
      );
      echo json_encode($json, true);
      $stmt->closeCursor();
      $stmt = null;
      return;
    }
  }

  /*=============================================
    /*======== ACTUALIZAR controlembarque   ===============
    =============================================*/
  public static function update($tabla, $datos)
  {




    $stmt = Conexion::conectar()->prepare("UPDATE $tabla
                            SET     foliosag = :foliosag,
                                    guiadespacho =:guiadespacho,
                                    patente = :patente,
                                    pallets = :pallets,
                                    totalkn = :totalkn
                            WHERE id = :id");

    $stmt->bindParam(":foliosag", $datos["foliosag"], PDO::PARAM_STR);
    $stmt->bindParam(":guiadespacho", $datos["guiadespacho"], PDO::PARAM_STR);
    $stmt->bindParam(":patente", $datos["patente"], PDO::PARAM_STR);
    $stmt->bindParam(":pallets", $datos["pallets"], PDO::PARAM_STR);
    $stmt->bindParam(":totalkn", $datos["totalkn"], PDO::PARAM_STR);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      $stmt->closeCursor();
      $stmt = null;
      return "ok";
    } else {
      $error3 = $stmt->execute();
      $json = array(
        "status" => 404,
        "detalle" => $error3
      );
      echo json_encode($json, true);
      $stmt->closeCursor();
      $stmt = null;
      return;
    }
  }

  /*=============================================
    /*======== ACTUALIZAR controlembarque   ===============
    =============================================*/

  public static function updatedetalle($tabla, $datos)
  {


    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET numerodeguia=:numerodeguia,numerodepallet=:numerodepallet,secuenciapallet=:secuenciapallet,codigodeespecie=:codigodeespecie,
                                                                nombreespecie=:nombreespecie,codigovariedad=:codigovariedad,nombrevariedad=:nombrevariedad,codigobasepallet=:codigobasepallet,
                                                                descripcionbasepallet=:descripcionbasepallet,productor=:productor,etiquetas=:etiquetas,unidades=:unidades,calibre=:calibre,
                                                                categoria=:categoria,kilosnetoscaja=:kilosnetoscaja,kilosbrutoscaja=:kilosbrutoscaja,fechaembalaje=:fechaembalaje,contenedor=:contenedor,
                                                                sellocia=:sellocia,termografo=:termografo
                                                              WHERE id = :id");

    $stmt->bindParam(":numerodeguia", $datos["numerodeguia"], PDO::PARAM_STR);
    $stmt->bindParam(":numerodepallet", $datos["numerodepallet"], PDO::PARAM_STR);
    $stmt->bindParam(":secuenciapallet", $datos["secuenciapallet"], PDO::PARAM_STR);
    $stmt->bindParam(":codigodeespecie", $datos["codigodeespecie"], PDO::PARAM_STR);
    $stmt->bindParam(":nombreespecie", $datos["nombreespecie"], PDO::PARAM_STR);
    $stmt->bindParam(":codigovariedad", $datos["codigovariedad"], PDO::PARAM_STR);
    $stmt->bindParam(":nombrevariedad", $datos["nombrevariedad"], PDO::PARAM_STR);
    $stmt->bindParam(":codigobasepallet", $datos["codigobasepallet"], PDO::PARAM_STR);
    $stmt->bindParam(":descripcionbasepallet", $datos["descripcionbasepallet"], PDO::PARAM_STR);
    $stmt->bindParam(":productor", $datos["productor"], PDO::PARAM_STR);
    $stmt->bindParam(":etiquetas", $datos["etiquetas"], PDO::PARAM_STR);
    $stmt->bindParam(":unidades", $datos["unidades"], PDO::PARAM_STR);
    $stmt->bindParam(":calibre", $datos["calibre"], PDO::PARAM_STR);
    $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
    $stmt->bindParam(":kilosnetoscaja", $datos["kilosnetoscaja"], PDO::PARAM_STR);
    $stmt->bindParam(":kilosbrutoscaja", $datos["kilosbrutoscaja"], PDO::PARAM_STR);
    $stmt->bindParam(":fechaembalaje", $datos["fechaembalaje"], PDO::PARAM_STR);
    $stmt->bindParam(":contenedor", $datos["contenedor"], PDO::PARAM_STR);
    $stmt->bindParam(":sellocia", $datos["sellocia"], PDO::PARAM_STR);
    $stmt->bindParam(":termografo", $datos["termografo"], PDO::PARAM_STR);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_STR);

    if ($stmt->execute()) {

      return "ok";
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
  }

  public static function updatecuadrar($tabla, $datos){

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado=:estado WHERE id = :id");

    $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if ($stmt->execute()) {
      $stmt->closeCursor();
      $stmt = null;
      return "ok";
    } else {
      $errorInfo = $stmt->errorInfo();
      $stmt->closeCursor();
      $stmt = null;
      return "error: " . implode(" - ", $errorInfo);
    }
  }


  public static function updatedet($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(
            kilosbrutoscaja,
            kilosnetoscaja,
            unidades,
            calibre,
            descripcionbasepallet,
            codigobasepallet,
            secuenciapallet,
            numerodepallet,
            codigovariedad,
            nombrevariedad,
            cabecera,
            usuario,
            estado
           ) VALUES (:kilosbc,:kilosnc,:unidades,:calibre,:descripcionbasepallet,:codigobasepallet,:secuenciapallet,:numerodepallet,:codigovariedad,:nombrevariedad,:cabecera,:usuario,1)");

    $stmt->bindParam(":kilosbc", $datos["kilosbc"], PDO::PARAM_STR);
    $stmt->bindParam(":kilosnc", $datos["kilosnc"], PDO::PARAM_STR);
    $stmt->bindParam(":unidades", $datos["unidades"], PDO::PARAM_STR);
    $stmt->bindParam(":calibre", $datos["calibre"], PDO::PARAM_STR);
    $stmt->bindParam(":descripcionbasepallet", $datos["descripcionbasepallet"], PDO::PARAM_STR);
    $stmt->bindParam(":codigobasepallet", $datos["codigobasepallet"], PDO::PARAM_STR);
    $stmt->bindParam(":secuenciapallet", $datos["secuenciapallet"], PDO::PARAM_STR);
    $stmt->bindParam(":numerodepallet", $datos["numerodepallet"], PDO::PARAM_STR);
    $stmt->bindParam(":codigovariedad", $datos["codigoarancel"], PDO::PARAM_STR);
    $stmt->bindParam(":nombrevariedad", $datos["codigovariedad"], PDO::PARAM_STR);
    $stmt->bindParam(":cabecera", $datos["id"], PDO::PARAM_INT);
    $stmt->bindParam(":usuario", $datos["usuario"], PDO::PARAM_INT);


    if ($stmt->execute()) {
      return "ok";
    } else {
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
  }


  /*DESPLEGAR UNO controlembarque   */
  public static function show($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM dus_items WHERE instructivo=:id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }
  public static function showiddus($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT instructivo FROM $tabla WHERE aduanadespacho=:id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }

  public static function showdetallevariedad($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla where  cabecera = :id  ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }

  public static function showdetalle($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla where  id = :id  ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }

  public static function showespecies($tabla, $id)
  {
    // Si $id es numérico, buscamos directamente por instructivo.
    if (is_numeric($id) && (int)$id > 0) {
      $stmt = Conexion::conectar()->prepare("SELECT nombreespecie as nombre FROM dus_items WHERE instructivo = :id GROUP BY nombreespecie");
      $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    } else {
      // Si no es numérico, asumimos que es un DUS (ej: '123-1' o '123').
      $id_clean = explode('-', $id)[0];
      $stmt = Conexion::conectar()->prepare("SELECT d.nombreespecie as nombre 
                                              FROM dus_items d
                                              JOIN dus_encabezado e ON d.instructivo = e.id
                                              WHERE e.aduanadespacho = :id_str
                                              GROUP BY d.nombreespecie");
      $stmt->bindParam(":id_str", $id_clean, PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }
  public static function showvariedadesdus($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM controlembarque_cab where dus = :id and estado = 1 ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }

  public static function showespecies2($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT d.*
                                              FROM declaracioncarga a, dus b, dus_encabezado c, dus_items d
                                              WHERE a.id = :id
                                              AND a.ot = b.ot
                                              AND b.id = c.instructivo
                                              AND c.estado = 2
                                              AND b.id = d.instructivo
                                              AND d.estado = 1;");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }

  public static function obtctrvariedadesupd($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT c.* FROM controlembarque_cab a, dus_encabezado b, dus_items c WHERE a.id = :id AND SUBSTRING_INDEX(a.dus, '-', 1) = b.aduanadespacho AND b.instructivo = c.instructivo AND c.estado = 1;");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }

  public static function showguias($tabla, $id)  {

    $stmt = Conexion::conectar()->prepare("SELECT a.id, a.estado as estadocarga, a.ot, a.manifiesto, a.unidades, a.tipocarga, c.id, d.*
                                          FROM declaracioncarga a, dus b, dus_encabezado c, controlembarque_cab d
                                          where d.declarado = :id
                                          AND a.id = d.declarado
                                          AND a.ot = b.ot
                                          AND b.id = c.instructivo
                                          AND  SUBSTRING_INDEX(d.dus, '-', 1) = c.aduanadespacho
                                          AND d.estado > 0 ");


    // $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE dus !='' ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }


  public static function showguiassd($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE idinstructivo = 0 AND estado = 1");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }



  /*DESPLEGAR UNO controlembarque   */
  public static function showdet($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.* FROM $tabla a WHERE a.id_cab=:id ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }
  public static function showprecab($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT a.aduanadespacho, a.aduanadv, b.nombrenave, c.codigopuertoembarque51, c.glosapuertoembarque51,
                                                         c.codigopuertodedesembarque51, c.glosapuertodesembarque51, e.nombreexportador, e.referencia, f.nombreconsignatario, COALESCE((SELECT MAX(cons.id) FROM consignatarios cons WHERE cons.nombre = f.nombreconsignatario AND cons.estado = 1), f.id) as codigoconsignatario, h.tipocarga, i.nombre, h.id, h.ot
                                                    FROM dus_encabezado a, dus_documentos_de_transporte b, dus_destino_y_transporte c, dus_exportador e, dus_consignatario f, dus g, declaracioncarga h, clientes i
                                                    where a.instructivo = :id
                                                    and a.instructivo =b.instructivo
                                                    and b.estado=1
                                                    and a.instructivo =c.instructivo
                                                    and c.estado=1
                                                    and e.instructivo = a.instructivo
                                                    and f.instructivo = a.instructivo
                                                    and f.estado = 1
                                                    AND g.id = a.instructivo
                                                    AND g.ot = h.ot
                                                    AND h.cliente = i.id
                                                    AND i.estado = 1
                                                    ;");



    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }

  public static function showcab($tabla, $id){
        

         $stmt = Conexion::conectar()->prepare("SELECT a.*, b.instructivo AS idinstructivo 
                                                FROM controlembarque_cab a, dus_encabezado b 
                                                WHERE a.id = :id 
                                                AND ( SUBSTRING_INDEX(a.dus, '-', 1) = b.aduanadespacho 
                                                AND a.dus != 'S/I' 
                                                AND a.dus != '' );");
        /*
        $stmt = Conexion::conectar()->prepare("SELECT a.*, b.instructivo as idinstructivo
                                                FROM  controlembarque_cab a
                                                LEFT JOIN dus_encabezado b ON (
                                                    (a.declarado > 0 AND a.declarado = b.id)
                                                    OR (a.declarado = 0 AND SUBSTRING_INDEX(a.dus, '-', 1) = b.aduanadespacho AND a.dus != 'S/I' AND a.dus != '')
                                                )
                                                WHERE a.id = :id
                                                LIMIT 1;");
                                                */
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
  }


  public static function showdetupd($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id and estado = 1");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }



  /*DETALLE CONTROL DE EMBAR   */
  public static function showsdet2($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.referenciaexportador, b.instructivo FROM $tabla a, controlembarque_cab b WHERE a.cabecera=:id and a.estado = 1 and a.cabecera = b.id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
    $stmt->closeCursor();
    $stmt = null;
  }

  /* VALIDAR CABECERA CONTROL DE EMBARQUE   */
  public static function validarcab($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("SELECT count(*) as cantidad
                                                    FROM dus_encabezado a, dus_exportador b
                                                    WHERE  	a.numerointernodedespacho =:guia
                                                    AND    	a.aduanadespacho = :dus
                                                    AND   b.referencia = :referencia
                                                    AND a.instructivo = b.instructivo
                                                    ");

    $stmt->bindParam(":guia", $datos["guia"], PDO::PARAM_INT);
    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_INT);
    $stmt->bindParam(":referencia", $datos["referencia"], PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetch();
    $stmt->closeCursor();
    $stmt = null;
  }

  public static function actDetIns($referencia, $variedad, $nombrevariedad, $kilosneto, $kilosbruto)
  {


    $stmt = Conexion::conectar()->prepare("UPDATE dus_exportador a, dus_items b
                                            SET b.estado = 2, b.kiloneto = :kiloneto, b.kilobruto = :kilobruto
                                            WHERE a.referencia = :referencia
                                            AND b.codigoarancel = :variedad
                                            AND b.nombrevariedad = :nombrevariedad
                                            AND a.instructivo = b.instructivo
                                            AND b.estado = 1; ");

    $stmt->bindParam(":kiloneto", $kilosneto, PDO::PARAM_STR);
    $stmt->bindParam(":kilobruto", $kilosbruto, PDO::PARAM_STR);
    $stmt->bindParam(":referencia", $referencia, PDO::PARAM_STR);
    $stmt->bindParam(":variedad", $variedad, PDO::PARAM_STR);
    $stmt->bindParam(":nombrevariedad", $nombrevariedad, PDO::PARAM_STR);


    if ($stmt->execute()) {
      return "ok";
    } else {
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
  }
  /*=============================================
    /*======== DESPLEGAR  controlembarque   ===============
    =============================================*/
  public static function index($tabla, $datos = null)
  {
    $condicionFecha = "";
    if ($datos && !empty($datos["fechaInicio"]) && !empty($datos["fechaFin"])) {
      $condicionFecha = " AND DATE(a.fecha) BETWEEN :fechaInicio AND :fechaFin ";
    }

    $stmt = Conexion::conectar()->prepare("SELECT a.id, a.puertoembarque, a.nave, b.manifiesto, c.nombre as nombrecliente, b.ot, 
                                                  e.puerto, e.manifiesto, d.nombre as nombrepuerto, b.id as declaracion, f.nombre as nombrenave, b.estado as estado
                                              FROM ot a, declaracioncarga b, clientes c, ot_puertoembarque e, puertos d, naves f
                                              WHERE a.estado =1
                                              AND a.id = b.ot
                                              AND b.cliente = c.id
                                              AND b.estado > 0
                                              AND e.ot = a.id
                                              AND e.manifiesto = b.manifiesto
                                              AND e.estado = 1
                                              AND d.codigo = e.puerto
                                              AND a.nave = f.id
                                              $condicionFecha
                                              ORDER BY a.id DESC");

    if ($condicionFecha != "") {
      $stmt->bindParam(":fechaInicio", $datos["fechaInicio"], PDO::PARAM_STR);
      $stmt->bindParam(":fechaFin", $datos["fechaFin"], PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
  }

  public static function showdeclaracion($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.id, a.puertoembarque, a.nave, b.manifiesto, c.nombre as nombrecliente, b.ot, e.puerto, e.manifiesto,
                                                          d.nombre as nombrepuerto, b.id as declaracion, b.tipocarga, b.unidades, b.estado as estadodeclaracion
                                                      FROM ot a, declaracioncarga b, clientes c, ot_puertoembarque e, puertos d
                                                      WHERE a.estado =1
                                                      AND b.id =:id
                                                      AND a.id = b.ot
                                                      AND b.cliente = c.id
                                                      AND e.ot = a.id
                                                      AND e.manifiesto = b.manifiesto
                                                      AND e.estado = 1
                                                      AND d.codigo = e.puerto ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  public static function showdusdeclaracion($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT a.id, b.ot,b.id as intructivo, c.aduanadespacho, c.aduanadv
                                                    FROM declaracioncarga a, dus b, dus_encabezado c
                                                    where a.id = :id
                                                    AND a.ot = b.ot
                                                    AND a.estado > 0
                                                    AND b.estado = 1
                                                    AND c.instructivo = b.id
                                                    AND c.estado=2; ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  /*=============================================
    /*======== DESPLEGAR  controlembarque   ===============
    =============================================*/
  public static function indexreferencia($tabla)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.id, a.referencia , b.numerointernodedespacho, CONCAT(b.aduanadespacho,'-', b.aduanadv) as aduanadespacho, b.instructivo
                                                FROM dus_exportador a, dus_encabezado b, dus_destino_y_transporte c
                                                where a.referencia !=''
                                                and b.estado = 2
                                                group by a.referencia  ");
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->closeCursor();
    $stmt = null;
    return $resultado;
  }

  /**
   * Ejecuta el reporte de contenedores zarpados
   * Llama al SP: sp_reporte_contenedores_zarpados
   */
  public static function reporteZarpados($fechaInicio, $fechaFin)
  {
    $stmt = Conexion::conectar()->prepare("CALL sp_reporte_contenedores_zarpados(:inicio, :fin)");

    $stmt->bindParam(":inicio", $fechaInicio, PDO::PARAM_STR);
    $stmt->bindParam(":fin", $fechaFin, PDO::PARAM_STR);

    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->closeCursor(); // Usamos closeCursor por buenas prácticas con SPs
    $stmt = null;

    return $resultado;
  }

  /**
   * Valida el dígito verificador de un contenedor según el estándar ISO 6346 (Módulo 11).
   * 
   * @param string $contenedor El número de contenedor (ej. "MSKU1234567")
   * @return bool True si es válido, False si no.
   */
  public static function validarDigitoDUS($dus)
  {
    $dus = preg_replace('/[^0-9Kk-]/', '', $dus);
    if (empty($dus)) return false;

    // Si tiene guion, separamos normalmente
    if (strpos($dus, '-') !== false) {
      list($numero, $dv) = explode('-', $dus);
    } else {
      // Si no tiene guion, el último carácter es el DV, el resto es el número
      $dv = substr($dus, -1);
      $numero = substr($dus, 0, -1);
    }

    if (empty($numero) || $dv === "") return false;
    $dv = strtoupper($dv);

    $suma = 0;
    $factor = 2;
    for ($i = strlen($numero) - 1; $i >= 0; $i--) {
      $suma += $numero[$i] * $factor;
      $factor = $factor == 7 ? 2 : $factor + 1;
    }

    $res = 11 - ($suma % 11);
    $dvEsperado = ($res == 11) ? "0" : (($res == 10) ? "K" : (string)$res);

    return $dv == $dvEsperado;
  }

  public static function validarDigitoContenedor($contenedor)
  {
    $contenedor = preg_replace('/[^A-Z0-9]/', '', strtoupper($contenedor));
    if (strlen($contenedor) != 11) return false;

    $letras = '0123456789A?B?C?D?E?F?G?H?I?J?K?L?M?N?O?P?Q?R?S?T?U?V?W?X?Y?Z';
    // Mapeo ISO 6346: A=10, B=12... (A es el char index 10 en la cadena anterior si contamos bien, 
    // pero es más fácil con un array explícito para evitar errores)
    $map = [
      'A' => 10,
      'B' => 12,
      'C' => 13,
      'D' => 14,
      'E' => 15,
      'F' => 16,
      'G' => 17,
      'H' => 18,
      'I' => 19,
      'J' => 20,
      'K' => 21,
      'L' => 23,
      'M' => 24,
      'N' => 25,
      'O' => 26,
      'P' => 27,
      'Q' => 28,
      'R' => 29,
      'S' => 30,
      'T' => 31,
      'U' => 32,
      'V' => 34,
      'W' => 35,
      'X' => 36,
      'Y' => 37,
      'Z' => 38,
      '0' => 0,
      '1' => 1,
      '2' => 2,
      '3' => 3,
      '4' => 4,
      '5' => 5,
      '6' => 6,
      '7' => 7,
      '8' => 8,
      '9' => 9
    ];

    $suma = 0;
    for ($i = 0; $i < 10; $i++) {
      $char = $contenedor[$i];
      if (!isset($map[$char])) return false;
      $valor = $map[$char];
      $suma += $valor * pow(2, $i);
    }

    $checksum = $suma % 11;
    if ($checksum == 10) $checksum = 0; // El estándar especifica que si el resto es 10, el dígito es 0

    return ($checksum == (int)$contenedor[10]);
  }

  /**
   * Valida si un contenedor ya existe para el mismo OT en controlembarque_cab.
   * 
   * @param string $dus_string El DUS (ej. "1234567-8") o ID de instructivo
   * @param string $contenedor El número de contenedor
   * @param int|null $excludeId ID a excluir (para actualizaciones)
   * @return bool True si ya existe, False si no.
   */
  public static function validarContenedorOT($dus_string, $contenedor, $excludeId = null)
  {
    if (empty($dus_string) || empty($contenedor)) return false;

    $conexion = Conexion::conectar();
    $siglaLimpia = preg_replace('/[^A-Z0-9]/', '', strtoupper($contenedor));

    // 1. Obtener la OT actual para el DUS proporcionado de forma estricta
    $res = null;
    if (is_numeric($dus_string)) {
        $queryOt = "SELECT b.ot, a.indicadocumentoparcialdus
                    FROM dus_encabezado a
                    INNER JOIN dus b ON a.instructivo = b.id
                    WHERE a.instructivo = :id_inst";
        $stmtOt = $conexion->prepare($queryOt);
        $stmtOt->bindParam(":id_inst", $dus_string, PDO::PARAM_INT);
        $stmtOt->execute();
        $res = $stmtOt->fetch();
    } else {
        $queryOt = "SELECT b.ot, a.indicadocumentoparcialdus
                    FROM dus_encabezado a
                    INNER JOIN dus b ON a.instructivo = b.id
                    WHERE CONCAT(a.aduanadespacho, '-', a.aduanadv) = :dus
                    AND a.aduanadespacho != 'S/I' AND a.aduanadespacho != ''";
        $stmtOt = $conexion->prepare($queryOt);
        $stmtOt->bindParam(":dus", $dus_string, PDO::PARAM_STR);
        $stmtOt->execute();
        $res = $stmtOt->fetch();
    }

    if (!$res || empty($res["ot"])) {
      return false; // No se encontró OT, no podemos validar duplicados por OT
    }

    $ot = $res["ot"];
    $esParcial = (strtoupper($res['indicadocumentoparcialdus']) == 'SI');

    // EXCEPCIÓN: Si es un DUS parcial, permitimos que el contenedor se repita en la misma OT
    if ($esParcial) {
      return false;
    }

    // 2. Verificar si existe otro registro con la misma OT y contenedor
    // Refinamos el JOIN para evitar uniones por 'S/I' o campos vacíos que causan falsos positivos
    $query = "SELECT a.id, a.dus 
              FROM controlembarque_cab a
              INNER JOIN dus_encabezado b ON (
                  (a.declarado > 0 AND a.declarado = b.id)
                  OR (a.declarado = 0 AND a.dus != 'S/I' AND a.dus != '' AND (
                      a.dus = CONCAT(b.aduanadespacho, '-', b.aduanadv) 
                      OR a.dus = b.aduanadespacho
                      OR b.instructivo = a.dus
                  ))
              )
              INNER JOIN dus c ON b.instructivo = c.id
              WHERE c.ot = :ot 
              AND REPLACE(REPLACE(UPPER(a.contenedor), ' ', ''), '-', '') = :contenedor
              AND a.estado = 1";

    if ($excludeId) {
      $query .= " AND a.id != :id_excluir";
    }

    $stmtCheck = $conexion->prepare($query);
    $stmtCheck->bindParam(":ot", $ot, PDO::PARAM_INT);
    $stmtCheck->bindParam(":contenedor", $siglaLimpia, PDO::PARAM_STR);
    if ($excludeId) {
      $stmtCheck->bindParam(":id_excluir", $excludeId, PDO::PARAM_INT);
    }

    $stmtCheck->execute();
    $resCheck = $stmtCheck->fetch();
    $stmtCheck->closeCursor();

    if ($resCheck) {
        error_log("DUPLICADO BLOQUEADO: Contenedor $siglaLimpia detectado en OT $ot. (Registro ID: " . $resCheck['id'] . ").");
        return true;
    }

    return false;
  }

  /**
   * Cuenta la cantidad total de pallets ingresados en las cabeceras activas
   * asociadas a una carga declarada específica.
   *
   * @param int $declarado ID de la carga declarada.
   * @return int Total de pallets sumados.
   */
  public static function contarPalletsCabecera($declarado)
  {
      $stmt = Conexion::conectar()->prepare("SELECT SUM(pallets) as total FROM controlembarque_cab WHERE declarado = :declarado AND estado = 1");
      $stmt->bindParam(":declarado", $declarado, PDO::PARAM_INT);
      $stmt->execute();
      $fila = $stmt->fetch();
      $stmt->closeCursor();
      $stmt = null;
      return $fila["total"] ? (int)$fila["total"] : 0;
  }

  /**
   * Cuenta la cantidad de contenedores únicos asignados en las cabeceras activas
   * asociadas a una carga declarada específica, excluyendo los vacíos o los 'S/I'.
   *
   * @param int $declarado ID de la carga declarada.
   * @return int Cantidad de contenedores únicos.
   */
  public static function contarContenedoresCabecera($declarado)
  {
      $stmt = Conexion::conectar()->prepare("SELECT COUNT(DISTINCT REPLACE(REPLACE(UPPER(contenedor), ' ', ''), '-', '')) as total 
                                             FROM controlembarque_cab 
                                             WHERE declarado = :declarado AND estado = 1 AND contenedor != 'S/I' AND contenedor != ''");
      $stmt->bindParam(":declarado", $declarado, PDO::PARAM_INT);
      $stmt->execute();
      $fila = $stmt->fetch();
      $stmt->closeCursor();
      $stmt = null;
      return $fila["total"] ? (int)$fila["total"] : 0;
  }

  /**
   * Verifica si un contenedor específico ya fue ingresado para una declaración.
   *
   * @param int $declarado ID de la carga declarada.
   * @param string $contenedor El contenedor limpio a verificar.
   * @return bool
   */
  public static function existeContenedorEnCabecera($declarado, $contenedor)
  {
      $stmt = Conexion::conectar()->prepare("SELECT id FROM controlembarque_cab 
                                             WHERE declarado = :declarado 
                                             AND estado = 1 
                                             AND REPLACE(REPLACE(UPPER(contenedor), ' ', ''), '-', '') = :contenedor LIMIT 1");
      $stmt->bindParam(":declarado", $declarado, PDO::PARAM_INT);
      $stmt->bindParam(":contenedor", $contenedor, PDO::PARAM_STR);
      $stmt->execute();
      $res = $stmt->fetch();
      $stmt->closeCursor();
      return $res ? true : false;
  }

  /**
   * Obtiene el ID del cliente de forma segura a través de la declaración de carga.
   *
   * @param mixed $declarado ID de la declaración de carga.
   * @return int|null ID del cliente o nulo si no existe.
   */
  public static function obtenerIdCliente($declarado)
  {
      try {
          if (isset($declarado) && (int)$declarado > 0) {
              $stmt = Conexion::conectar()->prepare("SELECT cliente FROM declaracioncarga WHERE id = :id LIMIT 1");
              $stmt->bindParam(":id", $declarado, PDO::PARAM_INT);
              $stmt->execute();
              $res = $stmt->fetch();
              $stmt->closeCursor();
              
              if ($res && isset($res["cliente"])) {
                  return (int)$res["cliente"];
              }
          }
      } catch (Exception $e) {
          error_log("Error defensivo en obtenerIdCliente: " . $e->getMessage());
      }
      return null;
  }

  /**
   * Valida si un número de guía ya existe para el mismo ID de Cliente
   * en cualquier cabecera activa de control de embarque.
   *
   * @param string $guia Número de guía a validar.
   * @param int $idCliente ID del cliente.
   * @param mixed $id_excluir ID de cabecera a excluir.
   * @return bool True si duplicada; False si libre o error.
   */
  public static function validarGuiaUnicaPorIdCliente($guia, $idCliente, $id_excluir = null)
  {
      try {
          $guiaStr = trim((string)$guia);
          if ($guiaStr === '' || !(int)$idCliente) {
              return false;
          }

          $query = "SELECT a.id 
                    FROM controlembarque_cab a
                    INNER JOIN declaracioncarga dc ON a.declarado = dc.id
                    WHERE a.guia = :guia 
                    AND dc.cliente = :idCliente
                    AND a.estado = 1";

          if (!empty($id_excluir) && (int)$id_excluir > 0) {
              $query .= " AND a.id != :id_excluir";
          }

          $stmt = Conexion::conectar()->prepare($query);
          $stmt->bindParam(":guia", $guiaStr, PDO::PARAM_STR);
          $stmt->bindParam(":idCliente", $idCliente, PDO::PARAM_INT);
          
          if (!empty($id_excluir) && (int)$id_excluir > 0) {
              $id_excluir_int = (int)$id_excluir;
              $stmt->bindParam(":id_excluir", $id_excluir_int, PDO::PARAM_INT);
          }

          $stmt->execute();
          $res = $stmt->fetch();
          $stmt->closeCursor();

          return $res ? true : false;
      } catch (Exception $e) {
          error_log("Error defensivo en validarGuiaUnicaPorIdCliente: " . $e->getMessage());
      }
      return false;
  }

  /**
   * Obtiene el estado actual de la declaración de carga.
   *
   * @param int $id ID de la declaración de carga.
   * @return int|null Estado actual o nulo si no existe.
   */
  public static function obtenerEstadoDeclaracion($id)
  {
      try {
          if (isset($id) && (int)$id > 0) {
              $stmt = Conexion::conectar()->prepare("SELECT estado FROM declaracioncarga WHERE id = :id LIMIT 1");
              $stmt->bindParam(":id", $id, PDO::PARAM_INT);
              $stmt->execute();
              $res = $stmt->fetch();
              $stmt->closeCursor();
              $stmt = null;
              
              if ($res && isset($res["estado"])) {
                  return (int)$res["estado"];
              }
          }
      } catch (Exception $e) {
          error_log("Error en obtenerEstadoDeclaracion: " . $e->getMessage());
      }
      return null;
  }
}
