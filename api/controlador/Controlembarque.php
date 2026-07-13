<?php

require_once "ControladorBase.php";
require_once "modelo/controlembarque.modelo.php";
require_once "Log.php";

class Controlembarque extends ControladorBase
{

    public function createencabezadoftp($datos)
    {

        $fecha_raw = $_POST['fecha_emision'] ?? '';
        $fecha_sql = null; // Valor por defecto si no viene fecha

        if (!empty($fecha_raw) && strlen($fecha_raw) == 8) {
            // Convierte 05092024 a 2024-09-05
            $fecha_sql = substr($fecha_raw, 4, 4) . '/' . substr($fecha_raw, 2, 2) . '/' . substr($fecha_raw, 0, 2);
        }
        $datos = array(
            "tipo_envio"           => $_POST['tipo_envio'] ?? 'S/I',
            "tipo_carga"           => $_POST['tipo_carga'] ?? 'S/I',
            "dus"                  => $_POST['dus'] ?? '',
            "cliente"              => $_POST['cliente'] ?? '',
            "numero_guia"          => $_POST['numero_guia'] ?? 0,
            "fecha_emision"        => $_POST['fecha_emision_guia'] ?? '',
            "ref_exportador"       => $_POST['ref_exportador'] ?? '',
            "moto_nave"            => $_POST['moto_nave'] ?? '',
            "cod_puerto_emb"       => $_POST['cod_puerto_emb'] ?? '',
            "puerto_emb"           => $_POST['puerto_emb'] ?? '',
            "cod_puerto_dest"      => $_POST['cod_puerto_dest'] ?? '',
            "puerto_dest"          => $_POST['puerto_dest'] ?? '',
            "patente"              => $_POST['patente'] ?? '',
            "cod_inspeccion"       => $_POST['cod_inspeccion'] ?? '',
            "desc_inspeccion"      => $_POST['desc_inspeccion'] ?? '',
            "folio_sag"            => $_POST['folio_sag'] ?? '',
            "nombre_planta"        => $_POST['nombre_planta'] ?? '',
            "cod_consignatario"    => $_POST['cod_consignatario'] ?? '',
            "nombre_consignatario" => $_POST['nombre_consignatario'] ?? '',
            "rut_chofer"           => $_POST['rut_chofer'] ?? 'S/I',
            "nombre_chofer"        => $_POST['nombre_chofer'] ?? '',
            "celular_chofer"       => $_POST['celular_chofer'] ?? '',
            "vgm"                  => $_POST['vgm'] ?? 0.0,
            "archivo"              => $_POST['archivo'] ?? '0.0',
            "patente_carro"        => $_POST['patente_carro'] ?? ''
        );

        $create = ModeloControlembarque::createencabezadoftp("ftp_cab", $datos);
        $json = array("status" => 200, "detalle" => $create);
        echo json_encode($json, true);
        return;
    }

    public function ftpdet($datos)
    {


        $fecha_raw = $_POST['fecha_embalaje'] ?? '';
        $fecha_sql = null;
        if (!empty($fecha_raw) && strlen($fecha_raw) == 8) {
            $fecha_sql = substr($fecha_raw, 4, 4) . '-' . substr($fecha_raw, 2, 2) . '-' . substr($fecha_raw, 0, 2);
        }

        // 2. Estructura del Arreglo
        $datos = array(
            "id_cab"                  => $_POST['idcab'], // Este ID viene del INSERT del encabezado
            "numero_guia"             => $_POST['numero_guia'] ?? '',
            "numero_pallet"           => $_POST['numero_pallet'] ?? '',
            "secuencia_pallet"        => $_POST['secuencia_pallet'] ?? 0,
            "codigo_especie"          => $_POST['cod_especie'] ?? '',
            "nombre_especie"          => $_POST['nombre_especie'] ?? '',
            "codigo_variedad"         => $_POST['cod_variedad'] ?? '',
            "nombre_variedad"         => $_POST['nombre_variedad'] ?? '',
            "codigo_base_pallet"      => $_POST['cod_base_pallet'] ?? '',
            "descripcion_base_pallet" => $_POST['desc_base_pallet'] ?? '',
            "productor"               => $_POST['productor'] ?? '',
            "etiquetas"               => $_POST['etiquetas'] ?? '',
            "unidades"                => $_POST['unidades'] ?? '',
            "calibre"                 => $_POST['calibre'] ?? '',
            "categoria"               => $_POST['categoria'] ?? '',
            "kilos_netos_caja"        => $_POST['kilos_netos'] ?? '',
            "kilos_brutos_caja"       => $_POST['kilos_brutos'] ?? '',
            "fecha_embalaje"          => $fecha_sql, // Usamos la fecha convertida
            "contenedor"              => $_POST['contenedor'] ?? '',
            "sello_cia"               => $_POST['sello_cia'] ?? '',
            "termografo"              => $_POST['termografo'] ?? '',
            "fecha_registro"          => date('Y-m-d H:i:s') // Generamos la fecha actual del sistema
        );

        $create = ModeloControlembarque::ftpdet("ftp_det", $datos);
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);
        return;

