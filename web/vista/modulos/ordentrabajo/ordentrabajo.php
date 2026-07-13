<?php
require "includes/detacceso.php";
require "includes/header.php";
require "includes/fecha_espanol.php";
?>

<section id="inicioOrdenTrabajo">
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4 pb-2">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="briefcase"></i></div>Panel Orden de Trabajo (OT)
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
                                <input type="date" class="form-control form-control-sm" id="fechaInicioOT" placeholder="Fecha Inicio">
                            </div>
                            <div class="col-auto text-white mt-1">al</div>
                            <div class="col-auto">
                                <input type="date" class="form-control form-control-sm" id="fechaFinOT" placeholder="Fecha Fin">
                            </div>
                            <div class="col-auto">
                                <button type="button" class="btn btn-yellow btn-sm text-black" onclick="cargaOTs()">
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
        <!-- Main page content-->
        <div class="container-xxl px-4 mt-n10">
            <!-- Example DataTable for Dashboard Demo-->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    Tabla de Ordenes de Trabajo
                    <?php $auxDspCrear = "1";
                    if ($auxDspCrear == "1") : ?><a class="btn btn-sm btn-primary text-black" onclick="btnNuevaOrdenTrabajo()"><i data-feather="plus" class="me-1"></i>Crear Orden de Trabajo</a><?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaDetalle">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" style="width: 30px;">Id</th>
                                    <th scope="col" style="width: 30px;">
                                        <span data-bs-toggle="tooltip" data-bs-placement="top" title="Tipo Operacion">
                                            Tipo
                                        </span>
                                    </th>
                                    <th scope="col" style="width: 30px;">Manifiesto</th>
                                    <th scope="col" style="width: 50px;">Puerto de Embarque</th>
                                    <th scope="col">Nave</th>
                                    <th scope="col" style="width: 50px;">Estado</th>
                                    <th scope="col" class="no-sort" style="width: 50px;">
                                        <span data-bs-toggle="tooltip" data-bs-placement="top" title="Todos los Instructivos de esta OT">
                                            Instructivos
                                        </span>
                                    </th>
                                    <th scope="col" class="no-sort" style="width: 50px;">
                                        <span data-bs-toggle="tooltip" data-bs-placement="top" title="Declaracion de Carga">
                                            Declaracion
                                        </span>
                                    </th>
                                    <th scope="col" style="width: 30px;">Zarpe</th>
                                    <!-- <th scope="col" style="width: 30px;">Updated At</th> -->
                                    <th scope="col" class="no-sort" style="width: 20px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card card-icon lift lift-sm mb-4">
                <div class="row g-0">
                    <div class="col-auto card-icon-aside bg-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-compass text-white-50">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon>
                        </svg>
                    </div>
                    <div class="col">
                        <div class="card-body py-5">
                            <h5 class="card-title text-primary mb-2">Información:</h5>
                            <p class="card-text mb-1">En esta tablas, por defecto se cargan las OT creadas en los últimos 30 días.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

</section>

<!-- Modal Declaración de Carga - Rediseño Minimalista Premium -->
<div class="modal fade" id="modalDeclaracionCarga" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modalDeclaracionCargaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light border-bottom-0 pb-0">
                <div class="modal-title">
                    <h5 class="mb-0 fw-light">Declaración de Carga</h5>
                    <small class="text-muted">Orden de Trabajo: <span id="dspOtNumero" class="text-primary fw-bold"></span></small>
                </div>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-4">
                <input type="hidden" id="auxmanifiesto">
                <input type="hidden" id="auxot">
                <input type="hidden" id="idDeclarar">
                <input type="hidden" id="manifiestoDeclarar">

                <!-- Sección de Entrada: Diseño Limpio sin Bordes -->
                <div class="mb-5" id="modiniciodiv">
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-5">
                            <label class="form-label small text-uppercase">Cliente</label>
                            <select id="clienteot" class="form-select" onchange="dspCompletarCarga();"></select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label small text-uppercase">Tipo</label>
                            <select id="camaracontendorot" class="form-select">
                                <option value="0">Seleccione</option>
                                <option value="1">Cámara</option>
                                <option value="2">Contenedor</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label small text-uppercase">Unidades</label>
                            <input type="number" id="unidadesot" class="form-control text-center" placeholder="0">
                        </div>
                        <div class="col-12 col-md-2">
                            <button class="btn btn-primary btn-sm w-100 fw-bold shadow-sm" type="button" onclick="actDeclaracionCarga()">
                                <i class="fas fa-plus me-1"></i> Añadir
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Listado de Cargas: Minimalista -->
                <div id="dspunidadesdiv">
                    <h6 class="small text-uppercase mb-3">Cargas Declaradas</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped small text-truncate" id="tablaDetalleDeclaracion2">
                            <thead>
                                <tr>
                                    <th class="border-0">Cliente</th>
                                    <th class="border-0 text-center" style="width: 150px;">Tipo</th>
                                    <th class="border-0 text-center" style="width: 100px;">Unid.</th>
                                    <th class="border-0 text-end" style="width: 120px;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

                <!-- Panel de Edición: Contextual y Menos Invasivo -->
                <div class="mt-4 p-3 bg-light rounded-3 shadow-sm" style="display:none" id="modunidadesdiv">
                    <div class="row g-3 align-items-center">
                        <input type="hidden" id="idMod">
                        <div class="col-auto">
                            <span class="badge bg-primary-soft text-primary p-2">Editando Unidades</span>
                        </div>
                        <div class="col">
                            <input type="number" id="unidadesotMod" class="form-control form-control-sm border-primary" placeholder="Nuevas unidades">
                        </div>
                        <div class="col-auto">
                            <div class="btn-group shadow-sm">
                                <button class="btn btn-primary btn-sm px-3" type="button" onclick="btnActUnidades()">Guardar</button>
                                <button class="btn btn-white btn-sm px-3 border" type="button" onclick="btnSalirAct()">Cancelar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-dark btn-sm text-decoration-none" type="button" data-bs-dismiss="modal">Cerrar Ventana</button>
            </div>
        </div>
    </div>
</div>


<script>
    window.addEventListener("load", function() {
        cargaOTs();
    });
</script>
<?php require "includes/footer.php"; ?>