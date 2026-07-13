<?php
require 'includes/detacceso.php';
require 'includes/header.php';

$url = $_SERVER["REQUEST_URI"];
$largo = strlen($url);
$pos = strripos($url, "-");
$aux = $largo - $pos;
$rest = substr($url, $pos + 1, $aux);
$indice =  $rest;


$uno = $indice;

$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $_SESSION["rapi"] . "/agentes/" . $uno,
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


$curl2 = curl_init();
curl_setopt_array($curl2, array(
    CURLOPT_URL => $_SESSION["rapi"] . "/despachador/" . $uno,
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
$response2 = curl_exec($curl2);
curl_close($curl2);
$el_arreglo2 = json_decode($response2, true);
?>

<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-0">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Editar Agente: <?php echo $indice; ?></span>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="agentes">Panel Agentes</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Editar Agente: <?php echo  $indice; ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-0">

        <nav class="nav nav-borders">
            <a class="nav-link ms-0" id="p1" onclick="toggleNavPanelAgent('1')">Agente</a>
            <a class="nav-link" id="p2" onclick="toggleNavPanelAgent('2')"> Claves</a>
            <a class="nav-link" id="p3" onclick="toggleNavPanelAgent('3')">Codigos Despacho</a>
            <a class="nav-link" id="p4" onclick="toggleNavPanelAgent('4')">Tarifa</a>
        </nav>
        <hr class="mt-0 mb-4">

        <input type="hidden" id="indice" value="<?php echo $indice; ?>">
        <input type="hidden" id="idrol" value="<?php echo $_SESSION['rol']; ?>">

        <div id="nav1" role="tabpanel">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-2">
                    <div class="px-4 px-sm-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="h5">Editar Agente: <?php echo  $el_arreglo["detalle"][0]["id"]; ?> </h3>
                                <p class="mt-1 text-muted">Lorem ipsum dolor sit amet consectetur adipisicing eltit.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-10">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-8 col-lg-8">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Razon Social</label>
                                        <input type="text" class="form-control" id="razonsocial">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1  is-required" for="fono1">RUT:</label>
                                        <input type="tel" class="form-control" name="rut" id="rut" required>
                                        <div class="invalid-feedback">Error en este campo</div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4 col-lg-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1  is-required">Region</label>
                                        <select class="form-select" id="region" onchange="actComuna()"></select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4 col-lg-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1  is-required">Comuna</label>
                                        <select class="form-select" id="comuna"></select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1  is-required">Direccion</label>
                                        <input type="text" class="form-control" id="direccion">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1  is-required">Telefono</label>
                                        <input type="text" class="form-control" id="fono1">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>

                                <input type="hidden" class="form-control" id="fono2" value="0">
                                <input type="hidden" class="form-control" id="fax" value="0">
                                <input type="hidden" class="form-control" id="idagent" value="<?php echo  $uno; ?>">


                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1  is-required">Email</label>
                                        <input type="text" class="form-control" id="correo">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>


                            </div>

                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href="agentes">Return Back</a>
                            <button class="btn btn-success" type="button" onclick="grabarActAgentes()">Actualizar Agente</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div id="nav2" role="tabpanel">
            <div class="row">
                <div class="col-lg-2">
                    <div class="px-4 px-sm-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="h5">Seguridad Agente: <?php echo $indice; ?> </h3>
                                <p class="mt-1 text-muted">Lorem ipsum dolor sit amet consectetur adipisicing eltit.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-10">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">

                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Codigo</label>
                                        <input type="text" class="form-control" id="codigoagente">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>


                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">Usuario</label>
                                        <input type="text" class="form-control" id="useragente">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>


                                </div>
                                <div class="col-12 col-md-4 col-lg-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">Password</label>
                                        <input type="text" class="form-control" id="passagente">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href="agentes">Return Back</a>
                            <button class="btn btn-success" type="button" onclick="grabarActAgentsPass()">Update</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="nav3" role="tabpanel">
            <div class="row">


                <div class="col-lg-2">
                    <div class="px-4 px-sm-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="h5">Codigos de Despacho: <?php echo $indice; ?> </h3>
                                <p class="mt-1 text-muted">Lorem ipsum dolor sit amet consectetur adipisicing eltit.</p>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="small mb-1">Codigos de Despacho</label>
                            <div class="d-flex flex-row">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1" onchange="actactivo()">
                                    <label class="form-check-label" for="inlineRadio1">Active</label>
                                </div>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2" onchange="actinactivo()">
                                <label class="form-check-label" for="inlineRadio2">Inactive</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-10">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1  is-required">Inicio</label>
                                        <input type="number" class="form-control" id="inicio">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">Fin</label>
                                        <input type="number" class="form-control bg-light" id="fin" readonly>
                                        <small class="invalid-feedback">Este campo se calcula automáticamente</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">Total</label>
                                        <input type="number" class="form-control" id="total">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href="agentes">Return Back</a>
                            <div>
                                <button id="btnPrimerEnvioNo" class="btn btn-dark" type="button" onclick="ingresarCodigosDespacho(<?php echo $indice; ?>)">Ingresar Codigos</button>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered small text-truncate" style="width: 100%" id="tablaCodigosDespacho">
                                    <thead>
                                        <tr>
                                            <th scope="col" style="width: 30px;">Numero Despacho</th>
                                            <th scope="col">N° Instructivo</th>
                                            <th scope=" col" id="updated_at" class="no-sort" style="width: 10px !important">Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="nav4" role="tabpanel">
            <div class="row">
                <div class="col-lg-2">
                    <div class="px-4 px-sm-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="h5">Tarifa Agente: <?php echo $indice; ?> </h3>
                                <p class="mt-1 text-muted">Lorem ipsum dolor sit amet consectetur adipisicing eltit.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-10">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Tipo Especie</label>
                                        <select class="form-select" id="tipoespecie"></select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Tipo Embarque</label>
                                        <select class="form-select" id="tipoembarque">
                                            <option value="0">Seleccione</option>
                                            <option value="1">Cámara</option>
                                            <option value="2">Contenedor</option>
                                        </select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Via Transporte</label>
                                        <select class="form-select" id="viatransporte"></select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Cliente</label>
                                        <select class="form-select" id="cliente" id="name"></select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Tipo Operacion</label>
                                        <select class="form-select" id="tipooperacion"></select>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1 is-required">Precio</label>
                                        <input type="number" class="form-control" id="precio">
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href="agentes">Return Back</a>
                            <button id="btningresaprecio" class="btn btn-dark" type="button" onclick="ingresarPrecio(<?php echo $indice; ?>)">Ingresar Precio</button>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered small text-truncate" style="width: 100%" id="tablaPrecios">
                                    <thead>
                                        <tr>
                                            <th scope="col" style="width: 10px;">Id</th>
                                            <th scope="col">Tipo Especie</th>
                                            <th scope="col">Tipo Embarque</th>
                                            <th scope="col">Via Transporte</th>
                                            <th scope="col">Cliente</th>
                                            <th scope="col">Tipo Operecion</th>
                                            <th scope="col" style="width: 50px;">Precio</th>
                                            <th scope="col" class="no-sort" style="width: 10px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<script>
    window.addEventListener("load", function() {
        cargaAgentesUpd();
    });
</script>