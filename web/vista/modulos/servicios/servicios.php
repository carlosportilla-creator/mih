<?php
require 'includes/detacceso.php';
require 'includes/header.php';
?>
<div>
    <main>
        <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
            <div class="container-xxl px-4">
                <div class="page-header-content pt-4">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-xl-8 mt-4">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i data-feather="globe"></i></div>Panel Solicitudes de Servicios
                            </h1>
                            <div class="page-header-subtitle">
                                <div class="small">
                                    <span class="fw-500 text-white"> <?php echo date("l", time()); ?></span> <?php echo date("j F Y", time()); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 mt-4 text-end">

                            <?php
                            if ($auxDspCrear == "1") {
                                // echo "<a class='btn btn-sm btn-light text-primary' href='agents-create'><i data-feather='plus' class='me-1'></i>Create Items</a>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <div class="container-xxl px-4 mt-n10">

            <div class="card mb-4">
                <div class="card-header">Tabla Servicios</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped small text-uppercase" style="width: 100%" id="table_servicios">
                            <thead>
                                <tr>
                                    <th scope="col" style="width: 30px;">OT</th>
                                    <th scope="col" style="width: 30px;">INSTRUCTIVO</th>
                                    <th scope="col" style="width: 30px;">BOOKING</th>
                                    <th scope="col">EXPORTADOR</th>
                                    <th scope="col" class="no-sort" style="width: 30px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tb"></tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div> 
    </main>
</div>
<input type="hidden" id="modId">
<script>
    window.addEventListener('load', function() {
        cargaServicios();
    });
</script>
<?php require 'includes/footer.php'; ?>