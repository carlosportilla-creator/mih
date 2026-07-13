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
    <input type="hidden" id="indice" value="<?php echo $indice; ?>">
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Crear Certificado<span id="idDsp"></span>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="certificacion">Panel Certificados</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Crear Certificado</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xxl px-4 mt-4">
        <div class="row">
            <div class="col-lg-2">
                <div class="px-4 px-sm-0">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3 class="h5">Crear Certificado: <span id="idDsp"></span> </h3>
                            <p class="mt-1 text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-10">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row gx-3 align-items-end">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Tipo Certificado</label>
                                    <select class="form-select" id="tipo" onchange="acttipo()">
                                        <option value="0">Seleccionar</option>
                                        <option value="1">SAG</option>
                                     
                                        <option value="30">C. ORIGEN</option>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">DUS</label>
                                    <select class="form-select" id="dus" onchange="actDus()">
                                        <option value="0">Seleccionar</option>
                                       
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Exportador</label>
                                    <input type="text" class="form-control" id="exportador" placeholder="Nombre Corto Exportador" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Puerto Embarque</label>
                                    <input type="text" class="form-control" id="embarque" placeholder="Nombre del Puerto" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Puerto Destino</label>
                                    <input type="text" class="form-control" id="destino" placeholder="Nombre Corto Exportador" disabled>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Fecha Emision</label>
                                    <input type="date" class="form-control" id="fecha" placeholder="Fecha Emision">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <!-- Serie -->
                            <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Serie</label>
                                    <input type="text" class="form-control" id="serie" placeholder="Serie">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">emisión / reemisión</label>
                                    <select id="emision" class="form-control">
                                        <option value="1">Emisión</option>
                                        <option value="2">Reemisión</option>
                                    </select>
                                     <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                             <div class="col-12 col-sm-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">ITEM</label>
                                    <select id="item" class="form-control"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 ">
                                <div class="form-group mb-3">
                                <label class="small mb-1">Notas:</label>
                                <textarea class="form-control input-lg" id="notas" name="notas" rows="5" cols="50"></textarea>
                                <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href="certificacion">Return Back</a>
                        <button class="btn btn-dark" type="button" onclick="grabarnuevocertificados()">Crear</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    window.addEventListener("load", function() { cargaCertificadosInicio(); });
</script>

<?php require 'includes/footer.php'; ?>