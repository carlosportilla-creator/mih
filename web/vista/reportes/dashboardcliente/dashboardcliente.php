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
                            <i data-feather="activity"></i>
                        </div>
                        Dashboard de Seguimiento - Cliente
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
                            <div class="dropdown">
                                <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownReportes" data-bs-toggle="dropdown" aria-expanded="false" disabled>
                                    <i data-feather="bar-chart-2" class="me-1"></i> Reportes
                                </button>
                                <ul class="dropdown-menu shadow" aria-labelledby="dropdownReportes">
                                    <li><h6 class="dropdown-header">Reportes Globales</h6></li>
                                    <li><a class="dropdown-item" href="#" id="globalLinkRAE"><i data-feather="file-text" class="me-2 text-dark"></i> Ratificación de Embarque (RAE)</a></li>
                                    <li><a class="dropdown-item" href="#" id="globalLinkIVV"><i data-feather="shield" class="me-2 text-danger"></i> Ingreso de Valores de Venta (IVV)</a></li>
                                    <li><a class="dropdown-item" href="#" id="globalLinkGastos"><i data-feather="dollar-sign" class="me-2 text-info"></i> Control de Gastos</a></li>
                                    <li><a class="dropdown-item" href="#" id="globalLinkDoc"><i data-feather="folder" class="me-2 text-primary"></i> Control Documental</a></li>
                                    <li><a class="dropdown-item" href="#" id="globalLinkDUS"><i data-feather="clipboard" class="me-2 text-success"></i> Reporte DUS</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-auto">
                            <input type="date" class="form-control form-control-sm" id="fechaInicio" placeholder="Fecha Inicio">
                        </div>
                        <div class="col-auto text-white mt-1">al</div>
                        <div class="col-auto">
                            <input type="date" class="form-control form-control-sm" id="fechaFin" placeholder="Fecha Fin">
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-yellow btn-sm text-black" onclick="DashboardCliente.cargarDatos()">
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

        <!-- Tabla de Operaciones -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3 border-bottom-0">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-primary fw-bold text-uppercase small">Estado de Embarques</span>
                    <button class="btn btn-outline-primary btn-sm" onclick="DashboardCliente.exportar()">
                        <i data-feather="download" class="me-1"></i> Excel
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" id="tablaDashboardCliente" style="width: 100%">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 10px;">OT</th>
                                <th scope="col">Cliente</th>
                                <th scope="col" style="width: 10px;">Nombre de Nave</th>
                                <th scope="col" style="width: 10px;">Puerto de Embarque</th>
                                <th scope="col" style="width: 10px;">Fecha ETD (Zarpe)</th>
                                <th scope="col" class="text-center" style="width: 50px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Datos cargados vía AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Mando Operativo -->
    <div class="modal fade" id="modalOperaciones" tabindex="-1" aria-labelledby="modalOperacionesLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalOperacionesLabel">
                        <i data-feather="terminal" class="me-2"></i> Mando Operativo - OT <span id="modalOTLabel" class="fw-bold"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-light">
                    <div class="row g-4">
                        <!-- Columna DOCUMENTAL -->
                        <div class="col-md-12">
                            <h6 class="text-primary text-uppercase fw-bold small mb-3">
                                <i data-feather="folder" class="me-1"></i> Documental (Global del Cliente)
                            </h6>
                            <div class="d-flex flex-column gap-2">
                                <a href="#" id="linkControlDocumental" class="card lift border-0 shadow-sm p-3 text-decoration-none">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-stack bg-primary-soft text-primary me-3 flex-shrink-0">
                                            <i data-feather="file-text"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small">Control Documental</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">Gestión de archivos</div>
                                        </div>
                                    </div>
                                </a>
                                <a href="#" id="linkDUS" class="card lift border-0 shadow-sm p-3 text-decoration-none">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-stack bg-success-soft text-success me-3 flex-shrink-0">
                                            <i data-feather="clipboard"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small">DUS</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">Trámite Aduanero</div>
                                        </div>
                                    </div>
                                </a>
                                <a href="#" id="linkControlGastos" class="card lift border-0 shadow-sm p-3 text-decoration-none">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-stack bg-info-soft text-info me-3 flex-shrink-0">
                                            <i data-feather="dollar-sign"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small">Control Gastos</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">Costos y Facturación</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Columna OPERACIONES -->
                        <div class="col-md-12">
                            <h6 class="text-warning text-uppercase fw-bold small mb-3">
                                <i data-feather="truck" class="me-1"></i> Operaciones
                            </h6>
                            <div class="d-flex flex-column gap-2">
                                <a href="#" id="linkControlOperativo" class="card lift border-0 shadow-sm p-3 text-decoration-none">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-stack bg-warning-soft text-warning me-3 flex-shrink-0">
                                            <i data-feather="package"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small">Operativo Carga</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">Logística Física</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Columna REPORTES -->
                        <div class="col-md-12">
                            <h6 class="text-danger text-uppercase fw-bold small mb-3">
                                <i data-feather="bar-chart-2" class="me-1"></i> Reportes (Global del Cliente)
                            </h6>
                            <div class="d-flex flex-column gap-2">
                                <a href="#" id="linkIVV" class="card lift border-0 shadow-sm p-3 text-decoration-none">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-stack bg-danger-soft text-danger me-3 flex-shrink-0">
                                            <i data-feather="shield"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small">IVV</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">Informe de Variación de Valor</div>
                                        </div>
                                    </div>
                                </a>
                                <a href="#" id="linkRAE" class="card lift border-0 shadow-sm p-3 text-decoration-none">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-stack bg-dark-soft text-dark me-3 flex-shrink-0">
                                            <i data-feather="file-text"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small">RAE</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">Ratificación de Embarque</div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require "includes/footer.php"; ?>