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

// Inicializar variables de permisos (deben venir de la sesión/rol)
$auxDspLeer = isset($auxDspLeer) ? $auxDspLeer : "1";
$auxDspActualizar = isset($auxDspActualizar) ? $auxDspActualizar : "1";
$auxDspBorrar = isset($auxDspBorrar) ? $auxDspBorrar : "1";

?>
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Ver Acuerdo Comercial<span id="idDsp"></span>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href='acuerdoscomerciales'>Panel Acuerdos Comerciale</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Ver Acuerdo Comercial</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xxl px-4 mt-4">
        <div class="row">
            <div class="col-lg-3">
                <div class="px-4 px-sm-0">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="h5">Ver Acuerdo Comercial: <span id="idDsp"><?php echo $indice; ?></span> </h3>
                            <p class="mt-1 text-muted">Información detallada del acuerdo comercial.</p>
                            <ul>
                                <li id="fec1">Created At: </li>
                                <li id="fec2">Updated At: </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <input type="hidden" id="indice" value="<?php echo $indice; ?>">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-8 col-xl-8">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Nombre</label>
                                    <input type="text" class="form-control" id='nombre' placeholder="Ingresar" disabled readonly>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-3 col-lg-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Sigla</label>
                                    <input type="text" class="form-control" id='sigla' placeholder="Ingresar" disabled readonly>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-3 col-lg-2 col-xl-2">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Codigo</label>
                                    <input type="text" class="form-control" id='codigo' placeholder="Ingresar" disabled readonly>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Tipo Acuerdo</label>
                                    <select class="form-select" id="tipoacuerdo" disabled>
                                        <option value="">Seleccionar...</option>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Pais</label>
                                    <select class="form-select" id="pais" disabled>
                                        <option value="">Seleccionar...</option>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Estado</label>

                                    <div class="d-flex flex-row">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" disabled <?php echo $estadoUno; ?>>
                                            <label class="form-check-label" for="inlineRadio1">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" disabled <?php echo $estadoDos; ?>>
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
                            <button class="btn btn-danger" type="button" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2 me-1">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                </svg>Eliminar Acuerdo
                            </button>
                        </div>
                        <div class="d-flex gap-2">
                            <?php if ($auxDspActualizar == "1"): ?>
                                <button class="btn btn-blue" type="button" onclick="btnActAcuerdosComerciales(<?php echo $indice; ?>)">
                                    <i data-feather="edit" class="me-1"></i>Editar
                                </button>
                            <?php else: ?>
                                <button class="btn btn-blue" type="button" disabled title="No tienes permisos para editar">
                                    <i data-feather="edit" class="me-1"></i>Editar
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
    // Pasar permisos desde PHP a JavaScript
    window.auxDspLeer = "<?php echo $auxDspLeer; ?>";
    window.auxDspActualizar = "<?php echo $auxDspActualizar; ?>";
    window.auxDspBorrar = "<?php echo $auxDspBorrar; ?>";

    window.addEventListener("load", function() {
        cargaUpdAcuerdosComerciales();
    });
</script>

<?php require "includes/footer.php"; ?>