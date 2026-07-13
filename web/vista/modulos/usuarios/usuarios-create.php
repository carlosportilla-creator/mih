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
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Crear Usuario
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href='usuarios'>Panel Usuarios</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Crear Usuario</li>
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
                            <h3 class="h5">Crear Usuario</h3>
                            <p class="mt-1 text-muted">Crear nuevo usuario en el sistema. Configure información personal, credenciales de acceso y asigne roles y permisos apropiados para el usuario.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-4 col-sm-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Nombre</label>
                                    <input type="text" class="form-control" id='nombre' placeholder="Ingresar" required>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-xl-4 col-sm-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Email (Usuario)</label>
                                    <input type="email" class="form-control" id='usuario' placeholder="Ingresar" required>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-xl-4 col-sm-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Rol</label>
                                    <select class="form-select" id="rol"> </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-xl-4 col-sm-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Tipo</label>
                                    <select class="form-select" name="tipo" id="tipo">
                                        <option value="1">Empleados</option>
                                        <option value="2">Agentes</option>
                                        <option value="3">Clientes</option>
                                        <option value="4">Consignatarios</option>
                                        <option value="5">Backoffice</option>
                                    </select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>



                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href='usuarios'>Return Back</a>
                        <button class="btn btn-dark" type="button" onclick="grabarNuevoUsuarios()">Crear</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    window.addEventListener("load", function() {
        cargaDetUsuarios();
    });
</script>