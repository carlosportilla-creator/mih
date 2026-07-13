<?php
require_once "conexion.php";

class ModeloControlembarque
{


  static public function ftpdsp($tabla)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.aduanadespacho, b.aduanadv 
                                                FROM ftp_cab a 
                                                LEFT JOIN dus_encabezado b ON a.dus = SUBSTRING_INDEX(b.aduanadespacho, '-', 1) 
                                                WHERE a.estado > 0 ");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function ftpdspdetshow($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id_cab=:id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }


  static public function ftpdspshow($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function actcabproceso($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("UPDATE ftp_cab    
                                                SET estado = 2  
                                                where  id = :id");

    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function createencabezadoproceso($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(declarado,patentedecarro,patente,celularchofer,rutchofer,nombrechofer,totalkb,totalkn,cajas,pallets,horaguia,fechaguia,guia,codigodeinspeccion,descripcioninspeccion,codigoconsignatario,nombreconsignatario,especie,nombredeplanta,vgm,foliosag,nroaocs,selloasdasag,sellocia,contenedor,tipocarga,condicion,dus,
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
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM controlembarque_cab order by id desc limit 1 ");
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

    $stmt->close();
    $stmt -= null;
    $stmt2->close();
    $stmt2 -= null;
  }


  static public function homologacion($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("SELECT c.arancel
                                            FROM clientes a, clientes_variedades b, variedades c 
                                            where a.nombre = :cliente
                                            AND a.id = b.cliente
                                            AND b.homologacion = :codigo
                                            AND b.estado > 0
                                            AND b.variedad = c.id;");

    $stmt->bindParam(":cliente", $datos["cliente"], PDO::PARAM_INT);
    $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function obtdus($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*, 
                                                b.ot, 
                                                c.manifiesto, 
                                                d.id as declaracion, 
                                                d.unidades,
                                                (SELECT COUNT(*) FROM controlembarque_cab aa where aa.declarado = d.id)  as cantidaddeclarado
                                                FROM dus_encabezado a, dus b, ot_puertoembarque c, declaracioncarga d 
                                                WHERE a.aduanadespacho = SUBSTRING_INDEX(:dus, '-', 1) 
                                                AND a.instructivo =b.id 
                                                AND b.ot = c.ot 
                                                AND c.estado = 1 
                                                AND c.manifiesto =d.manifiesto ");

    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  /*=============================================
  /*======== ELIMINAR UNO controlembarque   ===============
    =============================================*/
  static public function delete($tabla, $id)
  {



    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado = 0 WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    if ($stmt->execute()) {
      return "ok";
    } else {
      print_r(Conexion::conectar()->errorInfo());
    }
    $stmt->close();
    $stmt -= null;
  }

  static public function deletedetalle($tabla, $id)
  {



    $stmt = Conexion::conectar()->prepare("DELETE FROM  $tabla  WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    if ($stmt->execute()) {
      return "ok";
    } else {
      print_r(Conexion::conectar()->errorInfo());
    }
    $stmt->close();
    $stmt -= null;
  }

  /*=============================================
    /*======== CREAR controlembarque   ===============
    =============================================*/
  static public function create($tabla, $datos)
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
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM controlembarque_cab order by id desc limit 1 ");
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

    $stmt->close();
    $stmt -= null;
    $stmt2->close();
    $stmt2 -= null;
  }

  static public function createvariedadet($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(
                             control,especie,variedad,codigo,cajas,kilosn, kilosb, usuario,cabecera, estado
                            ) VALUES (:indice,:especie,:variedad,:codigo,:cajasdet,:totalkndet,:totalkbdet,:usuario, :cabecera,1)");

    $stmt->bindParam(":indice", $datos["indice"], PDO::PARAM_STR);
    $stmt->bindParam(":especie", $datos["especie"], PDO::PARAM_STR);
    $stmt->bindParam(":variedad", $datos["variedad"], PDO::PARAM_STR);
    $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
    $stmt->bindParam(":cajasdet", $datos["cajasdet"], PDO::PARAM_INT);
    $stmt->bindParam(":totalkndet", $datos["totalkndet"], PDO::PARAM_INT);
    $stmt->bindParam(":totalkbdet", $datos["totalkbdet"], PDO::PARAM_INT);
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

    $stmt->close();
    $stmt -= null;
    $stmt2->close();
    $stmt2 -= null;
  }


  static public function updvariedadet($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET variedad = :variedad,codigo=:codigo,cajas=:cajasdet,kilosb= :totalkbdet, kilosn= :totalkndet WHERE id = :indice");


    $stmt->bindParam(":variedad", $datos["variedad"], PDO::PARAM_STR);
    $stmt->bindParam(":codigo", $datos["codigo"], PDO::PARAM_STR);
    $stmt->bindParam(":cajasdet", $datos["cajasdet"], PDO::PARAM_INT);
    $stmt->bindParam(":totalkbdet", $datos["totalkbdet"], PDO::PARAM_INT);
    $stmt->bindParam(":totalkndet", $datos["totalkndet"], PDO::PARAM_INT);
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

    $stmt->close();
    $stmt -= null;
    $stmt2->close();
    $stmt2 -= null;
  }

  static public function createdetalle($tabla, $datos)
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

      //  print_r(Conexion::conectar()->errorInfo());

      $error3 = $stmt->execute();
      $json = array(
        "status" => 404,
        "detalle" => $error3

      );

      echo json_encode($json, true);

      return;
    }

    $stmt->close();

    $stmt = null;

    $stmt2->close();

    $stmt2 = null;
  }

  static public function createencabezado($tabla, $datos)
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
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM controlembarque_cab order by id desc limit 1 ");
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

    $stmt->close();
    $stmt -= null;
    $stmt2->close();
    $stmt2 -= null;
  }

  static public function syncContenedorDus($instructivo_or_dus, $contenedor)
  {
    error_log("==== SYNC_CONTENEDOR_DUS ====");
    error_log("INPUT instructivo_or_dus: " . print_r($instructivo_or_dus, true));
    error_log("INPUT contenedor: " . print_r($contenedor, true));

    if (empty($contenedor) || $contenedor == "S/I" || empty($instructivo_or_dus)) {
      error_log("SYNC_ABORTED: empty input");
      return;
    }

    $siglaLimpia = preg_replace('/[\s-]/', '', strtoupper($contenedor));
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

  static public function updateencabezado($tabla, $datos)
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
      $stmt2 = Conexion::conectar()->prepare("SELECT id FROM controlembarque_cab order by id desc limit 1 ");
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

    $stmt->close();
    $stmt -= null;
    $stmt2->close();
    $stmt2 -= null;
  }

  static public function updateencabezadodet($tabla, $datos)
  {



    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET cabecera =:id WHERE cabecera = :aleatorio");


    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
    $stmt->bindParam(":aleatorio", $datos["aleatorio"], PDO::PARAM_INT);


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

    $stmt->close();
    $stmt -= null;
    $stmt2->close();
    $stmt2 -= null;
  }

  /*=============================================
    /*======== ACTUALIZAR controlembarque   ===============
    =============================================*/
  static public function update($tabla, $datos)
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

    $stmt->close();
    $stmt -= null;
  }

  /*=============================================
    /*======== ACTUALIZAR controlembarque   ===============
    =============================================*/

  static public function updatedetalle($tabla, $datos)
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

      //  print_r(Conexion::conectar()->errorInfo());

      $error3 = $stmt->execute();
      $json = array(
        "status" => 404,
        "detalle" => $error3

      );

      echo json_encode($json, true);

      return;
    }
  }

