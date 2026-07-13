<?php
require "includes/detacceso.php";
require "includes/header.php";

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$uno =  $rest;

$auxIntructivo = $uno;
require "includes/datosInsUpdate.php";

$auxot = isset($auxvalorot) ? $auxvalorot : null;  // Validar que $auxvalorot esté definido


// Verificar que $arrayencabezado existe y tiene numerointernodedespacho válido
if (
    !isset($arrayencabezado) || !isset($arrayencabezado["numerointernodedespacho"]) ||
    $arrayencabezado["numerointernodedespacho"] == "" ||
    $arrayencabezado["numerointernodedespacho"] == "0" ||
    $arrayencabezado["numerointernodedespacho"] == 0
) {

    //obtener numero interno despcho
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $_SESSION["rapi"] . '/piscinad',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer ' . $_SESSION["token"]
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    $array = json_decode($response, true);
    $auxNro = "";
    if (is_array($array) && isset($array[0]) && isset($array[0]["numero"])) {
        $auxNro = $array[0]["numero"];
    }
} else {
    $auxNro = $arrayencabezado["numerointernodedespacho"];
}


?>


<script>
    //$("#gifModal").modal("show"); hidden
</script>
<input type="hidden" id="ot" value="<?php echo $auxot; ?>">
<input type="hidden" id="auxsubcontinente">
<input type="hidden" id="auxcantidadvaridades" value="1">
<input type="hidden" id="interno" value="<?php echo $auxNro; ?>">
<input type="hidden" id="instructivo" value="<?php echo $auxIntructivo; ?>">
<input type="hidden" id="estadoinstructivo" value="<?php echo $arrayencabezado["estado"]; ?>">
<input type="hidden" id="fechaleg" value="<?php echo $arrayencabezado["fechaleg"]; ?>">
<input type="hidden" id="auxtipoespecie" value="<?php echo $arrayencabezado["tipoespecie"]; ?>">
<input type="hidden" id="auxdus" value="<?php echo $arrayencabezado["aduanadespacho"] . "-" . $arrayencabezado["aduanadv"]; ?>">
<div id="nuevoInstructivoEmbarqueBloque">
    <main>
        <div id="loadingScreen2" style="display:none">
            <div class="loading-screen">
                <div class="d-flex align-items-center">
                    <div class="spinner-border text-primary" role="status" aria-hidden="true">
                        <span class="visually-hidden"></span>
                    </div>
                </div>
            </div>
        </div>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-0">
            <div class="container-xxl px-4">
                <div class="page-header-content">
                    <div class="row align-items-center justify-content-between pt-3">
                        <div class="col-auto mb-3">
                            <h1 class="page-header-title">
                                <div class=" page-header-icon"> <i data-feather="users"></i></div>Editar Instructivo: <?php echo $uno; ?> | DUS: <?php echo $arrayencabezado["aduanadespacho"] . "-" . $arrayencabezado["aduanadv"]; ?> | Despacho: <?php echo $arrayencabezado["numerointernodedespacho"]; ?>
                            </h1>
                        </div>
                        <div class="col-12 col-xl-auto mb-3">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb bg-transparent small m-0">
                                    <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="ordentrabajo">Panel OTs</a></li>
                                    <li class="breadcrumb-item"><a href="instructivoembarque-<?php echo $auxot; ?>">OT: <?php echo $auxot; ?></a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Editar Instructivo: <?php echo $uno; ?></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </header>



        <div class="container-xxl px-4 mt-2">

            <nav class="nav nav-borders">
                <a class="nav-link ms-0" id="p1" onclick="toggleNavPanelInstructivo('1')">Identificacion</a>
                <a class="nav-link" id="p2" onclick="toggleNavPanelInstructivo('2')">Destino & Transporte</a>
                <a class="nav-link" id="p3" onclick="toggleNavPanelInstructivo('3')">Vistos Buenos</a>
                <a class="nav-link" id="p8" onclick="toggleNavPanelInstructivo('8')">Documentos</a>
                <a class="nav-link" id="p5" onclick="toggleNavPanelInstructivo('5')">Mercaderia</a>
                <a class="nav-link" id="p4" onclick="toggleNavPanelInstructivo('4')">Financieros</a>
                <a class="nav-link" id="p6" onclick="toggleNavPanelInstructivo('6')">Bultos</a>
                <a class="nav-link" id="p10" onclick="toggleNavPanelInstructivo('10')">Contenedores</a>
                <a class="nav-link" id="p7" onclick="toggleNavPanelInstructivo('7')">Totales</a>

                <!-- Hbailita documento solo en 2 envio y/o Permiso de Legalizar -->

                <!-- <a class="nav-link" id="p9" onclick="toggleNavPanelInstructivo('9')">Declarados</a> -->
            </nav>

            <hr class="mt-0 mb-4">

            <!-- Identificacion -->
            <div id="nav1">
                <div class="card mb-4">
                    <input type="hidden" id="auxbroken" value="<?php echo $arrayencabezado["broker"]; ?>">
                    <div class="card-body">
                        <div class="row gx-3">
                            <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                <div class="row gx-3">
                                    <input type="hidden" id="CodigoTipoOperacion" value="<?php echo $arrayencabezado["codigotipooperacion"]; ?>" disabled>
                                    <!-- Tipo de Operacion -->
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Tipo de Operacion:</label>
                                            <div class="input-group mb-2">
                                                <select class="form-select" id="tipooperacion"></select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Broker -->
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="">Broker</label>
                                            <div class="input-group mb-2">
                                                <select class="form-select" id="dusbroker" disabled></select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Tipo Envio -->
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="TipoEnvio">Tipo Envio:</label>
                                            <input type="text" class="form-control" id="TipoEnvio" value="<?php echo $arrayencabezado["tipoenvio"]; ?>" disabled>
                                        </div>
                                    </div>
                                    <!-- Tipo Especie -->
                                    <div class="col-12 col-md-2 col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="NombreExportador">Tipo Especie</label>
                                            <select class="form-select" id="dustipoespecie" disabled></select>
                                        </div>
                                    </div>
                                    <!-- Agente -->
                                    <div class="col-6 col-sm-12 col-md-8 col-lg-8">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="dusPuerto">Agente: </label>
                                            <div class="input-group">
                                                <select class="form-select w-75" id="dusAgente" onchange="recDusAgente()">
                                                    <?php
                                                    $opcCli = $arrayencabezado["codigodespachador"];
                                                    require "includes/agents/agentsselect.php";
                                                    ?>
                                                </select>
                                                <input type="text" class="form-control" id="CodigoDespachador" value="<?php echo $arrayencabezado["codigodespachador"]; ?>" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- N° Despacho -->
                                    <div class="col-6 col-sm-12 col-md-3 col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">N° Despacho:</label>
                                            <input type="number" class="form-control" id="numerointernodepacho" value="<?php echo $arrayencabezado["numerointernodedespacho"]; ?>" disabled>
                                        </div>
                                    </div>
                                    <!-- Oficina Aduana -->
                                    <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Oficina Aduana:</label>
                                            <select class="form-select" id="CodigoOficinaAduana">
                                                <?php
                                                $opcAduana = $arrayencabezado["codigooficinaaduana"];
                                                require "includes/aduanas/aduanaselect.php";
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- N° Despacho -->
                                    <div class="col-6 col-sm-12 col-md-4 col-lg-4" id="dspfechaleg">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Fecha Legalizacion:</label>
                                            <input type="text" class="form-control" id="fechalegalizacion" value="<?php echo $arrayencabezado["fechaleg"]; ?>" disabled>
                                            <?php if (isset($arrayencabezado["prorroga_activa"]) && $arrayencabezado["prorroga_activa"] == 1): ?>
                                                <span class="badge bg-danger mt-2" style="white-space: nowrap;">PRORROGADO</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary mt-2" style="white-space: nowrap;">SIN PRORROGA</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <!-- Final Exportador -->
                            </div>

                            <div class="col-12 col-sm-12 col-md-6 col-xl-6">

                                <!-- Inicio Agente Aduana -->
                                <div class="row gx-3">

                                    <input type="hidden" class="form-control" id="CodigoTipoDocumentoIdentificacion" value="<?php echo $arrayexportador["codigotipodocumentoidentificacion"] ?>" disabled>
                                    <!-- Nombre Exportador -->
                                    <div class="col-6 col-sm-12 col-md-12 col-lg-8">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="NombreExportador">Nombre Exportador:</label>
                                            <input type="text" class="form-control" id="NombreExportador" value="<?php echo $arrayexportador["nombreexportador"] ?>" disabled>
                                        </div>
                                        <input type="hidden" class="form-control" id="ApellidoExportador" value="<?php echo $arrayexportador["apellidoexportador"] ?>" disabled>
                                        <input type="hidden" class="form-control" id="RutExportador" value="<?php echo $arrayexportador["rutexportador"] ?>" disabled>
                                    </div>
                                    <!-- Nombre Corto -->
                                    <div class="col-6 col-sm-12 col-md-6 col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="ApellidoExportador">Nombre Corto:</label>

                                            <?php
                                            $auxnombre = "";
                                            if ($arrayexportador["nombre"] == "no") {
                                                $auxnombre = $arrayexportador["nombreexportador"];
                                            } else {
                                                $auxnombre = $arrayexportador["nombre"];
                                            }

                                            ?>
                                            <input type="text" class="form-control" id="nombrecorto" value="<?php echo $auxnombre; ?>" disabled>
                                        </div>
                                    </div>
                                    <!-- Dirección -->
                                    <div class="col-6 col-sm-12 col-md-12 col-lg-8">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="direccion">Dirección:</label>
                                            <input type="text" class="form-control" id="direccion" value="<?php echo $arrayexportador["direccionexportador"] ?>" disabled>
                                        </div>
                                    </div>
                                    <!-- Comuna -->
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="dusComunaExportador">Comuna:</label>
                                            <div class="input-group">
                                                <select class="form-select w-75" id="dusComunaExportador" disabled>
                                                    <?php
                                                    $opcComuna =  $arrayexportador["comunaexportador"];
                                                    require "includes/comunas/comunaselectinst.php";
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Porcentaje -->
                                    <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Porcentaje:</label>
                                            <input type="number" class="form-control" id="porcentaje" value="100" disabled>
                                        </div>
                                    </div>
                                    <!-- Referencia Cliente -->
                                    <div class="col-6 col-sm-6 col-md-2 col-xl-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required" for="Referencia">Referencia:</label>
                                            <input type="text" class="form-control" id="Referencia" value="<?php echo $arrayexportador["referencia"] ?>" disabled>
                                        </div>
                                    </div>
                                    <!-- Nombre Consignatario -->
                                    <input type="hidden" class="form-control" id="NombreConsignatario" value="<?php echo isset($arrayconsignatario["detalle"]["nombreconsignatario"]) ? $arrayconsignatario["detalle"]["nombreconsignatario"] : (isset($arrayconsignatario["nombreconsignatario"]) ? $arrayconsignatario["nombreconsignatario"] : "") ?>" disabled>
                                    <!-- Booking -->
                                    <div class="col-6 col-sm-12 col-md-3 col-xl-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="bookingNombre">Booking:</label>
                                            <input type="text" class="form-control" id="booking" value="<?php echo $arrayexportador["booking"] ?>">
                                        </div>
                                    </div>
                                    <!-- SPS -->
                                    <div class="col-6 col-sm-6 col-md-3 col-xl-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="sps">SPS</label>
                                            <input type="text" class="form-control" id="sps" value="<?php echo $arrayencabezado["sps"]; ?> " disabled>
                                        </div>
                                    </div>
                                    <!-- Consignatario -->
                                    <div class="col-12 col-md-8 col-lg-12">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="dusConsignatario">Consignatario:</label>
                                            <div class="input-group">
                                                <select class="form-select w-75" id="dusConsignatario" onchange="recDusConsignatario()">
                                                    <?php
                                                    $opcConsig = isset($arrayconsignatario["detalle"]["nombreconsignatario"]) ? $arrayconsignatario["detalle"]["nombreconsignatario"] : (isset($arrayconsignatario["nombreconsignatario"]) ? $arrayconsignatario["nombreconsignatario"] : "");
                                                    $idcliente = -1;
                                                    if (!empty($arrayexportador["rutexportador"])) {
                                                        $rutEx = $arrayexportador["rutexportador"];
                                                        $curl_cli = curl_init();
                                                        curl_setopt_array($curl_cli, array(
                                                            CURLOPT_URL => $_SESSION["rapi"] . '/clientes/rut/' . $rutEx,
                                                            CURLOPT_RETURNTRANSFER => true,
                                                            CURLOPT_ENCODING => '',
                                                            CURLOPT_MAXREDIRS => 10,
                                                            CURLOPT_TIMEOUT => 0,
                                                            CURLOPT_FOLLOWLOCATION => true,
                                                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                                            CURLOPT_CUSTOMREQUEST => 'GET',
                                                            CURLOPT_HTTPHEADER => array(
                                                                'Authorization: Bearer ' . $_SESSION["token"]
                                                            ),
                                                        ));
                                                        $resp_cli = curl_exec($curl_cli);
                                                        curl_close($curl_cli);
                                                        $array_cli = json_decode($resp_cli, true);

                                                        if (isset($array_cli["detalle"][0]["id"])) {
                                                            $idcliente = $array_cli["detalle"][0]["id"];
                                                        }
                                                    }
                                                    ?>
                                                    <option value="0">Cargando...</option>
                                                </select>

                                                <script>
                                                    $(document).ready(function() {
                                                        var idcli = <?php echo $idcliente; ?>;
                                                        var consigGuardado = "<?php echo addslashes($opcConsig); ?>";

                                                        if (idcli > 0) {
                                                            var datosConsig = new FormData();
                                                            datosConsig.append("obtconsignatarios", "ok");
                                                            datosConsig.append("cliente", idcli);

                                                            $.ajax({
                                                                url: "ajax/clientes.ajax.php",
                                                                method: "POST",
                                                                data: datosConsig,
                                                                cache: false,
                                                                contentType: false,
                                                                processData: false,
                                                                dataType: "json",
                                                                success: function(respuesta) {
                                                                    $("#dusConsignatario").empty();
                                                                    $("#dusConsignatario").append('<option value="0">Seleccione</option>');

                                                                    if (Array.isArray(respuesta) && respuesta.length > 0) {
                                                                        var vistos = new Set();
                                                                        respuesta.forEach(function(consig) {
                                                                            var nombreConsigTrimmed = consig.nombreconsig ? consig.nombreconsig.trim().toUpperCase() : "";
                                                                            if (nombreConsigTrimmed !== "" && !vistos.has(nombreConsigTrimmed)) {
                                                                                vistos.add(nombreConsigTrimmed);
                                                                                var isSelected = (nombreConsigTrimmed === consigGuardado.trim().toUpperCase()) ? "selected" : "";
                                                                                $("#dusConsignatario").append('<option value="' + consig.idconsignatario + '" ' + isSelected + '>' + nombreConsigTrimmed + '</option>');
                                                                            }
                                                                        });
                                                                    } else if (respuesta.status === 404) {
                                                                        console.warn("[Consignatarios] No se encontraron consignatarios para este cliente.");
                                                                    } else {
                                                                        console.warn("[Consignatarios] Formato de respuesta no esperado o error.");
                                                                    }
                                                                },
                                                                error: function(xhr, status, error) {
                                                                    $("#dusConsignatario").empty();
                                                                    $("#dusConsignatario").append('<option value="0">Seleccione</option>');
                                                                    console.error("[Consignatarios] Error al obtener consignatarios:", error);
                                                                }
                                                            });
                                                        } else {
                                                            $("#dusConsignatario").empty();
                                                            $("#dusConsignatario").append('<option value="0">Seleccione</option>');
                                                        }
                                                    });
                                                </script>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Final Consignatario -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Destino & Transporte -->
            <div id="nav2" style="display: none;">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row gx-3">

                            <!-- Nave -->
                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="">Nave:</label>
                                    <select id="nave" class="form-select" disabled>
                                        <?php
                                        $auxopcion = $arregloot[0]["nave"];
                                        require "includes/naves/navesselect.php";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Via Transporte -->
                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="dusViaTransporte">Via Transporte: </label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusViaTransporte" onchange="recDusViaTransporte()" disabled>
                                            <option value="0">Seleccione..</option>
                                            <option value="1" <?php if ($arregloot[0]["tipoviaje"] == "1") {
                                                                    echo "selected";
                                                                }  ?>>MARÍTIMA, FLUVIAL Y LACUSTRE</option>
                                            <option value="4" <?php if ($arregloot[0]["tipoviaje"] == "4") {
                                                                    echo "selected";
                                                                }  ?>>AÉREO</option>
                                            <option value="5" <?php if ($arregloot[0]["tipoviaje"] == "5") {
                                                                    echo "selected";
                                                                }  ?>>POSTAL</option>
                                            <option value="6" <?php if ($arregloot[0]["tipoviaje"] == "6") {
                                                                    echo "selected";
                                                                }  ?>>FERROVIARIO</option>
                                            <option value="7" <?php if ($arregloot[0]["tipoviaje"] == "7") {
                                                                    echo "selected";
                                                                }  ?>>CARRETERO / TERRESTRE</option>
                                            <option value="8" <?php if ($arregloot[0]["tipoviaje"] == "8") {
                                                                    echo "selected";
                                                                }  ?>>OLEODUCTOS, GASODUCTOS</option>
                                            <option value="9" <?php if ($arregloot[0]["tipoviaje"] == "9") {
                                                                    echo "selected";
                                                                }  ?>>TENDIDO ELÉCTRICO (Aéreo, Subterráneo)</option>
                                            <option value="10" <?php if ($arregloot[0]["tipoviaje"] == "10") {
                                                                    echo "selected";
                                                                }  ?>>OTRA</option>
                                            <option value="11" <?php if ($arregloot[0]["tipoviaje"] == "11") {
                                                                    echo "selected";
                                                                }  ?>>COURIER/AEREO</option>
                                        </select>
                                        <input type="text" class="form-control" id="ViaTransporte" value="<?php echo $arregloot[0]["tipoviaje"] ?>" disabled>
                                    </div>
                                </div>
                            </div>
                            <!-- Tipo Carga -->
                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="dusTipoCarga">Tipo Carga:</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusTipoCarga" onchange="recDusTipoCarga()">
                                            <?php
                                            $opcSelect = $arrayDestinoTransporte["tipocarga"];

                                            require "includes/tipocarga/tipocargaselect2.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="TipoCarga" value="<?php echo  $opcSelect; ?>" disabled>
                                    </div>
                                </div>
                            </div>
                            <!-- Compañia Transportadora -->
                            <div class="col-6 col-sm-12 col-md-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Compañia Transportadora:</label>
                                    <!-- ?php echo  $arrayDestinoTransporte["nombrecompaniatransportadora"]; ? -->
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusCompaniaTrans" onchange="recDusCompaniaTrans2()">
                                            <?php
                                            $opcCompania = $arrayDestinoTransporte["nombrecompaniatransportadora"];
                                            require "includes/companiatransportadora/companiatransportadorselect.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control w-25" id="RUTCompaniaTransportadora" value="<?php echo $arrayDestinoTransporte["rutcompaniatransportadora"] ?>" disabled>
                                    </div>
                                    <input type="hidden" id="NombreCompaniaTransportadora" value="<?php echo $arrayDestinoTransporte["nombrecompaniatransportadora"] ?>">
                                    <input type="hidden" id="CodigoPaisCompaniaTransportadora51" value="<?php echo $arrayDestinoTransporte["codigopaiscompaniatransportadora51"] ?>">
                                </div>
                            </div>
                            <!-- EmisorDocumentoTransporte -->
                            <div class="col-6 col-sm-12 col-md-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Emisor:</label>

                                    <div class="input-group">
                                        <select class="form-select w-75" id="EmisorDocumentoTransporte" onchange="recDusEmiCompaniaTrans()">
                                            <?php

                                            $opcCompania = $arrayDestinoTransporte["emisordocumentotransporte"];
                                            require "includes/companiatransportadora/companiatransportadorselect.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control w-25" id="RUTEmisorDocumentoTransporte" value="<?php echo $arrayDestinoTransporte["rutemisordocumentotransporte"] ?>" disabled>
                                    </div>
                                </div>
                            </div>
                            <!-- Region de Origen -->
                            <div class="col-6 col-sm-12 col-md-4 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="dusRegion">Region de Origen</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusRegion" onchange="recDusRegion()">
                                            <?php
                                            $opcSelect = $arrayDestinoTransporte["regionorigen"];
                                            require "includes/regiones/regionesselect2.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="RegionOrigen" value="<?php echo  $opcSelect; ?>" disabled>
                                    </div>
                                </div>
                            </div>
                            <!-- Puerto Embarque -->
                            <div class="col-6 col-sm-12 col-md-4 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="dusPuerto">Puerto Embarque: </label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusPuerto" disabled>
                                            <?php
                                            $uno = $auxot;

                                            $opcSelect =  $arrayDestinoTransporte["codigopuertoembarque51"];


                                            require "includes/puertos/puertosembarqueselect2.php";

                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="CodigoPuertoEmbarque51" value="<?php echo $auxcodpuerto; ?>" disabled>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" id="GlosaPuertoEmbarque51" value="<?php echo $arrayDestinoTransporte["glosapuertoembarque51"] ?>">

                            <!-- Puerto Destino -->
                            <div class="col-6 col-sm-12 col-md-4 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Puerto Destino:</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusPuertoDestino" onchange="recDusPuertoDestino()">
                                            <?php

                                            $opcSelect = $arrayDestinoTransporte["codigopuertodedesembarque51"];

                                            require "includes/puertos/puertosdestinoselect.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="CodigoPuertoDeDesembarque51" value="<?php echo $arrayDestinoTransporte["codigopuertodedesembarque51"] ?>" disabled>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" class="form-control" id="GlosaPuertoDesembarque51" value="<?php echo $arrayDestinoTransporte["glosapuertodesembarque51"] ?>" disabled>
                            <input type="hidden" class="form-control" id="GlosaPaisDestino51" value="<?php echo $arrayDestinoTransporte["glosapaisdestino51"] ?>" disabled>

                            <!-- Pais Destino -->
                            <!-- NOTA: Pais Destino debe ser el del puerto de destino, pero debe estar habilidato para los casos donde se deba cambiar -->
                            <div class="col-6 col-sm-12 col-md-4 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Pais Destino:</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusPaisDestino" onchange="recDusPaisDestino()">
                                            <?php
                                            $paisOpc = $arrayDestinoTransporte["codigopaisdestino51"];
                                            require "includes/paises/paisesselectopc.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="CodigoPaisDestino51" value="<?php echo $arrayDestinoTransporte["codigopaisdestino51"] ?>" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Pais de Adquisios, es el mismo que pais de destino, en los tipos de operacion 200 y 201  -->
                            <!-- SE DEBE AGRAGAR MAS INFORMACION -->
                            <input type="hidden" id="CodigoPaisAdquisicion51" value="<?php echo $arrayDestinoTransporte["codigopaisadquisicion51"] ?>" disabled>

                            <!--        <div class="col-12 col-md-3 col-lg-3">
                <div class="form-group mb-3">
                  <label class="small mb-1">Pais Adquisicion REVISAR:</label>
                  <div class="input-group">
                    <select class="form-select w-75" id="dusPaisAdquisicion" onchange="recDusAdquisicion()">
                      <?php
                        //    $paisOpc = $arrayDestinoTransporte["codigopaisadquisicion51"];
                        //   require "includes/paises/paisesselectopc.php";
                        ?>
                    </select>
                  </div>
                </div>
              </div> -->




                        </div>
                    </div>
                </div>
            </div>

            <!-- Visto Bueno -->
            <div id="nav3" style="display: none;">

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row d-flex align-items-end gx-3">
                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Visto Bueno</label>
                                    <div class="input-group">
                                        <select id="vistobueno" class="form-select w-75" onchange="obtVistoBueno()">
                                            <?php
                                            $opcVB = "0";
                                            require "includes/vistosbuenos/vistosbuenosselect.php";
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-1">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Secuencia</label>
                                    <input type="number" id="secuenciavistobueno" class="form-control" disabled>
                                </div>
                            </div>

                            <div class="col-12 col-md-1 col-lg-1">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Codigo</label>
                                    <input type="number" id="codigovistobueno" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-12 col-md-1 col-lg-1">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Resolucion</label>
                                    <input type="text" id="resolucionvistobueno" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-2 col-xl-1">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Glosa</label>
                                    <input type="text" id="glosavistobueno" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Serie</label>
                                    <input type="text" id="serievistobueno" class="form-control">
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Fecha</label>
                                    <input type="date" id="fechavistobueno" class="form-control">
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <button id="btnPrimerEnvio37" class="btn btn-dark btn-sm w-100" type="button" onclick="agregarVB()">
                                        <i data-feather="plus"></i> Agregar Visto Bueno</button>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- Tabla Vistos Buenos -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped small text-uppercase" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 30px;">Secuencia</th>
                                        <th scope="col" style="width: 50px;">
                                            <span data-bs-toggle="tooltip" data-bs-placement="top" title="Codigo Aduana">
                                                Code
                                            </span>
                                        </th>
                                        <th scope="col">Resolucion</th>
                                        <th scope="col" style="width: 200px;">Serie</th>
                                        <th scope="col" style="width: 150px;">Creado En</th>
                                        <th scope="col" style="width: 50px;">Sel.</th>
                                        <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="detVB"></tbody>

                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Antecedentes Financieros -->
            <div id="nav4" style="display: none;">
                <div class="card mb-4">

                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-4 col-lg">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Moneda:</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusMoneda" onchange="recDusMoneda()">
                                            <?php
                                            $opcMoneda = $arrayantecedentes["codigomoneda51"];
                                            require "includes/monedas/monedasselect.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="CodigoMoneda51" required disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Modalidad Venta:</label>

                                    <select class="form-select" id="ModalidadVenta" onchange="recDusCompaniaTrans()">
                                        <?php
                                        $opcModVenta = $arrayantecedentes["modalidadventa"];
                                        require "includes/modalidadventa/modalidadventaselect.php";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Clausula Venta:</label>
                                    <select class="form-select" id="ClausulaVentaTransaccion51" onchange="actclausula();">
                                        <?php
                                        $opcClausulaVentaTran = $arrayantecedentes["clausulaventatransaccion51"];
                                        require "includes/clausulasventa/clausulasventaselect.php";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Forma Pago:</label>

                                    <select class="form-select" id="CodigoFormaPago" onchange="recDusCompaniaTrans()">
                                        <?php
                                        $opcCodigoFormaPago = $arrayantecedentes["codigoformapago"];
                                        require "includes/formapagoselect.php";
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 col-lg">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Fecha Operacion:</label>

                                    <input type="date" class="form-control" id="fechaoperacion" required>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-4 col-lg" id="dspregsusp">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Plazo Reg. Suspensivo (Días):</label>

                                    <input type="text" class="form-control" id="regsusp" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Valor Clausula Venta:</label>
                                    <input type="number" class="form-control" id="ValorClausulaVenta" onchange="actvalfob()" value="0.00" step="0.01" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 col-lg">
                                <div class=" form-group mb-3">
                                    <label class="small mb-1 is-required">Comisiones Exterior:</label>
                                    <input type="number" class="form-control" id="ComisionesEnElExterior" onchange="actvalfob()" value="0.00" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 ">Seguro:</label>
                                    <input type="number" class="form-control" id="seguro" onchange="actotrosgastos()" value="0.00" step="0.01" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 ">Flete:</label>
                                    <input type="number" class="form-control" id="flete" onchange="actotrosgastos()" value="0.00" step="0.01" required>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 ">G. Internación:</label>
                                    <input type="number" class="form-control" id="otros" onchange="actotrosgastos()" value="<?php echo number_format((float)($arrayantecedentes["otros"] ?? 0), 2, '.', ''); ?>" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 ">Total CIF:</label>
                                    <input type="number" class="form-control" id="totalcif" value="0.00" step="0.01" disabled>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Otros Gastos Deducibles:</label>
                                    <input type="number" class="form-control" id="otrosgastosdeducibles" onchange="actvalfob()" value="0.00" step="0.01" disabled>
                                </div>
                            </div>
                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Valor Liquido Retorno:</label>
                                    <input type="text" class="form-control" id="valorliquidoretorno" value="0" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <footer class="card-footer py-2">
                        <div class="d-flex justify-content-end">
                            <button id="btnPrimerEnvio111" class="btn btn-success me-1" type="button" onclick="procesarOtrosgastos()">Procesar</button>
                        </div>
                    </footer>
                </div>
            </div>

            <!-- Inicio Descripcion  Mercaderia -->
            <div id="nav5" style="display: none;">
                <div class="card mb-4" style="display: none;">
                    <div class="card-body">
                        <div class="row d-flex align-items-end gx-3">
                            <div class="col-6 col-sm-12 col-md-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Especie:</label>
                                    <select class="form-select" id="codigoespecie" onchange="actCodEspecie()">
                                        <?php
                                        require "includes/especies/especiesselect.php";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-6 col-sm-12 col-md-6 col-xl-6">
                                <div class="form-group mb-3">

                                    <label class="small mb-1">Variedad & Codigo Arancel</label>
                                    <div class="input-group">
                                        <select class="form-select  w-75" id="codigovariedad" onchange="actCodVariedad()"></select>
                                        <input type="text" class="form-control  w-25" id="codigoarancel" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Embalaje:</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusBultoitem">
                                            <?php
                                            require "includes/tipobulto/tipobultoselect2.php";
                                            ?>
                                        </select>

                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Codigo Arancel UDM:</label>

                                    <select class="form-select" id="codigoareanceldb">
                                        <?php
                                        require "includes/unidadmedida/unidadmedidaselect.php";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Kilos Netos:</label>
                                    <input type="number" class="form-control" id="kiloneto" onchange="actCantMerca()" value="0.00" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Kilos Brutos:</label>
                                    <input type="number" class="form-control" id="kilobruto" value="0.00" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Cantidad Cajas:</label>
                                    <input type="number" class="form-control" id="cantidadcajas" onchange="actValFobItemDet()" value="0.00" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Peso Neto :</label>
                                    <input type="number" class="form-control" id="cantidadmercancias" value="0.0000" step="0.0001" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Peso Bruto:</label>
                                    <input type="number" class="form-control" id="pesobruto" value="0.00" step="0.01" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">FOB ITEM <span data-bs-toggle="tooltip" data-bs-placement="top" title="FOBUS - Valor FOB">
                                            <i data-feather="alert-circle" class="text-muted small"></i>
                                        </span></label>
                                    <input type="number" class="form-control" id="fobus" value="0.00" step="0.01" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">FOB Unitario<span data-bs-toggle="tooltip" data-bs-placement="top" title="Precio Unitario FOB">
                                            <i data-feather="alert-circle" class="text-muted small"></i>
                                        </span></label>
                                    <input type="number" class="form-control" id="fobunitario" value="0.000000" step="0.000001" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Valor Fob Caja:</label>
                                    <input type="number" class="form-control" id="fobcaja" value="0.00" onchange="actValFobItemDet()" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <button class="btn btn-secondary" type="button" onclick="generarDescriptor()">Descriptor</button>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <textarea class="form-control" id="descriptor" rows="5" cols="120" maxlength="250"></textarea>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                <div class="card mb-4" style="display: none;">
                    <div class="card-header py-2">OBSERVACIONES DEL ITEM:(limpiar)</div>
                    <div class="card-body">
                        <div class="row">

                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">OBS:</label>
                                    <select id="obs1" class="form-select" onchange="actobs(1)">
                                        <option value="0">Seleccione</option>
                                        <option value="0"> </option>
                                        <option value="58">58</option>
                                        <option value="61">61</option>
                                        <option value="72">72</option>
                                        <option value="99">99</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">VALOR:</label>
                                    <input type="text" class="form-control" id="valor1">
                                </div>
                            </div>
                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" style='display: none;' id="dsptitalma">ALMACENISTA:</label>
                                    <select id="dspalma" class="form-select" style='display: none;' onchange="actalmacenista()">
                                        <option value="0">Seleccione</option>
                                        <option value="A10">AEROSAN</option>
                                        <option value="A11">FAST AIR</option>
                                        <option value="A97">TEISA</option>
                                    </select>
                                    <label class="small mb-1">GLOSA:</label>

                                    <input type="text" class="form-control" id="glosa1">
                                </div>
                            </div>
                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">OBS:</label>

                                    <select id="obs2" class="form-select" onchange="actobs(2)">
                                        <option value="0">Seleccione</option>
                                        <option value=" "> </option>
                                        <option value="58">58</option>
                                        <option value="61">61</option>
                                        <option value="72">72</option>
                                        <option value="99">99</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">VALOR:</label>
                                    <input type="text" class="form-control" id="valor2">
                                </div>
                            </div>
                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">GLOSA:</label>
                                    <input type="text" class="form-control" id="glosa2">
                                </div>
                            </div>

                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">OBS:</label>
                                    <select id="obs3" class="form-control" onchange="actobs(3)">
                                        <option value="0">Seleccione</option>
                                        <option value=" "> </option>
                                        <option value="58">58</option>
                                        <option value="61">61</option>
                                        <option value="72">72</option>
                                        <option value="99">99</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">VALOR:</label>
                                    <input type="text" class="form-control" id="valor3" disabled>
                                </div>
                            </div>
                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">GLOSA:</label>
                                    <input type="text" class="form-control" id="glosa3" disabled>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="card-footer py-2">
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-dark" type="button" onclick="agregarItemLegalizacion()">Agregar ITEM</button>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row gx-3 d-flex align-items-end">
                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Cantidad Cajas:</label>
                                    <input type="number" class="form-control" id="dspCantidadCajas" disabled>
                                </div>
                            </div>
                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Peso Total Bruto:</label>
                                    <input type="number" class="form-control" id="dspPesoTotal" value="0.00" step="0.01" disabled>
                                </div>

                            </div>
                            <div class="col-12 col-md-3 col-lg-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Peso Total Neto:</label>
                                    <input type="number" class="form-control" id="dspPesoTotalNeto" value="0.00" step="0.01" disabled>
                                </div>

                            </div>
                            <div class="col-12 col-md-3 col-lg-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Fob Total:</label>
                                    <input type="number" class="form-control" id="dspFobTotal" value="0.00" step="0.01" disabled>
                                </div>

                            </div>

                            <div class="col-12 col-md-3 col-lg-2">
                                <div class="form-group mb-3">
                                    <button id="btnPrimerEnvio38" class="btn btn-dark btn-sm w-100" type="button" onclick="agregarMercaderia()">
                                        <i data-feather="plus"></i> Agregar Mercaderia</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped small text-truncate" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 10px;">Id</th>
                                        <th scope="col" style="width: 50px;">Codigo Arancel</th>
                                        <th scope="col">Especie</th>
                                        <th scope="col">Variedad</th>
                                        <th scope="col" style="width: 20px;">Control Embarque</th>
                                        <th scope="col" style="width: 20px;">Cant. Cajas</th>
                                        <th scope="col" style="width: 20px;">Peso Bruto</th>
                                        <th scope="col" style="width: 20px;">Peso Neto</th>
                                        <th scope="col" style="width: 20px;">Valor FOB</th>
                                        <th scope="col" class="no-sort" style="width: 30px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="detItem"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inicio Bultos -->
            <div id="nav6" style="display: none;">
                <div class="card mb-4" style="display: none;">
                    <div class="card-body">
                        <div class="row d-flex align-items-end g-2">
                            <!--div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Bultos:</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusBulto">
                                            <?php
                                            require "includes/tipobulto/tipobultoselect2.php";
                                            ?>
                                        </select>

                                    </div>
                                </div>
                            </div -->

                            <!--div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Cantidad Bultos:</label>
                                    <input type="number" name="CantidadBultos" id="cantidadbultos" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Nombre:</label>
                                    <input type="text" class="form-control" id="nombrebulto" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Subcontinente <span data-bs-toggle="tooltip" data-bs-placement="top" title="Se genera automaticamnete desde Mercaderia">
                                            <i data-feather="alert-circle" class="text-muted small"></i>
                                        </span></label>
                                    <input type="text" class="form-control" id="subcontinente" required>
                                </div>
                            </div -->
                        </div>
                    </div>
                    <!--div class="card-footer py-2">
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-dark" type="button" onclick="agregarBultoInsctructivo()">Agregar BULTO</button>
                        </div>
                    </div -->
                </div>

                <div class="card mb-4">
                    <input type="hidden" id="bultoembalaje">
                    <input type="hidden" id="bultocodembalaje">
                    <input type="hidden" id="bultocantidad">


                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped small text-uppercase" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 30px;">Id</th>
                                        <th scope="col" style="width: 50px;">Codigo</th>
                                        <th scope="col">Bulto</th>
                                        <th scope="col">Cantidad</th>
                                        <th scope="col">Nombre (MARCA)</th>
                                        <th scope="col">Subcontinente</th>
                                        <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="detBulto"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inicio Totales -->
            <div id="nav7" style="display: none;">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                <div class="card shadow-none">
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <!-- IndicaDocumentoParcialDus: -->
                                            <div class="col-6">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Parcial:</label>

                                                    <select class="form-select" id="IndicaDocumentoParcialDus" name="IndicaDocumentoParcialDus">
                                                        <option value="2">Seleccione</option>
                                                        <option value="1" <?php echo (isset($arrayencabezado['indicadocumentoparcialdus']) && $arrayencabezado['indicadocumentoparcialdus'] == 'SI') ? 'selected' : ''; ?>>Si</option>
                                                        <option value="2" <?php echo (!isset($arrayencabezado['indicadocumentoparcialdus']) || $arrayencabezado['indicadocumentoparcialdus'] != 'SI') ? 'selected' : ''; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <label class="small mb-1">1 de N:</label>
                                                <div class="row g-1">
                                                    <div class="col-6">
                                                        <div class="form-group mb-3">
                                                            <!--              <label class="small mb-1">Numero Parcial:</label> -->
                                                            <input type="number" class="form-control" id="numeroparcial" value="<?php echo $arrayencabezado['numeroparcial']; ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group mb-3">
                                                            <!--        <label class="small mb-1">Total Parcial:</label> -->
                                                            <input type="number" class="form-control" id="totalparcial" value="<?php echo $arrayencabezado['totalparcial']; ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-8 col-lg-8">
                                <div class="card shadow-none">
                                    <div class="card-body">
                                        <div class="row gx-3">
                                            <div class="col-6 col-sm-6 col-md-2 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Total Items:</label>
                                                    <input type="number" id="totalitems" class="form-control" value="<?php echo isset($arraytotales["totalitems"]) ? $arraytotales["totalitems"] : "0" ?>" disabled>
                                                </div>
                                            </div>

                                            <div class="col-6 col-sm-6 col-md-2 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Total Bultos:</label>
                                                    <input type="number" id="totalbultos" class="form-control" value="<?php echo isset($arraytotales["totalbultos"]) ? $arraytotales["totalbultos"] : "0" ?>" disabled>
                                                </div>
                                            </div>

                                            <div class="col-6 col-sm-4 col-md-4 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Peso Total Declaracion:</label>
                                                    <input type="number" id="pesototal" class="form-control" value="<?php echo number_format((float)$arraytotales["pesototaldeclaracion"], 2, '.', ''); ?>" step="0.01" required>
                                                </div>
                                            </div>
                                            <div class="col-6 col-sm-4 col-md-4 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">FOB Total Declaracion:</label>
                                                    <input type="number" id="valorfobtotal" class="form-control" value="<?php echo number_format((float)$arraytotales["valorfobtotal"], 2, '.', ''); ?>" step="0.01" required>
                                                </div>
                                            </div>
                                            <?php
                                            $auxval = "0";
                                            if (isset($arraytotales) && is_array($arraytotales) && isset($arraytotales[0]) && isset($arraytotales[0]["segurototal"])) {
                                                $auxval = $arraytotales[0]["segurototal"];
                                                if ($auxval == "") {
                                                    $auxval = "0";
                                                }
                                            }
                                            ?>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Seguro:</label>
                                                    <input type="number" id="segurototal" class="form-control" value="<?php echo isset($arraytotales["segurototal"]) ? $arraytotales["segurototal"] : "0" ?>" required disabled>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Flete:</label>
                                                    <input type="number" id="fletetotal" class="form-control" value="<?php echo isset($arraytotales["flete"]) ? $arraytotales["flete"] : "0" ?>" required disabled>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Valor CIF </label>
                                                    <input type="number" id="valorciftotal" class="form-control" value="<?php echo isset($arraytotales["valorciftotal"]) ? $arraytotales["valorciftotal"] : "0" ?>" required disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 ">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Observaciones Generales:</label>
                                    <textarea class="form-control input-lg" id="obsgenerales" name="obsgenerales" rows="5" cols="50"><?php echo isset($arraytotales["obsgenerales"]) ? $arraytotales["obsgenerales"] : "" ?></textarea>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Doccumentos -->
            <div id="nav8" style="display: none;">
                <div class="card mb-4 shadow-none">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="m-0">Documentos de Transporte</h5>
                            <button type="button" class="btn btn-sm btn-primary" id="btnAgregarFilaDoc" onclick="agregarFilaDocumentoTransporte()"><i data-feather="plus"></i> Agregar Documento</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-uppercase" style="width: 100%" id="tablaDocumentosTransporte">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 30px;">ID</th>
                                        <th scope="col">Nombre Nave</th>
                                        <th scope="col" style="width: 200px;">Ruta (Manifiesto)</th>
                                        <th scope="col" style="width: 250px;">Nro Documento</th>
                                        <th scope="col" style="width: 150px;">Fecha</th>
                                        <th scope="col" class="text-center" style="width: 120px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="detDoc">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Doc -->
            <div id="nav9" style="display: none;">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row gx-3">
                            <div class="col-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Parcial:</label>

                                    <select class="form-select" id="tipo-declarado" disabled>
                                        <option value="0">Seleccione</option>
                                        <option value="1">Contenedor</option>
                                        <option value="2">Camara</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Cantidad:</label>
                                    <input type="text" id="cantidad-declarado" class="form-control" value="0" disabled>
                                </div>
                            </div>

                        </div>
                        <div class="col-4"></div>
                        <div class="col-8"></div>
                        <!--div class="col-2"><button class="btn btn-dark" type="button" onclick="actDeclarado()">Guardar Declarado</button></div-->
                    </div>
                </div>
            </div>

            <!-- Contenedores -->
            <div id="nav10" style="display: none;">
                <div class="card mb-4 shadow-none">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="m-0">Tabla de Contenedores</h5>
                            <button type="button" class="btn btn-sm btn-primary" id="btnAgregarContenedor" onclick="agregarContenedor()"><i data-feather="plus"></i> Agregar Contenedor</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-uppercase" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 10px;">Secuencia</th>
                                        <th scope="col">Sigla del Contenedor</th>
                                        <th scope="col" class="text-center" style="width: 150px;">Nº Guía</th>
                                        <th scope="col" class="text-center" style="width: 150px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="detContenedor"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a class="btn btn-outline-dark" href='legalizacion'>Return Back</a>

                <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                    <div class="btn-group me-2" role="group" aria-label="Legalizacion DUS">
                        <?php if (isset($arrayencabezado['status']) && $arrayencabezado['status'] == 4) : ?>
                            <button id="btnLegalizacion" class="btn btn-success" type="button" disabled>1 Legalizacion</button>
                            <button id="btnPrimerEnvio" class="btn btn-warning" type="button" disabled>2 Consulta Dus LEG</button>
                        <?php else : ?>
                            <button id="btnLegalizacion" class="btn btn-success" type="button" onclick="grabarLegalizacion()">1 Legalizacion</button>
                            <button id="btnPrimerEnvio" class="btn btn-warning" type="button" onclick="consultaDus(2)">2 Consulta Dus LEG</button>
                        <?php endif; ?>
                    </div>

                    <div class="btn-group" role="group" aria-label="Button Save">
                        <?php if (isset($arrayencabezado['status']) && $arrayencabezado['status'] == 4) : ?>
                            <button id="btnPrimerEnvio11" class="btn btn-dark me-1" type="button" disabled>Guardar</button>
                        <?php else : ?>
                            <button id="btnPrimerEnvio11" class="btn btn-dark me-1" type="button" onclick="actLegalizado()">Guardar</button>
                        <?php endif; ?>
                    </div>
                </div>

                <input type="hidden" id="auxcant">
            </div>

            <div class="mt-4">
                <!-- INFO SI HA SIDO ANULADO EL DUS -->
                <?php if (isset($arrayencabezado['status']) && $arrayencabezado['status'] == 4) : ?>
                    <div class="alert alert-danger">
                        <i data-feather="alert-triangle" class="me-2"></i>
                        <strong>¡Atención!</strong> Este Instructivo ha sido ANULADO.
                        <?php if ($arrayAnulacion) : ?>
                            <hr>
                            <div class="row small">
                                <div class="col-md-4"><strong>Resolución N°:</strong> <?php echo $arrayAnulacion['resolucion']; ?></div>
                                <div class="col-md-4"><strong>Fecha de Anulación:</strong> <?php echo $arrayAnulacion['fecha_anulacion']; ?></div>
                                <div class="col-md-4"><strong>Motivo:</strong> <?php
                                                                                $motivoText = $arrayAnulacion['motivo'];
                                                                                if ($motivoText == "1") echo "FACTURABLE";
                                                                                else if ($motivoText == "2") echo "NO FACTURABLE";
                                                                                else if ($motivoText == "3") echo "OTRO";
                                                                                else echo $motivoText;
                                                                                ?></div>
                            </div>
                            <?php if ($_SESSION["rol"] == 1) : ?>
                                <div class="mt-2 text-end">
                                    <button class="btn btn-outline-danger btn-sm" type="button" onclick="testAvisoAnulacion(<?php echo $arrayencabezado['instructivo']; ?>)">
                                        <i data-feather="mail" class="icon-sm me-1"></i> Probar Email Anulación
                                    </button>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<div class="modal fade" id="modalActDetBulto" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <header class="modal-header">
                <h5 class="modal-title" id="tituloIDAct">Detalle Bulto </h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </header>

            <div class="modal-body" id="mnsIDAct">
                <div class="row gx-3">
                    <input type="hidden" id="idbulto">
                    <input type="hidden" id="auxbulto25">
                    <input type="hidden" id="auxbulto26">
                    <input type="hidden" id="auxbulto27">

                    <div class="col-12 col-md-3 col-lg-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Bultos</label>
                            <div class="input-group">
                                <select class="form-select w-75" id="dusBulto">
                                    <?php
                                    require "includes/tipobulto/tipobultoselect2.php";
                                    ?>
                                </select>

                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-lg-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Cantidad Bultos</label>
                            <input type="number" id="cantidadbultos" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-lg-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1 is-required">Nombre (MARCA)</label>
                            <input type="text" class="form-control" id="nombrebulto" required>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-lg-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Subcontinente<span data-bs-toggle="tooltip" data-bs-placement="top" title="Se genera automaticamnete desde Mercaderia">
                                    <i data-feather="alert-circle" class="text-muted small"></i>
                                </span></label>
                            <input type="text" class="form-control" id="subcontinente" disabled>
                        </div>
                    </div>

                </div>
            </div>

            <footer class="modal-footer d-flex justify-content-between">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                <button class="btn btn-green" type="button" onclick="actBulto()">Actualizar</button>
            </footer>
        </div>
    </div>
