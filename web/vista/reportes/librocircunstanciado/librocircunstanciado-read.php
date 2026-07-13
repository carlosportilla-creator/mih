<?php
require 'includes/detacceso.php';
require 'includes/header.php';

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice = $rest;

?>
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="book-open"></i></div>Registro: <?php echo $indice; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href='librocircunstanciado'>Libro Circunstanciado</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Registro: <?php echo $indice; ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xxl px-4 mt-4">
        <div class="row">
            <div class="col-lg-4">
                <div class="px-4 px-sm-0">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="h5">Registro: <?php echo $indice; ?></h3>
                            <p class="mt-1 text-muted">Información detallada del Libro Circunstanciado</p>
                            <ul>
                                <li id="fechaAceptacion">Fecha Aceptación: </li>
                                <li id="fechaLegalizacion">Fecha Legalización: </li>
                                <li id="estado">Estado: </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <input type="hidden" id="indice" value="<?php echo $indice; ?>">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6 col-sm-6 col-md-8 col-xl-8">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Cliente</label>
                                    <input type="text" class="form-control" id='nombreCliente' placeholder="Cliente" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Código Despachador</label>
                                    <input type="text" class="form-control" id='codigoDespachador' placeholder="Código Despachador" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Número Aceptación</label>
                                    <input type="text" class="form-control" id='numeroAceptacion' placeholder="Número Aceptación" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">DUS</label>
                                    <input type="text" class="form-control" id='dus' placeholder="DUS" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Tipo Operación</label>
                                    <input type="text" class="form-control" id='tipoOperacion' placeholder="Tipo Operación" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Estado</label>
                                    <input type="text" class="form-control" id='estadoInput' placeholder="Estado" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Fecha Provisión Fondos</label>
                                    <input type="text" class="form-control" id='fechaProvisionFondos' placeholder="Fecha Provisión Fondos" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Monto Provisión Fondos</label>
                                    <input type="text" class="form-control" id='montoProvisionFondos' placeholder="Monto Provisión Fondos" disabled>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Fecha Pago Tributos</label>
                                    <input type="text" class="form-control" id='fechaPagoTributos' placeholder="Fecha Pago Tributos" disabled>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Observaciones Relevantes</label>
                                    <textarea class="form-control" id='observacionesRelevantes' rows="3" placeholder="Observaciones Relevantes" disabled></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href='librocircunstanciado'>Volver</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="reportes/librocircunstanciado/librocircunstanciado.js?v=<?php echo time(); ?>"></script>
<script>
    window.addEventListener("load", function() {
        cargarLibroCircunstanciadoDetalle();
    });
</script>

<?php
require 'includes/footer.php';
?>