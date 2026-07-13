<?php
require "includes/detacceso.php";
require "includes/header.php";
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
                            Procesar Solicitudes
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">



                    </div>
                </div>
            </div>
        </div>
    </header>


    <!-- Main page content-->
    <div class="container-xxl px-4 mt-n10">
        <!-- Example DataTable for Dashboard Demo-->
        <div class="card mb-4">
            <div class="card-header">Tabla Ordenes de Trabajo con Solicitudes de Pago</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered small text-truncate" style="width: 100%" id="tablaSolPagoIndex">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 30px;">OT</th>
                                <th scope="col" style="width: 50px;">Nave</th>
                                <th scope="col">Exportador</th>
                                <th scope="col" style="width: 50px;">Broker</th>
                                <th scope="col" class="no-sort" style="width: 100px;">Puerto</th>
                                <th scope="col" style="width: 30px;">Cantidad</th>
                                <th scope="col" style="width: 50px;">Estado</th>
                                <th scope="col" class="no-sort" style="width: 30px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
</main>

<input type="hidden" id="modId">

<script>
    window.addEventListener("load", function() {
        cargaSolicitudes();
    });
</script>


<?php require "includes/footer.php"; ?>