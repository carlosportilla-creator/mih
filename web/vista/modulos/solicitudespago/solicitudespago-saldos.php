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
                    <table class="table table-hover table-sm align-middle" id="tablaSaldosFavorGlobal">
                        <thead class="table-light">
                            <tr>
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
</main>

<script>
    window.addEventListener("load", function() {
        if (typeof cargarTodosSaldos === "function") {
            cargarTodosSaldos();
        } else {
            console.error("La función cargarTodosSaldos no está definida en solicitudespago.js");
        }
    });
</script>

<?php require "includes/footer.php"; ?>
