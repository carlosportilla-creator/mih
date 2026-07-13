<?php
require 'includes/detacceso.php';
require 'includes/header.php';

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$uno =  $rest;
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . "/ordentrabajo/" . $uno,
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
$el_arreglo = json_decode($response, true);

//var_dump($el_arreglo);

?>
<style>
    /* Prevent clicks on all buttons inside the dynamic tables (like 'Agregar', 'Eliminar') */
    #puertosEmbarquesIngresados button,
    #puertosDestinoIngresados button,
    #companiasIngresados button,
    .btn-blue,
    .btn-success,
    .btn-danger {
        pointer-events: none;
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>
<section id="inicioOrdenTrabajo">
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"> <i data-feather="briefcase"></i></div>
                            Ver Orden de Trabajo: <?php echo $uno; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="ordentrabajo">Panel Ordenes de Trabajo</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Ver Orden de Trabajo: <?php echo $uno; ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="container-xxl px-4 mt-4">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row gx-3">
                        <div class="col-12">
                            <!-- Card -->
                            <div class="card shadow-none mb-3">
                                <div class="card-body">
                                    <div class="row gx-3">

                                        <!-- Tipo de Operacion -->
                                        <div class="col-12 col-sm-6 col-md-3 col-xl-2">
                                            <div class="form-group mb-3">
                                                <label class="small mb-1 is-required">Tipo Operacion</label>
                                                <select class="form-select" id="nuevoTipooperacion" disabled>
                                                    <option value="0" <?php if ($el_arreglo[0]["tipo"] == "0") {
                                                                            echo "selected";
                                                                        } ?>>Seleccione Tipo de Operacion</option>
                                                    <option value="1" <?php if ($el_arreglo[0]["tipo"] == "1") {
                                                                            echo "selected";
                                                                        } ?>>Importación</option>
                                                    <option value="2" <?php if ($el_arreglo[0]["tipo"] == "2") {
                                                                            echo "selected";
                                                                        } ?>>Exportación</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Operador de Nave -->
                                        <div class="col-12 col-sm-6 col-md-3 col-xl-2">
                                            <div class="form-group mb-3">
                                                <label class="small mb-1">Operador Nave
                                                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Solo por Valpariso">
                                                        <i data-feather="alert-circle" class="text-muted small"></i>
                                                    </span>
                                                </label>
                                                <select class="form-select" id="operador">
                                                    <option value="0">Seleccione Operador</option>
                                                    <option value="1" <?php if ($el_arreglo[0]["operador"] == "1") {
                                                                            echo "selected";
                                                                        } ?>>TPS</option>
                                                    <option value="2" <?php if ($el_arreglo[0]["operador"] == "2") {
                                                                            echo "selected";
                                                                        } ?>>TCVAL</option>
                                                    <option value="3" <?php if ($el_arreglo[0]["operador"] == "3") {
                                                                            echo "selected";
                                                                        } ?>>Sin Informacion</option>
                                                </select>
                                                <small class="invalid-feedback">Error en este Campo</small>
                                            </div>
                                        </div>

                                        <!-- Via Transporte (Tipo de Viaje -->
                                        <div class="col-12 col-sm-6 col-md-6 col-xl-4">
                                            <div class="form-group mb-3">
                                                <label class="small mb-1 is-required">Via Transporte
                                                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Tipo de Viaje">
                                                        <i data-feather="alert-circle" class="text-muted small"></i>
                                                    </span>
                                                </label>
                                                <select class="form-select" id="tipoviaje">
                                                    <option value="0">Seleccione Tipo de Viaje</option>
                                                    <?php require "includes/viatransporte/viatransporteselect.php"; ?>
                                                </select>
                                                <small class="invalid-feedback">Error en este Campo</small>
                                            </div>
                                        </div>

                                        <!-- Nave -->
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4">
                                            <div class="form-group mb-3">
                                                <label class="small mb-1 is-required" for="nave">Nave</label>
                                                <select id="nave" class="form-select">
                                                    <option value="0">Seleccione Nave</option>
                                                    <?php $auxopcion = $el_arreglo[0]["nave"];
                                                    require "includes/naves/navesselect.php";
                                                    ?>
                                                </select>

                                                <small class="invalid-feedback">Error en este Campo</small>
                                                <input type="hidden" class="input-group-text" id="codigoNave">
                                                <!--span class="btn btn-outline-secondary" onclick="obtCodigoNave()"><i class="fa-solid fa-check "></i></span-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Card End -->
                        </div>

                        <!-- Puerto Embarque -->
                        <div class="col-12">
                            <div class="card shadow-none mb-3">
                                <div class="card-header text-uppercase text-sm d-flex justify-content-between align-items-center">
                                    <div>Puertos de Embarque <span class="is-required"></span></div>
                                    <button class="btn btn-blue btn-sm" onclick="agregarFilaPuertoEmbarque()"><i class="fa-solid fa-plus me-1"></i> Agregar Puerto de Embarque</button>
                                </div>
                                <div class="card-body">
                                    <select id="templatePuertoEmbarque" style="display:none;">
                                        <option value="0">Seleccione Puerto</option>
                                        <?php require "includes/puertos/puertoschileselect.php"; ?>
                                    </select>
                                    <!-- Salida en table -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped small text-truncate mb-0" style="width: 100%" id="tablaPuertoEmbarque">
                                            <thead class="bg-dark text-white">
                                                <tr>
                                                    <th scope="col">Puerto</th>
                                                    <th scope="col" style="width: 250px;">Manifiesto</th>
                                                    <th scope="col" style="width: 150px;">Fecha ETD</th>
                                                    <th scope="col" style="width: 150px;">Hora ETD</th>
                                                    <th scope="col" style="width: 50px;" class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="puertosEmbarquesIngresados">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Puerto Destino -->
                        <div class="col-12">
                            <div class="card shadow-none mb-3">
                                <div class="card-header text-uppercase text-sm d-flex justify-content-between align-items-center">
                                    <div>Puertos de Destino <span class="is-required"></span></div>
                                    <button class="btn btn-blue btn-sm" onclick="agregarFilaPuertoDestino()"><i class="fa-solid fa-plus me-1"></i> Agregar Puerto de Destino</button>
                                </div>
                                <div class="card-body">
                                    <select id="templatePuertoDestino" style="display:none;">
                                        <option value="0">Seleccione Puerto</option>
                                        <?php require "includes/puertos/puertosselect.php"; ?>
                                    </select>

                                    <!-- Salida en table -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped small text-truncate mb-0" style="width: 100%" id="tablaPuertoDestino">
                                            <thead class="bg-dark text-white">
                                                <tr>
                                                    <th scope="col">Puerto</th>
                                                    <th scope="col" style="width: 150px;">Fecha ETA</th>
                                                    <th scope="col" style="width: 150px;">Hora ETA</th>
                                                    <th scope="col" style="width: 50px;" class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="puertosDestinoIngresados"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Compañia Transportadora -->
                        <div class="col-12">
                            <div class="card shadow-none mb-3">
                                <div class="card-header text-uppercase text-sm d-flex justify-content-between align-items-center">
                                    <div>Compañias Transportadoras <span class="is-required"></span></div>
                                    <button class="btn btn-blue btn-sm" onclick="OrdenTrabajoModule.agregarFilaCompania()"><i class="fa-solid fa-plus me-1"></i> Agregar Compañía</button>
                                </div>
                                <div class="card-body">
                                    <select id="templateCompania" style="display:none;">
                                        <option value="0">Seleccione Compañia Transportadora</option>
                                        <?php require "includes/companiatransportadora/companiatransportadorselect.php"; ?>
                                    </select>

                                    <!-- Salida en table -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped small text-truncate mb-0" style="width: 100%">
                                            <thead class="bg-dark text-white">
                                                <tr>
                                                    <th scope="col">Nombre Compañia Transportadora</th>
                                                    <th scope="col" style="width: 150px;">RUT</th>
                                                    <th scope="col" style="width: 50px;">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="companiasIngresados"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Observaciones -->
                        <div class="col-12">
                            <div class="card shadow-none mb-3">
                                <div class="card-header text-uppercase text-sm">Observaciones</div>
                                <div class="card-body">
                                    <span class="text-muted mb-3">Lorem ipsum dolor sit, amet consectetur adipisicing elit.</span>
                                    <div class="form-group">
                                        <textarea class="form-control input-lg" id="obs" name="obs" rows="7" cols="60"><?php echo $el_arreglo[0]["obs"]; ?></textarea>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <footer class="card-footer d-flex justify-content-between">
                    <div class="d-flex gap-2">
                        <a class="btn btn-outline-dark" href="ordentrabajo">Return Back</a>
                        <button class="btn btn-danger pe-none" type="button" disabled>
                            <i data-feather="trash-2" class="me-1"></i>Eliminar OT
                        </button>
                    </div>
                    <div class="d-flex gap-2">
                        <?php if (isset($auxDspActualizar) && $auxDspActualizar == 1) { ?>
                            <a href="ordentrabajo-update-<?php echo $uno; ?>" class="btn btn-blue" type="button">Editar Orden de Trabajo</a>
                        <?php } else { ?>
                            <a href="ordentrabajo-update-<?php echo $uno; ?>" class="btn btn-blue pe-none" type="button" disabled>Editar Orden de Trabajo</a>
                        <?php } ?>
                    </div>
                </footer>
            </div>
        </div>
    </main>


</section>






<script>
    window.addEventListener('load', function() {
        // Disabling all inputs, selects, and textareas for Read Mode
        $("input, select, textarea").prop("disabled", true);
        $("button:not(.btn-outline-dark)").prop("disabled", true).addClass("pe-none");
    });
</script>
<input type="hidden" id="modId" value="<?php echo $uno; ?>">

<script>
    window.addEventListener('load', function() {
        cargaOTUpdate();
    });
</script>
<?php require "includes/footer.php"; ?>