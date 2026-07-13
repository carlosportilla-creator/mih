<?php
// Verifica si la sesión ya está activa antes de llamar a session_start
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
                                <i data-feather="briefcase"></i>
                            </div>
                            Panel Generación de Solicitudes de Pago (SP)
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-n10">
        <div class="card mb-4">
            <div class="card-header">Panel Generación de Solicitudes de Pago</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaSolicitudesPago">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" style="width: 30px;">OT</th>
                                <th scope="col">Puerto Embarque</th>
                                <th scope="col" style="width: 30px;">Nave</th>
                                <th scope="col" style="width: 30px;">Cantidad</th>
                                <th scope="col" style="width: 30px;">Updated At</th>
                                <th scope="col" class="no-sort" style="width: 20px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    window.addEventListener("load", function() {
        cargaSolicitudes();
    });
</script>
<?php require "includes/footer.php"; ?>