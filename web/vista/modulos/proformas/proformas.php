<?php
// Validar acceso
include 'includes/detacceso.php';
require "includes/header.php";
require "includes/fecha_espanol.php";
?>

<section>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4 pb-2">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Panel Proformas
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
                                <button type="button" class="btn btn-yellow btn-sm text-black" onclick="cargaProformas()">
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
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-file-invoice-dollar me-1"></i>
                    Gestión de Proformas (Solicitudes de Fondo)
                </div>
                <div class="card-body">
                    <div class="row align-items-center mb-3">
                        <div class="col-12 col-md-auto ms-auto d-flex gap-2">
                            <?php if ($auxDspCrear == 1) : ?>
                                <a href="proformas-create" class="btn btn-primary d-flex align-items-center">
                                    <i data-feather="plus" class="me-2" style="width:16px; height:16px;"></i> Crear Proforma
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tablaProformas" class="table table-bordered table-striped small text-truncate" style="width: 100%">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" style="width: 100px;">Código</th>
                                    <th scope="col">Importador</th>
                                    <th scope="col">Consignante</th>
                                    <th scope="col" style="width: 100px;">Valor Total</th>
                                    <th scope="col" style="width: 100px;">Emisión</th>
                                    <th scope="col" style="width: 100px;">Estado</th>
                                    <th class="no-sort" style="width: 30px !important;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Poblado por JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</section>


<?php require "includes/footer.php"; ?>