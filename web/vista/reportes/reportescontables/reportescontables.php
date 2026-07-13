<?php
require 'includes/detacceso.php';
require 'includes/header.php';
require "includes/fecha_espanol.php";
?>
<main>
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xxl px-4">
            <div class="page-header-content pt-4 pb-2">
                <div class="row align-items-center justify-content-between">
                    <div class="col-xl-8 mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon">
                                <i data-feather="pie-chart"></i>
                            </div>
                            Reporte Contable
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
            <div class="card-header border-bottom">
                <ul class="nav nav-tabs card-header-tabs" id="cardTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="export-tab" href="#export" data-bs-toggle="tab" role="tab" aria-controls="export" aria-selected="true">
                            <i data-feather="download" class="me-2"></i>Exportación
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="cardTabContent">
                    <div class="tab-pane fade show active" id="export" role="tabpanel" aria-labelledby="export-tab">

                        <div class="row mb-4 align-items-center">
                            <div class="col-md-6">
                                <h3 class="text-primary mb-0">Listado de Registros Contables</h3>
                                <p class="text-gray-500 small mb-0">Cruce consolidado de Solicitudes de Pago, OT, Servicios y Cuentas.</p>
                            </div>
                            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                <button type="button" class="btn btn-success shadow-sm" onclick="ReporteContableModule.exportarReporteContable()" title="Descargar Reporte Contable (Excel)">
                                    <i data-feather="download" class="me-2"></i>Exportar Excel
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped small text-truncate" id="tablaReportesContables" width="100%">
                                <thead>
                                    <tr>
                                        <!-- A. Identificación y Estados -->
                                        <th scope="col">ID SP</th>
                                        <th scope="col">OT</th>
                                        <th scope="col">Fecha</th>
                                        <th scope="col">Viaje</th>
                                        <th scope="col">Estado Pago</th>
                                        <th scope="col">Estado SP</th>

                                        <!-- B. Datos de Cliente y Pagador -->
                                        <th scope="col">Cliente Original</th>
                                        <th scope="col">RUT Cliente</th>
                                        <th scope="col">Identificación</th>
                                        <th scope="col">Pagador (Broker)</th>
                                        <th scope="col">RUT Pagador</th>

                                        <!-- C. Datos de Proveedor y Servicio -->
                                        <th scope="col">Proveedor</th>
                                        <th scope="col">RUT Proveedor</th>
                                        <th scope="col">Email Proveedor</th>
                                        <th scope="col">Cuenta Corriente</th>
                                        <th scope="col">Servicio</th>
                                        <th scope="col">N° Doc Compra</th>
                                        <th scope="col">Tipo Doc Compra</th>

                                        <!-- D. Montos Operativos (SP) -->
                                        <th scope="col">Cantidad SP</th>
                                        <th scope="col">Monto SP</th>
                                        <th scope="col">Categorización</th>

                                        <!-- E. Relación con Nota de Cobro -->
                                        <th scope="col">NK Folio</th>
                                        <th scope="col">Cant. NK/Línea</th>
                                        <th scope="col">Monto NK/Línea</th>
                                        <th scope="col">Fecha Pago</th>

                                        <!-- F. Auditoría -->
                                        <th scope="col">Usuario</th>
                                        <th scope="col">Nota Individual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Rellenado por DataTables via JS -->
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require 'includes/footer.php'; ?>
<script src="assets/js/xlsx.full.min.js"></script>