</div>



<div class="modal fade" id="modalActVB" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDAct">Editar Visto Bueno </h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="mnsIDAct">
                <input type="hidden" id="auxidvb">
                <div class="row gx-3">
                    <div class="col-6 col-sm-12 col-md-4 col-xl-6">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Resolucion:</label>
                            <input type="text" class="form-control" id="resolucionmodal" disabled>
                        </div>
                    </div>

                    <div class="col-6 col-sm-12 col-md-4 col-xl-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Serie:</label>
                            <input type="text" class="form-control" id="seriemodal">
                        </div>
                    </div>

                    <div class="col-6 col-sm-12 col-md-4 col-xl-3">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Fecha:</label>
                            <input type="date" class="form-control" id="fechamodal">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="seleccionadomodal" checked>
                            <label class="form-check-label small" for="seleccionadomodal">
                                Incorporar en Legalizacion
                            </label>
                        </div>
                    </div>
                </div>

            </div>
            <footer class="modal-footer d-flex justify-content-between">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                <button id="btnPrimerEnvio34" class="btn btn-green" type="button" onclick="grabaractvb()">Actualizar</button>
            </footer>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAgragarItem" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDAct">Agregar </h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="mnsIDAct2">
                <table class="table table-bordered table-striped small text-uppercase" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col" id="id">Id</th>
                            <th scope="col">Codigo Arancel:</th>
                            <th scope="col">Especie:</th>
                            <th scope="col">Variedad:</th>
                            <th scope="col">Control Embarque:</th>
                            <th scope="col" class="no-sort" style="width: 50px">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="detItem2">

                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL  ACTUALIZACION OK -->
