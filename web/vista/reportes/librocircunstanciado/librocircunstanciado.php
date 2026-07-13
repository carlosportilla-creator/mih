<?php
require "includes/detacceso.php";
require "includes/header.php";
require "includes/fecha_espanol.php";
?>

<main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4 pb-2">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon">
                                <i data-feather="book-open"></i>
                            </div>
                            Libro Circunstanciado
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">
                        <div class="row gx-2 justify-content-end mb-2">
                            <div class="col-auto">
                                <input type="date" class="form-control form-control-sm" id="fechaInicio" placeholder="Fecha Inicio">
                            </div>
                            <div class="col-auto text-white mt-1">al</div>
                            <div class="col-auto">
                                <input type="date" class="form-control form-control-sm" id="fechaFin" placeholder="Fecha Fin">
                            </div>
                            <div class="col-auto">
                                <button type="button" class="btn btn-yellow btn-sm text-black" onclick="LibroCircunstanciadoModule.cargarLibro()">
                                    <i data-feather="refresh-cw"></i>
                                </button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2">

                            <select class="form-select form-select-sm" id="filtroEstado" style="width: auto;">
                                <option value="">Todos los estados</option>
                                <option value="DISPONIBLE">Disponible</option>
                                <option value="AT">En Trámite (AT)</option>
                                <option value="LEG">Legalizado (LEG)</option>
                                <option value="ANULADO">Anulado (ANULADO)</option>
                            </select>
                            <button class="btn btn-sm btn-outline-light" onclick="LibroCircunstanciadoModule.exportar()">
                                <i data-feather="download" class="me-1"></i>Exportar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-n10">
        <!-- Example Colored Cards for Dashboard Demo-->
        <div class="row">
            <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-3 mb-4">
                <div class="card bg-primary text-white h-100" style="cursor: pointer;" onclick="LibroCircunstanciadoModule.filtrarPorEstado('')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Total Registros</div>
                                <div class="text-lg fw-bold" id="totalRegistros">0</div>
                            </div>
                            <i data-feather="file" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Todo</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-3 mb-4">
                <div class="card bg-warning text-white h-100" style="cursor: pointer;" onclick="LibroCircunstanciadoModule.filtrarPorEstado('AT')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">En Trámite (AT)</div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="text-lg fw-bold" id="totalAT">0</div>
                                    <div class="text-white-75 small mt-1">Zarpados: <span id="totalATZarpados" class="fw-bold text-white">0</span></div>
                                </div>
                            </div>
                            <i data-feather="clock" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Filtrar Pendientes</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-3 mb-4">
                <div class="card bg-success text-white h-100" style="cursor: pointer;" onclick="LibroCircunstanciadoModule.filtrarPorEstado('LEG')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Legalizados (LEG)</div>
                                <div class="text-lg fw-bold" id="totalLEG">0</div>
                            </div>
                            <i data-feather="check-circle" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Filtrar Legalizados</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-3 mb-4">
                <div class="card bg-danger text-white h-100" style="cursor: pointer;" onclick="LibroCircunstanciadoModule.filtrarPorEstado('DISPONIBLE')">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Total Clientes</div>
                                <div class="text-lg fw-bold" id="totalClientes">0</div>
                            </div>
                            <i data-feather="users" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Disponibles</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla principal -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="">Libro Circunstanciado</div>
                    <div class="d-flex gap-2">
                        <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] == 1): ?>
                            <button type="button" class="btn btn-sm btn-danger d-none" id="btnReenvioEmail" onclick="LibroCircunstanciadoModule.reenviarEmailManualmente()">
                                <i data-feather="mail" class="me-1"></i>Re-Envío Email
                            </button>
                        <?php endif; ?>
                        <button type="button" class="btn btn-sm btn-yellow text-black d-none" id="btnAlertasPendientes" onclick="LibroCircunstanciadoModule.mostrarAlertasManualmente()">
                            <i data-feather="alert-triangle" class="me-1"></i>DUS por Legalizar
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaLibroCircunstanciado">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 30px;">
                                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="ID de la Instructivo">
                                        ID
                                    </span>
                                </th>
                                <th scope="col">Cliente</th>
                                <th scope="col" style="width: 10px;">
                                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Codigo Despachador">
                                        Agente
                                    </span>
                                </th>
                                <th scope="col" style="width: 10px;">Despacho</th>
                                <th scope="col" style="width: 30px;">DUS</th>
                                <th scope="col" style="width: 30px;">Estado DUS</th>
                                <th scope="col" style="width: 30px;">Referencia</th>
                                <th scope="col" style="width: 30px;">Tipo Operación</th>
                                <th scope="col" style="width: 30px;">Fecha Zarpe</th>
                                <th scope="col" style="width: 30px;">Aceptación</th>
                                <th scope="col" style="width: 30px;">Legalización</th>
                                <th scope="col" style="width: 20px;">Estado</th>
                                <th scope="col" class="no-sort" style="width: 10px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="vista/reportes/librocircunstanciado/librocircunstanciado.js?v=<?php echo time(); ?>"></script>
<?php require "includes/footer.php"; ?>