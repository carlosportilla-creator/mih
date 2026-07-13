<?php
require "includes/detacceso.php";
require "includes/header.php";
require "includes/fecha_espanol.php";

// Recuperar parámetros amigablemente
$ot = isset($_GET["ot"]) ? $_GET["ot"] : '';
$cliente = isset($_GET["cliente"]) ? $_GET["cliente"] : '';
?>

<header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
    <div class="container-xxl px-4">
        <div class="page-header-content pt-4 pb-2">
            <div class="row align-items-center justify-content-between">
                <div class="col-xl-8 mt-4">
                    <h1 class="page-header-title">
                        <div class="page-header-icon">
                            <i data-feather="file-text"></i>
                        </div>
                        Ratificación de Embarque (RAE)
                    </h1>
                    <div class="page-header-subtitle">
                        <div class="small mt-1">
                            <span class="fw-500 text-white"> <?php echo diaEspanol(); ?></span> <?php echo fechaSolo(); ?>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 mt-4 text-end">
                    <button type="button" class="btn btn-yellow btn-sm text-black" onclick="ReporteRAEModule.cargarDatos()">
                        <i data-feather="refresh-cw" class="me-1"></i> Actualizar
                    </button>
                    <button type="button" class="btn btn-success btn-sm ms-2" data-export="excel">
                        <i data-feather="download" class="me-1"></i> Excel
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

<main>
    <div class="container-xxl px-4 mt-n10">
        <!-- Dashboard Informativo -->
        <div class="card mb-4">
            <div class="card-header border-bottom-0 bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-primary fw-bold text-uppercase small">Resumen de Exportación RAE</span>
                    <div class="text-dark small text-uppercase">
                        <span>OT: <b id="header_ot"><?php echo $ot; ?></b></span> |
                        <span>Cliente: <b id="header_cliente">---</b></span>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Filtros Locales -->
                <div class="row mb-3 align-items-end">
                    <div class="col-md-4">
                        <label class="small mb-1" for="filtroReferencia">Ref. Cliente</label>
                        <div class="input-group input-group-joined">
                            <span class="input-group-text"><i data-feather="search"></i></span>
                            <input class="form-control" id="filtroReferencia" type="text" placeholder="Buscar por referencia..." />
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaReporteRAE">
                        <thead>
                            <tr class="bg-light">
                                <th scope="col">VIAJE (OT)</th>
                                <th scope="col">NAVE</th>
                                <th scope="col">REFERENCIA</th>
                                <th scope="col">PUERTO EMBARQUE</th>
                                <th scope="col">FECHA ZARPE</th>
                                <th scope="col" style="width: 50px;">EXPORTA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Datos AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Inyectar variables para el JS -->
<input type="hidden" id="reporte_ot" value="<?php echo $ot; ?>">
<input type="hidden" id="reporte_cliente" value="<?php echo $cliente; ?>">

<?php require "includes/footer.php"; ?>