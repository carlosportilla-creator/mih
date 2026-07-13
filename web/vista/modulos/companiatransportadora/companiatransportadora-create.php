<?php
require 'includes/detacceso.php';
require 'includes/header.php';
?>
<main>
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Crear Compañia Transportadora<span id="idDsp"></span>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="companiatransportadora">Panel Compañias Transportadoras</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Crear Compañia Transportadora</li>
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
                            <h3 class="h5">Crear Compañia Transportadora: <span id="idDsp"></span> </h3>
                            <p class="mt-1 text-muted">Administración de transportistas autorizados según Anexo 51. Por favor, considere las siguientes normas de ingreso:</p>
                            <ul class="form-text small text-muted">
                                <li><strong>Razón Social:</strong> Máximo 50 caracteres (Estándar Aduana).</li>
                                <li><strong>RUT:</strong> Formato chileno obligatorio (sin puntos, con guion).</li>
                                <li><strong>Nombre Fantasía:</strong> Máximo 35 caracteres (Límite sistémico).</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Razon Social</label>
                                    <input type="text" class="form-control" id="nombre" placeholder="Ingresar " maxlength="50" required>
                                    <div class="small text-muted mt-1">Max. 50 caracteres.</div>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">RUT</label>
                                    <input type="text" class="form-control" id="rut" placeholder="Ingresar " required>
                                    <div class="small text-muted mt-1">Ej: 12345678-9 (Chile).</div>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Nombre Fantasia</label>
                                    <input type="text" class="form-control" id="abreviatura" placeholder="Ingresar " maxlength="35" required>
                                    <div class="small text-muted mt-1">Max. 35 caracteres.</div>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>


                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Via de Transporte</label>
                                    <select class="form-select " id="tipo"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">País</label>
                                    <select class="form-select " id="pais">
                                        <?php
                                        $paisOpc = 0; // Valor por defecto para formulario de creación
                                        require "includes/paises/paisesselectopc.php";
                                        ?>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href="companiatransportadora">Return Back</a>
                        <button class="btn btn-dark" type="button" onclick="grabarNewCompaniatransportadora()">Crear Compañia Transportadora</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    window.addEventListener("load", function() {
        cargaCreateCompaniatransportadora();
    });
</script>
<?php require "includes/footer.php"; ?>