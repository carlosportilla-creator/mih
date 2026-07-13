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
                            <div class="page-header-icon"><i data-feather="shield"></i></div>Certificado: <?php echo $indice; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href='controlcertificado'>Control de Certificados</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Certificado: <?php echo $indice; ?></li>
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
                            <h3 class="h5">Certificado: <?php echo $indice; ?></h3>
                            <p class="mt-1 text-muted">Información detallada del Certificado Fitosanitario</p>
                            <ul>
                                <li id="infoId">ID: </li>
                                <li id="infoGlosa">Glosa: </li>
                                <li id="infoSerie">Serie: </li>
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
                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">ID Certificado</label>
                                    <input type="text" class="form-control" id='idCertificado' placeholder="ID" disabled>
                                </div>
                            </div>

                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Cliente</label>
                                    <input type="text" class="form-control" id='nombreCliente' placeholder="Cliente" disabled>
                                </div>
                            </div>

                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">DUS</label>
                                    <input type="text" class="form-control" id='dus' placeholder="DUS" disabled>
                                </div>
                            </div>

                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Nombre Nave</label>
                                    <input type="text" class="form-control" id='nombreNave' placeholder="Nombre Nave" disabled>
                                </div>
                            </div>

                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Puerto Embarque</label>
                                    <input type="text" class="form-control" id='puertoEmbarque' placeholder="Puerto Embarque" disabled>
                                </div>
                            </div>

                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Puerto Llegada</label>
                                    <input type="text" class="form-control" id='puertoLlegada' placeholder="Puerto Llegada" disabled>
                                </div>
                            </div>

                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Consignatario</label>
                                    <input type="text" class="form-control" id='nombreConsignatario' placeholder="Consignatario" disabled>
                                </div>
                            </div>

                            <div class="col-xl-6 col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Glosa</label>
                                    <input type="text" class="form-control" id='glosa' placeholder="Glosa" disabled>
                                </div>
                            </div>

                            <div class="col-xl-12 col-sm-12">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Serie</label>
                                    <input type="text" class="form-control" id='serie' placeholder="Serie" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href='controlcertificado'>Volver</a>
                        <a class="btn btn-primary" id="btnVerCertificacion" href='#' style="display:none;">
                            <i data-feather="file-text" class="me-1"></i>Ver Certificación Completa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>


<script>
    window.addEventListener("load", function() {
        cargarControlCertificadoDetalle();
    });
</script>

<?php
require 'includes/footer.php';
?>
