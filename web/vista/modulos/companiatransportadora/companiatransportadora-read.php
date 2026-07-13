<?php
require 'includes/detacceso.php';
require 'includes/header.php';
$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$uno =  $rest;
$indice = $uno;
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . "/companiatransportadora/" . $uno,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
    ),
));
$response = curl_exec($curl);
curl_close($curl);
$el_arreglo = json_decode($response, true);

// Inicializar variables por defecto si no hay datos
if (!isset($el_arreglo["detalle"][0]["pais"])) {
    $el_arreglo["detalle"][0]["pais"] = "";
}
?>
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Compañia Transportadora: <?php echo $indice; ?>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="companiatransportadora">Panel Compañias Transportadoras</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Compañia Transportadora: <?php echo $indice; ?></li>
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
                            <h3 class="h5">Compañia Transportadora: <?php echo $indice; ?></h3>
                            <p class="mt-1 text-muted">Administración de transportistas autorizados según Anexo 51. Por favor, considere las siguientes normas de ingreso:</p>
                            <ul class="form-text small text-muted">
                                <li><strong>Razón Social:</strong> Máximo 50 caracteres (Estándar Aduana).</li>
                                <li><strong>RUT:</strong> Formato chileno obligatorio (sin puntos, con guion).</li>
                                <li><strong>Nombre Fantasía:</strong> Máximo 25 caracteres (Límite sistémico).</li>
                            </ul>
                            <ul>
                                <li>Created At: <?= $el_arreglo["detalle"][0]["fecha"]; ?></li>
                                <li>Updated At: <?= $el_arreglo["detalle"][0]["fechamodificacion"] ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <input type="hidden" id="modId" value="<?php echo  $el_arreglo["detalle"][0]["id"]; ?>">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Razon Social</label>
                                    <input type="text" class="form-control" id="nombre" value="<?php echo  $el_arreglo["detalle"][0]["nombre"]; ?> " disabled>
                                    <div class="small text-muted mt-1">Max. 50 caracteres.</div>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">RUT</label>
                                    <input type="text" class="form-control" id="rut" value="<?php echo  $el_arreglo["detalle"][0]["rut"]; ?> " disabled>
                                    <div class="small text-muted mt-1">Formato: 12345678-9 (Chile).</div>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Nombre Fantasia</label>
                                    <input type="text" class="form-control" id="abreviatura" value="<?php echo  $el_arreglo["detalle"][0]["abreviatura"]; ?> " disabled>
                                    <div class="small text-muted mt-1">Max. 35 caracteres.</div>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Via de Transporte</label>
                                    <select class="form-select" id="tipo" disabled></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">País</label>
                                    <select class="form-select" id="pais" disabled></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Is Active</label>
                                    <?php
                                    $estadoUno = "";
                                    $estadoDos = "";
                                    if ($el_arreglo["detalle"][0]["estado"] == "1") {
                                        $estadoUno = "checked";
                                    }
                                    if ($el_arreglo["detalle"][0]["estado"] == "2") {
                                        $estadoDos = "checked";
                                    }
                                    ?>
                                    <div class="d-flex flex-row">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" disabled value="option1" <?php echo $estadoUno; ?>
                                                <label class="form-check-label" for="inlineRadio1">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" disabled value="option2" <?php echo $estadoDos; ?>
                                                <label class="form-check-label" for="inlineRadio2">Inactive </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href="companiatransportadora">Return Back</a>
                        <a class="btn btn-blue" href="companiatransportadora-update-<?php echo $uno; ?>">Editar Compañia Transportadora</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    window.addEventListener("load", function() {
        cargaReadCompaniatransportadora();
    });
</script>
<?php require "includes/footer.php"; ?>