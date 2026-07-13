<?php
require "includes/detacceso.php";
require "includes/header.php";

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$array = explode("-", $url);

$aux = $largo - $pos;
$rest = substr($url, $pos + 2, $aux);

$uno =  $array[2];

$maniaux =  $array[3];

$auxNro = "0";

// Inicialización de variables para Create (evitar Undefined Variable)
$opcSelect = 0;
$opcConsig = 0;
$opcCodigoFormaPago = 0;
$opcModVenta = 0;
$opcClausulaVentaTran = 0;
$opcMoneda = 0;

$arrayDestinoTransporte = array(
    "rutcompaniatransportadora" => "",
    "rutemisordocumentotransporte" => "",
    "codigopaisdestino51" => ""
);

?>

<input type="hidden" id="ot" value="<?php echo $array[2]; ?>">
<input type="hidden" id="auxmani" value="<?php echo $array[3]; ?>">
<input type="hidden" id="interno" value="<?php echo $auxNro; ?>">
<input type="hidden" id="dusViaTransporte">

<div id="nuevoInstructivoEmbarqueBloque">
    <main>
        <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-0">
            <div class="container-xxl px-4">
                <div class="page-header-content">
                    <div class="row align-items-center justify-content-between pt-3">
                        <div class="col-auto mb-3">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i data-feather="shopping-bag"></i></div>
                                Crear Instructivo
                            </h1>
                        </div>
                        <div class="col-12 col-xl-auto mb-3">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb bg-transparent small m-0">
                                    <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="ordentrabajo">Panel OTs</a></li>
                                    <li class="breadcrumb-item"><a href="ordentrabajo-update-<?php echo $uno; ?>">OT<?php echo $uno; ?></a></li>
                                    <li class="breadcrumb-item"><a href="instructivoembarque-<?php echo $uno; ?>">Panel Instructivos</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Crear Instructivo</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="container-xxl px-4">

            <nav class="nav nav-borders">
                <a class="nav-link ms-0" id="p1" onclick="toggleNavPanelInstructivo('1')">Identificacion</a>
            </nav>

            <hr class="mt-0 mb-4">

            <!-- Identificacion -->
            <div id="nav1">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row gx-3">
                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="dusExportador">Exportador</label>
                                    <div class="input-group">
                                        <select class="form-select w-50" id="dusExportador" onchange="recDusExportadorNuevo()"></select>
                                        <input type="text" class="form-control" id="RutExportador" disabled>
                                    </div>
                                    <input type="hidden" id="NombreExportador">
                                </div>
                            </div>

                        </div>
                        <div class="row gx-3" id="dsp1" style="display: none;">

                            <!-- Fila 1: Datos Operacionales Básicos -->
                            <div class="col-12 col-sm-6 col-md-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="dusbroker">Broker</label>
                                    <select class="form-select" id="dusbroker"></select>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="NombreExportador">Tipo Especie</label>
                                    <select class="form-select" id="dustipoespecie">
                                        <option value="0">Seleccione</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-sm-4 col-md-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Tipo de Operacion:</label>
                                    <div class="input-group">
                                        <select class="form-select" id="tipooperacion" disabled>
                                            <option value="0">Seleccione</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-4 col-md-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="TipoEnvio">Tipo Envio</label>
                                    <input type="text" class="form-control" id="TipoEnvio" value="AT" disabled>
                                </div>
                            </div>

                            <div class="col-12 col-sm-4 col-md-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Porcentaje</label>
                                    <input type="number" class="form-control" id="porcentaje" value="100" disabled>
                                </div>
                            </div>

                            <!-- Fila 2: Referencias y Destinatario -->
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="Referencia">Referencia Cliente</label>
                                    <input type="text" class="form-control" id="Referencia" value="0">
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="bookingNombre">Booking</label>
                                    <input type="text" class="form-control" id="booking" value="0">
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="dusConsignatario">Consignatario</label>
                                    <select class="form-select" id="dusConsignatario" onchange="recDusConsignatario()">
                                        <?php
                                        require "includes/consignatarios/consignatariosselect.php";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Fila 3: Aduana y Origen -->
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="dusPuerto">Agente</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusAgente" onchange="recDusAgente()"></select>
                                        <input type="text" class="form-control" id="CodigoDespachador" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required" for="CodigoOficinaAduana">Oficina Aduana</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="CodigoOficinaAduana" onclick="recDusOficinaAduana()">
                                            <?php
                                            // $opcAduana = "0";
                                            // require "includes/aduanas/aduanaselect.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control w-25" id="CodigoOficinaAduana2" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Region de Origen</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusRegion" onchange="recDusRegion()">
                                            <?php
                                            require "includes/regiones/regionesselect2.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="RegionOrigen" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Fila 4: Puertos y Rutas -->
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Puerto Embarque</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusPuerto">
                                            <?php
                                            require "includes/puertos/puertosembarqueselect.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="CodigoPuertoEmbarque51" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Puerto Destino</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusPuertoDestino" onchange="actcodPuertoDestino()">
                                            <?php
                                            require "includes/puertos/puertosdestinoselect.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="CodigoPuertoDeDesembarque51" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Pais Destino</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusPaisDestino" onchange="recDusPaisDestino()">
                                            <?php
                                            $paisOpc = $arrayDestinoTransporte["codigopaisdestino51"];
                                            require "includes/paises/paisesselectopc.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="CodigoPaisDestino51" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Fila 5: Nave y Transporte -->
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Nave</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusNave" disabled></select>
                                        <input type="text" class="form-control" id="CodigoNave51" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Compañia Transportadora</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusCompaniaTrans" onchange="recDusCompaniaTrans2()">
                                            <?php
                                            $opcCompania = "0";
                                            require "includes/companiatransportadora/companiatransportadoraotselect.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control w-25" id="RUTCompaniaTransportadora" value="<?php echo $arrayDestinoTransporte["rutcompaniatransportadora"] ?>" disabled>
                                    </div>
                                    <input type="hidden" class="form-control" id="CodigoPaisCompaniaTransportadora51" disabled>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Emisor Documento Transporte</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="EmisorDocumentoTransporte" onchange="recDusEmiCompaniaTrans()">
                                            <?php
                                            $opcCompania = "0";
                                            require "includes/companiatransportadora/companiatransportadoraotselect.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control w-25" id="RUTEmisorDocumentoTransporte" value="<?php echo $arrayDestinoTransporte["rutemisordocumentotransporte"] ?>" disabled>
                                    </div>
                                    <input type="hidden" class="form-control" id="CodigoEmisorDocumentoTransporte" disabled>
                                </div>
                            </div>

                            <!-- Ocultos -->
                            <input type="hidden" class="form-control" id="numerointernodepacho" value="0">
                    </div>
                </div>
                <div class="d-flex justify-content-between">

                    <button class="btn btn-dark" type="button" onclick="grabarCrearInstructivo()">Crear Instructivo</button>

                </div>

            </div>

            <!-- Condiciones -->
            <div id="nav2" style="display: none;">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="row">

                                    <div class="col-12 col-md-3 col-lg-6">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Tipo de Embaque</label>
                                            <div class="input-group mb-2">
                                                <select class="form-select w-75" id="">
                                                    <option value="0">Seleccione</option>
                                                    <option value="1">Contenedor</option>
                                                    <option value="2">Granel</option>
                                                    <option value="3">Palet</option>
                                                    <option value="4">Saco</option>
                                                    <option value="5">Otros</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-6">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 is-required">Tipo de Bultos</label>
                                            <div class="input-group">
                                                <select class="form-select w-75" id="dusBulto">
                                                    <?php
                                                    require "includes/tipobulto/tipobultoselect2.php";
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="row">
                                    <!-- Temperatura -->
                                    <div class="col-12 col-md-6 col-lg-6">
                                        <label class="small mb-1 is-required">Temperatura</label>
                                        <div class="row g-2">
                                            <div class="col-12 col-md-6 col-lg-6">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text" id="basic-addon1">°C</span>
                                                    <input type="number" class="form-control" id="Temperatura" required>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-6">
                                                <div class="input-group">
                                                    <span class="input-group-text" id="basic-addon1">Vent.</span>
                                                    <input type="number" class="form-control" id="Ventilacion" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Parcial -->
                                    <div class="col-12 col-md-6 col-lg-6">
                                        <div class="row">


                                            <div class="col-12">
                                                <label class="small mb-1">Parcial: 1 de N</label>
                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            <!--              <label class="small mb-1">Numero Parcial</label> -->
                                                            <input type="number" class="form-control" id="numeroparcial" value="0">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            <!--        <label class="small mb-1">Total Parcial</label> -->
                                                            <input type="number" class="form-control" id="totalparcial" value="0">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tipo de Carga -->
                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Tipo de Carga</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusTipoCarga" onchange="recDusTipoCarga()">
                                            <?php
                                            require "includes/tipocarga/tipocargaselect2.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="TipoCarga" disabled>
                                    </div>
                                </div>
                            </div>

                            <!-- Codigo FormaPago -->
                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Forma de Pago</label>
                                    <select class="form-select" id="CodigoFormaPago" onchange="recDusCompaniaTrans()">
                                        <?php
                                        require "includes/formapagoselect.php";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Modalidad Venta -->
                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Modalidad de Venta</label>
                                    <select class="form-select" id="ModalidadVenta" onchange="recDusCompaniaTrans()">
                                        <?php
                                        require "includes/modalidadventa/modalidadventaselect.php";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Via Transporte</label>
                                    <input type="text" class="form-control" disabled>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Clausula Venta</label>
                                    <select class="form-select" id="ClausulaVentaTransaccion51" onchange="recDusCompaniaTrans()">
                                        <?php
                                        require "includes/clausulasventa/clausulasventaselect.php";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Moneda -->
                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Moneda</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusMoneda" onchange="recDusMoneda()">
                                            <?php
                                            require "includes/monedas/monedasselect.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="CodigoMoneda51" required disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Fecha de Pago</label>
                                    <input type="number" class="form-control" id="FechaPago" required>
                                </div>
                            </div>



                            <!-- Region Origen -->
                            <div class="col-12 col-md-4 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Region de Origen</label>
                                    <div class="input-group">
                                        <select class="form-select w-75" id="dusRegion" onchange="recDusRegion()">
                                            <?php
                                            require "includes/regiones/regionesselect2.php";
                                            ?>
                                        </select>
                                        <input type="text" class="form-control" id="RegionOrigen" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12">
                                <div class="form-group mb-3">
                                    <label class="small mb-1" for="">Observacion Aduanera</label>
                                    <textarea id="" class="form-control" rows="5" cols="50"></textarea>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
</div>
<script>
    window.addEventListener("load", function() {
        cargaDetInstructivoNuevo();
    });
</script>
<?php require "includes/footer.php"; ?>