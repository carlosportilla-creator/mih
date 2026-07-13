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
                            <div class="page-header-icon"><i data-feather="briefcase"></i></div>Ver Banco: <?php echo htmlspecialchars((string)$indice, ENT_QUOTES, 'UTF-8'); ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href='bancos'>Panel Bancos</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Ver Banco</li>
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
                            <h3 class="h5">Ver Banco: <?php echo htmlspecialchars((string)$indice, ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p class="mt-1 text-muted">Información detallada del banco registrado.</p>
                            <ul class="list-unstyled small mb-0">
                                <li id="fec1">Created At:</li>
                                <li id="fec2">Updated At:</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <input type="hidden" id="indice" value="<?php echo htmlspecialchars((string)$indice, ENT_QUOTES, 'UTF-8'); ?>">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-lg-8">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Nombre</label>
                                    <input type="text" class="form-control" id='nombre' disabled readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Estado</label>
                                    <div class="d-flex flex-row">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" disabled <?php echo $estadoUno; ?>>
                                            <label class="form-check-label" for="inlineRadio1">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" disabled <?php echo $estadoDos; ?>>
                                            <label class="form-check-label" for="inlineRadio2">Inactive</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <div>
                            <a class="btn btn-outline-dark" href='bancos'>Return Back</a>
                            <button class="btn btn-danger ms-2" type="button" disabled title="No se puede eliminar desde la vista de solo lectura">
                                <i data-feather="trash-2" class="me-1"></i>Eliminar
                            </button>
                        </div>
                        <?php if ($auxDspActualizar == "1"): ?>
                            <button class="btn btn-blue" type="button" onclick="btnActBancos(<?php echo htmlspecialchars((string)$indice, ENT_QUOTES, 'UTF-8'); ?>)">
                                <i data-feather="edit" class="me-1"></i>Editar
                            </button>
                        <?php else: ?>
                            <button class="btn btn-blue" type="button" disabled title="No tienes permisos para editar">
                                <i data-feather="edit" class="me-1"></i>Editar
                            </button>
                        <?php endif; ?>
                    </div>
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
        cargaBancosUpd();
    });
</script>
