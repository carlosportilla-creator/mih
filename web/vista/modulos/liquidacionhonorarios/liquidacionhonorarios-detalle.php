<?php
require "includes/detacceso.php";
require "includes/header.php";
require "includes/fecha_espanol.php";

$uno = "";

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;
?>

<main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon">
                                <i data-feather="briefcase"></i>
                            </div>
                            Panel Honorarios
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">
                        <!--a class="btn btn-sm btn-light text-primary" onclick="btnprocesarliquidacion()"><i data-feather="plus" class="me-1"></i>Procesar Liquidacion </a-->
                    </div>
                </div>
                <nav class="mt-3 rounded" aria-label="breadcrumb">
                    <ol class="breadcrumb px-3 py-2 rounded mb-0">
                        <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="ordentrabajo">Panel OTs</a></li>
                        <li class="breadcrumb-item"><a id="bc_ot_enlace" href="ordentrabajo-update-<?php echo $uno; ?>">OT: <span id="bc_ot_texto"><?php echo $uno; ?></span></a></li>
                        <li class="breadcrumb-item"><a href="liquidacionhonorarios">Panel Honorarios</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detalle Honorarios <?php echo $indice; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-n10">
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <span>Tables Detalle Honorarios: <span id="dspcliente"><?php echo isset($cliente) ? $cliente : ""; ?></span></span>
                    <div class="text-dark small" id="dspinfo"></div>
                </div>
            </div>

            <input type="hidden" id="indice" value="<?php echo $indice; ?>">
            <input type="hidden" id="indice_ot" value="">
            <div class="card-body">
                <div class="table-responsive" id="tablaDetalleHonorariosCon">
                    <table class="table table-bordered small text-truncate" style="width: 100%" id="tablaDetalleHonorarios">
                        <thead>
                            <tr>
                                <th scope="col" class="no-sort" style="width: 5px;">
                                    <center><input type="checkbox" id="checkAllHonorarios" onchange="toggleSelectAllHonorarios(this)"></center>
                                </th>
                                <th scope="col" style="width: 10px;">ID</th>
                                <th scope="col" style="width: 30px;">DUS</th>
                                <th scope="col" style="width: 30px;">GUIA</th>
                                <th scope="col" style="width: 30px;">BROKER</th>
                                <th scope="col" style="width: 30px;">TIPO</th>
                                <th scope="col"><span data-bs-toggle="tooltip" data-bs-placement="top" title="Puerto Embarque"> Puerto </span> </th>
                                <th scope="col" style="width: 50px;">Referencia</th>
                                <th scope="col" style="width: 100px;">Especie</th>
                                <th scope="col" style="width: 10px;">Tarifa</th>
                                <th scope="col" style="width: 10px;">Cajas</th>
                                <th scope="col" style="width: 10px;">Pallets</th>
                                <th scope="col" style="width: 10px;">Agente</th>
                                <th scope="col" style="width: 10px;"><span data-bs-toggle="tooltip" data-bs-placement="top" title="Honorarios"> H.O. </span></th>
                                <th scope="col" style="width: 10px;">detalle</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <!-- div class="table-responsive">
                    <table class="table table-bordered small text-truncate" style="width: 100%" id="tablaDetalleHonorarios2">
                        <thead>
                            <tr>
                                <th scope="col" class="no-sort" style="width: 10px;">#</th>
                                <th scope="col" style="width: 30px;">CONTENEDOR</th>
                                <th scope="col" style="width: 50px;">Tarifa</th>
                                <th scope="col" style="width: 50px;">Cajas</th>
                                <th scope="col" style="width: 50px;">Pallets</th>
                                <th scope="col" style="width: 50px;">Agente</th>
                                <th scope="col" style="width: 50px;">Honorarios</th>

                                <th scope="col" class="no-sort" style="width: 10px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div --> 

            </div>
            <footer class="card-footer d-flex justify-content-end">
                <button class="btn btn-success" type="button" onclick="liquidarhonorarios()">Procesar Honorarios</button>
            </footer>
        </div>
    </div>
</main>



<div class="modal fade" id="liquidarModal" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <header class="modal-header">
                <h5 class="modal-title" id="observacionModalLabel">PROCESAR</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </header>
            <div class="modal-body">
                <div class="row">

                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">FACTURA</label>
                            <input type="text" class="form-control" id="dspfactura">
                        </div>
                    </div>
                    <div class="col-6 col-sm-12 col-md-4 col-xl-4">
                        <div class="form-group mb-3">
                            <label class="small mb-1">DOLAR</label>
                            <input type="text" class="form-control" id="dspdolar">
                        </div>
                    </div>



                </div>
            </div>
            <footer class="modal-footer d-block">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-dark" type="button" onclick="procesarhonorarios()">GRABAR</button>
                </div>
            </footer>
        </div>
    </div>
</div>

<!-- Observaciones Modal -->
<div class="modal fade" id="detalleModal" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <header class="modal-header">
                <h5 class="modal-title" id="observacionModalLabel">DETALLE DE SERVICIOS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </header>
            <div class="modal-body">
                <div class="row">

                    <div class="col-6">
                        <div class="form-group mb-3">
                            <label class="small mb-1">DUS</label>
                            <input type="text" class="form-control" id="dspdus" disabled>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group mb-3">
                            <label class="small mb-1">CONTENEDOR</label>
                            <input type="text" class="form-control" id="dspcontenedor" disabled>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="modal-footer d-block">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button class="btn btn-dark" type="button" onclick="">OK</button>
                </div>
            </footer>
        </div>
    </div>
</div>

<!-- Detalle Contenedor Modal -->
<div class="modal fade" id="detalleModalContainer" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="observacionModalLabel">DETALLE CONTAINER</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">

                    <div class="table-responsive">
                        <table class="table table-bordered small text-truncate" style="width: 100%">
                            <thead>
                                <tr>
                                    <th scope="col" style="width: 10px;">ID</th>
                                    <th scope="col" style="width: 30px;">DUS</th>
                                    <th scope="col" style="width: 30px;">GUIA</th>
                                    <th scope="col" style="width: 30px;">BROKER</th>
                                    <th scope="col" style="width: 30px;">TIPO</th>
                                    <th scope="col">Puerto Embarque</th>
                                    <th scope="col" style="width: 50px;">Referencia</th>
                                    <th scope="col">Especie</th>
                                    <th scope="col" style="width: 50px;">Tarifa</th>
                                    <th scope="col" style="width: 50px;">Cajas</th>
                                    <th scope="col" style="width: 50px;">Pallets</th>
                                    <th scope="col" style="width: 50px;">Agente</th>
                                    <th scope="col" style="width: 50px;">Honorarios</th>
                                </tr>
                            </thead>

                            <tbody id="tablaDetalleContainer">

                            </tbody>
                        </table>
                    </div>



                </div>
            </div>
            <footer class="modal-footer d-block">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <!--button class="btn btn-dark" type="button" onclick="">IMPRIMIR</button -->
                </div>
            </footer>
        </div>
    </div>
</div>

<script>
    window.addEventListener("load", function() {
        btnprocesarhonorarios();
    });
</script>

<?php require "includes/footer.php"; ?>