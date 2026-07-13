<?php
require "includes/detacceso.php";
require "includes/header.php";

// Obtener el último parámetro de la URL
$url = $_SERVER["REQUEST_URI"];

$array22 = explode("-", $url);

$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$uno = htmlspecialchars($rest, ENT_QUOTES, 'UTF-8');  // Sanitizar la variable $uno

$auxIntructivo =  $array22[2];   //$uno;
$uno =  $array22[2];
$maniaux =  $array22[3];
require "includes/datosInsUpdate.php";  // Asegúrate de que este archivo define correctamente $arrayEncabezado

$auxot = isset($auxvalorot) ? $auxvalorot : null;  // Validar que $auxvalorot esté definido

// Inicializar variables de estado para radio buttons
$estadoUno = "";
$estadoDos = "";

// Verificar si $arrayencabezado está definido y tiene la clave numerointernodedespacho
if (isset($arrayencabezado) && !empty($arrayencabezado["numerointernodedespacho"])) {
    // Ya existe el número interno de despacho

    $auxNro = $arrayencabezado["numerointernodedespacho"];
} else {
    // Obtener número interno de despacho desde la API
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

    // Validar que la respuesta contiene datos y el índice 0 existe
    if (isset($array) && is_array($array) && isset($array[0])) {
        $auxNro = $array[0]["numero"];  // Asignar el número
    } else {
        /*
        echo '
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong>Error: </strong> No se encontró el número interno de despacho.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';
*/
        $auxNro = null;  // Definir una variable nula o manejar el error como desees
    }
}
?>



<script>
    //$("#gifModal").modal("show");
</script>

<input type="hidden" id="ot" value="<?php echo $auxot; ?>">
<input type="hidden" id="interno" value="<?php echo $auxNro; ?>">
<input type="hidden" id="instructivo" value="<?php echo $auxIntructivo; ?>">
<input type="hidden" id="estadoinstructivo" value="<?php echo $arrayencabezado["estado"]; ?>">
<input type="hidden" id="auxtipoespecie" value="<?php echo $arrayencabezado["tipoespecie"]; ?>">

<input type="hidden" id="auxdusaduana" value="<?php echo $arrayencabezado["aduanadespacho"]; ?>">
<input type="hidden" id="auxdusaduanadv" value="<?php echo $arrayencabezado["aduanadv"]; ?>">
<input type="hidden" id="auxdusaduanafecha" value="<?php echo $arrayencabezado["aduanafecha"]; ?>">