<div class="modal fade" id="modalActDetItem" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDAct">Detalle Item </h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="mnsIDAct">
                <div class="row gx-3">
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <input type="hidden" id="auxiditem">
                        <div class="card shadow-none">
                            <div class="card-body">
                                <div class="row gx-3">
                                    <!-- Especie -->
                                    <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Especie</label>
                                            <input type="text" class="form-control" id="codigoespecieMod" disabled>
                                        </div>
                                    </div>
                                    <!-- Variedad -->
                                    <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Variedad</label>
                                            <select class="form-select w-75" id="variedadselMod" onchange="actCodVariedadlega();"></select>
                                            <!--input type="text" class="form-control" id="codigovariedadMod" disabled -->
                                        </div>
                                    </div>
                                    <!-- Codigo Arancel -->
                                    <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Codigo Arancel</label>
                                            <input type="text" class="form-control" id="codigoarancelMod" disabled>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Unidad de Medida</label>
                                            <select class="form-select" id="codigoudmMod">
                                                <?php require "includes/unidadmedida/unidadmedidaselect.php"; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-12 col-md-4 col-xl-8">
                        <div class="card shadow-none">
                            <div class="card-body">
                                <div class="row gx-3">
                                    <!-- Kilos Netos -->
                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Kilos Netos</label>
                                            <input type="number" class="form-control" id="kilonetoMod" onchange="actvalmoditem()" value="0">
                                        </div>
                                    </div>
                                    <!-- Kilos Brutos -->
                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Kilos Brutos</label>
                                            <input type="number" class="form-control" id="kilobrutoMod" onchange="actvalmoditem()" value="0">
                                        </div>
                                    </div>
                                    <!-- Cantidad Cajas -->
                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Cantidad Cajas</label>
                                            <input type="number" class="form-control" id="cantidadcajasMod" onchange="actvalmoditem()" value="0">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Peso Neto</label>
                                            <input type="number" class="form-control" id="pesonetoMod" value="0.00" step="0.01" disabled>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Peso Bruto</label>
                                            <input type="number" class="form-control" id="pesobrutoMod" value="0.00" step="0.01" disabled>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">FOB ITEM</label>
                                            <input type="number" class="form-control" id="fobusMod" onchange="actvalmoditem()" value="0.00" step="0.01">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">FOB Unitario<span data-bs-toggle="tooltip" data-bs-placement="top" title="Precio Unitario FOB"><i data-feather="alert-circle" class="text-muted small"></i></span>
                                            </label>
                                            <input type="number" class="form-control" id="fobunitariMod" value="0.000000" step="0.000001" disabled>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Valor Fob Caja</label>
                                            <input type="number" class="form-control" id="fobcajaMod" value="0.00" step="0.01" disabled>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Descriptor</label>
                                            <textarea type="text" class="form-control" rows="5" cols="120" id="detobsMod" maxlength="250"></textarea>
                                        </div>
                                    </div>

                                    <!--div class="col-12">
                                        <div class="d-flex justify-content-betwee mb-3">
                                            <button class="btn btn-danger" type="button" onclick="recalcularfob()">Calcular Fob</button>

                                            <button class="btn btn-secondary" type="button" onclick="generarDescriptorLeg()">Actualizar Descriptor</button>
                                        </div>
                                    </div -->

                                    <div class="col-12">

                                        <div class="accordion" id="accordionExample">
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="headingTwo">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo" onclick="dsplistaatributos()">OBSERVACIONES DEL ITEM:</button>
                                                </h2>
                                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                                    <div class="accordion-body">
                                                        <div class="row gx-3">
                                                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                                                <div class="form-group mb-3">
                                                                    <label class="small mb-1">OBS:</label>
                                                                    <select id="obs1Mod" class="form-select" onchange="actObsItem('1');">
                                                                        <option value="0">Seleccione</option>
                                                                        <option value="58">58</option>
                                                                        <option value="61">61</option>
                                                                        <option value="64">64</option>
                                                                        <option value="68">68</option>
                                                                        <option value="72">72</option>
                                                                        <option value="99">99</option>
                                                                    </select>
                                                                    <small class="invalid-feedback">Error en este Campo</small>
                                                                </div>
                                                            </div>
                                                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                                                <div class="form-group mb-3">
                                                                    <label class="small mb-1">VALOR:</label>
                                                                    <input type="text" class="form-control" id="valor1Mod">
                                                                </div>
                                                            </div>
                                                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                                                <div class="form-group mb-3">
                                                                    <label class="small mb-1" style='display: none;' id="dsptitalmaMod">ALMACENISTA:</label>
                                                                    <select id="dspalma" class="form-select" style='display: none;' onchange="actalmacenista()">
                                                                        <option value="0">Seleccione</option>
                                                                        <option value="A10">AEROSAN</option>
                                                                        <option value="A11">FAST AIR</option>
                                                                        <option value="A97">TEISA</option>
                                                                    </select>
                                                                    <label class="small mb-1">GLOSA:</label>

                                                                    <input type="text" class="form-control" id="glosa1Mod">
                                                                </div>
                                                            </div>
                                                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                                                <div class="form-group mb-3">
                                                                    <label class="small mb-1">OBS:</label>

                                                                    <select id="obs2Mod" class="form-select" onchange="actObsItem('2');">
                                                                        <option value="0">Seleccione</option>
                                                                        <option value="0">SIN INFORMACION </option>
                                                                        <option value="58">58</option>
                                                                        <option value="61">61</option>
                                                                        <option value="64">64</option>
                                                                        <option value="68">68</option>
                                                                        <option value="72">72</option>
                                                                        <option value="99">99</option>
                                                                    </select>
                                                                    <small class="invalid-feedback">Error en este Campo</small>
                                                                </div>
                                                            </div>
                                                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                                                <div class="form-group mb-3">
                                                                    <label class="small mb-1">VALOR:</label>
                                                                    <input type="text" class="form-control" id="valor2Mod">
                                                                </div>
                                                            </div>
                                                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                                                <div class="form-group mb-3">
                                                                    <label class="small mb-1">GLOSA:</label>
                                                                    <input type="text" class="form-control" id="glosa2Mod">
                                                                </div>
                                                            </div>

                                                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                                                <div class="form-group mb-3">
                                                                    <label class="small mb-1">OBS:</label>
                                                                    <select id="obs3Mod" class="form-control" onchange="actObsItem('3');">
                                                                        <option value="0">Seleccione</option>
                                                                        <option value="0">SIN INFORMACION </option>
                                                                        <option value="58">58</option>
                                                                        <option value="61">61</option>
                                                                        <option value="64">64</option>
                                                                        <option value="68">68</option>
                                                                        <option value="72">72</option>
                                                                        <option value="99">99</option>
                                                                    </select>
                                                                    <small class="invalid-feedback">Error en este Campo</small>
                                                                </div>
                                                            </div>

                                                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                                                <div class="form-group mb-3">
                                                                    <label class="small mb-1">VALOR:</label>
                                                                    <input type="text" class="form-control" id="valor3Mod">
                                                                </div>
                                                            </div>
                                                            <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                                                <div class="form-group mb-3">
                                                                    <label class="small mb-1">GLOSA:</label>
                                                                    <input type="text" class="form-control" id="glosa3Mod">
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer d-flex justify-content-between">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                        <button id="btnPrimerEnvio35" class="btn btn-green" type="button" onclick="grabaraactitem()">Actualizar</button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL  ACTUALIZACION OK -->
<div class="modal fade" id="modalListaDeAtributoProducto" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDAct">Ver ListaDeAtributoProducto</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="mnsIDAct">
                <input type="hidden" id="auxidvb">
                <div class="row">
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Atributo 01</label>
                            <input type="text" class="form-control" id="resolucionmodal" disabled>
                        </div>
                    </div>
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Atributo 02</label>
                            <input type="text" class="form-control" id="resolucionmodal" disabled>
                        </div>
                    </div>
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Atributo 03</label>
                            <input type="text" class="form-control" id="resolucionmodal" disabled>
                        </div>
                    </div>
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Atributo 04</label>
                            <input type="text" class="form-control" id="resolucionmodal" disabled>
                        </div>
                    </div>
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Atributo 05</label>
                            <input type="text" class="form-control" id="resolucionmodal" disabled>
                        </div>
                    </div>
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Atributo 06</label>
                            <input type="text" class="form-control" id="resolucionmodal" disabled>
                        </div>
                    </div>



                </div>
                <footer class="modal-footer d-flex justify-content-between">
                    <button id="btnPrimerEnvio36" class="btn btn-primary" type="button" onclick="cerrarAtributos()">Cerrar</button>
                </footer>
            </div>
        </div>
    </div>
