<?php

/**
 * Vista: Reporte de Saldos a Favor de Proveedores
 * Muestra el resumen de montos acumulados por reversas con método "Saldo a Favor".
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require "includes/detacceso.php";
require "includes/header.php";
require "includes/fecha_espanol.php";
?>
<main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon">
                                <i data-feather="dollar-sign"></i>
                            </div>
                            Saldos a Favor por Proveedor
                        </h1>
                        <div class="page-header-subtitle">
                            Resumen de créditos acumulados por reversas de pagos.
                            <div class="small mt-1">
                                <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-n10">
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="m-0 text-primary">Créditos Disponibles</h5>
                    <button class="btn btn-outline-primary btn-sm" onclick="cargarTodosSaldos()">
                        <i data-feather="refresh-cw" class="me-1"></i> Actualizar
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" id="tablaSaldosFavorGlobal">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Proveedor</th>
                                <th class="text-end">Monto Acumulado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="bodySaldosFavor">
                            <!-- Se carga vía AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal de Detalles de Saldo -->
    <div class="modal fade" id="modalDetalleSaldo" tabindex="-1" aria-labelledby="modalDetalleSaldoLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="modalDetalleSaldoLabel">
                        <i data-feather="list" class="me-2"></i>Desglose de Saldo: <span id="nombreProveedorDetalle"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped small text-truncate" id="tablaDetalleSaldos">
                            <thead class="table-light">
                                <tr>
                                    <th>Solicitud</th>
                                    <th>Fecha</th>
                                    <th>Tipo</th>
                                    <th>Motivo / Observación</th>
                                    <th class="text-end">Monto</th>
                                </tr>
                            </thead>
                            <tbody id="bodyDetalleSaldos">
                                <!-- Cargado por JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="vista/reportes/saldosfavorproveedor/saldosfavorproveedor.js"></script>
<?php require "includes/footer.php"; ?>