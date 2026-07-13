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
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Crear Pais
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="paises">Panel Paises</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Crear Pais</li>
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
                            <h3 class="h5">Crear Pais</h3>
                            <p class="mt-1 text-muted"><strong>IMPORTANTE:</strong> Según las normativas del Anexo 51 del Servicio Nacional de Aduanas de Chile, el campo "Nombre del País" tiene una longitud máxima restringida de 20 caracteres. Para denominaciones oficiales extensas (ej. <em>"HONG KONG - REGIÓN ADMINISTRATIVA ESPECIAL DE CHINA"</em>), es obligatorio utilizar la abreviatura técnica o nombre corto (ej. <em>"HONG KONG"</em>).</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-9 col-xl-9">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Nombre</label>
                                    <input type="text" class="form-control" id="nombre" placeholder="Ingresar" maxlength="65" required>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-6 col-xl-6">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Nombre Corto (Aduana max 20)</label>
                                    <input type="text" class="form-control" id="nombrecorto" placeholder="Opcional" maxlength="20">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">ISO</label>
                                    <input type="text" class="form-control" id="iso" placeholder="Opcional" maxlength="2">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">Codigo</label>
                                    <input type="text" class="form-control" id="codigo" placeholder="Ingresar" required>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-4 col-md-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Is Active</label>

                                    <div class="d-flex flex-row small">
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
                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href="paises">Return Back</a>
                        <button class="btn btn-dark" type="button" onclick="ModuloPaises.grabarNuevoPaises()">Crear</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main><?php require "includes/footer.php"; ?>