</div>

<!-- Contenedor del toggle y sidebar -->
<div id="action-toggle">
    <!-- Botón toggle flotante -->
    <button class="toggle-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#rightSidebar"
        aria-controls="rightSidebar">
        <i data-feather="paperclip"></i>
    </button>

    <!-- Sidebar derecho -->
    <div class="offcanvas offcanvas-end offcanvas-end-custom m-1 rounded overflow-hidden" tabindex="-1" id="rightSidebar"
        aria-labelledby="rightSidebarLabel">

        <div class="offcanvas-header bg-light">
            <h5 class="offcanvas-title fw-bold" id="rightSidebarLabel">MENU ACTIONS</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body">
            <div class="container-fluid">
                <div class="row g-2">
                    <div class="col-6">
                        <button id="btnGenerarXML" class="btn btn-secondary btn-lg w-100" type="button" onclick="generarXML()">
                            <div class="d-flex flex-column align-items-center">
                                <i data-feather="code" class="mb-2 icon-xl"></i>
                                <span class="small">Descargar XML</span>
                            </div>
                        </button>
                    </div>

                    <div class="col-6">
                        <button class="btn btn-success btn-lg w-100" type="button" onclick="pruebacorreo()">
                            <div class="d-flex flex-column align-items-center">
                                <i data-feather="mail" class="mb-2 icon-xl"></i>
                                <span class="small">Enviar Email</span>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Inicializar feather icons
    document.addEventListener('DOMContentLoaded', function() {
        // Inyección manual para evitar bug de DOMParser en Firefox con feather.replace()
        document.querySelectorAll('[data-feather]').forEach(function(node) {
            var iconName = node.getAttribute('data-feather');
            if (feather.icons[iconName]) {
                var attrs = {};
                for (var i = 0; i < node.attributes.length; i++) {
                    var attr = node.attributes[i];
                    if (attr.name !== 'data-feather') {
                        attrs[attr.name] = attr.value;
                    }
                }
                node.outerHTML = feather.icons[iconName].toSvg(attrs);
            }
        });

        // Mover el botón junto con el sidebar
        const rightSidebar = document.getElementById('rightSidebar');
        const toggleBtn = document.querySelector('.toggle-btn');

        // Cambiar la posición del botón al abrir el sidebar
        rightSidebar.addEventListener('show.bs.offcanvas', function() {
            toggleBtn.style.transform = 'translateX(-300px) translateY(-50%)';
        });
        // Volver a la posición original al cerrar el sidebar
        rightSidebar.addEventListener('hide.bs.offcanvas', function() {
            toggleBtn.style.transform = 'translateY(-50%)';
        });
    });
    window.addEventListener('load', function() {
        detArchivo();
        initParcialidad();
    });
</script>

<?php require "includes/footer.php"; ?>