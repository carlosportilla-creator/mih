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
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Especie: <?php echo $indice; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="tipoespecie">Panel Tipos Especie</a></li>
                                <li class="breadcrumb-item"><a href='especies'>Panel Especies</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Especie: <?php echo $indice; ?></li>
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
                            <h3 class="h5">Especie: <?php echo $indice; ?> </h3>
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
                            <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Nombre</label>
                                    <input type="text" class="form-control" id='descripcion' disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <!--     <div class="col-xl-4 col-sm-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">tratamientovino</label>
                                    <input type="text" class="form-control" id='tratamientovino' disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div> -->



                            <!--     <div class="col-xl-4 col-sm-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">carozo</label>
                                    <input type="text" class="form-control" id='carozo' disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div> -->

                            <!-- Nombre Cientifico -->
                            <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Nombre Cientifico</label>
                                    <input type="text" class="form-control" id='nombrecientifico' disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Nombre Ingles</label>
                                    <input type="text" class="form-control" id='descripcioningles' disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>


                            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Codigo Arancel</label>
                                    <input type="number" class="form-control" id='codigoarancel' disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Tipo Especie</label>
                                    <input type="text" class="form-control" id='tipo' disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Unidad Medida</label>
                                    <select class="form-select" id="unidadmedida"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <!--   <div class="col-xl-4 col-sm-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">nombre</label>
                                    <input type="text" class="form-control" id='nombre' disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div> -->
                            <!--
                            <div class="col-xl-4 col-sm-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">codigo</label>
                                    <input type="text" class="form-control" id='codigo' disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div> -->

                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Is Active</label>

                                    <div class="d-flex flex-row">
                                        <div class="form-check form-check-inline">
                                            <input disabled class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" <?php echo $estadoUno; ?>>
                                            <label class="form-check-label" for="inlineRadio1">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input disabled class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" <?php echo $estadoDos; ?>>
                                            <label class="form-check-label" for="inlineRadio2">Inactive
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href='especies'>Return Back</a>
                        <a class="btn btn-blue" href="/especies-update-<?php echo $indice; ?>">Editar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    window.addEventListener("load", function() {
        cargaUpdEspecies();
        cargaDetEspecies();
    });
</script>

<?php
require 'includes/footer.php';
?>