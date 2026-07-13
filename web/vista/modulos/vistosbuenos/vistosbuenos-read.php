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
                            <h1 class="page-header-title"><div class="page-header-icon"><i data-feather="globe"></i></div>Read vistosbuenos<span id="idDsp"></span> </h1>
                        </div>
                        <div class="col-12 col-xl-auto mb-3">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb bg-transparent small m-0">
                                    <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="vistosbuenos">Panel vistosbuenos</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Read vistosbuenos</li>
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
                                <h3 class="h5">Edit vistosbuenos: <span id="idDsp"></span> </h3>
                                <p class="mt-1 text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-3 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">secuencia</label>
                                        <input type="text" class="form-control" id="secuencia" placeholder="Ingresar " disabled>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">codigo</label>
                                        <input type="text" class="form-control" id="codigo" placeholder="Ingresar " disabled>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">resolucion</label>
                                        <input type="text" class="form-control" id="resolucion" placeholder="Ingresar " disabled>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">glosa</label>
                                        <input type="text" class="form-control" id="glosa" placeholder="Ingresar " disabled>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-sm-4">
                                    <div class="form-group mb-3">
                                        <label class="small mb-1">envio</label>
                                        <input type="text" class="form-control" id="envio" placeholder="Ingresar " disabled>
                                        <small class="invalid-feedback">Error en este Campo</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a class="btn btn-outline-dark" href="vistosbuenos">Return Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
