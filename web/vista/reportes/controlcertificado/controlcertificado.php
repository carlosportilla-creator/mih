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
                        Control de Certificados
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
                            <button type="button" class="btn btn-yellow btn-sm text-black" onclick="cargarControlCertificado()">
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
        <!-- Cards de resumen -->
        <div class="row">
            <div class="col-lg-6 col-xl-3 mb-4">
                <div class="card bg-primary text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Total Registros</div>
                                <div class="text-lg fw-bold" id="totalRegistros">0</div>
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
            <div class="col-lg-6 col-xl-3 mb-4">
                <div class="card bg-warning text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Total Glosas</div>
                                <div class="text-lg fw-bold" id="totalGlosas">0</div>
                            </div>
                            <i data-feather="tag" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Tipos</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-xl-3 mb-4">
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
            <div class="col-lg-6 col-xl-3 mb-4">
                <div class="card bg-info text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="me-3">
                                <div class="text-white-75 small">Puertos Embarque</div>
                                <div class="text-lg fw-bold" id="totalPuertosEmbarque">0</div>
                            </div>
                            <i data-feather="anchor" class="feather-xl text-white-50"></i>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-between small">
                        <a class="text-white stretched-link" href="#!">Ver Puertos</a>
                        <div class="text-white">
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel de filtros avanzados -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i data-feather="filter"></i> Filtros Avanzados</span>
                    <button class="btn btn-sm btn-outline-secondary" onclick="limpiarTodosFiltros()">
                        <i data-feather="x"></i> Limpiar Todo
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Filtros rápidos por Glosa -->
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="mb-3 row">
                            <label class="form-label small fw-bold">Filtros Rápidos por Tipo:</label>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-success" onclick="filtrarPorGlosa('SAG')">
                                    <i data-feather="check-circle" class="me-1"></i> SAG
                                </button>
                                <button type="button" class="btn btn-outline-blue" onclick="filtrarPorGlosa('C. ORIGEN')">
                                    <i data-feather="check-circle" class="me-1"></i> C. ORIGEN
                                </button>
                                <button type="button" class="btn btn-outline-primary" onclick="filtrarPorGlosa('SERNAPESCA')">
                                    <i data-feather="check-circle" class="me-1"></i> SERNAPESCA
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="filtrarPorGlosa('')">
                                    <i data-feather="list" class="me-1"></i> Todos
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Búsqueda global -->
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="mb-3 row">
                            <label class="form-label small">Búsqueda Global</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text"><i data-feather="search"></i></span>
                                <input type="text" class="form-control form-control-sm" id="busquedaGlobal"
                                    placeholder="Buscar en todas las columnas...">
                                <button class="btn btn-outline-secondary" type="button" onclick="limpiarBusquedaGlobal()">
                                    <i data-feather="x"></i>
                                </button>
                            </div>
                            <small class="text-muted">Presione Enter o espere 500ms para buscar</small>
                        </div>
                    </div>
                </div>
                <!-- Estadísticas de filtrado -->
                <div class="mt-3">
                    <div class="alert alert-info alert-sm mb-0" role="alert">
                        <i data-feather="info"></i>
                        <strong>Registros:</strong>
                        <span id="registrosFiltrados">0</span> de <span id="registrosTotales">0</span> visibles
                        <span id="filtrosActivos" class="badge bg-primary ms-2">0 filtros activos</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla principal -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span>Tabla Control de Certificados</span>
                    <small class="text-muted">Usa los botones COLECCION y VISIBILIDAD para exportar y personalizar</small>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaControlCertificado">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 20px;">ID</th>
                                <th scope="col">Cliente</th>
                                <th scope="col" style="width: 50px;">DUS</th>
                                <th scope="col">Nave</th>
                                <th scope="col" style="width: 50px;">Puerto Embarque</th>
                                <th scope="col" style="width: 50px;">Puerto Llegada</th>
                                <th scope="col" style="width: 50px;">Consignatario</th>
                                <th scope="col" style="width: 10px;">Glosa</th>
                                <th scope="col" style="width: 30px;">Serie</th>
                                <th scope="col" class="no-sort" style="width: 30px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Resumen por glosa -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span>Distribución por Glosa</span>
                </div>
            </div>
            <div class="card-body">
                <div id="resumenPorGlosa">
                    <p class="text-muted">Cargando datos...</p>
                </div>
            </div>
        </div>
    </div>
</main>


<script>
    window.addEventListener("load", function() {
        cargarControlCertificado();
    });
</script>
<?php require "includes/footer.php"; ?>