        return;
    }

    public function ftpdet_masivo($datos)
    {
        $lote = json_decode($_POST['lote'], true);
        if (!$lote || !is_array($lote)) {
            $json = array("status" => 400, "detalle" => "Invalid batch data");
            echo json_encode($json, true);
            return;
        }

        // Validate and clean each item
        $lote_procesado = [];
        foreach ($lote as $item) {
            $fecha_raw = $item['fecha_embalaje'] ?? '';
            $fecha_sql = null;
            if (!empty($fecha_raw) && strlen($fecha_raw) == 8) {
                $fecha_sql = substr($fecha_raw, 4, 4) . '-' . substr($fecha_raw, 2, 2) . '-' . substr($fecha_raw, 0, 2);
            }

            $lote_procesado[] = array(
                "id_cab"                  => $item['idcab'] ?? null,
                "numero_guia"             => $item['numero_guia'] ?? '',
                "numero_pallet"           => $item['numero_pallet'] ?? '',
                "secuencia_pallet"        => $item['secuencia_pallet'] ?? 0,
                "codigo_especie"          => $item['cod_especie'] ?? '',
                "nombre_especie"          => $item['nombre_especie'] ?? '',
                "codigo_variedad"         => $item['cod_variedad'] ?? '',
                "nombre_variedad"         => $item['nombre_variedad'] ?? '',
                "codigo_base_pallet"      => $item['cod_base_pallet'] ?? '',
                "descripcion_base_pallet" => $item['desc_base_pallet'] ?? '',
                "productor"               => $item['productor'] ?? '',
                "etiquetas"               => $item['etiquetas'] ?? '',
                "unidades"                => $item['unidades'] ?? '',
                "calibre"                 => $item['calibre'] ?? '',
                "categoria"               => $item['categoria'] ?? '',
                "kilos_netos_caja"        => $item['kilos_netos'] ?? '',
                "kilos_brutos_caja"       => $item['kilos_brutos'] ?? '',
                "fecha_embalaje"          => $fecha_sql,
                "contenedor"              => $item['contenedor'] ?? '',
                "sello_cia"               => $item['sello_cia'] ?? '',
                "termografo"              => $item['termografo'] ?? '',
                "fecha_registro"          => date('Y-m-d H:i:s')
            );
        }

        $create = ModeloControlembarque::ftpdet_masivo("ftp_det", $lote_procesado);
        if ($create === "ok") {
            $json = array("status" => 200, "detalle" => "ok");
        } else {
            $json = array("status" => 500, "detalle" => $create);
        }
        echo json_encode($json, true);
        return;
    }

    public function ftpsagcarga($datos)
    {

        $datos = array(
            "id_cab"                 => $_POST['idcab'] ?? null,
            "folio_origen"           => $_POST['folio_origen'] ?? '',
            "codigo_fda_planta"      => $_POST['codigo_fda_planta'] ?? '',
            "patente_camion"         => $_POST['patente_camion'] ?? '',
            "codigo_reg_prov_comuna" => str_replace('.', '', $_POST['cod_reg_prov_comuna'] ?? ''),
            "nombre_comuna"          => $_POST['nombre_comuna'] ?? '',
            "guia"                   => $_POST['guia'] ?? '',
            "codigo_especie"         => $_POST['cod_especie_sag'] ?? '',
            "nombre_especie"         => $_POST['nombre_especie_sag'] ?? '',
            "cantidad"               => $_POST['cantidad'] ?? '',
            "total_kilos_netos"      => $_POST['total_kilos_netos'] ?? '',
            "tratamiento"            => $_POST['tratamiento'] ?? '',
            "codigo_planta"          => $_POST['cod_planta'] ?? '',
            "glosa_planta"          => $_POST['glosa_planta'] ?? 'S/I'
        );



        $create = ModeloControlembarque::ftpsag("ftp_sag", $datos);


        $json = array(
            "status" => 200,
            "detalle" => $create
        );

        echo json_encode($json, true);
        return;
    }


    public function ftptotalescarga($datos)
    {

        $datos = array(
            "id_cab"      => $_POST['idcab'] ?? null,
            "guias"       => $_POST['guias'] ?? '',
            "pallets"     => $_POST['pallets'] ?? '',
            "cajas"       => $_POST['cajas'] ?? ''
        );


        $create = ModeloControlembarque::ftptotales("ftp_total", $datos);


        $json = array(
            "status" => 200,
            "detalle" => $create
        );

        echo json_encode($json, true);
        return;
    }
    public function ftpdspcarga()
    {
        $fechaInicio = isset($_GET["fechaInicio"]) ? $_GET["fechaInicio"] : null;
        $fechaFin = isset($_GET["fechaFin"]) ? $_GET["fechaFin"] : null;

        $controlembarque = ModeloControlembarque::ftpdsp("ftp_cab", $fechaInicio, $fechaFin);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($controlembarque, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }
    public function ftpdsptotshow($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarque"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $controlembarque = ModeloControlembarque::ftpdspdetshow("ftp_total", $id["ftpdsptot"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function ftpdspsagshow($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarque"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $controlembarque = ModeloControlembarque::ftpdspdetshow("ftp_sag", $id["ftpdspsag"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function ftpdspdetshow($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarque"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $controlembarque = ModeloControlembarque::ftpdspdetshow("ftp_det", $id["ftpdspdet"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function ftpdspcabshow($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarque"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $controlembarque = ModeloControlembarque::ftpdspshow("ftp_cab", $id["ftpdspcab"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function actcabproceso($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarque"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $controlembarque = ModeloControlembarque::actcabproceso("ftp_total", $id["actcabproceso"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function createencabezadoproceso($datos)
    {


        $datos = array(
            "patentedecarro" => $_POST["patentedecarro"],
            "patente" => $_POST["patente"],
            "celularchofer" => $_POST["celularchofer"],
            "rutchofer" => $_POST["rutchofer"],
            "nombrechofer" => $_POST["nombrechofer"],
            "totalkb" => $_POST["totalkb"],
            "totalkn" => $_POST["totalkn"],
            "cajas" => $_POST["cajas"],
            "pallets" => $_POST["pallets"],
            "horaguia" => $_POST["horaguia"],
            "fechaguia" => $_POST["fechaguia"],
            "guia" => $_POST["guia"],
            "codigodeinspeccion" => $_POST["codigodeinspeccion"],
            "descripcioninspeccion" => $_POST["descripcioninspeccion"],
            "codigoconsignatario" => $_POST["codigoconsignatario"],
            "nombreconsignatario" => $_POST["nombreconsignatario"],
            "especie" => $_POST["especie"],
            "nombredeplanta" => $_POST["nombredeplanta"],
            "vgm" => $_POST["vgm"],
            "foliosag" => $_POST["foliosag"],
            "nroaocs" => $_POST["nroaocs"],
            "selloasdasag" => $_POST["selloasdasag"],
            "sellocia" => $_POST["sellocia"],
            "contenedor" => $_POST["contenedor"],
            "tipocarga" => $_POST["tipocarga"],
            "condicion" => $_POST["condicion"],
            "dus" => $_POST["dus"],
            "variedadcodigo" => $_POST["variedadcodigo"],
            "variedadnombre" => $_POST["variedadnombre"],
            "usuario" => $_POST["usuario"],
            "pallet1" => $_POST["pallet1"],
            "pallet2" => $_POST["pallet2"],
            "pallet3" => $_POST["pallet3"],
            "termografo1" => $_POST["termografo1"],
            "termografo2" => $_POST["termografo2"],
            "termografo3" => $_POST["termografo3"],
            "transmision" => $_POST["transmision"] ?? 0,
            "declarado" => $_POST["declarado"]
        );




        $token = $this->validar_token();





        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "controlembarque";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);



        // Limpiar contenedor (quitar guiones y espacios)
        $contenedorLimpio = preg_replace('/[^A-Z0-9]/', '', strtoupper($datos["contenedor"]));
        $datos["contenedor"] = $contenedorLimpio;


        if ($_POST["tipocarga"] == "2") {

            // Validar dígito verificador del contenedor
            if (!ModeloControlembarque::validarDigitoContenedor($contenedorLimpio)) {
                $json = array(
                    "status" => 400,
                    "detalle" => "Dígito verificador de contenedor inválido"
                );
                echo json_encode($json, true);
                return;
            }

            // Validar duplicados en la OT (considerando parciales)
            $id_actual = isset($datos["id"]) ? $datos["id"] : null;
            if (ModeloControlembarque::validarContenedorOT($datos["dus"], $contenedorLimpio, $id_actual)) {
                $json = array(
                    "status" => 400,
                    "detalle" => "El contenedor ya existe para esta Orden de Trabajo"
                );
                echo json_encode($json, true);
                return;
            }
        }


        /**
         * Validar límite de capacidad declarada.
         * Se consulta la tabla declaracioncarga para asegurar que no se excedan las unidades
         * permitidas según el tipo de carga (Pallets para Cámara o cantidad única para Contenedores).
         */
        $infoDeclarada = ModeloControlembarque::showdeclaracion("declaracioncarga", $datos["declarado"]);
        if (!empty($infoDeclarada)) {
            $unidadesPermitidas = (int)$infoDeclarada[0]->unidades;
            $tipoCargaDecl = (int)$infoDeclarada[0]->tipocarga;

            if ($tipoCargaDecl === 1) {
                // Tipo Cámara: Evaluamos la sumatoria de los pallets de las cabeceras.
                $palletsUsados = ModeloControlembarque::contarPalletsCabecera($datos["declarado"]);
                $palletsNuevos = (int)$datos["pallets"];
                if (($palletsUsados + $palletsNuevos) > $unidadesPermitidas) {
                    $json = array(
                        "status" => 400,
                        "detalle" => "Límite excedido: La declaración permite $unidadesPermitidas pallets. Actualmente hay $palletsUsados y se intentan agregar $palletsNuevos."
                    );
                    echo json_encode($json, true);
                    return;
                }
            } else if ($tipoCargaDecl === 2) {
                // Tipo Contenedor: Evaluamos la cantidad de contenedores únicos.
                $contenedoresUsados = ModeloControlembarque::contarContenedoresCabecera($datos["declarado"]);

                // Si intenta aportar un contenedor válido y el límite ya está al máximo, bloquear inserción.
                // EXCEPCIÓN: Si el contenedor YA existe para esta declaración, NO cuenta como uno "nuevo", por lo tanto se permite.
                if ($contenedorLimpio !== "" && $contenedorLimpio !== "SI" && $contenedorLimpio !== "S/I") {
                    $contenedorYaExiste = ModeloControlembarque::existeContenedorEnCabecera($datos["declarado"], $contenedorLimpio);
                    if (!$contenedorYaExiste && $contenedoresUsados >= $unidadesPermitidas) {
                        $json = array(
                            "status" => 400,
                            "detalle" => "Límite excedido: La declaración permite un máximo de $unidadesPermitidas contenedores y ya han sido ingresados."
                        );
                        echo json_encode($json, true);
                        return;
                    }
                }
            }
        }

        /**
         * Nueva Validación Defensiva: Guía única por Cliente.
         * Se intenta obtener el cliente de forma segura y se valida la guía.
         * Bloqueada con try-catch interno en el modelo para evitar fallos de API.
         */
        if (isset($datos["guia"]) && trim((string)$datos["guia"]) !== "") {
            $idClienteAsociado = ModeloControlembarque::obtenerIdCliente($datos["declarado"]);
            if ($idClienteAsociado) {
                $guiaIngresada = trim((string)$datos["guia"]);
                if (ModeloControlembarque::validarGuiaUnicaPorIdCliente($guiaIngresada, $idClienteAsociado, $id_actual)) {
                    $json = array(
                        "status" => 400,
                        "detalle" => "El número de guía '$guiaIngresada' ya se encuentra registrado para este cliente."
                    );
                    echo json_encode($json, true);
                    return;
                }
            }
        }

        $create = ModeloControlembarque::createencabezadoproceso("controlembarque_cab", $datos);
        
        // Sincronizar contenedor con dus_contenedores (Transmisión FTP)
        $instructivoToSync = !empty($_POST["instructivo"]) ? $_POST["instructivo"] : $datos["dus"];
        
        error_log("Error en Controlembarque::createencabezadoproceso - Sincronizando contenedor " . $datos["contenedor"] . " con instructivo " . $instructivoToSync);
        
        ModeloControlembarque::syncContenedorDus($instructivoToSync, $datos["contenedor"]);
        
        // Sincronizar etiquetas (MARCA) con dus_bultos
        ModeloControlembarque::syncEtiquetasDusBultos($instructivoToSync);
        
        if (!$create) {
            $json = array(
                "status" => 400,
                "detalle" => "Error al insertar el encabezado en la base de datos."
            );
            echo json_encode($json, true);
            return;
        }

        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);
        
        return;
    }

    public function homologacionConsignatario($datos)
    {
        $datos = array(
            "cliente" => $_POST["cliente"],
            "codigo" => $_POST["codigo"]
        );

        $homologacion = ModeloControlembarque::homologacionConsignatario("clientes", $datos);

        if (!empty($homologacion)) {
            $json = array("status" => 200, "detalle" => $homologacion);
            echo json_encode($json, true);
            return;
        } else {
            $json = array("status" => 404, "total_registros" => 0, "detalles" => "No hay registros");
            echo json_encode($json, true);
            return;
        }
    }

    public function homologacionEspecie($datos)
    {
        $datos = array(
            "cliente" => $_POST["cliente"],
            "codigo" => $_POST["codigo"]
        );

        $homologacion = ModeloControlembarque::homologacionEspecie("clientes", $datos);

        if (!empty($homologacion)) {
            $json = array("status" => 200, "detalle" => $homologacion);
            echo json_encode($json, true);
            return;
        } else {
            $json = array("status" => 404, "total_registros" => 0, "detalles" => "No hay registros");
            echo json_encode($json, true);
            return;
        }
    }

    public function homologacion($datos)
    {

        $datos = array(
            "cliente" => $_POST["cliente"],
            "codigo" => $_POST["codigo"],
            "cod_especie" => isset($_POST["cod_especie"]) ? $_POST["cod_especie"] : null,
            "cod_variedad" => isset($_POST["cod_variedad"]) ? $_POST["cod_variedad"] : null
        );

        $homologacion = ModeloControlembarque::homologacion("clientes", $datos);

        if (!empty($homologacion)) {
            $json = array(
                "status" => 200,
                "detalle" => $homologacion
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }
    public function validarHomologacion()
    {

        $arreglo[0][0] = "cliente";
        $arreglo[0][1] = $_POST["cliente"];
        $arreglo[1][0] = "codigo";
        $arreglo[1][1] = $_POST["codigo"];

        $this->homologacion(null);
    }

    public function obtdus($datos)
    {

        $datos = array(
            "dus"                 => $_POST['dus'],
            "usuario"           => $_POST['usuario']
        );


        $obtdus = ModeloControlembarque::obtdus("dus_encabezado", $datos);

        $json = array(
            "status" => 200,
            "detalle" => $obtdus
        );

        echo json_encode($json, true);
        return;
    }
    public function eliminarcarga($datos)
    {

        $datos = array(
            "dus"                 => $_POST['dus'],
            "guia"                => $_POST['guia'],
            "usuario"             => $_POST['usuario']
        );



        $obtdus = ModeloControlembarque::eliminarcarga("dus_encabezado", $datos);

        $json = array(
            "status" => 200,
            "detalle" => $obtdus
        );

        echo json_encode($json, true);
        return;
    }

    /*=============================================
    /*======== DELETE  controlembarque   ===============
    =============================================*/
    public function delete($params)
    {

        $id = $params["controlembarque"];
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = "id " . $id;
        $tipo = "controlembarque";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $delete = ModeloControlembarque::delete("controlembarque_cab", $id);
        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Se ha borrado con exito"
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "detalle" => "No está autorizado para borrar "
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function deleteftp($params)
    {

        $id = $params["controlembarque"];
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = "id " . $id;
        $tipo = "controlembarque FTP";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $delete = ModeloControlembarque::deleteftp("controlembarque_cab", $id);
        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Se ha borrado con exito"
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "detalle" => "No está autorizado para borrar "
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function deletedetalle($params)
    {

        $id = $params["controlembarquedetalle"];
        $token = $this->validar_token();
        $antes = "N/A";
        $despues = "id " . $id;
        $tipo = "controlembarque";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $delete = ModeloControlembarque::deletedetalle("controlembarque_variedad", $id);
        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Se ha borrado con exito"
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "detalle" => "No está autorizado para borrar "
            );
            echo json_encode($json, true);
            return;
        }
    }

    /*=============================================
    /*======== DELETE  controlembarque   ===============
    =============================================*/
    public function deletedet($params)
    {

        $id = $params["controlembarquedet"];

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = "id " . $id;
        $tipo = "controlembarque";
        $funcion =  "Eliminar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $delete = ModeloControlembarque::delete("controlembarque_det", $id);
        if ($delete == "ok") {
            $json = array(
                "status" => 200,
                "detalle" => "Se ha borrado con exito"
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "detalle" => "No está autorizado para borrar "
            );
            echo json_encode($json, true);
            return;
        }
    }


    /*=============================================
    /*======== CREATE  controlembarque   ===============
    =============================================*/
    public function create($datos)
    {


        $datos = array(
            "referencia" => $_POST["referencia"],
            "dus" => $_POST["dus"],
            "guia" => $_POST["guia"],
            "instructivo" => $_POST["instructivo"],
            "usuario" => $_POST["usuario"]
        );

        foreach ($datos as $key => $valueDatos) {

            if (isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)) {

                $json = array(
                    "status" => 404,
                    "detalle" => "Error en el campo " . $key
                );
                echo json_encode($json, true);
                return;
            }
        }

        $token = $this->validar_token();





        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "controlembarque";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $create = ModeloControlembarque::create("controlembarque_cab", $datos);
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);
        return;
    }

    public function createvariedadet($datos)
    {

        $datos = array(
            "indice" => $_POST["indice"],
            "variedad" => $_POST["variedad"],
            "cajasdet" => $_POST["cajasdet"],
            "totalkndet" => $_POST["totalkndet"],
            "totalkbdet" => $_POST["totalkbdet"],
            "especie" => $_POST["especie"],
            "codigo" => $_POST["codigo"],
            "cabecera" => $_POST["cabecera"],
            "usuario" => $_POST["usuario"]
        );


        $token = $this->validar_token();

        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "controlembarque variedad";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloControlembarque::createvariedadet("controlembarque_variedad", $datos);
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);
        return;
    }

    public function updvariedadet($datos)
    {

        $datos = array(
            "indice" => $_POST["indice"],
            "variedad" => $_POST["variedad"],
            "cajasdet" => $_POST["cajasdet"],
            "totalkndet" => $_POST["totalkndet"],
            "totalkbdet" => $_POST["totalkbdet"],
            "codigo" => $_POST["codigo"],
            "usuario" => $_POST["usuario"]
        );


        $token = $this->validar_token();

        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "controlembarque_varidad";
        $funcion =  "ACT";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloControlembarque::updvariedadet("controlembarque_variedad", $datos);
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);
        return;
    }

    public function createdetalle($datos)
    {


        $datos = array(
            "numerodeguia" => $_POST["numerodeguia"],
            "numerodepallet" => $_POST["numerodepallet"],
            "secuenciapallet" => $_POST["secuenciapallet"],
            "codigodeespecie" => $_POST["codigodeespecie"],
            "nombreespecie" => $_POST["nombreespecie"],
            "codigovariedad" => $_POST["codigovariedad"],
            "nombrevariedad" => $_POST["nombrevariedad"],
            "codigobasepallet" => $_POST["codigobasepallet"],
            "descripcionbasepallet" => $_POST["descripcionbasepallet"],
            "productor" => $_POST["productor"],
            "etiquetas" => $_POST["etiquetas"],
            "unidades" => $_POST["unidades"],
            "calibre" => $_POST["calibre"],
            "categoria" => $_POST["categoria"],
            "kilosnetoscaja" => $_POST["kilosnetoscaja"],
            "kilosbrutoscaja" => $_POST["kilosbrutoscaja"],
            "fechaembalaje" => $_POST["fechaembalaje"],
            "contenedor" => $_POST["contenedor"],
            "sellocia" => $_POST["sellocia"],
            "termografo" => $_POST["termografo"],
            "cabecera" => $_POST["cabecera"],
            "usuario" => $_POST["usuario"]
        );



        $token = $this->validar_token();
        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "detalle";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create =  ModeloControlembarque::createdetalle("controlembarque_det", $datos);
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);
        return;
    }

    public function createencabezado($datos)
    {


        $datos = array(
            "patentedecarro" => $_POST["patentedecarro"],
            "patente" => $_POST["patente"],
            "celularchofer" => $_POST["celularchofer"],
            "rutchofer" => $_POST["rutchofer"],
            "nombrechofer" => $_POST["nombrechofer"],
            "totalkb" => $_POST["totalkb"],
            "totalkn" => $_POST["totalkn"],
            "cajas" => $_POST["cajas"],
            "pallets" => $_POST["pallets"],
            "horaguia" => $_POST["horaguia"],
            "fechaguia" => $_POST["fechaguia"],
            "guia" => $_POST["guia"],
            "codigodeinspeccion" => $_POST["codigodeinspeccion"],
            "descripcioninspeccion" => $_POST["descripcioninspeccion"],
            "codigoconsignatario" => $_POST["codigoconsignatario"],
            "nombreconsignatario" => $_POST["nombreconsignatario"],
            "especie" => $_POST["especie"],
            "nombredeplanta" => $_POST["nombredeplanta"],
            "vgm" => $_POST["vgm"],
            "foliosag" => $_POST["foliosag"],
            "nroaocs" => $_POST["nroaocs"],
            "selloasdasag" => $_POST["selloasdasag"],
            "sellocia" => $_POST["sellocia"],
            "contenedor" => $_POST["contenedor"],
            "tipocarga" => $_POST["tipocarga"],
            "condicion" => $_POST["condicion"],
            "dus" => $_POST["dus"],
            "variedadcodigo" => $_POST["variedadcodigo"],
            "variedadnombre" => $_POST["variedadnombre"],
            "usuario" => $_POST["usuario"],
            "declarado" => $_POST["declarado"]
        );


        /*
                foreach ($datos as $key => $valueDatos) {

                    if(isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)){

                        $json = array(
                        "status"=>404,
                        "detalle"=>"Error en el campo ".$key
                        );
                        echo json_encode($json, true);
                        return;
                    }
                }
                */

        $token = $this->validar_token();





        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "controlembarque";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        // Validar dígito verificador del DUS
        if (!ModeloControlembarque::validarDigitoDUS($datos["dus"])) {
            $json = array(
                "status" => 400,
                "detalle" => "Dígito verificador de DUS inválido"
            );
            echo json_encode($json, true);
            return;
        }

        // Limpiar contenedor (quitar guiones y espacios)
        $contenedorLimpio = preg_replace('/[^A-Z0-9]/', '', strtoupper($datos["contenedor"]));
        $datos["contenedor"] = $contenedorLimpio;

        // Validar dígito verificador del contenedor SOLO si es tipo 2 (Contenedor)
        if (isset($datos["tipocarga"]) && $datos["tipocarga"] == "2") {
            if (!ModeloControlembarque::validarDigitoContenedor($contenedorLimpio)) {
                $json = array(
                    "status" => 400,
                    "detalle" => "Dígito verificador de contenedor inválido"
                );
                echo json_encode($json, true);
                return;
            }
        }

        // Validar duplicados en la OT (considerando parciales)
        $id_actual = isset($datos["id"]) ? $datos["id"] : null;
        if (ModeloControlembarque::validarContenedorOT($datos["dus"], $contenedorLimpio, $id_actual)) {
            $json = array(
                "status" => 400,
                "detalle" => "El contenedor ya existe para esta Orden de Trabajo"
            );
            echo json_encode($json, true);
            return;
        }

        /**
         * Nueva Validación Defensiva: Guía única por Cliente.
         * Se intenta obtener el cliente de forma segura y se valida la guía.
         * Bloqueada con try-catch interno en el modelo para evitar fallos de API.
         */
        if (isset($datos["guia"]) && trim((string)$datos["guia"]) !== "") {
            $idClienteAsociado = ModeloControlembarque::obtenerIdCliente($datos["declarado"]);
            if ($idClienteAsociado) {
                $guiaIngresada = trim((string)$datos["guia"]);
                if (ModeloControlembarque::validarGuiaUnicaPorIdCliente($guiaIngresada, $idClienteAsociado, $id_actual)) {
                    $json = array(
                        "status" => 400,
                        "detalle" => "El número de guía '$guiaIngresada' ya se encuentra registrado para este cliente."
                    );
                    echo json_encode($json, true);
                    return;
                }
            }
        }

        $create = ModeloControlembarque::createencabezado("controlembarque_cab", $datos);

        // Sincronizar contenedor con dus_contenedores
        $instructivoToSync = !empty($_POST["instructivo"]) ? $_POST["instructivo"] : $datos["dus"];
        
        error_log("Error en Controlembarque::createencabezado - Sincronizando contenedor " . $datos["contenedor"] . " con instructivo " . $instructivoToSync);
        
        ModeloControlembarque::syncContenedorDus($instructivoToSync, $datos["contenedor"]);
        
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);
        
        return;
    }
    public function updateencabezadodet($datos)
    {

        $datos = array(
            "id" => $_POST["id"],
            "aleatorio" => $_POST["aleatorio"]
        );

        $token = $this->validar_token();

        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "controlembarque aleatorio por id";
        $funcion =  "act";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloControlembarque::updateencabezadodet("controlembarque_variedad", $datos);
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);
        return;
    }
    public function updateencabezado($datos)
    {
        $datos = array(
            "patentedecarro" => $_POST["patentedecarro"],
            "codigopuertoembarque" => $_POST["codigopuertoembarque"],
            "puertodeembarque" => $_POST["puertodeembarque"],
            "referencia" => $_POST["referencia"],
            "patente" => $_POST["patente"],
            "celularchofer" => $_POST["celularchofer"],
            "rutchofer" => $_POST["rutchofer"],
            "nombrechofer" => $_POST["nombrechofer"],
            "totalkb" => $_POST["totalkb"],
            "totalkn" => $_POST["totalkn"],
            "cajas" => $_POST["cajas"],
            "pallets" => $_POST["pallets"],
            "horaguia" => $_POST["horaguia"],
            "fechaguia" => $_POST["fechaguia"],
            "guia" => $_POST["guia"],
            "codigodeinspeccion" => $_POST["codigodeinspeccion"],
            "descripcioninspeccion" => $_POST["descripcioninspeccion"],
            "codigoconsignatario" => $_POST["codigoconsignatario"],
            "nombreconsignatario" => $_POST["nombreconsignatario"],
            "especie" => $_POST["especie"],
            "nombredeplanta" => $_POST["nombredeplanta"],
            "vgm" => $_POST["vgm"],
            "foliosag" => $_POST["foliosag"],
            "nroaocs" => $_POST["nroaocs"],
            "selloasdasag" => $_POST["selloasdasag"],
            "sellocia" => $_POST["sellocia"],
            "contenedor" => $_POST["contenedor"],
            "tipocarga" => $_POST["tipocarga"],
            "condicion" => $_POST["condicion"],
            "dus" => $_POST["dus"],
            "estado" => $_POST["estado"],
            "id" => $_POST["id"],
            "variedad" => $_POST["variedad"],
            "pallet1" => $_POST["pallet1"],
            "pallet2" => $_POST["pallet2"],
            "pallet3" => $_POST["pallet3"],
            "termografo1" => $_POST["termografo1"],
            "termografo2" => $_POST["termografo2"],
            "termografo3" => $_POST["termografo3"],
            "usuario" => $_POST["usuario"]
        );



        foreach ($datos as $key => $valueDatos) {

            if (isset($valueDatos) && !preg_match('/^[(\)\=\&\$\;\-\_\*\"\<\>\?\¿\!\¡\:\,\.\0-9a-zA-ZñÑáéíóúÁÉÍÓÚ ]+$/', $valueDatos)) {

                $json = array(
                    "status" => 404,
                    "detalle" => "Error en el campo " . $key
                );
                echo json_encode($json, true);
                return;
            }
        }

        $token = $this->validar_token();





        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "controlembarque";
        $funcion =  "Nuevo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        // Validar dígito verificador del DUS
        if (!ModeloControlembarque::validarDigitoDUS($datos["dus"])) {
            $json = array(
                "status" => 400,
                "detalle" => "Dígito verificador de DUS inválido"
            );
            echo json_encode($json, true);
            return;
        }

        // Limpiar contenedor (quitar guiones y espacios)
        $contenedorLimpio = preg_replace('/[^A-Z0-9]/', '', strtoupper($datos["contenedor"]));
        $datos["contenedor"] = $contenedorLimpio;

        // Validar dígito verificador del contenedor SOLO si es tipo 2 (Contenedor)
        if (isset($datos["tipocarga"]) && $datos["tipocarga"] == "2") {
            if (!ModeloControlembarque::validarDigitoContenedor($contenedorLimpio)) {
                $json = array(
                    "status" => 400,
                    "detalle" => "Dígito verificador de contenedor inválido"
                );
                echo json_encode($json, true);
                return;
            }
        }

        // Validar duplicados en la OT (considerando parciales)
        $id_actual = isset($datos["id"]) ? $datos["id"] : null;
        if (ModeloControlembarque::validarContenedorOT($datos["dus"], $contenedorLimpio, $id_actual)) {
            $json = array(
                "status" => 400,
                "detalle" => "El contenedor ya existe para esta Orden de Trabajo"
            );
            echo json_encode($json, true);
            return;
        }

        $create = ModeloControlembarque::updateencabezado("controlembarque_cab", $datos);

        // Sincronizar contenedor con dus_contenedores
        $instructivoToSync = !empty($_POST["instructivo"]) ? $_POST["instructivo"] : $datos["dus"];
        
        error_log("Error en Controlembarque::updateencabezado - Sincronizando contenedor " . $datos["contenedor"] . " con instructivo " . $instructivoToSync);
        
        ModeloControlembarque::syncContenedorDus($instructivoToSync, $datos["contenedor"]);
        
        $json = array(
            "status" => 200,
            "detalle" => $create
        );
        echo json_encode($json, true);
        
        return;
    }

    /*=============================================
    /*======== ACTUALIZAR  controlembarque   ===============
    =============================================*/
    public function update($params)
    {
        echo "actualizando control de embarque";

        $id = $params["controlembarque"];
        parse_str(file_get_contents('php://input'), $datos);

        $datos = array(
            "foliosag" => $datos["foliosag"],
            "guiadespacho" => $datos["guiadespacho"],
            "descripcioninspeccion" => $datos["descripcioninspeccion"],
            "tipocarga" => $datos["tipocarga"],
            "patente" => $datos["patente"],
            "fecha" => $datos["fecha"],
            "hora" => $datos["hora"],
            "pallets" => $datos["pallets"],
            "totalkn" => $datos["totalkn"],
            "cajas" => $datos["cajas"],
            "totalkb" => $datos["totalkb"],
            "contenedor" => $datos["contenedor"],
            "sellocia" => $datos["sellocia"],
            "sellousda" => $datos["sellousda"],
            "noac" => $datos["noac"],
            "id" => $id
        );


        $controlembarque = ModeloControlembarque::show("controlembarque_cab", $id);
        // REGISTRAR LOG
        $token = $this->validar_token();
        $antes = json_encode($controlembarque);
        $despues = json_encode($datos);
        $tipo = "controlembarque";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $update = ModeloControlembarque::update("controlembarque_cab", $datos);

        if ($update == "ok") {

            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso, ha sido actualizado"
            );
            echo json_encode($json, true);
            return;
        }
    }


    /*=============================================
    /*======== ACTUALIZAR  controlembarque   ===============
    =============================================*/
    public function updatedet($params)
    {

        $id = $params["controlembarquedet"];
        parse_str(file_get_contents('php://input'), $datos);


        $datos = array(
            "codigovariedad" => $datos["codigovariedad"],
            "codigoarancel" => $datos["codigoarancel"],
            "numerodepallet" => $datos["numerodepallet"],
            "secuenciapallet" => $datos["secuenciapallet"],
            "codigobasepallet" => $datos["codigobasepallet"],
            "descripcionbasepallet" => $datos["descripcionbasepallet"],
            "unidades" => $datos["unidades"],
            "calibre" => $datos["calibre"],
            "categoria" => $datos["categoria"],
            "kilosnc" => $datos["kilosnc"],
            "kilosbc" => $datos["kilosbc"],
            "contenedor" => $datos["contenedor"],
            "sellocia" => $datos["sellocia"],
            "contenedor" => $datos["contenedor"],
            "noac" => $datos["noac"],
            "termografo" => $datos["termografo"],
            "usuario" => $datos["usuario"],
            "id" => $id
        );

        /*


            */
        //  $controlembarque = ModeloControlembarque::show("controlembarque_det", $id);
        // REGISTRAR LOG
        $token = $this->validar_token();
        // $antes=json_encode($controlembarque);
        // $despues=json_encode($datos);
        // $tipo = "controlembarque";
        // $funcion =  "Actualizar";
        // $registroLog = Log::create($token,$tipo,$funcion, $antes, $despues);
        $update = ModeloControlembarque::updatedet("controlembarque_det", $datos);

        if ($update == "ok") {

            $json = array(
                "status" => 200,
                "detalle" => "Registro exitoso, ha sido actualizado"
            );
            echo json_encode($json, true);
            return;
        }
    }


    public function updatecuadrar($datos)
    {
        $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
        $estadoNuevo = isset($_POST["estado"]) ? (int)$_POST["estado"] : 0;
        $token = $this->validar_token();
        $rol_usuario = (int)\Token::obtener_atributo_token($token, 'rol_usuario');
        $origen = isset($_POST["origen"]) ? $_POST["origen"] : '';

        // Verificar si la declaración ya está liquidada (estado = 3)
        $estadoActual = ModeloControlembarque::obtenerEstadoDeclaracion($id);
        
        // Si está liquidada, SÓLO se puede modificar desde Orden de Trabajo por roles 1 y 2.
        if ($estadoActual === 3) {
            if ($origen !== 'ordentrabajo' || ($rol_usuario !== 1 && $rol_usuario !== 2)) {
                $json = array(
                    "status" => 400,
                    "detalle" => "Error: El embarque se encuentra liquidado. Para descuadrar, primero debe ser Desliquidado desde la Orden de Trabajo."
                );
                echo json_encode($json, true);
                return;
            }
        }

        $datos = array(
            "id" => $id,
            "estado" => $_POST["estado"],
            "usuario" => $_POST["usuario"]
        );

        $antes = "N/A";
        $despues = json_encode($datos);
        $tipo = "Act Cuadrar";
        $funcion =  "Actualizar";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $create = ModeloControlembarque::updatecuadrar("declaracioncarga", $datos);

        if (strpos($create, "error:") === 0) {
            $json = array("status" => 400, "detalle" => $create);
        } else {
            $json = array("status" => 200, "detalle" => $create);
        }
        echo json_encode($json, true);
        return;
    }




    /*=============================================
    /*======== SOLO UN  controlembarque   ===============
    =============================================*/
    public function show($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarque"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::show("controlembarque_cab", $id["controlembarque"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($controlembarque, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }
    public function showprecab($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarquecabpre"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showprecab("controlembarque_cab", $id["controlembarquecabpre"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function showdetalle($id)
    {



        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarquecabpre"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showdetalle("controlembarque_variedad", $id["controlembarquedetalle"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }
    public function showcab($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarquecabpre"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showcab("controlembarque_cab", $id["controlembarquecab"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }
    public function variedadesdus($params)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarquecabpre"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showvariedadesdus("controlembarque_cab", $_POST["dus"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($controlembarque, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }
    public function showdet($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarquedet"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showdet("controlembarque_det", $id["controlembarquedet"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function showdetupd($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarquedetupd"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showdetupd("controlembarque_det", $id["controlembarquedetupd"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }



    public function showguias($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarqueguias"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showguias("controlembarque_cab", $id["controlembarqueguias"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($controlembarque, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function showguiassd($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controlembarqueguiassd"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showguiassd("controlembarque_cab", $id["controlembarqueguiassd"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($controlembarque, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function showdetallevariedad($id)
    {


        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Especies";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


        $resp =  ModeloControlembarque::showdetallevariedad("controlembarque_variedad", $id["obtdetallevariedad"]);
        echo json_encode($resp, true);
        return;
    }


    public function showespecies($id)
    {


        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Especies";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


        $resp =  ModeloControlembarque::showespecies("dus_items", $id["obtcontrolembarqueespecies"]);

        $respuesta = '  <option value="0">Seleccione</option>';

        foreach ($resp as $key => $value) {
            $respuesta = $respuesta . '<option value="' . $value->nombre . '"  >' . $value->nombre . '</option>';
        }



        echo  $respuesta;



        return;
    }

    public function showespecies2($id)
    {


        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Especies";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


        $resp =  ModeloControlembarque::showespecies2("dus_items", $id["obtctrvariedades"]);
        echo json_encode($resp, true);
        return;
    }

    public function showespeciesupd($id)
    {


        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Especies";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


        $resp =  ModeloControlembarque::obtctrvariedadesupd("dus_items", $id["obtctrvariedadesupd"]);
        echo json_encode($resp, true);
        return;
    }


    public function showiddus($id)
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "Especies";
        $funcion = "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $controlembarque = ModeloControlembarque::showiddus("dus_encabezado", $id["obtcontrolembarqueiddus"]);

        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($json, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    /*=============================================
    /*======== SOLO UN  controlembarque   ===============
    =============================================*/
    public function showsdet($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controldet"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showsdet("controlembarque_det", $id["controldet"]);
        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($controlembarque, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    /*=============================================
    /*======== SOLO UN  controlembarque   ===============
    =============================================*/
    public function actcuadrado($id)
    {

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["actcuadrado"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);


        $controlembarque = ModeloControlembarque::showsdet2("controlembarque_det", $id["actcuadrado"]);



        //    var_dump($controlembarque);

        // echo "paso uno";

        foreach ($controlembarque as $row) {


            // echo  $row["instructivo"] ."-". $row["referenciaexportador"] ."-". $row["codigovariedad"] ."-". $row["nombrevariedad"] ."-". $row["kilosnetoscaja"] ."-". $row["kilosbrutoscaja"];

            //actualizar instrctivo
            $actdet = ModeloControlembarque::actDetIns($row["referenciaexportador"], $row["codigovariedad"], $row["nombrevariedad"], $row["kilosnetoscaja"], $row["kilosbrutoscaja"]);
        }


        echo "sali";
    }
    /*=============================================
    /*======== DESPLEGAR  controlembarque   ===============
    =============================================*/
    public function indexcab()
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "controlembarque";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::index("controlembarque_cab");
        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($controlembarque, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    /*=============================================
    /*======== DESPLEGAR  controlembarque   ===============
    =============================================*/
    public function indexreferencia()
    {

        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "controlembarque";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::indexreferencia("dus_exportador");
        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($controlembarque, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function index($params)
    {
        $token = $this->validar_token();
        $antes = "Listar Registros INDEX";
        $despues = "N/A";
        $tipo = "controlembarque";
        $funcion =  "Listar Todo";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);

        $datos = array(
            "fechaInicio" => $_GET["fechaInicio"] ?? null,
            "fechaFin" => $_GET["fechaFin"] ?? null
        );

        $controlembarque = ModeloControlembarque::index("dus_encabezado", $datos);
        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($controlembarque, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }




    public function showdeclaracion($id)
    {

        //   echo "en ctr" . $id["controlembarquedeclaracion"];//

        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controldet"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $controlembarque = ModeloControlembarque::showdeclaracion("controlembarque_det", $id["controlembarquedeclaracion"]);
        if (!empty($controlembarque)) {
            $json = array(
                "status" => 200,
                "detalle" => $controlembarque
            );
            echo json_encode($controlembarque, true);
            return;
        } else {
            $json = array(
                "status" => 404,
                "total_registros" => 0,
                "detalle" => "No hay ningún  registrado"
            );
            echo json_encode($json, true);
            return;
        }
    }

    public function showdusdeclaracion($id)
    {



        $token = $this->validar_token();
        $antes = "N/A";
        $despues = " id " . $id["controldet"];
        $tipo = "controlembarque";
        $funcion =  "Ver Registro";
        $registroLog = Log::create($token, $tipo, $funcion, $antes, $despues);
        $resp = ModeloControlembarque::showdusdeclaracion("controlembarque_det", $id["controlembarquedusdeclaracion"]);

        $respuesta = '<option value="0">Seleccione</option>';



        foreach ($resp as $key => $value) {


            $respuesta = $respuesta . '<option value="' . $value->intructivo . '"  >' . $value->aduanadespacho . '-' . $value->aduanadv . '</option>';
        }



        echo  $respuesta;



        return;
    }
}
