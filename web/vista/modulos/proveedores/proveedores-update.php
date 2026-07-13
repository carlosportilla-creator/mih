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
    <header class="page-header page-header-compact page-header-light border-bottom bg-white mb-4">
        <div class="container-xxl px-4">
            <div class="page-header-content">
                <div class="row align-items-center justify-content-between pt-3">
                    <div class="col-auto mb-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i data-feather="globe"></i></div>Read Proveedores<span id="idDsp"></span>
                        </h1>
                    </div>
                    <div class="col-12 col-xl-auto mb-3">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb bg-transparent small m-0">
                                <li class="breadcrumb-item"><a href="inicio">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="proveedores">Panel Proveedores</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Read Proveedores</li>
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
                            <h3 class="h5">Edit Proveedores: <span id="idDsp"><?php echo $indice; ?></span> </h3>
                            <p class="mt-1 text-muted">Gestión de datos de facturación y múltiples cuentas bancarias del proveedor, utilizados directamente para emitir y cursar las Solicitudes de Pago del sistema.</p>
                            <ul>
                                <li id="fec1">Created At: </li>
                                <li id="fec2">Updated At: </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <input type="hidden" id="indice" value="<?php echo $indice; ?>">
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
                                    <label class="small mb-1 is-required">Rut (sin puntos, con guion)</label>
                                    <input type="text" class="form-control" id="rut" placeholder="Ingresar" required>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-3 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Email</label>
                                    <input type="text" class="form-control" id="email" placeholder="Ingresar">
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-3 col-xl-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Institución del Servicio</label>
                                    <select class="form-select" id="instituciones"></select>
                                    <small class="invalid-feedback">Error en este Campo</small>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="form-group mb-3">
                                    <label class="small mb-1">Is Active</label>

                                    <div class="d-flex flex-row">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1">
                                            <label class="form-check-label" for="inlineRadio1">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                                            <label class="form-check-label" for="inlineRadio2">Inactive
                                            </label>
                                        </div>
                                    </div>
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
                        <button class="btn btn-green" type="button" onclick="grabarActProveedores()">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    window.addEventListener("load", function() {
        cargaDetProveedores();
        cargaProveedoresUpd();
    });
</script>