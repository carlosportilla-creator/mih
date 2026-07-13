<?php
require "includes/detacceso.php";
require "includes/header.php";
require "includes/fecha_espanol.php";
?>

<header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
    <div class="container-xxl px-4">
        <div class="page-header-content pt-4 pb-2">
            <div class="row align-items-center justify-content-between">
                <div class="col-xl-8 mt-4">
                    <h1 class="page-header-title">
                        <div class="page-header-icon">
                            <i data-feather="shield"></i>
                        </div>
                        Informe de Variación de Valor (IVV)
                    </h1>
                    <div class="page-header-subtitle">
                        <div class="small mt-1">
                            <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 mt-4 text-end">
                    <div class="row gx-2 justify-content-end">
                        <div class="col-auto">
                            <input type="date" class="form-control form-control-sm" id="fechaInicio" placeholder="Fecha Inicio">
                        </div>
                        <div class="col-auto text-white mt-1">al</div>
                        <div class="col-auto">
                            <input type="date" class="form-control form-control-sm" id="fechaFin" placeholder="Fecha Fin">
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-yellow btn-sm text-black" onclick="ReporteIVVModule.cargarDatos()">
                                <i data-feather="refresh-cw"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<main>
    <div class="container-xxl px-4 mt-n10">
        <!-- Tabla principal -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <span>Resultados del Informe</span>
                    <div class="text-dark small text-uppercase">
                        <span>Manifiesto: <b id="nromanifiesto">---</b></span> |
                        <span>Cliente: <span id="cliente" class="fw-bold"></span></span> | <span>Registros: <span id="registrosFiltrados">0</span> / <span id="registrosTotales">0</span></span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaReporteIVV">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 10px;">OT</th>
                                <th scope="col">NAVE</th>
                                <th scope="col" style="width: 10px;">REF. CLIENTE</th>
                                <th scope="col" style="width: 10px;">DUS</th>
                                <th scope="col">RECIBIDOR</th>
                                <th scope="col" style="width: 10px;">FEC. LEGAL</th>
                                <th scope="col" style="width: 10px;">TOTAL FOB</th>
                                <th scope="col" style="width: 10px;">VENTA</th>
                                <th scope="col" style="width: 10px;">TIPO CAMBIO</th>
                                <th scope="col" style="width: 10px;" class="text-center">DIAS RESTANTES</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require "includes/footer.php"; ?>