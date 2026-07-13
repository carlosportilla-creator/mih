<?php
require 'includes/detacceso.php';
require 'includes/header.php';

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;

// Inicializar variables de estado
$estadoUno = "";
$estadoDos = "";

?>
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-12 col-xl-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Editar Acuerdo Comercial: <?php echo $indice; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href='acuerdoscomerciales'>Panel Acuerdos Comerciale</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Editar Acuerdo Comercial: <?php echo $indice; ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xxl px-4 mt-4">
        <div class="row">
            <div class="col-12 col-lg-3 order-1 order-lg-0 mb-4 mb-lg-0">
                <div class="px-4 px-sm-0">
                    <div class="d-flex justify-content-between">
                        <div class="mb-4">
                            <h3 class="h5 mb-1">Editar Acuerdo Comercial: <?php echo $indice; ?></h3>
                            <p class="text-muted small mb-2">
                                Lorem ipsum dolor sit amet consectetur adipisicing elit.
                            </p>

                            <ul class="list-unstyled small mb-0">
                                <li id="fec1">Created At:</li>
                                <li id="fec2">Updated At:</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-9">
                <input type="hidden" id="indice" value="<?php echo $indice; ?>">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-lg-8">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Nombre</label>
                                    <input type="text" class="form-control" id='nombre' placeholder="Ingresar" required>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-6 col-lg-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Sigla</label>
                                    <input type="text" class="form-control" id='sigla' placeholder="Ingresar" required>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-6 col-lg-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Codigo</label>
                                    <input type="text" class="form-control" id='codigo' placeholder="Ingresar" required>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Tipo Acuerdo</label>
                                    <select class="form-select" id="tipoacuerdo"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Pais</label>
                                    <select class="form-select" id="pais"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Is Active</label>

                                    <div class="d-flex flex-row">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" <?php echo $estadoUno; ?>>
                                            <label class="form-check-label" for="inlineRadio1">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" <?php echo $estadoDos; ?>>
                                            <label class="form-check-label" for="inlineRadio2">Inactive
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <footer class="card-footer d-flex justify-content-between">
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-dark" href='acuerdoscomerciales'>Return Back</a>
                            <button class="btn btn-danger" type="button" onclick="btnEliAcuerdosComerciales(document.getElementById('indice').value)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 me-1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>Eliminar Acuerdo
                            </button>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-green" type="button" onclick="grabarActAcuerdosComerciales()">Actualizar Acuerdo Comercial</button>
                        </div>
                    </footer>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    window.addEventListener("load", function() {
        cargaUpdAcuerdosComerciales();
    });
</script>

<?php require "includes/footer.php"; ?>