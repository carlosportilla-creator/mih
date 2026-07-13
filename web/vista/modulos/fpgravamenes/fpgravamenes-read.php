<?php
require 'includes/detacceso.php';
require 'includes/header.php';

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$indice = substr($url, $pos + 1);
?>
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Read Forma de Pago<span id="idDsp"></span>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="fpgravamenes">Panel fpgravamenes</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Read fpgravamenes</li>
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
                            <h3 class="h5">Ver Forma de Pago: <span id="idDsp"><?php echo $indice; ?></span> </h3>
                            <p class="mt-1 text-muted">Información detallada.</p>
                            <ul>
                                <li id="fec1">Created At: </li>
                                <li id="fec2">Updated At: </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <input type="hidden" id="indice" value="<?php echo $indice; ?>">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Nombre</label>
                                    <input type="text" class="form-control" id="tipo" placeholder="Ingresar " disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Código</label>
                                    <input type="text" class="form-control" id="codigo" placeholder="Ingresar " disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Sigla</label>
                                    <input type="text" class="form-control" id="sigla" placeholder="Ingresar " disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <footer class="card-footer d-flex justify-content-between">
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-dark" href="fpgravamenes">Return Back</a>
                            <button class="btn btn-danger" type="button" disabled>
                                <i data-feather="trash-2" class="me-1"></i>Delete
                            </button>
                        </div>
                        <div class="d-flex gap-2">
                            <?php if ($auxDspActualizar == "1"): ?>
                                <button class="btn btn-blue" type="button" onclick="btnActFpGravamenes(<?php echo $indice; ?>)">
                                    <i data-feather="edit" class="me-1"></i>Editar FP Gravámen
                                </button>
                            <?php else: ?>
                                <button class="btn btn-blue" type="button" disabled title="No tienes permisos">
                                    <i data-feather="edit" class="me-1"></i>Editar FP Gravámen
                                </button>
                            <?php endif; ?>
                        </div>
                    </footer>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    window.auxDspLeer = "<?php echo $auxDspLeer; ?>";
    window.auxDspActualizar = "<?php echo $auxDspActualizar; ?>";
    window.auxDspBorrar = "<?php echo $auxDspBorrar; ?>";

    window.addEventListener("load", function() {
        cargaUpdFpGravamenes();
    });
</script>