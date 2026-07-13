<?php
require_once "conexion.php";

class ModeloCarga
{

    /*============================================= 
    /*======== CREAR CAB            =============== 
    =============================================*/
    static public function createcab($tabla, $datos)
    {

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla( 
                            tipodeenvio,
                            tipodecarga,
                            dus,
                            numerodeguia,
                            fechaemisionguia,
                            referenciaexportador,
                            motonave,
                            codigopuertoembarque,
                            puertodeembarque,
                            codigopuertodestino,
                            puertodestino,
                            patente,
                            codigodeinspeccion,
                            descripcioninspeccion,
                            foliosag,
                            nombredeplanta,
                            codigoconsignatario,
                            nombreconsignatario,
                            rutchofer,
                            nombrechofer,
                            celularchofer,
                            vgm,
                            patentedecarro,
                            tiposdepallet,
                            estado
                            ) VALUES (:tipodeenvio,:tipodecarga,:dus,:numerodeguia,:fechaemisionguia,:referenciaexportador,:motonave,:codigopuertoembarque,:puertodeembarque,
                            :codigopuertodestino,:puertodestino,:patente,:codigodeinspeccion,:descripcioninspeccion,:foliosag,:nombredeplanta,
                            :codigoconsignatario,:nombreconsignatario,:rutchofer,:nombrechofer,:celularchofer,:vgm,:patentedecarro,:tiposdepallet,1)");

        $stmt->bindParam(":tipodeenvio", $datos["tipodeenvio"], PDO::PARAM_STR);
        $stmt->bindParam(":tipodecarga", $datos["tipodecarga"], PDO::PARAM_STR);
        $stmt->bindParam(":dus", $datos["dus"], PDO::PARAM_STR);
        $stmt->bindParam(":numerodeguia", $datos["numerodeguia"], PDO::PARAM_STR);
        $stmt->bindParam(":fechaemisionguia", $datos["fechaemisionguia"], PDO::PARAM_STR);
        $stmt->bindParam(":referenciaexportador", $datos["referenciaexportador"], PDO::PARAM_STR);
        $stmt->bindParam(":motonave", $datos["motonave"], PDO::PARAM_STR);
        $stmt->bindParam(":codigopuertoembarque", $datos["codigopuertoembarque"], PDO::PARAM_STR);
        $stmt->bindParam(":puertodeembarque", $datos["puertodeembarque"], PDO::PARAM_STR);
        $stmt->bindParam(":codigopuertodestino", $datos["codigopuertodestino"], PDO::PARAM_STR);
        $stmt->bindParam(":puertodestino", $datos["puertodestino"], PDO::PARAM_STR);
        $stmt->bindParam(":patente", $datos["patente"], PDO::PARAM_STR);
        $stmt->bindParam(":codigodeinspeccion", $datos["codigodeinspeccion"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcioninspeccion", $datos["descripcioninspeccion"], PDO::PARAM_STR);
        $stmt->bindParam(":foliosag", $datos["foliosag"], PDO::PARAM_STR);
        $stmt->bindParam(":nombredeplanta", $datos["nombredeplanta"], PDO::PARAM_STR);
        $stmt->bindParam(":codigoconsignatario", $datos["codigoconsignatario"], PDO::PARAM_STR);
        $stmt->bindParam(":nombreconsignatario", $datos["nombreconsignatario"], PDO::PARAM_STR);
        $stmt->bindParam(":rutchofer", $datos["rutchofer"], PDO::PARAM_STR);
        $stmt->bindParam(":nombrechofer", $datos["nombrechofer"], PDO::PARAM_STR);
        $stmt->bindParam(":celularchofer", $datos["celularchofer"], PDO::PARAM_STR);
        $stmt->bindParam(":vgm", $datos["vgm"], PDO::PARAM_STR);
        $stmt->bindParam(":patentedecarro", $datos["patentedecarro"], PDO::PARAM_STR);
        $stmt->bindParam(":tiposdepallet", $datos["tiposdepallet"], PDO::PARAM_STR);



        if ($stmt->execute()) {
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM carga order by id desc limit 1 ");
            $stmt2->execute();
            return $stmt2->fetch();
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


    /*============================================= 
    /*======== CREAR DET             =============== 
    ================================================*/
    static public function createdet($tabla, $datos)
    {

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla( 
                            cabecera,
                            numerodeguia,
                            numerodepallet,
                            secuenciapallet,
                            codigodeespecie,
                            nombreespecie,
                            codigovariedad,
                            nombrevariedad,
                            codigobasepallet,
                            descripcionbasepallet,
                            productor,
                            etiquetas,
                            unidades,
                            calibre,
                            categoria,
                            kilosnetoscaja,
                            kilosbrutoscaja,
                            fechaembalaje,
                            contenedor,
                            sellocia,
                            termografo,
                            palletchep, 
                            estado
                            ) VALUES (:cabecera,:numerodeguia,:numerodepallet,:secuenciapallet,:codigodeespecie,:nombreespecie,:codigovariedad,:nombrevariedad,:codigobasepallet,
    :descripcionbasepallet,:productor,:etiquetas,:unidades,:calibre,:categoria,:kilosnetoscaja,:kilosbrutoscaja,:fechaembalaje,:contenedor,:sellocia,:termografo,:palletchep ,1)");

        $stmt->bindParam(":cabecera", $datos["cabecera"], PDO::PARAM_INT);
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
        $stmt->bindParam(":palletchep", $datos["palletchep"], PDO::PARAM_STR);




        if ($stmt->execute()) {
            $stmt2 = Conexion::conectar()->prepare("SELECT id FROM carga order by id desc limit 1 ");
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

    /*============================================= 
    /*======== DESPLEGAR UNO acuerdocomercial   =============== 
    =============================================*/
    static public function showcab($tabla, $id)
    {



        $stmt = Conexion::conectar()->prepare("SELECT * FROM carga WHERE id=:id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
    }


    /*============================================= 
    /*======== DESPLEGAR UNO acuerdocomercial   =============== 
    =============================================*/
    static public function indexcab($tabla)
    {



        $stmt = Conexion::conectar()->prepare("SELECT * FROM carga WHERE estado=1");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
    }


    /*============================================= 
    /*======== DESPLEGAR UNO acuerdocomercial   =============== 
    =============================================*/
    static public function showdet($tabla, $id)
    {



        $stmt = Conexion::conectar()->prepare("SELECT * FROM cargadet WHERE cabecera=:id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS);
        $stmt->closeCursor();
        $stmt = null;
    }
}