  static public function updatecuadrar($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET estado=:estado WHERE id = :id");

    $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_INT);
    $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

    if ($stmt->execute()) {

      return "ok";
    } else {

      //  print_r(Conexion::conectar()->errorInfo());

      $error3 = $stmt->execute();
      $json = array(
        "status" => 404,
        "detalle" => $error3

      );

      echo json_encode($json, true);

      return;
    }
  }


  static public function updatedet($tabla, $datos)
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

    $stmt->close();
    $stmt -= null;
  }


  /*DESPLEGAR UNO controlembarque   */
  static public function show($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM dus_items WHERE instructivo=:id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }
  static public function showiddus($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT instructivo FROM $tabla WHERE aduanadespacho=:id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function showdetallevariedad($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla where  cabecera = :id  ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function showdetalle($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla where  id = :id  ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function showespecies($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT nombreespecie as nombre FROM dus_items where instructivo = :id  group by nombreespecie ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }
  static public function showvariedadesdus($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM controlembarque_cab where dus = :id and estado = 1 ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function showespecies2($tabla, $id)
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
    $stmt->close();
    $stmt -= null;
  }

  static public function obtctrvariedadesupd($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT c.* FROM controlembarque_cab a, dus_encabezado b, dus_items c WHERE a.id = :id AND SUBSTRING_INDEX(a.dus, '-', 1) = b.aduanadespacho AND b.instructivo = c.instructivo AND c.estado = 1;");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function showguias($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.id, a.estado as estadocarga, a.ot, a.manifiesto, a.unidades, a.tipocarga, c.id, d.*
                                          FROM declaracioncarga a, dus b, dus_encabezado c, controlembarque_cab d
                                          where d.declarado = :id
                                          AND a.ot = b.ot
                                          AND b.id = c.instructivo
                                          AND  SUBSTRING_INDEX(d.dus, '-', 1) = c.aduanadespacho ");


    // $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE dus !='' ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }


  static public function showguiassd($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE idinstructivo = 0");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }



  /*DESPLEGAR UNO controlembarque   */
  static public function showdet($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.* FROM $tabla a WHERE a.cabecera=:id and estado = 1");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }
  static public function showprecab($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT a.aduanadespacho, a.aduanadv, b.nombrenave, c.codigopuertoembarque51, c.glosapuertoembarque51,
                                                         c.codigopuertodedesembarque51, c.glosapuertodesembarque51, e.nombreexportador, e.referencia, f.nombreconsignatario, f.id as codigoconsignatario, h.tipocarga, i.nombre, h.id, h.ot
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
    $stmt->close();
    $stmt -= null;
  }

  static public function showcab($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.instructivo as idinstructivo
                                            FROM  controlembarque_cab a, dus_encabezado b
                                            WHERE a.id = :id
                                            AND  SUBSTRING_INDEX(a.dus, '-', 1) = b.aduanadespacho
                                            AND b.estado=2;");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }


  static public function showdetupd($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id=:id and estado = 1");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }



  /*DETALLE CONTROL DE EMBAR   */
  static public function showsdet2($tabla, $id)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.*, b.referenciaexportador, b.instructivo FROM $tabla a, controlembarque_cab b WHERE a.cabecera=:id and a.estado = 1 and a.cabecera = b.id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
    $stmt->close();
    $stmt -= null;
  }

  /* VALIDAR CABECERA CONTROL DE EMBARQUE   */
  static public function validarcab($tabla, $datos)
  {

    $stmt = Conexion::conectar()->prepare("SELECT count(*) as cantidad
                                                    FROM dus_encabezado a, dus_exportador b
                                                    WHERE   a.numerointernodedespacho =:guia
                                                    AND     a.aduanadespacho = :dus
                                                    AND   b.referencia = :referencia
                                                    AND a.instructivo = b.instructivo
                                                    ");

    $stmt->bindParam(":guia", $datos["guia"], PDO::PARAM_INT);
    $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_INT);
    $stmt->bindParam(":referencia", $datos["referencia"], PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetch();
    $stmt->close();
    $stmt -= null;
  }

  static public function actDetIns($referencia, $variedad, $nombrevariedad, $kilosneto, $kilosbruto)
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

    $stmt->close();
    $stmt -= null;
  }
  /*=============================================
    /*======== DESPLEGAR  controlembarque   ===============
    =============================================*/
  static public function index($tabla)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.id, a.puertoembarque, a.nave, b.manifiesto, c.nombre as nombrecliente, b.ot, 
                                                  e.puerto, e.manifiesto, d.nombre as nombrepuerto, b.id as declaracion, f.nombre as nombrenave
                                              FROM ot a, declaracioncarga b, clientes c, ot_puertoembarque e, puertos d, naves f
                                              WHERE a.estado =1
                                              AND a.id = b.ot
                                              AND b.cliente = c.id
                                              AND e.ot = a.id
                                              AND e.manifiesto = b.manifiesto
                                              AND e.estado = 1
                                              AND d.codigo = e.puerto
                                              AND a.nave = f.id
                                              ");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function showdeclaracion($tabla, $id)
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
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  static public function showdusdeclaracion($tabla, $id)
  {
    $stmt = Conexion::conectar()->prepare("SELECT a.id, b.ot,b.id as intructivo, c.aduanadespacho, c.aduanadv
                                                    FROM declaracioncarga a, dus b, dus_encabezado c
                                                    where a.id = :id
                                                    AND a.ot = b.ot
                                                    AND  a.estado = 1
                                                    AND b.estado = 1
                                                    AND c.instructivo = b.id
                                                    AND c.estado=2; ");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  /*=============================================
    /*======== DESPLEGAR  controlembarque   ===============
    =============================================*/
  static public function indexreferencia($tabla)
  {

    $stmt = Conexion::conectar()->prepare("SELECT a.id, a.referencia , b.numerointernodedespacho, CONCAT(b.aduanadespacho,'-', b.aduanadv) as aduanadespacho, b.instructivo
                                                FROM dus_exportador a, dus_encabezado b, dus_destino_y_transporte c
                                                where a.referencia !=''
                                                and b.estado = 2
                                                group by a.referencia  ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);
    $stmt->close();
    $stmt -= null;
  }

  /**
   * Ejecuta el reporte de contenedores zarpados
   * Llama al SP: sp_reporte_contenedores_zarpados
   */
  static public function reporteZarpados($fechaInicio, $fechaFin)
  {
    $stmt = Conexion::conectar()->prepare("CALL sp_reporte_contenedores_zarpados(:inicio, :fin)");

    $stmt->bindParam(":inicio", $fechaInicio, PDO::PARAM_STR);
    $stmt->bindParam(":fin", $fechaFin, PDO::PARAM_STR);

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_CLASS);

    $stmt->closeCursor(); // Usamos closeCursor por buenas prácticas con SPs
    $stmt = null;
  }
}
