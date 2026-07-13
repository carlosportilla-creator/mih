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
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Crear Proveedor
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="proveedores">Panel Proveedores</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Crear Proveedor</li>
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
                            <h3 class="h5">Crear Proveedor</h3>
                            <p class="mt-1 text-muted">Gestión de datos de facturación y múltiples cuentas bancarias del proveedor, utilizados directamente para emitir y cursar las Solicitudes de Pago del sistema.</p>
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
                                    <input type="text" class="form-control" id="nombre" placeholder="Ingresar" required>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-3 col-xl-3">
                                <div class="form-group mb-3">
                                    <label class="small mb-1 is-required">RUT (sin puntos, con guion)</label>
                                    <input type="text" class="form-control" id="rut" placeholder="Ingresar" required>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Email</label>
                                    <input type="text" class="form-control" id="email" placeholder="Ingresar">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-4 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Institución del Servicio</label>
                                    <select class="form-select" id="instituciones"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 mt-3 mb-4">
                                <div class="card shadow-none">
                                    <div class="card-header">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h5 class="m-0">Cuentas Bancarias</h5>
                                            <button type="button" class="btn btn-sm btn-primary" onclick="agregarFilaCuenta()"><i data-feather="plus"></i> Agregar Cuenta</button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped small text-truncate" style="width: 100%" id="tablaCuentas">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th>Banco</th>
                                                        <th width="200">Tipo</th>
                                                        <th width="100">Número</th>
                                                        <th width="30" class="text-center">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Filas generadas dinámicamente -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a class="btn btn-outline-dark" href="proveedores">Return Back</a>
                        <button class="btn btn-dark" type="button" onclick="grabarNuevoProveedores()">Crear</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    window.addEventListener("load", function() {
        cargaDetProveedores();
    });
</script>