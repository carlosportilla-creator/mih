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

// Verificar si $arrayEncabezado está definido y tiene la clave numerointernodedespacho
if (isset($arrayEncabezado) && !empty($arrayEncabezado["numerointernodedespacho"])) {
    // Ya existe el número interno de despacho
    $auxNro = $arrayEncabezado["numerointernodedespacho"];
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
        $auxNro = null;  // Definir una variable nula o manejar el error como desees
    }
}
?>

<script>
    // Deshabilitar todos los elementos interactivos al cargar
    window.addEventListener('load', function() {
        // Deshabilitar todos los inputs
        const inputs = document.querySelectorAll('input:not([type="hidden"])');
        inputs.forEach(input => input.disabled = true);

        // Deshabilitar todos los selects
        const selects = document.querySelectorAll('select');
        selects.forEach(select => select.disabled = true);

        // Deshabilitar todos los textareas
        const textareas = document.querySelectorAll('textarea');
        textareas.forEach(textarea => textarea.disabled = true);

        // Deshabilitar todos los botones excepto algunos específicos
        const buttons = document.querySelectorAll('button:not(.btn-close):not([data-bs-dismiss])');
        buttons.forEach(button => {
            if (!button.classList.contains('toggle-btn') &&
                !button.getAttribute('data-bs-toggle') &&
                !button.getAttribute('data-bs-dismiss')) {
                button.disabled = true;
            }
        });

        // Remover eventos onclick de elementos
        const elementsWithOnclick = document.querySelectorAll('[onclick]');
        elementsWithOnclick.forEach(element => {
            if (!element.classList.contains('btn-close') &&
                !element.getAttribute('data-bs-dismiss')) {
                element.removeAttribute('onclick');
                element.style.pointerEvents = 'none';
            }
        });

        // Cargar datos si existe la función
        if (typeof cargaProveedoresRead === 'function') {
            cargaProveedoresRead();
        }
    });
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
                            <div class="page-header-icon"> <i data-feather="eye"></i></div>
                            Ver Instructivo: <?php echo $uno; ?> | DUS: <?php echo $arrayencabezado["aduanadespacho"] . "-" . $arrayencabezado["aduanadv"]; ?> | Despacho: <?php echo $arrayencabezado["numerointernodedespacho"]; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="ordentrabajo">Panel OTs</a></li>
                                <li class="breadcrumb-item"><a href="instructivoembarque-<?php echo $auxot; ?>">OT: <?php echo $auxot; ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Ver Instructivo: <?php echo $uno; ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
    </header>

    <main>
        <div class="container-xxl px-4 mt-4">
            <div class="alert alert-info mb-4" role="alert">
                <i data-feather="info" class="me-2"></i>
                <strong>Vista de Solo Lectura:</strong> Esta es una vista de consulta. No se pueden realizar modificaciones.
            </div>

            <nav class="nav nav-borders">
                <a class="nav-link ms-0" id="p1" onclick="toggleNavPanelInstructivo('1')">Identificacion</a>
                <a class="nav-link" id="p2" onclick="toggleNavPanelInstructivo('2')">Destino & Transporte</a>
                <a class="nav-link" id="p3" onclick="toggleNavPanelInstructivo('3')">Vistos Buenos</a>
                <a class="nav-link" id="p4" onclick="toggleNavPanelInstructivo('4')">Financieros</a>
                <a class="nav-link" id="p5" onclick="toggleNavPanelInstructivo('5')">Mercaderia</a>
                <a class="nav-link" id="p6" onclick="toggleNavPanelInstructivo('6')">Bultos</a>
                <a class="nav-link" id="p7" onclick="toggleNavPanelInstructivo('7')">Totales</a>
                <a class="nav-link" id="p8" onclick="toggleNavPanelInstructivo('8')" style="display: none;">Documentos</a>
                <a class="nav-link" id="p9" onclick="toggleNavPanelInstructivo('9')">Observaciones</a>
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
                            <input type="hidden" class="form-control" id="NombreConsignatario" value="<?php echo $arrayconsignatario["nombreconsignatario"] ?>">

                            <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                <div class="row gx-3">
                                    <div class="col-12 col-md-2 col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Tipo de Operacion:</label>
                                            <div class="input-group mb-2">
                                                <select class="form-select" id="tipooperacion" disabled></select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-12 col-md-2 col-xl-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="NombreExportador">Broker</label>
                                            <select class="form-select" id="dusbroker" disabled></select>
                                        </div>
                                    </div>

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
                                                <select class="form-select w-75" id="dusAgente" disabled>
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
                                            <label class="small mb-1">Oficina Aduana</label>
                                            <select class="form-select" id="CodigoOficinaAduana" disabled>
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
                                            <input type="number" class="form-control" id="porcentaje" value="100" disabled>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-6 col-md-2 col-xl-4">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required" for="Referencia">Referencia Cliente</label>
                                            <input type="text" class="form-control" id="Referencia" value="<?php echo $arrayexportador["referencia"] ?>" disabled>
                                        </div>
                                    </div>

                                    <input type="hidden" class="form-control" id="CodigoTipoDocumentoIdentificacion" value="<?php echo $arrayexportador["codigotipodocumentoidentificacion"] ?>" disabled>

                                    <div class="col-12 col-md-8 col-lg-6">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="dusConsignatario">Consignatario</label>
                                            <div class="input-group">
                                                <select class="form-select w-75" id="dusConsignatario" disabled>
                                                    <?php
                                                    $opcConsig = $arrayconsignatario["nombreconsignatario"];
                                                    require "includes/consignatarios/consignatariosselect.php";
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-12 col-md-3 col-xl-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="bookingNombre">Booking</label>
                                            <input type="text" class="form-control" id="booking" value="<?php echo $arrayexportador["booking"] ?>" disabled>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-12 col-md-2 col-xl-3">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1" for="sps">SPS</label>
                                            <input type="text" class="form-control" id="sps" value="<?php echo $arrayencabezado["sps"]; ?>" disabled>
                                        </div>
                                    </div>
                                </div>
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
                                        <select class="form-select w-75" id="dusViaTransporte" disabled>
                                            <option value="0">Seleccione..</option>
                                            <option value="1" <?php if ($arregloot[0]["tipoviaje"] == "1") echo "selected"; ?>>MARÍTIMA, FLUVIAL Y LACUSTRE</option>
                                            <option value="4" <?php if ($arregloot[0]["tipoviaje"] == "4") echo "selected"; ?>>AÉREO</option>
                                            <option value="5" <?php if ($arregloot[0]["tipoviaje"] == "5") echo "selected"; ?>>POSTAL</option>
                                            <option value="6" <?php if ($arregloot[0]["tipoviaje"] == "6") echo "selected"; ?>>FERROVIARIO</option>
                                            <option value="7" <?php if ($arregloot[0]["tipoviaje"] == "7") echo "selected"; ?>>CARRETERO / TERRESTRE</option>
                                            <option value="8" <?php if ($arregloot[0]["tipoviaje"] == "8") echo "selected"; ?>>OLEODUCTOS, GASODUCTOS</option>
                                            <option value="9" <?php if ($arregloot[0]["tipoviaje"] == "9") echo "selected"; ?>>TENDIDO ELÉCTRICO (Aéreo, Subterráneo)</option>
                                            <option value="10" <?php if ($arregloot[0]["tipoviaje"] == "10") echo "selected"; ?>>OTRA</option>
                                            <option value="11" <?php if ($arregloot[0]["tipoviaje"] == "11") echo "selected"; ?>>COURIER/AEREO</option>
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
                                        <select class="form-select w-75" id="dusTipoCarga" disabled>
                                            <?php
                                            $opcSelect = $arrayDestinoTransporte["tipocarga"];
                                            require "includes/tipocarga/tipocargaselect2.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="TipoCarga" value="<?php echo $opcSelect; ?>" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Antecedentes Financieros -->
            <div id="nav4" style="display: none;">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Moneda</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusMoneda" disabled>
                                            <?php
                                            $opcMoneda = $arrayantecedentes["codigomoneda51"];
                                            require "includes/monedas/monedasselect.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="CodigoMoneda51" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inicio Totales -->
            <div id="nav7" style="display: none;">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-3">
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
                                                    <input type="number" id="pesototal" class="form-control" value="<?php echo number_format((float)$arraytotales["pesototaldeclaracion"], 2, '.', ''); ?>" step="0.01" disabled>
                                                </div>
                                            </div>
                                            <div class="col-6 col-sm-4 col-md-4 col-xl-3">
                                                <div class="form-group mb-3">
                                                    <label class="small mb-1">Valor Fob Total</label>
                                                    <input type="number" id="valorfobtotal" class="form-control" value="<?php echo number_format((float)$arraytotales["valorfobtotal"], 2, '.', ''); ?>" step="0.01" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-12 col-lg-12">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Observaciones Generales</label>
                                    <textarea class="form-control input-lg" id="obsgenerales" name="obsgenerales" rows="5" cols="50" disabled><?php echo $arraytotales["obsgenerales"] ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="nav9">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row" id="dspMensajes"></div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="comentarios">Comentarios y Observaciones</label>
                                    <textarea class="form-control" rows="10" id="comentarios" disabled></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botones de navegación y acciones de solo lectura -->
            <div class="d-flex justify-content-between">
                <div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
                    <div class="btn-group me-2" role="group" aria-label="Navigation">
                        <a href="instructivoembarque-<?php echo $auxot; ?>" class="btn btn-secondary">
                            <i data-feather="arrow-left" class="me-1"></i>Volver a Lista
                        </a>
                    </div>
                    <div class="btn-group me-2" role="group" aria-label="Actions">
                        <a href="instructivoembarque-update-<?php echo $auxIntructivo; ?>-<?php echo $maniaux; ?>" class="btn btn-primary">
                            <i data-feather="edit" class="me-1"></i>Editar
                        </a>
                    </div>
                    <div class="btn-group" role="group" aria-label="Export">
                        <button id="btnGenerarXMLRead" class="btn btn-info" type="button" onclick="generarXML()" disabled>
                            <i data-feather="download" class="me-1"></i>Generar XML
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<?php require "includes/footer.php"; ?>

<script>
    // Función para cargar el archivo en modo lectura
    window.addEventListener('load', function() {
        // Cargar datos del instructivo en modo solo lectura
        if (typeof cargaInstructivoRead === 'function') {
            cargaInstructivoRead();
        }

        // Inicializar feather icons
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    });
</script>