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
                                <i data-feather="truck"></i>
                            </div>
                            Control Operativo de Cargas
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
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
                                <button type="button" class="btn btn-yellow btn-sm text-black" onclick="cargarControlOperativoCargas()">
                                    <i data-feather="refresh-cw"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-n10">

        <!-- Cards de resumen -->
        <div class="row">
            <div class="col-lg-6 col-xl-2 mb-4">
                <div class="card bg-primary text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Total DUS LEG</div>
                                <div class="text-lg fw-bold" id="totalDUS">0</div>
                            </div>
                            <i data-feather="file-text" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Reporte</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-2 mb-4">
                <div class="card bg-warning text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Total Bookings</div>
                                <div class="text-lg fw-bold" id="totalBookings">0</div>
                            </div>
                            <i data-feather="bookmark" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Bookings</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-2 mb-4">
                <div class="card bg-success text-white h-100">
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
                        <a class="text-white stretched-link" href="#!">Ver Clientes</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-2 mb-4">
                <div class="card bg-info text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Consignatarios</div>
                                <div class="text-lg fw-bold" id="totalConsignatarios">0</div>
                            </div>
                            <i data-feather="user-check" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Consignatarios</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-2 mb-4">
                <div class="card bg-danger text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Contenedores</div>
                                <div class="text-lg fw-bold" id="totalContenedores">0</div>
                            </div>
                            <i data-feather="package" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Contenedores</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-2 mb-4">
                <div class="card bg-secondary text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Especies</div>
                                <div class="text-lg fw-bold" id="totalEspecies">0</div>
                            </div>
                            <i data-feather="grid" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Especies</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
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
                            <button class="btn btn-outline-secondary" type="button" onclick="ControlOperativoCargasModule.limpiarBusquedaGlobal()">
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
                    <span>Tabla Control Operativo de Cargas</span>
                    <small class="text-muted">Usa los botones COLECCION y VISIBILIDAD para exportar y personalizar</small>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaControlOperativoCargas">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 20px;">ID</th>
                                <th scope="col">Cliente</th>
                                <th scope="col" style="width: 30px;">Agente</th>
                                <th scope="col" style="width: 30px;">Booking</th>
                                <th scope="col" style="width: 30px;">Referencia</th>
                                <th scope="col" style="width: 30px;">DUS</th>
                                <th scope="col" style="width: 30px;">Consignatario</th>
                                <th scope="col" style="width: 30px;">Contenedor</th>
                                <th scope="col" style="width: 30px;">Especie</th>
                                <!-- <th scope="col" style="width: 100px;">F. Legalización</th> -->
                                <th scope="col" style="width: 20px;">Estado</th>
                                <th scope="col" class="no-sort" style="width: 30px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="modulos/controloperativocargas/controloperativocargas.js?v=<?php echo time(); ?>"></script>
<script>
    window.addEventListener("load", function() {
        cargarControlOperativoCargas();
    });
</script>
<?php require "includes/footer.php"; ?>