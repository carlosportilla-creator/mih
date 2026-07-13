<?php
require "includes/detacceso.php";
require "includes/header.php";
$dos = "";
$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;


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
                            Panel Notas de Cobro
                        </h1>
                        <div class="page-header-subtitle">
                            <div class="small">
                                <span class="fw-500 text-white"> <?php echo date('l', time()); ?></span> <?php echo date('j F Y', time()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 mt-4 text-end">
                        <a class="btn btn-sm btn-danger shadow-sm" onclick="btnReversarNota(<?php echo $indice; ?>)">
                            <i data-feather="refresh-ccw" class="me-1"></i>Reversar Nota de Cobro
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-n10">
        <input type="hidden" id="indice" value="<?php echo $indice; ?>">
        <div class="card card-header-actions mb-4 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="m-0 font-weight-bold text-primary">
                        <i data-feather="list" class="me-2 text-primary"></i>Detalle de Nota de Cobro
                    </h5>
                    <span class="badge bg-primary-soft text-dark">ID: <span id="indice_display"></span></span>
                </div>
            </div>

            <div class="card-body">
                <!-- Tabla con mejores prácticas UX: hover para enfoque, sm para densidad, align-middle para estética -->
                <div class="table-responsive">
                    <table class="table table-bordered small text-truncate" id="tablaDetalleNotas" style="width: 100%">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3 py-3" style="width: 5%">ID</th>
                                <th class="py-3" style="width: 10%">OT</th>
                                <th class="py-3">Cliente</th>
                                <th class="py-3" style="width: 15%">Booking</th>
                                <th class="py-3 text-center" style="width: 8%">Cant.</th>
                                <th class="py-3">Servicio</th>
                                <th class="py-3 text-end" style="width: 12%">Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Los datos se inyectan vía JS -->
                        </tbody>
                    </table>
                </div>

                <!-- Sección de Totales con diseño Premium -->
                <div class="row justify-content-end g-0 border-top">
                    <div class="col-md-5 col-lg-4">
                        <div class="bg-light p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small">Subtotal:</span>
                                <span class="text-dark" id="dsp-subtotal">--</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <h6 class="m-0 font-weight-bold text-dark">Total Nota:</h6>
                                <h5 class="m-0 font-weight-bold text-primary" id="dsp-totalserv-display">--</h5>
                            </div>
                            <!-- Campo oculto para mantener compatibilidad con la lógica JS actual -->
                            <input type="hidden" id="dsp-totalserv" value="0">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white py-3 d-flex justify-content-between align-items-center">
                <button class="btn btn-outline-secondary btn-sm" onclick="history.back();">
                    <i data-feather="arrow-left" class="me-1"></i> Volver
                </button>
                <button id="btnImprimirDatosInstructivo" onclick="imprimirLiq();" class="btn btn-primary shadow-sm px-4">
                    <i data-feather="download" class="me-2"></i> Generar y Descargar PDF
                </button>
            </div>
        </div>
    </div>


    <div class="invoice" id="base" style="display: none;">

        <div id="impdet2"></div>

    </div>


</main>




<script>
    window.addEventListener("load", function() {
        dspdetalle();
    });
    // Espera a que el DOM esté completamente cargado
</script>

<?php require "includes/footer.php"; ?>