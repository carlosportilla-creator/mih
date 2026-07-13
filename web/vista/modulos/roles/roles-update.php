<?php
require 'includes/detacceso.php';
require 'includes/header.php';
$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$uno =  $rest;
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . "/roles/" . $uno,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    +CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer ' . $_SESSION["token"]
    ),
));
$response = curl_exec($curl);
curl_close($curl);
$el_arreglo = json_decode($response, true);
?>

<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <h1 class="page-header-title">
                                <div class="page-header-icon"><i data-feather="globe"></i></div>Editar Rol <span id="idDsp"></span>
                            </h1>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="roles">Panel Roles</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Editar Rol</li>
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
                            <h3 class="h5">Editar Rol: <span id="idDsp"></span></h3>
                            <p class="mt-1 text-muted">Gestión de permisos y accesos del rol.</p>
                            <ul>
                                <li>Created At: <?= $el_arreglo["detalle"][0]["fecha"]; ?></li>
                                <li>Updated At: <?= $el_arreglo["detalle"][0]["fechamodificacion"] ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <input type="hidden" id="modId" value="<?php echo  $el_arreglo["detalle"][0]["id"]; ?>">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-xl-3 col-sm-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 fw-bold text-uppercase is-required" for="nombre">Nombre</label>
                                    <input type="text" class="form-control" id="nombre" value="<?php echo  $el_arreglo["detalle"][0]["nombre"]; ?>">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 fw-bold text-uppercase">Estado</label>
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
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" <?php echo $estadoUno; ?>>
                                            <label class="form-check-label" for="inlineRadio1">Activo</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" <?php echo $estadoDos; ?>>
                                            <label class="form-check-label" for="inlineRadio2">Inactivo</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="mt-0 mb-4">
                        <input type="hidden" id="cantidadPaginas">
                        <div class="card shadow-none">
                            <div class="card-body">
                                <div class="row g-3" id="detPaginasMod"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href="roles">Volver</a>
                        <div>
                            <button class="btn btn-danger me-2" type="button" onclick="btnClonarRol(<?php echo $el_arreglo["detalle"][0]["id"]; ?>)"><i data-feather="copy" class="me-1"></i>Clonar Rol</button>
                            <button class="btn btn-success" type="button" onclick="grabarActRoles()">Actualizar Rol</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    window.addEventListener('load', function() {
        cargaRoles(<?php echo $uno; ?>);
    });
</script>