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
                            <i data-feather="anchor"></i>
                        </div>
                        Reporte de Contenedores Zarpados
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
                            <button type="button" class="btn btn-yellow btn-sm text-black" onclick="ReporteZarpadosModule.cargarDatos()">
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

        <!-- Cards Estadisticas (KPIs) -->
        <div class="row">
            <!-- Total Zarpes -->
            <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-3 mb-4">
                <div class="card bg-primary text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Total Zarpes</div>
                                <div class="d-flex align-items-end">
                                    <div class="text-lg fw-bold" id="kpiTotalZarpes">0</div>
                                    <div class="small text-white-50 ms-2 mb-1">Viajes</div>
                                </div>
                            </div>
                            <i data-feather="anchor" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Detalle</a>
                        <div class="text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>

            <!-- % Legalización -->
            <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-3 mb-4">
                <div class="card bg-success text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">% Legalización</div>
                                <div class="d-flex align-items-end">
                                    <div class="text-lg fw-bold" id="kpiPorcentajeLeg">0%</div>
                                    <div class="small text-white-50 ms-2 mb-1">OK</div>
                                </div>
                            </div>
                            <i data-feather="file-text" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Detalle</a>
                        <div class="text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>

            <!-- Eficiencia -->
            <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-3 mb-4">
                <div class="card bg-danger text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Eficiencia (Promedio)</div>
                                <div class="d-flex align-items-end">
                                    <div class="text-lg fw-bold" id="kpiPromedioDias">0</div>
                                    <div class="small text-white-50 ms-2 mb-1">Días</div>
                                </div>
                            </div>
                            <i data-feather="clock" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Detalle</a>
                        <div class="text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>

            <!-- Top Exportador -->
            <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-3 mb-4">
                <div class="card bg-warning text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Top Exportador</div>
                                <div class="d-flex align-items-end">
                                    <div class="text-lg fw-bold" id="kpiTopExportador">--</div>
                                </div>
                            </div>
                            <i data-feather="award" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Detalle</a>
                        <div class="text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel de filtros -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-12 col-md-6">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i data-feather="search"></i></span>
                            <input type="text" class="form-control" id="busquedaGlobal" placeholder="Buscar en todas las columnas...">
                            <button class="btn btn-outline-secondary" type="button" onclick="ReporteZarpadosModule.limpiarBusquedaGlobal()">
                                <i data-feather="x"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mt-3 mt-md-0">
                        <div class="alert alert-info alert-sm mb-0 py-2" role="alert">
                            <i data-feather="info" class="me-1" style="width: 14px; height: 14px;"></i>
                            <strong>Registros:</strong>
                            <span id="registrosFiltrados">0</span> de <span id="registrosTotales">0</span> visibles
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla principal -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span>Resultados del Reporte</span>
                    <div>
                        <span class="badge bg-primary ms-2">Total de Registros: <span id="registrosTotales">0</span></span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaReporteZarpados">
                        <thead>
                            <tr>
                                <th scope="col">Exportador</th>
                                <th scope="col" style="width: 30px;">DUS</th>
                                <th scope="col" style="width: 30px;">Despacho</th>
                                <th scope="col" style="width: 30px;">Contenedor</th>
                                <th scope="col" style="width: 30px;">Fecha Zarpe</th>
                                <th scope="col" style="width: 30px;">Estado</th>
                                <th scope="col" style="width: 30px;">Fecha Leg.</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Importante: Ajustar la ruta al JS correcto -->
<script src="vista/reportes/reportezarpados/reportezarpados.js?v=<?php echo time(); ?>"></script>
<?php require "includes/footer.php"; ?>