<div id="nuevoInstructivoEmbarqueBloque">

    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-0">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class=" page-header-icon"> <i data-feather="users"></i></div>
                            Editar Instructivo: <?php echo $uno; ?> | DUS: <?php echo $arrayencabezado["aduanadespacho"] . "-" . $arrayencabezado["aduanadv"]; ?> | Despacho: <?php echo $arrayencabezado["numerointernodedespacho"]; ?>
                            <!-- Mostrar en Rojo si se anulo dus.status = 4 -->
                            <?php if (isset($arrayencabezado["status"]) && $arrayencabezado["status"] == 4) { ?>
                                <span class="badge bg-danger ms-2">ANULADO</span>
                            <?php } ?>

                            <!-- El botón solo visible para rol = 1 (Admin/Webmaster) -->
                            <?php if (isset($arrayencabezado["estado"]) && $arrayencabezado["estado"] == 1) { ?>
                                <button class="btn btn-sm btn-outline-primary ms-2" type="button" data-bs-toggle="modal" data-bs-target="#modalAceptacionManual">
                                    <i class="me-1" data-feather="edit"></i> Aceptación Manual
                                </button>
                            <?php } ?>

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
    </header>

    <main>
        <div class="container-xxl px-4 mt-4">

            <nav class="nav nav-borders">
                <a class="nav-link ms-0" id="p1" onclick="toggleNavPanelInstructivo('1')">Identificacion</a>
                <a class="nav-link" id="p2" onclick="toggleNavPanelInstructivo('2')">Destino & Transporte</a>
                <a class="nav-link" id="p3" onclick="toggleNavPanelInstructivo('3')">Vistos Buenos</a>
                <a class="nav-link" id="p8" onclick="toggleNavPanelInstructivo('8')">Documentos</a>
                <a class="nav-link" id="p4" onclick="toggleNavPanelInstructivo('4')">Financieros</a>
                <a class="nav-link" id="p5" onclick="toggleNavPanelInstructivo('5')">Mercaderia</a>
                <a class="nav-link" id="p6" onclick="toggleNavPanelInstructivo('6')">Bultos</a>
                <a class="nav-link" id="p7" onclick="toggleNavPanelInstructivo('7')">Totales</a>

                <a class="nav-link" id="p9" onclick="toggleNavPanelInstructivo('9')">Observaciones</a>
                <!--a class="nav-link" id="p10" onclick="toggleNavPanelInstructivo('10')" >Declarados</a -->
            </nav>

            <hr class="mt-0 mb-4">

            <!-- Identificacion -->
            <div id="nav1">
                <div class="card mb-4">

                    <div class="card-body">
                        <div class="row gx-3">
                            <input type="hidden" id="auxtipoespecie" value="<?php echo $arrayencabezado["tipoespecie"]; ?>">
                            <input type="hidden" id="auxbroken" value="<?php echo $arrayencabezado["broker"]; ?>">
                            <input type="hidden" id="auxtipooperacion" value="<?php echo $arrayencabezado["codigotipooperacion"]; ?>">
                            <input type="hidden" id="status_proceso" value="<?php echo $arrayencabezado["status_proceso"]; ?>">
                            <input type="hidden" class="form-control" id="CodigoTipoOperacion" value="<?php echo $arrayencabezado["codigotipooperacion"]; ?>">
                            <input type="hidden" class="form-control" id="NombreConsignatario" value="<?php echo $arrayconsignatario["detalle"]["nombreconsignatario"] ?? $arrayconsignatario["detalle"][0]["nombreconsignatario"] ?? $arrayconsignatario["nombreconsignatario"] ?? ''; ?>">



                            <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                <div class="row gx-3">

                                    <div class="col-12 col-md-2 col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Tipo de Operacion:</label>
                                            <div class="input-group mb-2">
                                                <select class="form-select" id="tipooperacion"></select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-12 col-md-2 col-xl-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="NombreExportador">Broker</label>
                                            <select class="form-select" id="dusbroker"></select>
                                        </div>
                                    </div>

                                    <!-- Inicio Exportador -->
                                    <div class="col-6 col-sm-6 col-md-2 col-xl-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="TipoEnvio">Tipo Envio</label>
                                            <input type="text" class="form-control" id="TipoEnvio" value="<?php echo $arrayencabezado["tipoenvio"]; ?>" disabled>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-12 col-md-2 col-xl-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="NombreExportador">Tipo Especie</label>
                                            <select class="form-select" id="dustipoespecie" disabled></select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-12 col-md-4 col-xl-8">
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

                                    <div class="col-6 col-sm-12 col-md-3 col-xl-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">N° Despacho</label>
                                            <input type="text" class="form-control" id="numerointernodepacho" value="<?php echo $arrayencabezado["numerointernodedespacho"]; ?>" disabled>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-12 col-md-3 col-xl-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">DUS</label>
                                            <input type="text" class="form-control" id="dus" value="<?php echo $arrayencabezado["aduanadespacho"] . "-" . $arrayencabezado["aduanadv"]; ?>" disabled>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-6 col-md-2 col-xl-6">
                                        <div class="form-group mb-3">
                                            <!-- CodigoOficinaAduana -->
                                            <label class="small mb-1">Oficina Aduana</label>
                                            <select class="form-select" id="CodigoOficinaAduana">
                                                <?php
                                                $opcAduana = $arrayencabezado["codigooficinaaduana"];
                                                require "includes/aduanas/aduanaselect.php";
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                <div class="row gx-3">

                                    <div class="col-6 col-sm-12 col-md-4 col-xl-8">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="NombreExportador">Nombre Exportador</label>
                                            <input type="text" class="form-control" id="NombreExportador" value="<?php echo $arrayexportador["nombreexportador"] ?>" disabled>
                                        </div>
                                        <input type="hidden" class="form-control" id="ApellidoExportador" value="<?php echo $arrayexportador["apellidoexportador"] ?>">
                                        <input type="hidden" class="form-control" id="RutExportador" value="<?php echo $arrayexportador["rutexportador"] ?>">
                                        <input type="hidden" class="form-control" id="direccion" value="<?php echo $arrayexportador["direccionexportador"] ?>">

                                    </div>

                                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="ApellidoExportador">Nombre Corto</label>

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

                                    <div class="col-12 col-md-4 col-lg-6">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="dusComunaExportador">Comuna</label>
                                            <div class="input-group">
                                                <select class="form-select" id="dusComunaExportador" disabled>
                                                    <?php
                                                    $opcComuna =  $arrayexportador["comunaexportador"];
                                                    require "includes/comunas/comunaselectinst.php";
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Porcentaje</label>
                                            <input type="number" class="form-control" id="porcentaje" value="100.0" disabled>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-6 col-md-2 col-xl-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required" for="Referencia">Referencia Cliente</label>
                                            <input type="text" class="form-control" id="Referencia" value="<?php echo $arrayexportador["referencia"] ?>">
                                        </div>
                                    </div>

                                    <input type="hidden" class="form-control" id="CodigoTipoDocumentoIdentificacion" value="<?php echo $arrayexportador["codigotipodocumentoidentificacion"] ?>" disabled>

                                    <div class="col-12 col-md-8 col-lg-6">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="dusConsignatario">Consignatario</label>
                                            <div class="input-group">
                                                <select class="form-select w-75" id="dusConsignatario" onchange="recDusConsignatario()">
                                                    <?php
                                                    $opcConsig = $arrayconsignatario["detalle"]["nombreconsignatario"] ?? $arrayconsignatario["detalle"][0]["nombreconsignatario"] ?? $arrayconsignatario["nombreconsignatario"] ?? '';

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
                                                <input type="hidden" id="auxidcliente" value="<?php echo $idcliente; ?>">

                                                <script>
                                                    $(document).ready(function() {
                                                        var idcli = <?php echo $idcliente; ?>;
                                                        var consigGuardado = "<?php echo $opcConsig; ?>";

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
                                                                        respuesta.forEach(function(consig) {
                                                                            var nombreApi = consig.nombreconsig ? consig.nombreconsig.toUpperCase().trim() : "";
                                                                            var nombreGuardado = consigGuardado ? consigGuardado.toUpperCase().trim() : "";
                                                                            var isSelected = (nombreApi !== "" && nombreApi === nombreGuardado) ? "selected" : "";
                                                                            $("#dusConsignatario").append('<option value="' + consig.idconsignatario + '" ' + isSelected + '>' + (consig.nombreconsig || "").toUpperCase() + '</option>');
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

                                    <div class="col-6 col-sm-12 col-md-3 col-xl-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="bookingNombre">Booking</label>
                                            <input type="text" class="form-control" id="booking" value="<?php echo $arrayexportador["booking"] ?>">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-12 col-md-2 col-xl-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="sps">SPS</label>
                                            <input type="text" class="form-control" id="sps" value="<?php echo $arrayencabezado["sps"]; ?>">
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- Final Exportador -->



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
                                    <label class="small mb-1 is-required" for="">Nave</label>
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
                                    <label class="small mb-1 is-required" for="dusTipoCarga">Tipo Carga</label>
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
                                    <label class="small mb-1 is-required">Compañia Transportadora</label>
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
                                    <label class="small mb-1 is-required">Emisor</label>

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
                                    <label class="small mb-1 is-required" for="dusPuerto">Puerto Embarque </label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusPuerto">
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
                            <input type="hidden" id="GlosaPuertoEmbarque51" value="<?php $arrayDestinoTransporte["glosapuertoembarque51"]  ?>">
                            <!-- Puerto Destino -->
                            <div class="col-6 col-sm-12 col-md-4 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Puerto Destino</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusPuertoDestino" onchange="actcodPuertoDestino()">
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
                                    <label class="small mb-1 is-required">Pais Destino</label>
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

                            <input type="hidden" id="CodigoPaisAdquisicion51" value="<?php echo $arrayDestinoTransporte["codigopaisadquisicion51"] ?>" disabled>


                        </div>
                    </div>
                </div>
            </div>
            <!-- Visto Bueno -->
            <div id="nav3" style="display: none;">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row d-flex align-items-end g-2">
                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Visto Bueno </label>
                                    <select id="vistobueno" class="form-select" onchange="obtVistoBueno()">
                                        <?php
                                        $opcVB = "0";
                                        require "includes/vistosbuenos/vistosbuenosselect.php";
                                        ?>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Secuencia</label>
                                    <input type="number" id="secuenciavistobueno" class="form-control" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-1 col-lg-1">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Codigo</label>
                                    <input type="number" id="codigovistobueno" class="form-control" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-md-1 col-lg-1">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Resolucion</label>
                                    <input type="text" id="resolucionvistobueno" class="form-control" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Glosa</label>
                                    <input type="text" id="glosavistobueno" class="form-control" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Serie</label>
                                    <input type="text" id="serievistobueno" class="form-control">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Fecha</label>
                                    <input type="date" id="fechavistobueno" class="form-control">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer py-2">
                        <div class="d-flex justify-content-end"><button id="btnPrimerEnvio" class="btn btn-sm btn-dark" type="button" onclick="agregarVB()">Agregar</button></div>
                    </div>
                </div>
                <!-- Tabla Vistos Buenos -->
                <div class="card mb-4">
                    <div class="card-body">
                        <table class="table table-bordered small text-uppercase" style="width: 100%">
                            <thead>
                                <tr>
                                    <th scope="col" style="width: 30px;">Secuencia</th>
                                    <th scope="col">Resolucion</th>
                                    <th scope="col" style="width: 100px;">
                                        <span data-bs-toggle="tooltip" data-bs-placement="top" title="Codigo Aduana">
                                            Codigo
                                        </span>
                                    </th>
                                    <th scope="col" style="width: 150px;">Serie</th>
                                    <th scope="col" style="width: 100px;">Fecha</th>
                                    <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="detVB"></tbody>
                        </table>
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
                                    <label class="small mb-1 is-required">Moneda</label>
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
                                    <label class="small mb-1 is-required">Modalidad Venta</label>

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
                                    <label class="small mb-1 is-required">Clausula Venta</label>
                                    <select class="form-select" id="ClausulaVentaTransaccion51" onchange="recDusCompaniaTrans()">
                                        <?php
                                        $opcClausulaVentaTran = $arrayantecedentes["clausulaventatransaccion51"];
                                        require "includes/clausulasventa/clausulasventaselect.php";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Forma Pago: </label>
                                    <select class="form-select" id="CodigoFormaPago" onchange="recDusCompaniaTrans()"> </select>
                                </div>
                            </div>

                            <!--   <div class="col-12 col-md-3 col-lg-3">
                <div class="form-group mb-3">
                   <label class="small mb-1">Otros gastos deducibles</label>
                   <input type="number" class="form-control" id="otrosgastosdeducibles" onchange="actvalfob()" value="<?php echo number_format($arrayantecedentes["OtrosGastosDeducibles"], 2, '.', ''); ?>" step="0.01" required>
                 </div>
               </div> -->

                            <!--   <div class="col-12 col-md-3 col-lg-3">
                <div class="form-group mb-3">
                  <label class="small mb-1">ValorClausulaVenta</label>
                  <input type="number" class="form-control" id="ValorClausulaVenta" onchange="actvalfob()" value="<?php echo number_format($arrayantecedentes["valorclausulaventa"], 2, '.', ''); ?>" step="0.01" required>
                </div>
              </div> -->

                            <!--  <div class="col-12 col-md-3 col-lg-3">
                <div class="form-group mb-3">
                  <label class="small mb-1">Comisiones Exterior</label>
                  <input type="number" class="form-control" id="ComisionesEnElExterior" onchange="actvalfob()" value="<?php echo number_format($arrayantecedentes["comisionesenelexterior"], 2, '.', ''); ?>" step="0.01" required>
                </div>
              </div> -->

                            <!-- <div class="col-12 col-md-3 col-lg-3">
                <div class="form-group mb-3">
                  <label class="small mb-1">ValorTotalFOB</label>
                  <input type="number" class="form-control" id="ValorTotalFOB" value="<?php echo number_format($arrayantecedentes["valortotalfob"], 2, '.', ''); ?>" step="0.01" required>

                </div>
              </div> -->

                            <div class="col-12 col-md-4 col-lg">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 <?php echo $arrayencabezado["codigotipooperacion"] == "202" ? 'is-required' : ''; ?>">Fecha Operacion:</label>
                                    <input type="date" class="form-control" id="fechapago" value="<?php echo $arrayantecedentes["fechapago"] ?>" <?php echo $arrayencabezado["codigotipooperacion"] == "202" ? 'required' : 'disabled'; ?>>
                                </div>
                            </div>



                        </div>
                    </div>
                </div>
            </div>

            <!-- Inicio Descripcion  Mercaderia -->
            <div id="nav5" style="display: none;">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row d-flex align-items-end g-2">
                            <div class="col-6 col-sm-12 col-md-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Especie</label>
                                    <select class="form-select" id="codigoespecie" onchange="actCodEspecie()"></select>
                                </div>
                            </div>

                            <div class="col-6 col-sm-12 col-md-6 col-xl-6">
                                <div class="form-group mb-3">

                                    <label class="small mb-1 is-required">Variedad & Codigo Arancel</label>
                                    <div class="input-group">
                                        <select class="form-select  w-75" id="codigovariedad" onchange="actCodVariedad()"></select>
                                        <input type="text" class="form-control  w-25" id="codigoarancel" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Embalaje</label>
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
                                    <label class="small mb-1 is-required">Codigo Arancel UDM</label>

                                    <select class="form-select" id="codigoareanceldb">
                                        <?php
                                        require "includes/unidadmedida/unidadmedidaselect.php";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Kilos Netos</label>
                                    <input type="number" class="form-control" id="kiloneto" onchange="actCantMerca()" value="0.00" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Kilos Brutos</label>
                                    <input type="number" class="form-control" id="kilobruto" value="0.00" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Cantidad Cajas</label>
                                    <input type="number" class="form-control" id="cantidadcajas" onchange="actValFobItemDet()" value="0" required>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Peso Neto </label>
                                    <input type="number" class="form-control" id="cantidadmercancias" value="0.0000" step="0.0001" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Peso Bruto</label>
                                    <input type="number" class="form-control" id="pesobruto" value="0.00" step="0.01" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">FOB ITEM <span data-bs-toggle="tooltip" data-bs-placement="top" title="FOBUS - Valor FOB">
                                            <i data-feather="alert-circle" class="text-muted small"></i>
                                        </span></label>
                                    <input type="number" class="form-control" id="fobus" value="0.00" step="0.01" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">FOB Unitario<span data-bs-toggle="tooltip" data-bs-placement="top" title="Precio Unitario FOB">
                                            <i data-feather="alert-circle" class="text-muted small"></i>
                                        </span></label>
                                    <input type="number" class="form-control" id="fobunitario" value="0.000000" step="0.000001" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Valor Fob Caja</label>
                                    <input type="number" class="form-control" id="fobcaja" value="0.00" onchange="actValFobItemDet()" step="0.01" required>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <button class="btn btn-secondary" type="button" onclick="generarDescriptor()">Descriptor</button>
                                    <!-- Botón físico en el HTML -->
                                    <!--button id="crearBotonEjecutarFunciones" class="btn btn-sm btn-dark" type="button">Ejecutar Funciones </button-->

                                    <script>
                                        // Asignar las funciones al botón cuando se haga clic
                                        var btnEjecutar = document.getElementById("crearBotonEjecutarFunciones");
                                        if (btnEjecutar) {
                                            btnEjecutar.addEventListener("click", function() {
                                                agregarItemInstructivo();
                                                generarDescriptor();
                                            });
                                        }
                                    </script>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <textarea class="form-control" id="descriptor" rows="5" cols="120" disabled="disabled"></textarea>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>



                <div class="card mb-4">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <span class="text-uppercase text-sm">Tabla de Mercaderia</span>
                            <button id="dspobservacionModal" type="button" class="btn btn-primary" onclick="dspobservacionModal()">OBSERVACIONES DEL ITEM</button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped small text-uppercase" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 30px;">Id</th>
                                        <th scope="col" class="text-truncate" style="width: 30px;">Codigo Arancel</th>
                                        <th scope="col">Especie</th>
                                        <th scope="col">Variedad</th>
                                        <th scope="col" style="width: 20px;">Cajas</th>
                                        <th scope="col" style="width: 20px;">K. Bruto</th>
                                        <th scope="col" style="width: 20px;">K. Neto</th>
                                        <th scope="col" style="width: 20px;">Valor FOB</th>
                                        <th scope="col" class="no-sort" style="width: 50px;">Actions</th>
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
                <!--div class="card mb-4">
                    <div class="card-body">
                        <div class="row d-flex align-items-end g-2">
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
                                    <input type="number" name="CantidadBultos" id="cantidadbultos" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Nombre</label>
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
                            </div>
                        </div>
                    </div>
                    <div class="card-footer py-2">
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-dark" type="button" onclick="agregarBultoInsctructivo()">Agregar BULTO</button>
                        </div>
                    </div>
                </div -->

                <!-- SECCIÓN DE TEMPERATURAS Y ATMÓSFERA -->
                <div class="card mb-4">
                    <div class="card-header">
                        <span class="text-uppercase text-sm">Temperaturas y Atmosfera</span>
                    </div>
                    <div class="card-body">
                        <div class="row gx-2">
                            <div class="col-12 col-sm-12 col-md-6 col-xl-4">
                                <div class="card mb-4 shadow-none">
                                    <div class="card-body">
                                        <div class="row gx-2">
                                            <!-- Atmosfera (tipoatmosfera) -->
                                            <div class="col-6 col-sm-6 col-md-2 col-xl-6">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Atmosfera</label>
                                                    <div class="input-group">
                                                        <select id="atmosfera" class="form-select w-75"></select>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- CO2 -->
                                            <div class="col-6 col-sm-6 col-md-2 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">CO<sub>2</sub></label>
                                                    <input type="number" id="co2" class="form-control">
                                                </div>
                                            </div>

                                            <!-- Oxígeno O2 -->
                                            <div class="col-6 col-sm-6 col-md-2 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1 d-flex justify-content-between align-items-center w-100">
                                                        <span>O<sub>2</sub></span>
                                                        <span data-bs-toggle="tooltip" data-bs-placement="top" title="Oxígeno">
                                                            <i data-feather="alert-circle" class="text-muted me-2" style="width: 12px; height: 12px; margin-top: 2px;"></i>

                                                        </span>
                                                    </label>
                                                    <input type="number" id="o2" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-xl-3">
                                <div class="card mb-4 shadow-none">
                                    <div class="card-body">
                                        <div class="row gx-2">
                                            <!-- Humedad -->
                                            <div class="col-6 col-sm-6 col-md-4 col-xl-6">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Humedad</label>
                                                    <input type="number" id="humedad" class="form-control" step="0.01">
                                                </div>
                                            </div>

                                            <!-- Frio (radio buttons) -->
                                            <div class="col-6 col-sm-6 col-md-8 col-xl-6">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Tratamiento Frio</label>
                                                    <div class="d-flex flex-row">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" <?php echo $estadoUno; ?>>
                                                            <label class="form-check-label" for="inlineRadio1">Si</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" <?php echo $estadoDos; ?>>
                                                            <label class="form-check-label" for="inlineRadio2">No</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-6 col-xl-5">
                                <div class="card mb-4 shadow-none">
                                    <div class="card-body">
                                        <div class="row gx-2">
                                            <!-- Grados Celsius -->
                                            <div class="col-6 col-sm-6 col-md-2 col-xl-4">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1 d-flex justify-content-between align-items-center w-100">
                                                        <span>°C</span>
                                                        <span data-bs-toggle="tooltip" data-bs-placement="top" title="Grados Celsius">
                                                            <i data-feather="alert-circle" class="text-muted me-2" style="width: 12px; height: 12px; margin-top: 2px;"></i>
                                                        </span>
                                                    </label>
                                                    <input type="number" id="gcelsius" class="form-control" step="0.01">
                                                </div>
                                            </div>

                                            <!-- Ventilación -->
                                            <div class="col-6 col-sm-6 col-md-2 col-xl-4">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Ventilación</label>
                                                    <input type="number" id="ventilacion" class="form-control">
                                                </div>
                                            </div>

                                            <!-- Opc. Ventilación -->
                                            <div class="col-6 col-sm-6 col-md-2 col-xl-4">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Opc. Ventilación</label>
                                                    <div class="input-group">
                                                        <select class="form-select" id="opcventilacion">
                                                            <option value="0">Seleccione</option>
                                                            <option value="1">% Ventilación</option>
                                                            <option value="2">CBM/H</option>
                                                        </select>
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

                <div class="card mb-4">
                    <input type="hidden" id="bultoembalaje">
                    <input type="hidden" id="bultocodembalaje">
                    <input type="hidden" id="bultocantidad">


                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered small text-uppercase" style="width: 100%">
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
                                                    <label class="small mb-1 is-required">Parcial</label>

                                                    <select class="form-select" id="IndicaDocumentoParcialDus" name="IndicaDocumentoParcialDus">
                                                        <option value="1" <?php if ($arrayencabezado["indicadocumentoparcialdus"] == 1 || $arrayencabezado["indicadocumentoparcialdus"] == "SI") echo "selected"; ?>>Si</option>
                                                        <option value="2" <?php if ($arrayencabezado["indicadocumentoparcialdus"] == 2 || $arrayencabezado["indicadocumentoparcialdus"] == "NO" || empty($arrayencabezado["indicadocumentoparcialdus"])) echo "selected"; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <label class="small mb-1">1 de N</label>
                                                <div class="row g-1">
                                                    <div class="col-6">
                                                        <div class="form-group mb-3">
                                                            <!--              <label class="small mb-1">Numero Parcial</label> -->
                                                            <input type="number" class="form-control" id="numeroparcial" value="<?php echo $arrayencabezado["numeroparcial"] ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group mb-3">
                                                            <!--        <label class="small mb-1">Total Parcial</label> -->
                                                            <input type="number" class="form-control" id="totalparcial" value="<?php echo $arrayencabezado["totalparcial"] ?>">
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
                                            <div class="col-6 col-sm-4 col-md-4 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Total Items</label>
                                                    <input type="number" id="totalitems" class="form-control" value="<?php echo $arraytotales["totalitems"] ?>" disabled>
                                                </div>
                                            </div>

                                            <div class="col-6 col-sm-4 col-md-4 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Total Bultos</label>
                                                    <input type="number" id="totalbultos" class="form-control" disabled>
                                                </div>
                                            </div>

                                            <div class="col-6 col-sm-4 col-md-4 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Peso Total</label>
                                                    <input type="number" id="pesototal" class="form-control" value="<?php echo number_format((float)$arraytotales["pesototaldeclaracion"], 2, '.', ''); ?>" step="0.01">
                                                </div>
                                            </div>

                                            <div class="col-6 col-sm-4 col-md-4 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Valor Fob Total</label>
                                                    <input type="number" id="valorfobtotal" class="form-control" value="<?php echo number_format((float)$arraytotales["valorfobtotal"], 2, '.', ''); ?>" step="0.01">
                                                </div>
                                            </div>
                                            <?php
                                            $auxval = isset($arraytotales["segurototal"]) ? $arraytotales["segurototal"] : "0";
                                            if ($auxval == "") {
                                                $auxval = "0";
                                            }
                                            ?>
                                            <div class="col-6 col-sm-4 col-md-4 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Seguro</label>
                                                    <input type="number" id="segurototal" class="form-control" value="<?php echo number_format((float)$auxval, 2, '.', ''); ?>" step="0.01" disabled>
                                                </div>
                                            </div>

                                            <div class="col-6 col-sm-4 col-md-4 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Flete</label>
                                                    <input type="number" id="fletetotal" class="form-control" value="<?php echo number_format((float)$arraytotales["flete"], 2, '.', ''); ?>" step="0.01" disabled>
                                                </div>
                                            </div>

                                            <div class="col-6 col-sm-4 col-md-4 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Valor CIF <?php echo "=>" . number_format((float)$arraytotales["valorciftotal"], 2, '.', ''); ?></label>
                                                    <input type="number" id="valorciftotal" class="form-control" value="<?php echo number_format((float)$arraytotales["valorciftotal"], 2, '.', ''); ?>" step="0.01" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 ">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Observaciones Generales</label>
                                    <textarea class="form-control input-lg" id="obsgenerales" name="obsgenerales" rows="5" cols="50"><?php echo $arraytotales["obsgenerales"] ?></textarea>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div id="nav8" style="display: none;">
                <div class="card mb-4 shadow-none">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="m-0">Documentos de Transporte</h5>
                            <button type="button" class="btn btn-sm btn-primary" id="btnAgregarFilaDoc" onclick="agregarFilaDocumentoTransporte()" disabled><i data-feather="plus"></i> Agregar Documento</button>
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
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div id="nav9">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row" id="dspMensajes"></div>
                        <div class="row">
                            <div class="col-10">
                                <div class="form-group">
                                    <label for="comentarios">Deje aquí sus comentarios</label>
                                    <textarea class="form-control" rows="10" id="comentarios"></textarea>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn btn-dark" type="button" onclick="regObservacion()">Agregar Observación</button>
                                        <!--button class="btn btn-dark" type="button" onclick="desplegarMensajes()">Desplegar Observación</button-->
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="nav10" style="display: none;">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Parcial:</label>

                                    <select class="form-select" id="tipo-declarado">
                                        <option value="0">Seleccione</option>
                                        <option value="1">Contenedor</option>
                                        <option value="2">Camara</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Cantidad:</label>
                                    <input type="text" id="cantidad-declarado" class="form-control" value="0" required>
                                </div>
                            </div>
                            <div class="col-4"></div>
                            <div class="col-9"></div>
                            <div class="col-2"><button class="btn btn-dark" type="button" onclick="actDeclarado()">Guardar Declarado</button></div>
                        </div>


                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">

                    <div class="btn-group me-2" role="group" aria-label="Legalizacion DUS">
                        <button id="btnPrimerEnvio3" class="btn btn-blue" type="button" onclick="consultaDus(1)">Consulta DUS AT (Solo cuando este dus)</button>
                        <button id="btnPrimerEnvio4" class="btn btn-success" type="button" onclick="grabarCreacionDusPrimer()">Primer Envio(Generar DUS)</button>
                    </div>

                    <div class="btn-group" role="group" aria-label="Button Save">
                        <?php if (isset($arrayencabezado['status']) && $arrayencabezado['status'] == 4) : ?>
                            <button id="btnPrimerEnvio11" class="btn btn-dark" type="button" disabled>Guardar</button>
                        <?php else : ?>
                            <button id="btnPrimerEnvio11" class="btn btn-dark" type="button" onclick="actInstructivo()">Guardar</button>
                        <?php endif; ?>
                    </div>

                </div>
                <input type="hidden" id="rapi" value="<?php echo $_SESSION["rapi"]; ?>">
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

<div class="invoice" id="base" style="display: none;">
    <table width="950" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width:950px; width:100%;">
        <!-- Header con tablas anidadas -->
        <tr>
            <td style="border-bottom:3px solid #f59d27; padding:15px 0;">
                <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                    <tr>
                        <td width="50%" style="padding:10px; border:1px solid #ccc; text-align:left;"><strong>ORDEN DE TRABAJO:</strong> XyXJJ01 </td>
                        <td width="50%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                            <strong>INSTRUCTIVO:</strong> XyXJJ02
                        </td>
                    </tr>

                    <tr>
                        <td width="50%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                            <strong>BOOKING:</strong> XyXJJ03
                        </td>
                        <td width="50%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                            <strong></strong>
                        </td>
                    </tr>

                    <tr>
                        <td width="50%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                            <strong>REFERENCIA:</strong> XyXJJ04
                        </td>
                        <td width="50%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                            <strong>DESPACHO:</strong> XyXJJ05
                        </td>
                    </tr>

                    <tr>
                        <td width="50%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                            <strong>DUS:</strong> XyXJJ06
                        </td>
                        <td width="50%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                            <strong>FECHA ACEPTACION:</strong> XyXJJ07
                        </td>
                    </tr>

                </table>
            </td>
        </tr>

        <!-- Contenido principal -->
        <tr>
            <td style="padding:15px; border:1px solid #ccc; margin-top:20px;">
                <table width="100%" border="0" cellspacing="0" cellpadding="0"
                    style="border-collapse:collapse; font-size:13px;">
                    <tr>
                        <td width="30%" style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">EXPORTADOR:
                        </td>
                        <td width="70%" style="padding:10px; border:1px solid #ccc; text-align:left;"> XyXJJ08</td>
                    </tr>
                    <tr>
                        <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">NAVE:
                        </td>
                        <td style="padding:10px; border:1px solid #ccc; text-align:left;"> XyXJJ09</td>
                    </tr>
                    <tr>
                        <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">ADUANA:</td>
                        <td style="padding:10px; border:1px solid #ccc; text-align:left;"> XyXJJ10 </td>
                    </tr>
                    <tr>
                        <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">PTO. DESTINO:</td>
                        <td style="padding:10px; border:1px solid #ccc; text-align:left;"> XyXJJ11 </td>
                    </tr>
                    <tr>
                        <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">CIA. TRASNPORTADORA:
                        </td>
                        <td style="padding:10px; border:1px solid #ccc; text-align:left;"> XyXJJ12 </td>
                    </tr>
                    <tr>
                        <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">CONSIGNATARIO:</td>
                        <td style="padding:10px; border:1px solid #ccc; text-align:left;"> XyXJJ13 </td>
                    </tr>
                    <tr>
                        <td style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">ESPECIES:</td>
                        <td style="padding:10px; border:1px solid #ccc; text-align:left;"> XyXJJ14 </td>
                    </tr>

                    <tr>
                        <td colspan="2" style="padding:5px; border:1px solid #ccc;">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                                <tr>
                                    <td width="33.333%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                                        <strong>FECHA VENCIMINETO:</strong>
                                        <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                                        XyXJJ15
                                    </td>
                                    <td width="33.333%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                                        <strong>FECHA CUT-OFF:</strong>
                                        <div style="border-top:1px solid #ccc; margin:5px 0;"></div>

                                    </td>
                                    <td width="33.333%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                                        <strong>FECHA LEGALIZACION:</strong>
                                        <div style="border-top:1px solid #ccc; margin:5px 0;"></div>

                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" style="padding:5px; border:1px solid #ccc;">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                                <tr>
                                    <td width="25%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                                        <strong>BL:</strong>
                                        <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                                        .
                                    </td>
                                    <td width="25%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                                        <strong>FACTURA:</strong>
                                        <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                                        .
                                    </td>
                                    <td width="25%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                                        <strong>CERT. FITOSANITARIO:</strong>
                                        <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                                        .
                                    </td>
                                    <td width="25%" style="padding:10px; border:1px solid #ccc; text-align:left;">
                                        <strong>CERT. ORIGEN:</strong>
                                        <div style="border-top:1px solid #ccc; margin:5px 0;"></div>
                                        .
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td style="padding:15px; border:1px solid #ccc; margin-top:20px;">
                <table width="100%" border="0" cellspacing="0" cellpadding="0"
                    style="border-collapse:collapse; font-size:13px;">
                    <tr>
                        <td width="100%" style="padding:10px; border:1px solid #ccc; text-align:left; font-weight:bold;">
                            OBSERVACIONES:
                        </td>
                    </tr>
                    <tr>
                        <td width="100%" style="padding:10px; border:1px solid #ccc; text-align:left; padding-top: 100px;"></td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</div>

<!-- Observaciones Modal -->
<div class="modal fade" id="observacionModal" tabindex="-1" aria-labelledby="observacionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="observacionModalLabel">Observaciones del Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">

                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">OBS</label>
                            <select id="obs1" class="form-select" onchange="actobs(1)">
                                <option value="0">Seleccione</option>
                                <option value="58">58</option>
                                <option value="61">61</option>
                                <option value="72">72</option>
                                <option value="99">99</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">VALOR</label>
                            <input type="text" class="form-control" id="valor1" value="<?php echo isset($arrayobsitem[0]["valorobservacion"]) ? $arrayobsitem[0]["valorobservacion"] : '' ?>" disabled>
                        </div>
                    </div>
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1" style='display: none;' id="dsptitalma">ALMACENISTA</label>
                            <select id="dspalma" class="form-select" style='display: none;' onchange="actalmacenista()">
                                <option value="0">Seleccione</option>
                                <option value="A10">AEROSAN</option>
                                <option value="A11">FAST AIR</option>
                                <option value="A97">TEISA</option>
                            </select>
                            <label class="small mb-1">GLOSA</label>

                            <input type="text" class="form-control" id="glosa1" value="<?php echo isset($arrayobsitem[0]["glosaobservacion"]) ? $arrayobsitem[0]["glosaobservacion"] : '' ?>" disabled>
                        </div>
                    </div>
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">OBS</label>
                            <!--input type="text" class="form-control" id="obs2" value="<?php echo isset($arrayobsitem[1]["codigoobservacion"]) ? $arrayobsitem[1]["codigoobservacion"] : '' ?>" required-->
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
                            <label class="small mb-1">VALOR</label>
                            <input type="text" class="form-control" id="valor2" value="<?php echo isset($arrayobsitem[1]["valorobservacion"]) ? $arrayobsitem[1]["valorobservacion"] : '' ?>" disabled>
                        </div>
                    </div>
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">GLOSA</label>
                            <input type="text" class="form-control" id="glosa2" value="<?php echo isset($arrayobsitem[1]["glosaobservacion"]) ? $arrayobsitem[1]["glosaobservacion"] : '' ?>" disabled>
                        </div>
                    </div>

                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">OBS</label>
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
                            <label class="small mb-1">VALOR</label>
                            <input type="text" class="form-control" id="valor3" value="<?php echo isset($arrayobsitem[2]["valorobservacion"]) ? $arrayobsitem[2]["valorobservacion"] : '' ?>" disabled>
                        </div>
                    </div>
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">GLOSA</label>
                            <input type="text" class="form-control" id="glosa3" value="<?php echo isset($arrayobsitem[2]["glosaobservacion"]) ? $arrayobsitem[2]["glosaobservacion"] : '' ?>" disabled>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-dark" type="button" onclick="agregarItemInsctructivo()">Agregar ITEM</button>
            </div>
        </div>
    </div>
</div>

<!-- FIN MODAL -->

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
                        <div class="card shadow-none">
                            <div class="card-body">
                                <div class="row gx-3">
                                    <!-- Especie -->
                                    <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Especie</label>
                                            <input type="text" class="form-control" id="codigoespecieModal" disabled>

                                        </div>
                                    </div>
                                    <!-- Variedad -->
                                    <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Variedad</label>
                                            <input type="text" class="form-control" id="codigovariedadModal" disabled>

                                        </div>
                                    </div>
                                    <!-- Codigo Arancel -->
                                    <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1">Codigo Arancel</label>
                                            <input type="text" class="form-control" id="codigoarancelmodal" disabled>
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
                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Kilos Netos</label>
                                            <input type="number" class="form-control" id="kilonetoModal" value="0.00" step="0.01" disabled>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Kilos Brutos</label>
                                            <input type="number" class="form-control" id="kilobrutoModal" value="0.00" step="0.01" disabled>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Cantidad Cajas</label>
                                            <input type="number" class="form-control" id="cantidadcajasModal" value="0" disabled>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Peso Neto </label>
                                            <input type="number" class="form-control" id="pesonetomodal" value="0.00" step="0.01" disabled>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Peso Bruto</label>
                                            <input type="number" class="form-control" id="pesobrutomodal" value="0.00" step="0.01" disabled>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">FOB ITEM</label>
                                            <input type="number" class="form-control" id="fobusmodal" value="0.00" step="0.01" disabled>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">FOB Unitario<span data-bs-toggle="tooltip" data-bs-placement="top" title="Precio Unitario FOB">
                                                    <i data-feather="alert-circle" class="text-muted small"></i>
                                                </span></label>
                                            <input type="number" class="form-control" id="fobunitarimodal" value="0.000000" step="0.000001" disabled>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-2 col-lg-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Valor Fob Caja</label>
                                            <input type="number" class="form-control" id="fobcajamodal" value="0.00" step="0.01" disabled>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-2 col-lg-12">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1"></label>
                                            <textarea class="form-control" id="detobsmodal" disabled></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-2">
                                        <h6 class="text-muted border-bottom pb-2">Observaciones Guardadas</h6>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped small text-uppercase">
                                                <thead>
                                                    <tr>
                                                        <th class="small" style="width: 100px;">OBS</th>
                                                        <th class="small" style="width: 200px;">VALOR</th>
                                                        <th class="small">GLOSA</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><input type="text" class="form-text text-xs w-100" id="verObs1" disabled></td>
                                                        <td><input type="text" class="form-text text-xs w-100" id="verVal1" disabled></td>
                                                        <td><input type="text" class="form-text text-xs w-100" id="verGlosa1" disabled></td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-text text-xs w-100" id="verObs2" disabled></td>
                                                        <td><input type="text" class="form-text text-xs w-100" id="verVal2" disabled></td>
                                                        <td><input type="text" class="form-text text-xs w-100" id="verGlosa2" disabled></td>
                                                    </tr>
                                                    <tr>
                                                        <td><input type="text" class="form-text text-xs w-100" id="verObs3" disabled></td>
                                                        <td><input type="text" class="form-text text-xs w-100" id="verVal3" disabled></td>
                                                        <td><input type="text" class="form-text text-xs w-100" id="verGlosa3" disabled></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <div class="d-flex justify-content-end">
                    <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                        <div class="btn-group me-4" role="group" aria-label="Cerrar">
                            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                        <div class="btn-group " role="group" aria-label="Agregar Item">
                            <button class="btn btn-success" type="button" onclick="agregarItemInsctructivo()">Agregar ITEM</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalActDetBulto" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDAct">Detalle Bulto </h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="mnsIDAct">
                <input type="hidden" id="idbulto">
                <input type="hidden" id="auxbulto25">
                <input type="hidden" id="auxbulto26">
                <input type="hidden" id="auxbulto27">
                <div class="row">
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

                    <div class="col-12 col-md-3 col-lg-2">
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

                    <div class="col-12 col-md-3 col-lg-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Subcontinente <span data-bs-toggle="tooltip" data-bs-placement="top" title="Se genera automaticamnete desde Mercaderia">
                                    <i data-feather="alert-circle" class="text-muted small"></i>
                                </span></label>
                            <input type="text" class="form-control" id="subcontinente" disabled>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer d-flex justify-content-between">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                <button class="btn btn-success" type="button" onclick="actBulto()">Actualizar Bulto</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal Visto Bueno  -->
<div class="modal fade" id="modalNuevoVistoBueno" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloIDAct">Visto Bueno </h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="mnsIDAct">
                <div class="row">
                    <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Visto Bueno </label>
                            <div class="input-group">
                                <select id="vistobuenom" class="form-select w-75" onchange="obtVistoBueno()">
                                    <?php
                                    $opcVB = "0";
                                    require "includes/vistosbuenos/vistosbuenosselect.php";
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Secuencia</label>
                            <input type="number" id="secuenciavistobuenom" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="col-12 col-md-1 col-lg-1">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Codigo</label>
                            <input type="number" id="codigovistobuenom" class="form-control" disabled>
                        </div>
                    </div>
                    <div class="col-12 col-md-1 col-lg-1">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Resolucion</label>
                            <input type="text" id="resolucionvistobuenom" class="form-control" disabled>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Glosa</label>
                            <input type="text" id="glosavistobuenom" class="form-control" disabled>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Serie</label>
                            <input type="text" id="serievistobuenom" class="form-control">
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-2 col-xl-2">
                        <div class="form-group mb-3">
                            <label class="small mb-1">Fecha</label>
                            <input type="date" id="fechavistobuenom" class="form-control">
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <div class="d-flex justify-content-end">
                    <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                        <div class="btn-group btn-group-sm me-4" role="group" aria-label="Cerrar">
                            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                        <div class="btn-group btn-group-sm" role="group" aria-label="Agregar Item">
                            <button class="btn btn-success" type="button" onclick="actBulto()">Actualizar Bulto</button>
                        </div>
                    </div>
                </div>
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

        <?php
        $btnDisabled = (isset($arrayencabezado["status"]) && $arrayencabezado["status"] == 4) ? 'disabled' : '';
        $btnAnularDisabled = (empty($arrayencabezado["aduanadespacho"]) || $btnDisabled == 'disabled') ? 'disabled' : '';
        ?>
        <div class="offcanvas-body d-flex flex-column h-100">
            <!-- SECCIÓN GENERAL (ARRIBA) -->
            <div class="container-fluid">
                <div class="row g-2">
                    <div class="col-6">
                        <button type="button" class="btn btn-outline-secondary btn-lg w-100 py-3 text-center" id="btnImprimirDatosInstructivo" onclick="imprimirCaratula()" <?php echo $btnDisabled; ?>>
                            <div class="d-flex flex-column align-items-center">
                                <i data-feather="printer" class="mb-2 icon-xl"></i>
                                <span class="small">Imprimir Carátula</span>
                            </div>
                        </button>
                    </div>

                    <div class="col-6">
                        <button id="btnGenerarXML" class="btn btn-outline-secondary btn-lg w-100 py-3 text-center" type="button" onclick="generarXML()">
                            <div class="d-flex flex-column align-items-center">
                                <i data-feather="code" class="mb-2 icon-xl"></i>
                                <span class="small">Descargar XML</span>
                            </div>
                        </button>
                    </div>

                    <div class="col-6">
                        <button class="btn btn-success btn-lg w-100 py-3 text-center" type="button" onclick="pruebacorreo()" <?php echo $btnDisabled; ?>>
                            <div class="d-flex flex-column align-items-center">
                                <i data-feather="mail" class="mb-2 icon-xl"></i>
                                <span class="small">Enviar Email</span>
                            </div>
                        </button>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN DE GESTIÓN CRÍTICA (ABAJO) -->
            <div class="container-fluid mt-auto mb-3">
                <?php if ($_SESSION["rol"] == "1") { ?>
                    <div class="text-center mb-2">
                        <button class="btn btn-outline-warning btn-sm text-decoration-none" type="button" onclick="pruebacorreoTest()" <?php echo $btnDisabled; ?>>
                            Probar Email Anulación (Admin)
                        </button>
                    </div>
                <?php } ?>

                <hr class="my-2">
                <div class="mb-2 small text-muted fw-bold text-center">GESTIÓN DE ESTADO Y OT</div>
                <div class="row g-2">
                    <div class="col-6">
                        <button class="btn btn-info btn-lg w-100 py-3 text-center" type="button" onclick="modalRoleoUnico()" <?php echo $btnDisabled; ?>>
                            <div class="d-flex flex-column align-items-center">
                                <i data-feather="repeat" class="mb-2 icon-xl"></i>
                                <span class="small">Roleo Único</span>
                            </div>
                        </button>
                    </div>

                    <div class="col-6">
                        <button id="btnAnular" class="btn btn-danger btn-lg w-100 py-3 text-center" type="button" onclick="btnAnularDus(<?php echo $arrayencabezado['instructivo']; ?>)" <?php echo $btnAnularDisabled; ?>>
                            <div class="d-flex flex-column align-items-center">
                                <i data-feather="x-circle" class="mb-2 icon-xl"></i>
                                <span class="small">Anular Instructivo</span>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Roleo Único -->
<div class="modal fade" id="modalRoleoUnico" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modalRoleoUnicoLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="modalRoleoUnicoLabel"><i data-feather="repeat"></i> Roleo Único de Instructivo</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info small">
                    Esta acción moverá este instructivo (ID: <strong><?php echo $arrayencabezado['instructivo']; ?></strong>) a una nueva Orden de Trabajo.
                    Se actualizarán automáticamente los datos de Nave y Manifiesto según la OT destino.
                </div>
                <div class="form-group mb-3">
                    <label class="small mb-1 fw-bold">OT Destino (ID)</label>
                    <input type="number" class="form-control" id="rol_ot_destino" placeholder="Ingrese el ID de la OT destino">
                </div>
                <input type="hidden" id="rol_id_instructivo" value="<?php echo $arrayencabezado['instructivo']; ?>">
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-info" type="button" onclick="confirmarRoleoUnico()">Proceder con el Roleo</button>
            </div>
        </div>
    </div>
</div>

<script>
    function modalRoleoUnico() {
        $("#rol_ot_destino").val("");
        $("#modalRoleoUnico").modal("show");
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    }

    function confirmarRoleoUnico() {
        let id = $("#rol_id_instructivo").val();
        let otDestino = $("#rol_ot_destino").val();

        if (otDestino == "") {
            mnsValidacionCampos("Campo Requerido", "Debe ingresar el ID de la OT destino.");
            return;
        }

        var datos = new FormData();
        datos.append("roleoUnico", "ok");
        datos.append("id", id);
        datos.append("ot_destino", otDestino);

        $.ajax({
            url: "app/ajax/dus.ajax.php",
            method: "POST",
            data: datos,
            cache: false,
            contentType: false,
            processData: false,
            success: function(respuesta) {
                try {
                    let res = JSON.parse(respuesta);
                    if (res.status == 200) {
                        $("#modalRoleoUnico").modal("hide");
                        // Recargar la página para ver los cambios de OT, Nave y Manifiesto
                        mnsNuevoRegistroURL("¡Roleo Exitoso!", res.detalle, window.location.href);
                    } else {
                        mnsValidacionCampos("Error", res.detalle);
                    }
                } catch (e) {
                    console.error("Error al procesar respuesta:", e, respuesta);
                    mnsValidacionCampos("Error de Sistema", "No se pudo procesar la respuesta del servidor.");
                }
            },
            error: function() {
                mnsValidacionCampos("Error de Conexión", "No se pudo comunicar con el servidor.");
            }
        });
    }
</script>

<!-- Modal Aceptación Manual -->
<div class="modal fade" id="modalAceptacionManual" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modalAceptacionManualLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalAceptacionManualLabel"><i data-feather="edit"></i> Registro Manual de Aceptación Aduana</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning small">
                    <i data-feather="alert-circle" class="me-1"></i>
                    <strong>Atención:</strong> Esta acción activará el DUS manualmente en el sistema. Use esta opción solo si ya cuenta con la aceptación de Aduana fuera del sistema.
                </div>
                <form id="formAceptacionManual">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small mb-1 fw-bold">Número de Aceptación (DUS)</label>
                            <input type="text" class="form-control" id="manual_aduanadespacho" placeholder="Ej: 2004567" required>
                        </div>
                        <div class="col-md-2">
                            <label class="small mb-1 fw-bold">D.V.</label>
                            <input type="text" class="form-control" id="manual_aduanadv" placeholder="Ej: 1" maxlength="1">
                        </div>
                        <div class="col-md-4">
                            <label class="small mb-1 fw-bold">Fecha Aceptación</label>
                            <input type="date" class="form-control" id="manual_aduanafecha" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small mb-1 fw-bold">N° Interno de Despacho</label>
                            <input type="text" class="form-control" id="manual_numerointerno" value="<?php echo $arrayencabezado['numerointernodedespacho']; ?>">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary" type="button" onclick="confirmarAceptacionManual()">Activar DUS</button>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmarAceptacionManual() {
        let instructivo = $("#instructivo").val();
        let aduanadespacho = $("#manual_aduanadespacho").val();
        let aduanafecha = $("#manual_aduanafecha").val();
        let aduanadv = $("#manual_aduanadv").val();
        let numerointerno = $("#manual_numerointerno").val();

        if (aduanadespacho == "" || aduanafecha == "") {
            mnsValidacionCampos("Campos Requeridos", "El Número de Aceptación y la Fecha son obligatorios.");
            return;
        }

        Swal.fire({
            title: '¿Está seguro?',
            text: "Se activará manualmente el DUS " + aduanadespacho + ". Esta acción no se puede deshacer.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, activar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                var datos = new FormData();
                datos.append("manualAceptacion", "ok");
                datos.append("instructivo", instructivo);
                datos.append("aduanadespacho", aduanadespacho);
                datos.append("aduanafecha", aduanafecha);
                datos.append("aduanadv", aduanadv);
                datos.append("numerointernodedespacho", numerointerno);

                $.ajax({
                    url: "app/ajax/dus.ajax.php",
                    method: "POST",
                    data: datos,
                    cache: false,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Procesando...',
                            didOpen: () => {
                                Swal.showLoading()
                            }
                        });
                    },
                    success: function(respuesta) {
                        try {
                            let res = JSON.parse(respuesta);
                            if (res.status == 200) {
                                let msg = res.detalle + (res.info ? " (" + res.info + ")" : "");
                                Swal.fire('¡Éxito!', msg, 'success').then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire('Error', res.detalle, 'error');
                            }
                        } catch (e) {
                            Swal.fire('Error', 'No se pudo procesar la respuesta del servidor.', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error de Conexión', 'No se pudo comunicar con el servidor.', 'error');
                    }
                });
            }
        });
    }
</script>
<script>
    // Inicializar feather icons
    document.addEventListener('DOMContentLoaded', function() {
        feather.replace();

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
    // Función para cargar el archivo
    window.addEventListener('load', function() {
        detArchivo();
        initParcialidad();
    });
</script>

<script>
    function imprimirDatosEnPlantilla() {
        // 1. Recolectar Datos Generales (ejemplos, ajusta según tus IDs reales)
        const datosGenerales = {
            ot: $("#auxot").val() || 'N/A',
            manifiesto: $("#auxmanifiesto").val() || 'N/A',
            instructivoId: $("#instructivo").val() || 'N/A',
            tipoEnvio: $("#TipoEnvio").val() || 'N/A',
            codigoOficinaAduana: $("#CodigoOficinaAduana option:selected").text() || $("#CodigoOficinaAduana").val() || 'N/A',
            tipoOperacion: $("#tipooperacion option:selected").text() || $("#tipooperacion").val() || 'N/A',
            numeroInternoDespacho: $("#numerointernodepacho").val() || 'N/A',
            rutExportador: $("#RutExportador").val() || 'N/A',
            nombreExportador: $("#NombreExportador").val() || $("#dusExportador option:selected").text() || 'N/A',
            booking: $("#booking").val() || 'N/A',
            puertoSalida: $("#puertosalida").html() ? $("#puertosalida").html().replace("Puerto Salida : ", "") : 'N/A',
            nombreNave: $("#nombrenave").html() ? $("#nombrenave").html().replace("Nave : ", "") : 'N/A',
            // Agrega más campos que consideres relevantes
            dusAgente: $("#dusAgente option:selected").text() || 'N/A',
            dusConsignatario: $("#dusConsignatario option:selected").text() || 'N/A',
            dusPuertoEmbarque: $("#dusPuerto option:selected").text() || 'N/A',
            dusPuertoDestino: $("#dusPuertoDestino option:selected").text() || 'N/A',
            dusPaisDestino: $("#dusPaisDestino option:selected").text() || 'N/A',
            totalItemsCalculado: $("#totalitems").val() || opcArr1,
            totalBultosCalculado: $("#totalbultos").val() || auxvarcantidadbultos, // o opcArr2 si es más preciso para el conteo de tipos de bulto
            pesoTotalCalculado: $("#pesototal").val() || auxvartotalpesobruto,
            valorFOBTotalCalculado: $("#valorfobtotal").val() || 'N/A',
        };

        // Mostrar datos generales
        $("#nuevoInstructivoEmbarqueBloque #datosGenerales pre").text(JSON.stringify(datosGenerales, null, 2));

        // 2. Recolectar y Mostrar Items
        const $tablaItemsBody = $("#nuevoInstructivoEmbarqueBloque #datosItems tbody");
        $tablaItemsBody.empty(); // Limpiar items anteriores
        $("#totalItemsCuenta").text(opcArr1);
        if (opcArr1 > 0) {
            for (let i = 0; i < opcArr1; i++) {
                const fila = `<tr>
                <td>${i + 1}</td>
                <td>${itemArr1[i] || 'N/A'}</td>
                <td>${itemArr7[i] || 'N/A'}</td>
                <td>${itemArr8[i] || 'N/A'}</td>
                <td>${itemArr3[i] || 'N/A'}</td>
                <td>${itemArr5[i] || 'N/A'}</td>
                <td>${itemArr9[i] || 'N/A'}</td>
            </tr>`;
                $tablaItemsBody.append(fila);
            }
        } else {
            $tablaItemsBody.append('<tr><td colspan="7">No hay items.</td></tr>');
        }

        // 3. Recolectar y Mostrar Bultos
        const $tablaBultosBody = $("#nuevoInstructivoEmbarqueBloque #datosBultos tbody");
        $tablaBultosBody.empty();
        $("#totalBultosCuenta").text(opcArr2);
        if (opcArr2 > 0) {
            for (let i = 0; i < opcArr2; i++) {
                const fila = `<tr>
                <td>${i + 1}</td>
                <td>${itemArr21[i] || 'N/A'}</td>
                <td>${itemArr28[i] || 'N/A'} (${itemArr22[i] || 'N/A'})</td>
                <td>${itemArr24[i] || 'N/A'}</td>
                <td>${itemArr23[i] || 'N/A'}</td>
            </tr>`;
                $tablaBultosBody.append(fila);
            }
        } else {
            $tablaBultosBody.append('<tr><td colspan="5">No hay bultos.</td></tr>');
        }

        // 4. Recolectar y Mostrar Vistos Buenos (VB)
        const $tablaVBBody = $("#nuevoInstructivoEmbarqueBloque #datosVB tbody");
        $tablaVBBody.empty();
        $("#totalVBCuenta").text(opcArr3);
        if (opcArr3 > 0) {
            for (let i = 0; i < opcArr3; i++) {
                const fila = `<tr>
                <td>${itemArr31[i] || 'N/A'}</td>
                <td>${itemArr32[i] || 'N/A'}</td>
                <td>${itemArr34[i] || 'N/A'}</td>
                <td>${itemArr35[i] || 'N/A'}</td>
                <td>${itemArr36[i] || 'N/A'}</td>
            </tr>`;
                $tablaVBBody.append(fila);
            }
        } else {
            $tablaVBBody.append('<tr><td colspan="5">No hay Vistos Buenos.</td></tr>');
        }

        // 5. Recolectar y Mostrar Observaciones por Item
        const $observacionesItemsContenido = $("#nuevoInstructivoEmbarqueBloque #observacionesItemsContenido");
        $observacionesItemsContenido.empty();
        if (opcArr1 > 0) {
            let obsHtml = '<dl>';
            for (let i = 0; i < opcArr1; i++) {
                obsHtml += `<dt>Item ${i + 1} (Variedad: ${itemArr8[i] || 'N/A'}):</dt>`;
                obsHtml += `<dd><strong>Obs1 (${itemObs1[i] || 'N/A'}):</strong> Valor: ${itemVal1[i] || 'N/A'}, Glosa: ${itemGlosa1[i] || 'N/A'}</dd>`;
                obsHtml += `<dd><strong>Obs2 (${itemObs2[i] || 'N/A'}):</strong> Valor: ${itemVal2[i] || 'N/A'}, Glosa: ${itemGlosa2[i] || 'N/A'}</dd>`;
                obsHtml += `<dd><strong>Obs3 (${itemObs3[i] || 'N/A'}):</strong> Valor: ${itemVal3[i] || 'N/A'}, Glosa: ${itemGlosa3[i] || 'N/A'}</dd>`;
                obsHtml += `<dd><strong>Descriptor:</strong> ${itemDescriptor[i] || 'N/A'}</dd>`;
            }
            obsHtml += '</dl>';
            $observacionesItemsContenido.html(obsHtml);
        } else {
            $observacionesItemsContenido.html('<p>No hay observaciones de items.</p>');
        }


        // Opcional: Hacer scroll para ver la plantilla
        $('html, body').animate({
            scrollTop: $("#nuevoInstructivoEmbarqueBloque").offset().top
        }, 500);
    }
</script>

<script>
    $(document).ready(function() {

        // Asociar el botón a la nueva función
        $("#btnImprimirDatosInstructivo").on("click", function() {
            imprimirDatosEnPlantilla();
        });


    });
</script>
<?php require "includes/footer.php"; ?>