<?php
require 'includes/detacceso.php';
require 'includes/header.php';
?>
<div id="inicioRegiones">
    <main>
        <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
            <div class="container-xxl px-4">
                <div class="page-header-content pt-4">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-xl-8 mt-4">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i data-feather="globe"></i></div>Panel Formas de Pago de Gravámenes
                            </h1>
                            <div class="page-header-subtitle">
                                <div class="small">
                                    <span class="fw-500 text-white"> <?php echo date("l", time()); ?></span> <?php echo date("j F Y", time()); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 mt-4 text-end">
                            <a class="btn btn-info" href="https://www.aduana.cl/compendio-de-normas-anexo-51/aduana/2009-11-19/163937.html#vtxt_cuerpo_T5" target="_blank">
                                <i data-feather="link" class="me-1"></i>Anexo 51
                            </a>
                            <a class="btn btn-dark <?php echo ($auxDspCrear == "1") ? '' : 'disabled'; ?>"
                                role="button"
                                <?php echo ($auxDspCrear == "1") ? '' : 'disabled'; ?>
                                <?php echo ($auxDspCrear == "1") ? 'onclick="btnNuevoFpGravamenes()"' : ''; ?>>
                                <i data-feather="plus" class="me-1"></i>Crear FP Gravamen
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <div class="container-xxl px-4 mt-n10">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Tabla Formas de Pago de Gravámenes</span>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-success active" onclick="filtrarPorEstado('1')" id="btnFiltroActivos">
                                <i data-feather="check-circle" class="me-1"></i> Activos
                            </button>
                            <button type="button" class="btn btn-outline-danger" onclick="filtrarPorEstado('0')" id="btnFiltroInactivos">
                                <i data-feather="slash" class="me-1"></i> Inactivos
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="filtrarPorEstado('')" id="btnFiltroTodos">
                                <i data-feather="list" class="me-1"></i> Todos
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaFpGravamenes">
                            <thead>
                                <tr>
                                    <th scope="col" style="width: 10px;">ID</th>

                                    <th scope="col">Nombre</th>
                                    <th scope="col" style="width: 30px;">Sigla</th>
                                    <th scope="col" style="width: 30px;">
                                        <span data-bs-toggle="tooltip" data-bs-placement="top" title="Codigo Aduana - Anexo 51">
                                            Codigo
                                        </span>
                                    </th>
                                    <th scope="col" class="no-sort" style="width: 30px;">Actions</th>
                                </tr>
                            </thead>

                            <tbody id="fpgravamenesTableBody">
                                <!-- DataTables inyectará los datos aquí -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        window.addEventListener("load", function() {
            cargaFpGravamenes();
        });
    </script>

    <?php require "includes/footer.php"; ?>