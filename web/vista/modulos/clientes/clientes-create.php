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
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Create Customer<span id="idDsp"></span>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="clientes">Panel Clientes</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Create Clientes</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-xxl px-4 mt-4">
        <nav class="nav nav-borders">
            <a class="nav-link ms-0" id="p1" onclick="toggleNavPanelCliente2('1')">Detalles</a>

        </nav>

        <hr class="mt-0 mb-4">

        <div id="nav1">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-md-6 col-lg-6">
                            <div class="form-group mb-3">
                                <label class="small mb-1" for="razon">Razon Social:</label>
                                <input type="text" class="form-control" id="razon">
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="form-group mb-3">
                                <label class="small mb-1" for="rut">RUT:</label>
                                <input type="text" class="form-control" id="rut">
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="form-group mb-3">
                                <label class="small mb-1" for="">Short Name:</label>
                                <input type="text" class="form-control" id="nombre">
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-6">
                            <div class="form-group mb-3">
                                <label class="small mb-1" for="">Giro:</label>
                                <input type="text" class="form-control" id="giro">
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="form-group mb-3">
                                <label class="small mb-1" for="">Email:</label>
                                <input type="email" class="form-control" id="correo">
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3">
                            <div class="form-group mb-3">
                                <label class="small mb-1" for="">Telefono:</label>
                                <input type="tel" class="form-control" id="fono">
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>
                    </div>

                    <div class="row" id="locations">

                        <div class="col-12 col-md-4 col-lg-3">
                            <div class="form-group mb-3">
                                <label class="small mb-1" for="">Pais:</label>
                                <select class="form-select " id="pais" disabled>
                                    <option value="0">Chile</option>
                                </select>
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-3">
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
                                <label class="small mb-1">Direccion:</label>
                                <input type="text" class="form-control" id="direccion" value="">
                                <small class="invalid-feedback">Error en este Campo</small>
                            </div>
                        </div>
                    </div>


                </div>

                <div class="card-footer d-flex justify-content-between">
                    <a class="btn btn-outline-dark" href="clientes">Return Back</a>
                    <button class="btn btn-dark" type="button" onclick="grabarNuevoCliente()">Create</button>
                </div>
            </div>
        </div>

    </div>
</main>

<script>
    window.addEventListener("load", function() {
        cargaClientesCreate();
    });
</script>