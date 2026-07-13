<?php
require 'includes/detacceso.php';
require 'includes/header.php';

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;

?>
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Editar Puerto: <?php echo $indice; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href='puertos'>Panel Puertos</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Editar Puerto: <?php echo $indice; ?></li>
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
                            <h3 class="h5">Editar Puerto: <?php echo $indice; ?></h3>
                            <p class="mt-1 text-muted">Lorem ipsum dolor sit amet consectetur adipisicing eltit.</p>
                            <ul>
                                <li id="fec1">Created At: </li>
                                <li id="fec2">Updated At: </li>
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

                            <div class="col-12 col-sm-12 col-md-9 col-xl-9">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Nombre</label>
                                    <input type="text" class="form-control" id='nombre' placeholder="Ingresar" required>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Codigo</label>
                                    <input type="text" class="form-control" id='codigo' placeholder="Ingresar" required>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Via Transporte</label>
                                    <select class="form-select" id=""></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Pais</label>
                                    <select class="form-select" id="pais"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Is Active</label>

                                    <?php
                                    // Inicializar variables de estado para radio buttons
                                    $estadoUno = "";
                                    $estadoDos = "";
                                    ?>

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
                            <a class="btn btn-outline-dark" href='puertos'>Return Back</a>
                            <?php if (isset($auxDspBorrar) && $auxDspBorrar == "1"): ?>
                            <button class="btn btn-danger" type="button" onclick="btnEliPuertos(<?php echo $indice; ?>)">
                                <i data-feather="trash-2" class="me-1"></i>Eliminar Puerto
                            </button>
                            <?php else: ?>
                            <button class="btn btn-danger" type="button" disabled>
                                <i data-feather="trash-2" class="me-1"></i>Eliminar Puerto
                            </button>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex gap-2">
                            <?php if (isset($auxDspActualizar) && $auxDspActualizar == "1"): ?>
                                <button class="btn btn-blue" type="button" onclick="grabarActPuertos()">
                                    <i data-feather="save" class="me-1"></i>Actualizar
                                </button>
                            <?php else: ?>
                                <button class="btn btn-blue" type="button" disabled title="No tienes permisos para editar">
                                    <i data-feather="save" class="me-1"></i>Actualizar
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
    window.addEventListener("load", function() {
        cargaPuertosUpd();
    });
</script>